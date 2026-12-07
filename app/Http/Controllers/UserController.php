<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\SensorReading;
use App\Models\User;
use App\Services\WaterQualityCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function dashboard()
    {
        return view('admin.users.index', array_merge(
            $this->buildWorkspaceData(),
            ['initialView' => 'command']
        ));
    }

    public function index()
    {
        return view('admin.users.index', array_merge(
            $this->buildWorkspaceData(),
            ['initialView' => 'users']
        ));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'phone' => 'required|string|max:20',
                'password' => 'required|string|confirmed|min:8',
            ]);

            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => 'user',
            ]);

            return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
        } catch (\Exception $e) {
            \Log::error('Error creating user: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan pengguna. Silakan coba lagi.');
        }
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
                'phone' => 'required|string|max:20',
                'password' => 'nullable|string|confirmed|min:8',
            ]);

            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ];

            if ($request->password) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
        } catch (\Exception $e) {
            \Log::error('Error updating user: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui pengguna. Silakan coba lagi.');
        }
    }

    public function destroy(User $user)
    {
        try {
            $user->delete();
            return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
        } catch (\Exception $e) {
            \Log::error('Error deleting user: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus pengguna. Silakan coba lagi.');
        }
    }

    /**
     * Build unified real-time analytics & management data for the Glassy Admin Workspace.
     */
    private function buildWorkspaceData(): array
    {
        $users = User::where('role', 'user')
            ->withCount('devices')
            ->latest()
            ->get();

        $totalAdmins = User::where('role', 'admin')->count();
        $totalUsers = $users->count();
        $usersWithDevices = $users->filter(fn ($u) => $u->devices_count > 0)->count();

        $devices = Device::with([
            'user:id,name,email',
            'readings' => fn ($q) => $q->latest('reading_time')->limit(1),
        ])->latest()->get();

        $totalDevices = $devices->count();
        $totalReadings = SensorReading::count();

        $operationItems = [];
        $healthCounts = [
            'optimal' => 0,
            'attention' => 0,
            'critical' => 0,
            'empty' => 0,
        ];
        $activeDevicesCount = 0;

        foreach ($devices as $device) {
            $latest = $device->readings->first();
            $wqi = WaterQualityCalculator::evaluate($latest);
            $readingTime = $latest?->reading_time;
            $isOnline = $readingTime && $readingTime->diffInMinutes(now()) <= 15;
            if ($isOnline) {
                $activeDevicesCount++;
            }

            if (! $latest) {
                $lane = 'Belum Ada Data';
                $healthCounts['empty']++;
            } elseif (($wqi['tone'] ?? '') === 'risk' || ($latest->risk_level ?? 0) >= 0.7) {
                $lane = 'Kritis';
                $healthCounts['critical']++;
            } elseif (($wqi['tone'] ?? '') === 'watch' || ($latest->risk_level ?? 0) >= 0.35) {
                $lane = 'Perlu Perhatian';
                $healthCounts['attention']++;
            } else {
                $lane = 'Optimal';
                $healthCounts['optimal']++;
            }

            $operationItems[] = [
                'id' => $device->id,
                'code' => $device->device_code,
                'name' => $device->name,
                'location' => $device->location ?: 'Lokasi belum diisi',
                'owner' => $device->user->name ?? 'Tanpa Pemilik',
                'owner_email' => $device->user->email ?? '-',
                'lane' => $lane,
                'online' => $isOnline,
                'wqi' => $wqi['has_data'] ? round((float) $wqi['wqi']) : null,
                'toxicity' => $wqi['has_data'] ? round((float) $wqi['toxicity_score']) : null,
                'temp' => $latest?->water_temperature !== null ? round((float) $latest->water_temperature, 1) : null,
                'ph' => $latest?->ph !== null ? round((float) $latest->ph, 2) : null,
                'do' => $latest?->dissolved_oxygen !== null ? round((float) $latest->dissolved_oxygen, 2) : null,
                'timestamp' => $readingTime ? $readingTime->diffForHumans() : 'Menunggu sensor',
                'detail_url' => route('devices.show', $device->id),
                'description' => $latest
                    ? sprintf(
                        'Suhu %s°C · pH %s · DO %s mg/L · WQI %s/100',
                        $latest->water_temperature !== null ? number_format($latest->water_temperature, 1) : '--',
                        $latest->ph !== null ? number_format($latest->ph, 1) : '--',
                        $latest->dissolved_oxygen !== null ? number_format($latest->dissolved_oxygen, 1) : '--',
                        $wqi['has_data'] ? round((float) $wqi['wqi']) : '--'
                    )
                    : 'Perangkat terdaftar, menunggu kiriman paket data pertama dari sensor MQTT.',
            ];
        }

        // Recent telemetry activity across all devices
        $recentReadings = SensorReading::with('device:id,name,device_code,location')
            ->latest('reading_time')
            ->limit(15)
            ->get()
            ->map(function ($r) {
                $risk = (float) ($r->risk_level ?? 0);
                if ($risk >= 0.7) {
                    $status = 'Kritis';
                } elseif ($risk >= 0.35) {
                    $status = 'Perhatian';
                } else {
                    $status = 'Optimal';
                }

                return [
                    'id' => 'SR-' . $r->id,
                    'device_id' => $r->device_id,
                    'device_name' => $r->device->name ?? 'Perangkat #' . $r->device_id,
                    'device_code' => $r->device->device_code ?? '-',
                    'summary' => sprintf(
                        'Suhu %s°C · pH %s · DO %s',
                        $r->water_temperature !== null ? number_format($r->water_temperature, 1) : '--',
                        $r->ph !== null ? number_format($r->ph, 1) : '--',
                        $r->dissolved_oxygen !== null ? number_format($r->dissolved_oxygen, 1) : '--'
                    ),
                    'status' => $status,
                    'time' => $r->reading_time ? $r->reading_time->translatedFormat('d M, H:i') : '-',
                ];
            })
            ->values();

        // Period analytics for 7d, 30d, 90d (7 buckets each for smooth charts)
        $periodConfigs = [
            '7d' => ['days' => 7, 'buckets' => 7, 'format' => 'D'],
            '30d' => ['days' => 30, 'buckets' => 7, 'format' => 'd M'],
            '90d' => ['days' => 90, 'buckets' => 7, 'format' => 'd M'],
        ];

        $periodAnalytics = [];
        $now = Carbon::now();

        foreach ($periodConfigs as $key => $cfg) {
            $start = $now->copy()->subDays($cfg['days'])->startOfDay();
            $rows = SensorReading::where('reading_time', '>=', $start)
                ->get(['reading_time', 'water_temperature', 'ph', 'dissolved_oxygen', 'risk_level']);

            $count = $rows->count();
            $alerts = $rows->filter(fn ($r) => ($r->risk_level ?? 0) >= 0.35)->count();
            $normal = max(0, $count - $alerts);

            $avgTemp = $rows->whereNotNull('water_temperature')->avg('water_temperature');
            $avgPh = $rows->whereNotNull('ph')->avg('ph');
            $avgDo = $rows->whereNotNull('dissolved_oxygen')->avg('dissolved_oxygen');
            $avgRisk = $rows->whereNotNull('risk_level')->avg('risk_level');
            $avgWqi = $count > 0 ? max(0, min(100, round(100 - ((float) $avgRisk * 100)))) : 0;

            $axis = [];
            $seriesNormal = [];
            $seriesAlerts = [];
            $bucketSpan = max(1, (int) ceil($cfg['days'] / $cfg['buckets']));

            for ($i = $cfg['buckets'] - 1; $i >= 0; $i--) {
                $bEnd = $now->copy()->subDays($i * $bucketSpan)->endOfDay();
                $bStart = $bEnd->copy()->subDays($bucketSpan - 1)->startOfDay();

                $bucketRows = $rows->filter(function ($r) use ($bStart, $bEnd) {
                    return $r->reading_time && $r->reading_time->between($bStart, $bEnd);
                });

                $bAlerts = $bucketRows->filter(fn ($r) => ($r->risk_level ?? 0) >= 0.35)->count();
                $bNormal = max(0, $bucketRows->count() - $bAlerts);

                $axis[] = $bEnd->translatedFormat($cfg['format']);
                $seriesNormal[] = $bNormal;
                $seriesAlerts[] = $bAlerts;
            }

            $periodAnalytics[$key] = [
                'readings' => $count,
                'normal' => $normal,
                'alerts' => $alerts,
                'avg_wqi' => $avgWqi,
                'avg_temp' => $avgTemp !== null ? round((float) $avgTemp, 1) : 0,
                'avg_ph' => $avgPh !== null ? round((float) $avgPh, 2) : 0,
                'avg_do' => $avgDo !== null ? round((float) $avgDo, 2) : 0,
                'axis' => $axis,
                'normal_series' => $seriesNormal,
                'alert_series' => $seriesAlerts,
            ];
        }

        // Device health percentages for Donut Chart
        $denom = max(1, $totalDevices);
        $healthDistribution = [
            ['label' => 'Optimal', 'count' => $healthCounts['optimal'], 'pct' => (int) round($healthCounts['optimal'] / $denom * 100), 'tone' => 'teal'],
            ['label' => 'Perhatian', 'count' => $healthCounts['attention'], 'pct' => (int) round($healthCounts['attention'] / $denom * 100), 'tone' => 'ochre'],
            ['label' => 'Kritis', 'count' => $healthCounts['critical'], 'pct' => (int) round($healthCounts['critical'] / $denom * 100), 'tone' => 'coral'],
            ['label' => 'Siaga', 'count' => $healthCounts['empty'], 'pct' => (int) round($healthCounts['empty'] / $denom * 100), 'tone' => 'ink'],
        ];

        $usersPayload = $users->map(fn ($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'phone' => $u->phone ?: '-',
            'devices_count' => (int) $u->devices_count,
            'joined' => $u->created_at ? $u->created_at->translatedFormat('d M Y') : '-',
            'initials' => collect(explode(' ', trim($u->name ?? 'U')))
                ->filter()->take(2)
                ->map(fn ($p) => strtoupper(mb_substr($p, 0, 1)))
                ->implode(''),
            'edit_url' => route('users.edit', $u->id),
            'delete_url' => route('users.destroy', $u->id),
        ])->values();

        return [
            'users' => $users,
            'usersPayload' => $usersPayload,
            'totalUsers' => $totalUsers,
            'totalAdmins' => $totalAdmins,
            'usersWithDevices' => $usersWithDevices,
            'totalDevices' => $totalDevices,
            'activeDevicesCount' => $activeDevicesCount,
            'totalReadings' => $totalReadings,
            'healthCounts' => $healthCounts,
            'healthDistribution' => $healthDistribution,
            'recentReadings' => $recentReadings,
            'operationItems' => $operationItems,
            'periodAnalytics' => $periodAnalytics,
        ];
    }
}
