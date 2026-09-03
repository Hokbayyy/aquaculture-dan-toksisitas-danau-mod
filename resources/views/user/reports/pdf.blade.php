<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kualitas Air & Toksisitas Danau - AquaSmart Monitor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            font-size: 11px;
            color: #1E293B;
            background: #F8FAFC;
            line-height: 1.45;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .no-print {
            display: block;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #FFFFFF !important;
            }
            .page-container {
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
            @page {
                size: A4 portrait;
                margin: 12mm 10mm 15mm 10mm;
            }
        }

        .print-toolbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #0F172A;
            color: #FFFFFF;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .btn-print {
            background: #2563EB;
            color: #FFFFFF;
            font-weight: 700;
            padding: 8px 18px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }

        .btn-print:hover {
            background: #1D4ED8;
        }

        .btn-close {
            background: rgba(255,255,255,0.15);
            color: #FFFFFF;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 12px;
        }

        .page-container {
            max-width: 210mm;
            margin: 24px auto;
            background: #FFFFFF;
            padding: 20mm 15mm;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }

        /* ── Formal Letterhead / KOP Laporan ── */
        .kop-header {
            border-bottom: 2.5px solid #0F172A;
            padding-bottom: 14px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .kop-title {
            text-align: center;
            flex: 1;
        }

        .kop-title h1 {
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0F172A;
        }

        .kop-title h2 {
            font-size: 13px;
            font-weight: 700;
            color: #2563EB;
            margin-top: 2px;
        }

        .kop-title p {
            font-size: 9.5px;
            color: #64748B;
            margin-top: 3px;
        }

        /* ── Metadata Box ── */
        .meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            background: #F1F5F9;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 16px;
            font-size: 10.5px;
        }

        .meta-item {
            display: flex;
            gap: 6px;
        }

        .meta-label {
            font-weight: 700;
            color: #475569;
            min-width: 110px;
        }

        .meta-val {
            font-weight: 600;
            color: #0F172A;
        }

        /* ── Summary Stats Cards ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 16px;
        }

        .stat-card {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 8px 10px;
            text-align: center;
        }

        .stat-title {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748B;
        }

        .stat-value {
            font-size: 15px;
            font-weight: 800;
            color: #0F172A;
            margin-top: 2px;
        }

        .stat-sub {
            font-size: 8.5px;
            color: #64748B;
            margin-top: 1px;
        }

        /* ── Insight / Recommendation Box ── */
        .insight-box {
            background: #EFF6FF;
            border-left: 4px solid #2563EB;
            border-radius: 6px;
            padding: 8px 12px;
            margin-bottom: 16px;
        }

        .insight-title {
            font-size: 10.5px;
            font-weight: 700;
            color: #1E3A8A;
            margin-bottom: 2px;
        }

        .insight-text {
            font-size: 9.5px;
            color: #334155;
            line-height: 1.4;
        }

        /* ── Telemetry Table ── */
        .report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
            margin-bottom: 20px;
        }

        .report-table th {
            background: #0F172A;
            color: #FFFFFF;
            padding: 6px 8px;
            text-align: center;
            font-weight: 700;
            border: 1px solid #0F172A;
        }

        .report-table td {
            padding: 5px 8px;
            border: 1px solid #E2E8F0;
            text-align: center;
        }

        .report-table tr:nth-child(even) {
            background: #F8FAFC;
        }

        .report-table td.text-left {
            text-align: left;
        }

        .badge-status {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 999px;
            font-size: 8.5px;
            font-weight: 700;
        }

        .badge-good { background: #DCFCE7; color: #15803D; }
        .badge-watch { background: #FEF3C7; color: #B45309; }
        .badge-risk { background: #FEE2E2; color: #B91C1C; }

        /* ── Signature Section ── */
        .signature-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 24px;
            page-break-inside: avoid;
        }

        .sig-box {
            text-align: center;
            font-size: 10px;
        }

        .sig-line {
            width: 180px;
            margin: 55px auto 4px auto;
            border-bottom: 1px solid #0F172A;
        }

        .sig-name {
            font-weight: 700;
            color: #0F172A;
        }

        .sig-title {
            color: #64748B;
            font-size: 9px;
        }
    </style>
</head>
<body>

    <!-- Print Control Toolbar -->
    <div class="print-toolbar no-print">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-file-pdf text-blue-400"></i>
            <span style="font-weight: 700; font-size: 13px;">Pratinjau Cetak Laporan Kualitas Air</span>
        </div>
        <div style="display: flex; gap: 10px;">
            <button class="btn-print" onclick="window.print()">
                <i class="fa-solid fa-print"></i>
                <span>Cetak / Simpan PDF</span>
            </button>
            <button class="btn-close" onclick="window.close()">Tutup</button>
        </div>
    </div>

    <div class="page-container">
        <!-- 1. KOP SURAT RESMI -->
        <div class="kop-header">
            <div style="width: 55px; height: 55px; background: #0F172A; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #10B981; font-size: 24px;">
                <i class="fa-solid fa-water"></i>
            </div>
            <div class="kop-title">
                <h1>SISTEM MONITORING KUALITAS AIR & TOKSISITAS PERAIRAN</h1>
                <h2>AQUASMART MONITOR — TELEMETRI IOT TERINTEGRASI</h2>
                <p>Laporan Resmi Pemantauan Mutu Perairan, Ekosistem Ikan, dan Indeks Toksisitas Danau</p>
            </div>
            <div style="width: 55px; text-align: right; font-size: 20px; color: #2563EB;">
                <i class="fa-solid fa-certificate"></i>
            </div>
        </div>

        <!-- 2. METADATA FILTER & DOKUMEN -->
        <div class="meta-grid">
            <div class="meta-item">
                <span class="meta-label">Stasiun Pemantau:</span>
                <span class="meta-val">{{ $selectedDevice ? $selectedDevice->name . ' (' . $selectedDevice->device_code . ')' : 'Semua Stasiun (' . $devices->count() . ' Titik Pantau)' }}</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Tanggal Cetak:</span>
                <span class="meta-val">{{ now()->translatedFormat('d F Y, H:i') }} WIB</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Periode Data:</span>
                <span class="meta-val">{{ $dates['label'] ?? 'Semua Waktu' }}</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Operator / Peneliti:</span>
                <span class="meta-val">{{ $user->name }} ({{ $user->email }})</span>
            </div>
        </div>

        <!-- 3. STATISTIK AGREGAT EKSEKUTIF -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-title">Total Observasi</div>
                <div class="stat-value">{{ number_format($summary['total']) }}</div>
                <div class="stat-sub">Log Pembacaan Sensor</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Rata-rata WQI</div>
                <div class="stat-value" style="color: #059669;">
                    {{ $summary['wqi']['has_data'] ? $summary['wqi']['wqi'] : '-' }}
                </div>
                <div class="stat-sub">{{ $summary['wqi']['has_data'] ? $summary['wqi']['category_label'] : '-' }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Skor Toksisitas</div>
                <div class="stat-value" style="color: {{ $summary['wqi']['toxicity_score'] > 50 ? '#DC2626' : '#2563EB' }};">
                    {{ $summary['wqi']['has_data'] ? $summary['wqi']['toxicity_score'] : '-' }}
                </div>
                <div class="stat-sub">Skala 0 - 100 (Batas: >50)</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Rata-rata DO</div>
                <div class="stat-value" style="color: #2563EB;">
                    {{ $summary['avg_do'] !== null ? number_format($summary['avg_do'], 2) : '-' }}
                </div>
                <div class="stat-sub">mg/L (Min: {{ $summary['min_do'] !== null ? number_format($summary['min_do'], 1) : '-' }})</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Rata-rata pH</div>
                <div class="stat-value">{{ $summary['avg_ph'] !== null ? number_format($summary['avg_ph'], 2) : '-' }}</div>
                <div class="stat-sub">Rentang: {{ $summary['min_ph'] !== null ? number_format($summary['min_ph'], 1) : '-' }} - {{ $summary['max_ph'] !== null ? number_format($summary['max_ph'], 1) : '-' }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Rata-rata Suhu</div>
                <div class="stat-value">{{ $summary['avg_temp'] !== null ? number_format($summary['avg_temp'], 1) : '-' }} °C</div>
                <div class="stat-sub">Maks: {{ $summary['max_temp'] !== null ? number_format($summary['max_temp'], 1) : '-' }} °C</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Turbidity (Kekeruhan)</div>
                <div class="stat-value">{{ $summary['avg_turbidity'] !== null ? number_format($summary['avg_turbidity'], 1) : '-' }}</div>
                <div class="stat-sub">NTU (Standar < 25)</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">ORP (Redoks)</div>
                <div class="stat-value">{{ $summary['avg_orp'] !== null ? number_format($summary['avg_orp'], 0) : '-' }}</div>
                <div class="stat-sub">mV (Standar > 200)</div>
            </div>
        </div>

        <!-- 4. REKOMENDASI & INSIGHTS LAPANGAN -->
        @if (!empty($summary['insights']))
            @php $topInsight = $summary['insights'][0]; @endphp
            <div class="insight-box">
                <div class="insight-title">
                    <i class="fa-solid fa-lightbulb" style="margin-right: 4px;"></i>
                    Rekomendasi Tindakan Lapangan (Actionable Insights): {{ $topInsight['title'] }}
                </div>
                <div class="insight-text">{{ $topInsight['action'] }}</div>
            </div>
        @endif

        <!-- 5. TABEL DETAIL TELEMETRI SENSOR -->
        <table class="report-table">
            <thead>
                <tr>
                    <th style="width: 30px;">No</th>
                    <th style="width: 105px;">Waktu</th>
                    <th>Stasiun</th>
                    <th>Suhu (°C)</th>
                    <th>pH</th>
                    <th>DO (mg/L)</th>
                    <th>Turb (NTU)</th>
                    <th>ORP (mV)</th>
                    <th>TDS (ppm)</th>
                    <th>WQI</th>
                    <th>Status Mutu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($readings as $idx => $r)
                    @php
                        $w = \App\Services\WaterQualityCalculator::evaluate($r);
                    @endphp
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td class="text-left">{{ \Carbon\Carbon::parse($r->reading_time ?? $r->created_at)->format('d/m/Y H:i') }}</td>
                        <td class="text-left">{{ $r->device?->name ?? 'Stasiun' }}</td>
                        <td>{{ $r->water_temperature !== null ? number_format($r->water_temperature, 1) : '-' }}</td>
                        <td>{{ $r->ph !== null ? number_format($r->ph, 2) : '-' }}</td>
                        <td style="font-weight: 700; color: {{ $r->dissolved_oxygen < 3.0 ? '#DC2626' : '#1D4ED8' }};">
                            {{ $r->dissolved_oxygen !== null ? number_format($r->dissolved_oxygen, 2) : '-' }}
                        </td>
                        <td>{{ $r->turbidity_ntu !== null ? number_format($r->turbidity_ntu, 1) : '-' }}</td>
                        <td>{{ $r->orp_mv !== null ? number_format($r->orp_mv, 0) : '-' }}</td>
                        <td>{{ $r->tds_ppm !== null ? number_format($r->tds_ppm, 0) : '-' }}</td>
                        <td style="font-weight: 800; color: #059669;">{{ $w['has_data'] ? $w['wqi'] : '-' }}</td>
                        <td>
                            @if ($w['tone'] === 'good')
                                <span class="badge-status badge-good">Sangat Sehat</span>
                            @elseif ($w['tone'] === 'watch')
                                <span class="badge-status badge-watch">Tercemar Ringan</span>
                            @else
                                <span class="badge-status badge-risk">Tercemar Berat</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" style="padding: 18px; color: #64748B;">Tidak ada catatan data sensor untuk periode yang dipilih.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- 6. LEMBAR PENGESAHAN / TANDA TANGAN -->
        <div class="signature-grid">
            <div class="sig-box">
                <p>Mengetahui,</p>
                <p style="font-weight: 700;">Petugas Pengawas Lapangan</p>
                <div class="sig-line"></div>
                <p class="sig-name">( .................................................... )</p>
                <p class="sig-title">NIP / ID Petugas</p>
            </div>

            <div class="sig-box">
                <p>{{ now()->translatedFormat('d F Y') }}</p>
                <p style="font-weight: 700;">Penanggung Jawab Teknis / Peneliti</p>
                <div class="sig-line"></div>
                <p class="sig-name">{{ $user->name }}</p>
                <p class="sig-title">Pengelola Stasiun Telemetri Danau</p>
            </div>
        </div>
    </div>

</body>
</html>
