<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\SensorReading;
use App\Services\ActionableInsightsEngine;
use App\Services\WaterQualityCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Display the main Reports & Export page with filter previews.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $devices = $user->devices()->orderBy('name')->get();
        $deviceIds = $devices->pluck('id')->toArray();

        // Filters
        $selectedDeviceId = $request->query('device_id');
        $range = $request->query('range', '7d'); // 24h, 7d, 30d, month, custom
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = SensorReading::whereIn('device_id', $deviceIds);

        if ($selectedDeviceId && in_array($selectedDeviceId, $deviceIds)) {
            $query->where('device_id', $selectedDeviceId);
        }

        // Apply Date Range
        $dates = $this->resolveDateRange($range, $startDate, $endDate);
        if ($dates['start']) {
            $query->where('reading_time', '>=', $dates['start']);
        }
        if ($dates['end']) {
            $query->where('reading_time', '<=', $dates['end']);
        }

        $totalCount = (clone $query)->count();

        // Summary Aggregates
        $summary = [
            'total_readings' => $totalCount,
            'avg_temp'       => (clone $query)->avg('water_temperature'),
            'avg_ph'         => (clone $query)->avg('ph'),
            'avg_do'         => (clone $query)->avg('dissolved_oxygen'),
            'avg_turbidity'  => (clone $query)->avg('turbidity_ntu'),
            'avg_orp'        => (clone $query)->avg('orp_mv'),
            'avg_tds'        => (clone $query)->avg('tds_ppm'),
            'avg_ec'         => (clone $query)->avg('ec_s_m'),
            'min_do'         => (clone $query)->min('dissolved_oxygen'),
            'max_temp'       => (clone $query)->max('water_temperature'),
        ];

        // Representative WQI from averages
        $avgReadingObj = (object) [
            'dissolved_oxygen'  => $summary['avg_do'],
            'ph'                => $summary['avg_ph'],
            'water_temperature' => $summary['avg_temp'],
            'turbidity_ntu'     => $summary['avg_turbidity'],
            'orp_mv'            => $summary['avg_orp'],
            'tds_ppm'           => $summary['avg_tds'],
            'ec_s_m'            => $summary['avg_ec'],
        ];
        $summary['wqi'] = WaterQualityCalculator::evaluate($summary['avg_do'] !== null ? $avgReadingObj : null);

        // Preview paginated records
        $readings = $query->with('device:id,name,device_code,location')
            ->orderBy('reading_time', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('user.reports.index', compact(
            'devices',
            'readings',
            'summary',
            'selectedDeviceId',
            'range',
            'startDate',
            'endDate',
            'dates'
        ));
    }

    /**
     * Export sensor telemetry history as UTF-8 CSV.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $user = auth()->user();
        $devices = $user->devices()->get()->keyBy('id');
        $deviceIds = $devices->keys()->toArray();

        $selectedDeviceId = $request->query('device_id');
        $range = $request->query('range', '7d');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = SensorReading::whereIn('device_id', $deviceIds);
        if ($selectedDeviceId && in_array($selectedDeviceId, $deviceIds)) {
            $query->where('device_id', $selectedDeviceId);
        }

        $dates = $this->resolveDateRange($range, $startDate, $endDate);
        if ($dates['start']) $query->where('reading_time', '>=', $dates['start']);
        if ($dates['end'])   $query->where('reading_time', '<=', $dates['end']);

        $filename = 'AquaSmart_Telemetry_Report_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($query, $devices) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for Windows Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Metadata Headers
            fputcsv($handle, ['# LAPORAN HISTORI TELEMETRI KUALITAS AIR & TOKSISITAS DANAU']);
            fputcsv($handle, ['# Aplikasi: AquaSmart Monitor']);
            fputcsv($handle, ['# Diekstrak Pada:', now()->translatedFormat('d F Y H:i:s')]);
            fputcsv($handle, []);

            // Column Headers
            fputcsv($handle, [
                'No',
                'Waktu Pengukuran',
                'Kode Stasiun',
                'Nama Stasiun',
                'Lokasi',
                'Suhu Air (°C)',
                'pH Air',
                'Dissolved Oxygen / DO (mg/L)',
                'Kekeruhan / Turbidity (NTU)',
                'ORP (mV)',
                'TDS (ppm)',
                'EC (S/m)',
                'Skor WQI (0-100)',
                'Skor Toksisitas (0-100)',
                'Kategori Kualitas Air',
                'Rekomendasi Tindakan Cepat',
            ]);

            $rowNum = 1;
            $query->with('device')->orderBy('reading_time', 'desc')->chunk(500, function ($chunk) use ($handle, &$rowNum) {
                foreach ($chunk as $reading) {
                    $wqiEval = WaterQualityCalculator::evaluate($reading);
                    $topInsight = !empty($wqiEval['insights']) ? $wqiEval['insights'][0]['title'] : 'Kondisi Optimal';

                    fputcsv($handle, [
                        $rowNum++,
                        Carbon::parse($reading->reading_time ?? $reading->created_at)->format('Y-m-d H:i:s'),
                        $reading->device?->device_code ?? '-',
                        $reading->device?->name ?? 'Stasiun',
                        $reading->device?->location ?? '-',
                        $reading->water_temperature !== null ? number_format($reading->water_temperature, 2) : '',
                        $reading->ph !== null ? number_format($reading->ph, 2) : '',
                        $reading->dissolved_oxygen !== null ? number_format($reading->dissolved_oxygen, 2) : '',
                        $reading->turbidity_ntu !== null ? number_format($reading->turbidity_ntu, 2) : '',
                        $reading->orp_mv !== null ? number_format($reading->orp_mv, 1) : '',
                        $reading->tds_ppm !== null ? number_format($reading->tds_ppm, 1) : '',
                        $reading->ec_s_m !== null ? number_format($reading->ec_s_m, 4) : '',
                        $wqiEval['has_data'] ? $wqiEval['wqi'] : '',
                        $wqiEval['has_data'] ? $wqiEval['toxicity_score'] : '',
                        $wqiEval['has_data'] ? $wqiEval['category_label'] : '',
                        $topInsight,
                    ]);
                }
            });

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export sensor telemetry history as Excel Spreadsheet (.csv/excel format).
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        return $this->exportCsv($request);
    }

    /**
     * Render the formal printable PDF report view.
     */
    public function printPdf(Request $request)
    {
        $user = auth()->user();
        $devices = $user->devices()->get()->keyBy('id');
        $deviceIds = $devices->keys()->toArray();

        $selectedDeviceId = $request->query('device_id');
        $range = $request->query('range', '7d');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = SensorReading::whereIn('device_id', $deviceIds);
        $selectedDevice = null;
        if ($selectedDeviceId && isset($devices[$selectedDeviceId])) {
            $query->where('device_id', $selectedDeviceId);
            $selectedDevice = $devices[$selectedDeviceId];
        }

        $dates = $this->resolveDateRange($range, $startDate, $endDate);
        if ($dates['start']) $query->where('reading_time', '>=', $dates['start']);
        if ($dates['end'])   $query->where('reading_time', '<=', $dates['end']);

        $totalCount = (clone $query)->count();

        // Statistical Summary
        $summary = [
            'total'         => $totalCount,
            'avg_temp'      => (clone $query)->avg('water_temperature'),
            'min_temp'      => (clone $query)->min('water_temperature'),
            'max_temp'      => (clone $query)->max('water_temperature'),
            'avg_ph'        => (clone $query)->avg('ph'),
            'min_ph'        => (clone $query)->min('ph'),
            'max_ph'        => (clone $query)->max('ph'),
            'avg_do'        => (clone $query)->avg('dissolved_oxygen'),
            'min_do'        => (clone $query)->min('dissolved_oxygen'),
            'max_do'        => (clone $query)->max('dissolved_oxygen'),
            'avg_turbidity' => (clone $query)->avg('turbidity_ntu'),
            'avg_orp'       => (clone $query)->avg('orp_mv'),
            'avg_tds'       => (clone $query)->avg('tds_ppm'),
            'avg_ec'        => (clone $query)->avg('ec_s_m'),
        ];

        $avgReadingObj = (object) [
            'dissolved_oxygen'  => $summary['avg_do'],
            'ph'                => $summary['avg_ph'],
            'water_temperature' => $summary['avg_temp'],
            'turbidity_ntu'     => $summary['avg_turbidity'],
            'orp_mv'            => $summary['avg_orp'],
            'tds_ppm'           => $summary['avg_tds'],
            'ec_s_m'            => $summary['avg_ec'],
        ];
        $summary['wqi'] = WaterQualityCalculator::evaluate($summary['avg_do'] !== null ? $avgReadingObj : null);
        $summary['insights'] = ActionableInsightsEngine::generate($summary['avg_do'] !== null ? $avgReadingObj : null);

        // Fetch records for report table (limit to max 500 for crisp PDF printing)
        $readings = $query->with('device')
            ->orderBy('reading_time', 'desc')
            ->limit(500)
            ->get();

        return view('user.reports.pdf', compact(
            'user',
            'devices',
            'selectedDevice',
            'readings',
            'summary',
            'dates',
            'range'
        ));
    }

    /**
     * Resolve start and end carbon dates from preset or custom strings.
     */
    private function resolveDateRange(string $range, ?string $start, ?string $end): array
    {
        $now = Carbon::now();

        switch ($range) {
            case '24h':
                return [
                    'start' => $now->copy()->subHours(24),
                    'end'   => $now,
                    'label' => '24 Jam Terakhir',
                ];
            case '30d':
                return [
                    'start' => $now->copy()->subDays(30)->startOfDay(),
                    'end'   => $now,
                    'label' => '30 Hari Terakhir',
                ];
            case 'month':
                return [
                    'start' => $now->copy()->startOfMonth(),
                    'end'   => $now->copy()->endOfMonth(),
                    'label' => 'Bulan Ini (' . $now->translatedFormat('F Y') . ')',
                ];
            case 'custom':
                $startDate = $start ? Carbon::parse($start)->startOfDay() : null;
                $endDate = $end ? Carbon::parse($end)->endOfDay() : $now;
                return [
                    'start' => $startDate,
                    'end'   => $endDate,
                    'label' => ($startDate ? $startDate->format('d/m/Y') : 'Awal') . ' - ' . ($endDate ? $endDate->format('d/m/Y') : 'Sekarang'),
                ];
            case '7d':
            default:
                return [
                    'start' => $now->copy()->subDays(7)->startOfDay(),
                    'end'   => $now,
                    'label' => '7 Hari Terakhir',
                ];
        }
    }
}
