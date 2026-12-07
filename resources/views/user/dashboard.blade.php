<x-app-layout>
    <x-slot name="title">Dasbor — AquaSmart Monitor</x-slot>

    @php
        $timestampOf = fn ($reading) => $reading?->reading_time ?? $reading?->created_at;

        $thresholds = [
            'water_temperature' => ['min' => 20, 'max' => 30],
            'ph'                => ['min' => 6.5, 'max' => 8.5],
            'dissolved_oxygen'  => ['min' => 5],
            'turbidity_ntu'     => ['max' => 5],
            'ec_s_m'            => ['max' => 0.005],
            'tds_ppm'           => ['max' => 500],
            'orp_mv'            => ['min' => 100, 'max' => 500],
        ];

        $formatMetric = function ($value, $decimals = 1, $suffix = '') {
            if ($value === null) {
                return '--';
            }
            $formatted = number_format((float) $value, $decimals);
            $formatted = rtrim(rtrim($formatted, '0'), '.');
            return $formatted . $suffix;
        };

        $evaluateReading = function ($reading) use ($thresholds) {
            if (! $reading) {
                return ['label' => 'Siaga', 'tone' => 'muted', 'score' => 0, 'issues' => []];
            }

            $issues = [];
            if ($reading->water_temperature !== null && ($reading->water_temperature < $thresholds['water_temperature']['min'] || $reading->water_temperature > $thresholds['water_temperature']['max'])) {
                $issues[] = 'Suhu Air';
            }
            if ($reading->ph !== null && ($reading->ph < $thresholds['ph']['min'] || $reading->ph > $thresholds['ph']['max'])) {
                $issues[] = 'pH';
            }
            if ($reading->dissolved_oxygen !== null && $reading->dissolved_oxygen < $thresholds['dissolved_oxygen']['min']) {
                $issues[] = 'Oksigen (DO)';
            }
            if ($reading->turbidity_ntu !== null && $reading->turbidity_ntu > $thresholds['turbidity_ntu']['max']) {
                $issues[] = 'Kekeruhan';
            }
            if ($reading->ec_s_m !== null && $reading->ec_s_m > $thresholds['ec_s_m']['max']) {
                $issues[] = 'Konduktivitas (EC)';
            }
            if ($reading->tds_ppm !== null && $reading->tds_ppm > $thresholds['tds_ppm']['max']) {
                $issues[] = 'TDS';
            }
            if ($reading->orp_mv !== null && ($reading->orp_mv < $thresholds['orp_mv']['min'] || $reading->orp_mv > $thresholds['orp_mv']['max'])) {
                $issues[] = 'ORP';
            }

            $riskScore = (int) round((float) ($reading->risk_level ?? 0) * 100);
            $healthScore = max(12, 100 - (count($issues) * 18) - (int) round($riskScore * 0.35));

            if (count($issues) === 0 && $riskScore < 35) {
                $label = 'Optimal';
                $tone = 'good';
            } elseif (count($issues) <= 2 && $riskScore < 70) {
                $label = 'Perhatian';
                $tone = 'watch';
            } else {
                $label = 'Kritis';
                $tone = 'risk';
            }

            return ['label' => $label, 'tone' => $tone, 'score' => $healthScore, 'issues' => $issues];
        };

        $deviceCards = $devices->map(function ($device) use ($timestampOf, $evaluateReading) {
            $reading = $device->readings->sortByDesc(fn ($item) => optional($timestampOf($item))->timestamp ?? 0)->first();

            return [
                'device'    => $device,
                'reading'   => $reading,
                'status'    => $evaluateReading($reading),
                'wqi'       => \App\Services\WaterQualityCalculator::evaluate($reading),
                'timestamp' => $timestampOf($reading),
            ];
        })->values();

        $liveDeviceCards = $deviceCards->filter(fn ($card) => $card['reading'] !== null)->values();
        $primaryCard = $liveDeviceCards->sortByDesc(fn ($card) => optional($card['timestamp'])->timestamp ?? 0)->first();
        $primaryWqi = $primaryCard
            ? ($primaryCard['wqi'] ?? \App\Services\WaterQualityCalculator::evaluate($primaryCard['reading']))
            : \App\Services\WaterQualityCalculator::evaluate(null);

        $deviceCount = $deviceCards->count();
        $liveDevicesCount = $liveDeviceCards->count();
        $stableDevicesCount = $liveDeviceCards->filter(fn ($card) => $card['status']['tone'] === 'good')->count();
        $attentionDevicesCount = $liveDeviceCards->filter(fn ($card) => in_array($card['status']['tone'], ['watch', 'risk']))->count();

        $avgPhRaw = $liveDeviceCards->filter(fn ($c) => $c['reading']->ph !== null)->avg(fn ($c) => $c['reading']->ph);
        $avgDoRaw = $liveDeviceCards->filter(fn ($c) => $c['reading']->dissolved_oxygen !== null)->avg(fn ($c) => $c['reading']->dissolved_oxygen);
        $avgTempRaw = $liveDeviceCards->filter(fn ($c) => $c['reading']->water_temperature !== null)->avg(fn ($c) => $c['reading']->water_temperature);

        $latestOverall = $latestReadings->getCollection()->first();
        $latestOverallTime = $latestOverall ? $timestampOf($latestOverall) : null;
        $lastSync = $latestOverallTime ? $latestOverallTime->diffForHumans() : 'Belum ada data';

        if ($liveDevicesCount === 0) {
            $farmStatus = 'Menunggu Data Sensor';
        } elseif ($stableDevicesCount === $liveDevicesCount) {
            $farmStatus = 'Semua Perairan Aman';
        } elseif ($stableDevicesCount >= max(1, (int) ceil($liveDevicesCount / 2))) {
            $farmStatus = 'Sebagian Perlu Dicek';
        } else {
            $farmStatus = 'Perlu Tindakan Segera';
        }

        $trendLabels = $trendReadings->map(fn ($r) => optional($r->reading_time)->format('H:i'))->values();
        $trendTemperature = $trendReadings->map(fn ($r) => $r->water_temperature !== null ? round($r->water_temperature, 2) : null)->values();
        $trendPh = $trendReadings->map(fn ($r) => $r->ph !== null ? round($r->ph, 2) : null)->values();
        $trendOxygen = $trendReadings->map(fn ($r) => $r->dissolved_oxygen !== null ? round($r->dissolved_oxygen, 2) : null)->values();

        $topInsight = !empty($primaryWqi['insights']) ? $primaryWqi['insights'][0] : null;
    @endphp

    <div x-data="{ activityQuery: '', activityFilter: 'Semua' }" style="display:grid; gap:14px;">
        {{-- Flash Message --}}
        @if (session('status') || session('success'))
            <div style="padding:11px 14px; border-radius:14px; border:1px solid color-mix(in srgb, var(--gd-teal) 35%, transparent); background:color-mix(in srgb, var(--gd-teal) 14%, var(--gd-inner)); color:var(--gd-teal); font-size:12px; font-weight:700; display:flex; align-items:center; gap:9px;">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('status') ?? session('success') }}</span>
            </div>
        @endif

        {{-- Emergency Alert Banner --}}
        <div id="aquaEmergencyBanner"
             class="hidden"
             style="padding:13px 16px; border-radius:18px; border:1px solid color-mix(in srgb, var(--gd-coral) 45%, transparent); background:color-mix(in srgb, var(--gd-coral) 20%, var(--gd-surface)); color:var(--gd-ink);"
             role="alert">
            <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px;">
                <div style="display:flex; align-items:center; gap:12px;">
                    <span class="gd-list-icon" style="inline-size:36px; block-size:36px; background:color-mix(in srgb, var(--gd-coral) 25%, transparent); color:var(--gd-coral);">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </span>
                    <div>
                        <strong id="emergencyTitle" style="display:block; font-size:13px; font-weight:800;">Peringatan Kritis Terdeteksi</strong>
                        <p id="emergencyDesc" style="margin:2px 0 0; font-size:11.5px; color:var(--gd-muted);">Salah satu parameter kualitas air melewati batas aman.</p>
                    </div>
                </div>
                <div style="display:flex; align-items:center; gap:8px;">
                    <button type="button" onclick="window.AquaAlert?.stopAlarm()" class="gd-primary">
                        <i class="fa-solid fa-volume-xmark"></i>
                        <span>Matikan Alarm</span>
                    </button>
                    <a id="emergencyDeviceLink" href="{{ route('devices.index') }}" class="gd-secondary">
                        <span>Periksa</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Header Ringkas --}}
        <header class="gd-view-head" style="margin-block-end:4px;">
            <div>
                <h1>Ringkasan Kualitas Air</h1>
                <p>{{ $farmStatus }} · Pembaruan terakhir <strong style="color:var(--gd-ink);">{{ $lastSync }}</strong></p>
            </div>

            <div class="gd-view-actions">
                <div class="gd-period" role="group" aria-label="Kontrol peringatan">
                    <button type="button" id="btnPushPermission" onclick="window.AquaAlert?.requestNotificationPermission()">
                        <i class="fa-regular fa-bell"></i>
                        <span id="txtPushPermission">Notifikasi</span>
                    </button>
                    <button type="button" id="btnSoundToggle" onclick="toggleAquaSound()" aria-pressed="true">
                        <i id="iconSoundToggle" class="fa-solid fa-volume-high"></i>
                        <span id="txtSoundToggle">Alarm Aktif</span>
                    </button>
                </div>
            </div>
        </header>

        {{-- Baris Utama: Kondisi Air + 4 Metrik Penting + Grafik Tren --}}
        <div class="gd-command-grid">
            {{-- 1. Skor Kualitas Air & Rekomendasi --}}
            <section class="gd-panel gd-balance" style="display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <header class="gd-panel-head">
                        <div>
                            <h2>Kualitas Air Utama</h2>
                            <p>{{ $primaryCard ? $primaryCard['device']->name : 'Belum ada stasiun aktif' }}</p>
                        </div>
                        <span class="gd-unit">WQI</span>
                    </header>

                    <div class="gd-balance-number">
                        {{ $primaryWqi['has_data'] ? $primaryWqi['wqi'] : '--' }}<span style="font-size:0.42em; font-weight:700; color:var(--gd-muted); letter-spacing:0;">/100</span>
                    </div>

                    <div class="gd-balance-change">
                        <span class="gd-delta" data-attention="{{ ($primaryWqi['tone'] ?? 'muted') === 'risk' || ($primaryWqi['tone'] ?? 'muted') === 'watch' ? 'true' : 'false' }}">
                            <i class="fa-solid {{ ($primaryWqi['tone'] ?? '') === 'good' ? 'fa-circle-check' : 'fa-triangle-exclamation' }}" style="font-size:10px;"></i>
                            <span>{{ $primaryWqi['has_data'] ? $primaryWqi['category_label'] : 'Menunggu Data' }}</span>
                        </span>
                    </div>

                    <p style="margin:12px 0 0; padding:10px 12px; border-radius:12px; background:var(--gd-inner); border:1px solid var(--gd-line); font-size:11.5px; line-height:1.45; color:var(--gd-muted);">
                        {{ $topInsight ? $topInsight['title'] : $primaryWqi['action_hint'] }}
                    </p>
                </div>

                <div class="gd-balance-actions" style="margin-block:14px 0;">
                    <button type="button" class="gd-primary" onclick="openCreateDeviceModal()">
                        <i class="fa-solid fa-plus" style="font-size:10px;"></i>
                        <span>Tambah Unit</span>
                    </button>
                    <a href="{{ route('user.reports') }}" class="gd-secondary">
                        <span>Laporan</span>
                        <i class="fa-solid fa-arrow-right" style="font-size:10px;"></i>
                    </a>
                </div>
            </section>

            {{-- 2. 4 Kartu Angka Penting --}}
            <div class="gd-summary">
                <article class="gd-metric" data-tone="teal">
                    <div class="gd-metric-head">
                        <span>Perangkat Aktif</span>
                        <span class="gd-metric-icon"><i class="fa-solid fa-bolt"></i></span>
                    </div>
                    <strong class="gd-metric-value">{{ $liveDevicesCount }}/{{ $deviceCount }}</strong>
                    <div class="gd-metric-caption">
                        <span>{{ $stableDevicesCount }} kondisi optimal</span>
                    </div>
                </article>

                <article class="gd-metric">
                    <div class="gd-metric-head">
                        <span>Suhu Air</span>
                        <span class="gd-metric-icon"><i class="fa-solid fa-temperature-half"></i></span>
                    </div>
                    <strong class="gd-metric-value">{{ $avgTempRaw !== null ? $formatMetric($avgTempRaw, 1, '°C') : '--' }}</strong>
                    <div class="gd-metric-caption">
                        <span>Normal 20 – 30°C</span>
                    </div>
                </article>

                <article class="gd-metric">
                    <div class="gd-metric-head">
                        <span>Kadar pH</span>
                        <span class="gd-metric-icon"><i class="fa-solid fa-droplet"></i></span>
                    </div>
                    <strong class="gd-metric-value">{{ $avgPhRaw !== null ? $formatMetric($avgPhRaw, 1) : '--' }}</strong>
                    <div class="gd-metric-caption">
                        <span>Normal 6,5 – 8,5</span>
                    </div>
                </article>

                <article class="gd-metric">
                    <div class="gd-metric-head">
                        <span>Oksigen (DO)</span>
                        <span class="gd-metric-icon"><i class="fa-solid fa-wind"></i></span>
                    </div>
                    <strong class="gd-metric-value">{{ $avgDoRaw !== null ? $formatMetric($avgDoRaw, 1) : '--' }}</strong>
                    <div class="gd-metric-caption">
                        <span>mg/L · aman ≥ 5</span>
                    </div>
                </article>
            </div>

            {{-- 3. Grafik Tren Terbaru --}}
            <section class="gd-panel gd-command-chart" style="display:flex; flex-direction:column; justify-content:space-between;">
                <header class="gd-panel-head" style="margin-block-end:8px;">
                    <div>
                        <h2>Grafik Tren Air</h2>
                        <p>Perubahan terbaru Suhu, DO &amp; pH</p>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px; font-size:10.5px; font-weight:700; color:var(--gd-muted);">
                        <span style="display:inline-flex; align-items:center; gap:4px;"><i style="width:7px; height:7px; border-radius:50%; background:var(--gd-graph-ink); display:inline-block;"></i>Suhu</span>
                        <span style="display:inline-flex; align-items:center; gap:4px;"><i style="width:7px; height:7px; border-radius:50%; background:var(--gd-teal); display:inline-block;"></i>DO</span>
                        <span style="display:inline-flex; align-items:center; gap:4px;"><i style="width:7px; height:7px; border-radius:50%; background:var(--gd-ochre); display:inline-block;"></i>pH</span>
                    </div>
                </header>

                @if ($trendLabels->isNotEmpty())
                    <div style="height: 196px; width: 100%;">
                        <canvas id="qualityTrendChart"></canvas>
                    </div>
                @else
                    <div style="height: 196px; border-radius: 14px; border: 1px dashed var(--gd-line); background: var(--gd-inner); display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 16px;">
                        <i class="fa-solid fa-chart-line" style="font-size: 20px; color: var(--gd-muted); margin-bottom: 6px;"></i>
                        <strong style="font-size: 12px;">Belum ada grafik tren</strong>
                        <small style="color: var(--gd-muted); font-size: 10.5px;">Grafik tampil otomatis saat data sensor masuk.</small>
                    </div>
                @endif
            </section>
        </div>

        {{-- Baris Bawah: Daftar Perangkat Sederhana & Jelas --}}
        <section class="gd-panel">
            <header class="gd-panel-head">
                <div>
                    <h2>Daftar Perangkat Saya</h2>
                    <p>Klik nama perangkat untuk melihat grafik lengkap dan kalibrasi sensor</p>
                </div>
                <div class="gd-table-tools">
                    <label class="gd-search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" placeholder="Cari perangkat..." x-model="activityQuery">
                    </label>
                    <label class="gd-filter">
                        <i class="fa-solid fa-filter"></i>
                        <select x-model="activityFilter">
                            <option value="Semua">Semua Status</option>
                            <option value="Optimal">Optimal</option>
                            <option value="Perhatian">Perhatian</option>
                            <option value="Kritis">Kritis</option>
                            <option value="Siaga">Siaga</option>
                        </select>
                    </label>
                </div>
            </header>

            <div class="gd-table-scroll">
                @if ($deviceCards->isEmpty())
                    <div style="text-align:center; padding:26px 12px;">
                        <p class="gd-empty" style="margin-bottom:12px;">Belum ada perangkat terdaftar. Tambahkan stasiun sensor pertama Anda.</p>
                        <button type="button" class="gd-primary" onclick="openCreateDeviceModal()">
                            <i class="fa-solid fa-plus"></i>
                            <span>Tambah Perangkat</span>
                        </button>
                    </div>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>Perangkat &amp; Lokasi</th>
                                <th>Data Terakhir (Suhu · pH · DO)</th>
                                <th>Kondisi</th>
                                <th>Pembaruan</th>
                                <th style="text-align:right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($deviceCards as $card)
                                @php
                                    $deviceEditPayload = [
                                        'id' => $card['device']->id,
                                        'name' => $card['device']->name,
                                        'device_code' => $card['device']->device_code,
                                        'location' => $card['device']->location,
                                        'description' => $card['device']->description,
                                    ];
                                    $searchIndex = strtolower($card['device']->name . ' ' . $card['device']->device_code . ' ' . ($card['device']->location ?? ''));
                                    $statusLabel = $card['status']['label'];
                                @endphp
                                <tr id="dashboard-device-card-{{ $card['device']->id }}"
                                    x-show="(activityFilter === 'Semua' || activityFilter === '{{ $statusLabel }}') && (activityQuery.trim() === '' || '{{ addslashes($searchIndex) }}'.includes(activityQuery.toLowerCase().trim()))">
                                    <td>
                                        <a href="{{ route('devices.show', $card['device']->id) }}" style="font-weight:800; display:block;">{{ $card['device']->name }}</a>
                                        <span style="font-size:10.5px; color:var(--gd-muted);">{{ $card['device']->location ?: 'Lokasi belum diisi' }} · <span style="font-family:monospace;">{{ $card['device']->device_code }}</span></span>
                                    </td>
                                    <td id="dashboard-device-metrics-{{ $card['device']->id }}">
                                        @if ($card['reading'])
                                            Suhu <strong>{{ $formatMetric($card['reading']->water_temperature, 1, '°C') }}</strong> · pH <strong>{{ $formatMetric($card['reading']->ph, 1) }}</strong> · DO <strong>{{ $formatMetric($card['reading']->dissolved_oxygen, 1) }}</strong>
                                        @else
                                            <span style="color:var(--gd-muted);">Menunggu data sensor</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span id="dashboard-device-pill-{{ $card['device']->id }}"
                                              class="gd-status"
                                              data-state="{{ $card['status']['tone'] }}">
                                            <i class="gd-sdot"></i>
                                            <span>{{ $statusLabel }}</span>
                                        </span>
                                    </td>
                                    <td id="dashboard-device-time-{{ $card['device']->id }}" style="color:var(--gd-muted);">
                                        {{ $card['timestamp'] ? $card['timestamp']->diffForHumans() : '-' }}
                                    </td>
                                    <td style="text-align:right;">
                                        <div style="display:inline-flex; align-items:center; gap:5px;">
                                            <a href="{{ route('devices.show', $card['device']->id) }}" class="gd-secondary" style="min-block-size:30px; padding:3px 11px; font-size:11px;">Lihat Detail</a>
                                            <button type="button" onclick='openEditModal(@json($deviceEditPayload))' class="gd-secondary" style="min-block-size:30px; padding:3px 9px; font-size:11px;" title="Edit Perangkat">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </button>
                                            <form action="{{ route('devices.destroy', $card['device']->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus perangkat ini?')" style="margin:0;">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="redirect_to" value="dashboard">
                                                <button type="submit" class="gd-danger-btn" style="min-block-size:30px; padding:3px 9px; font-size:11px;" title="Hapus Perangkat">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </section>
    </div>

    @push('modals')
        {{-- Modal Tambah Perangkat --}}
        <div id="createDeviceModal" class="gd-modal-overlay hidden" style="display:none;">
            <div class="gd-dialog-card">
                <header>
                    <h2>Tambah Perangkat Baru</h2>
                    <button type="button" onclick="closeCreateDeviceModal()" class="gd-icon-button" aria-label="Tutup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </header>

                <form action="{{ route('devices.store') }}" method="POST" style="display:grid; gap:12px;">
                    @csrf
                    <div>
                        <label for="createName" style="display:block; font-size:11px; font-weight:800; color:var(--gd-muted); margin-bottom:5px;">Nama Perangkat *</label>
                        <input type="text" id="createName" name="name" placeholder="Contoh: Buoy Kolam A1" required
                               style="width:100%; padding:10px 12px; border-radius:12px; border:1px solid var(--gd-input-border); background:var(--gd-input-bg); color:var(--gd-ink); font-size:13px; outline:none;">
                    </div>
                    <div>
                        <label for="createLocation" style="display:block; font-size:11px; font-weight:800; color:var(--gd-muted); margin-bottom:5px;">Lokasi</label>
                        <input type="text" id="createLocation" name="location" placeholder="Contoh: Waduk Cirata Zona 1"
                               style="width:100%; padding:10px 12px; border-radius:12px; border:1px solid var(--gd-input-border); background:var(--gd-input-bg); color:var(--gd-ink); font-size:13px; outline:none;">
                    </div>
                    <div>
                        <label for="createDescription" style="display:block; font-size:11px; font-weight:800; color:var(--gd-muted); margin-bottom:5px;">Deskripsi</label>
                        <textarea id="createDescription" name="description" rows="3" placeholder="Catatan singkat mengenai perangkat..."
                                  style="width:100%; padding:10px 12px; border-radius:12px; border:1px solid var(--gd-input-border); background:var(--gd-input-bg); color:var(--gd-ink); font-size:13px; outline:none;"></textarea>
                    </div>

                    <div style="display:flex; justify-content:flex-end; gap:8px; padding-top:8px; border-top:1px solid var(--gd-line);">
                        <button type="button" onclick="closeCreateDeviceModal()" class="gd-secondary">Batal</button>
                        <button type="submit" class="gd-primary">
                            <i class="fa-solid fa-check"></i>
                            <span>Simpan Perangkat</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Perangkat --}}
        <div id="editModal" class="gd-modal-overlay hidden" style="display:none;">
            <div class="gd-dialog-card">
                <header>
                    <h2>Edit Perangkat</h2>
                    <button type="button" onclick="closeEditModal()" class="gd-icon-button" aria-label="Tutup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </header>

                <form id="editDeviceForm" method="POST" style="display:grid; gap:12px;">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="redirect_to" value="dashboard">

                    <div>
                        <label for="editName" style="display:block; font-size:11px; font-weight:800; color:var(--gd-muted); margin-bottom:5px;">Nama Perangkat *</label>
                        <input type="text" id="editName" name="name" required
                               style="width:100%; padding:10px 12px; border-radius:12px; border:1px solid var(--gd-input-border); background:var(--gd-input-bg); color:var(--gd-ink); font-size:13px; outline:none;">
                    </div>
                    <div>
                        <label for="editCode" style="display:block; font-size:11px; font-weight:800; color:var(--gd-muted); margin-bottom:5px;">Kode Perangkat (permanen)</label>
                        <input type="text" id="editCode" readonly
                               style="width:100%; padding:10px 12px; border-radius:12px; border:1px solid var(--gd-line); background:var(--gd-inner); color:var(--gd-muted); font-family:monospace; font-size:13px; outline:none; opacity:0.8;">
                    </div>
                    <div>
                        <label for="editLocation" style="display:block; font-size:11px; font-weight:800; color:var(--gd-muted); margin-bottom:5px;">Lokasi</label>
                        <input type="text" id="editLocation" name="location"
                               style="width:100%; padding:10px 12px; border-radius:12px; border:1px solid var(--gd-input-border); background:var(--gd-input-bg); color:var(--gd-ink); font-size:13px; outline:none;">
                    </div>
                    <div>
                        <label for="editDescription" style="display:block; font-size:11px; font-weight:800; color:var(--gd-muted); margin-bottom:5px;">Deskripsi</label>
                        <textarea id="editDescription" name="description" rows="3"
                                  style="width:100%; padding:10px 12px; border-radius:12px; border:1px solid var(--gd-input-border); background:var(--gd-input-bg); color:var(--gd-ink); font-size:13px; outline:none;"></textarea>
                    </div>

                    <div style="display:flex; justify-content:flex-end; gap:8px; padding-top:8px; border-top:1px solid var(--gd-line);">
                        <button type="button" onclick="closeEditModal()" class="gd-secondary">Batal</button>
                        <button type="submit" class="gd-primary">
                            <i class="fa-solid fa-check"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endpush

    <script>
        function openCreateDeviceModal() {
            const modal = document.getElementById('createDeviceModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.style.display = 'grid';
                setTimeout(() => document.getElementById('createName')?.focus(), 50);
            }
        }

        function closeCreateDeviceModal() {
            const modal = document.getElementById('createDeviceModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.style.display = 'none';
            }
        }

        function openEditModal(payload) {
            const modal = document.getElementById('editModal');
            const form = document.getElementById('editDeviceForm');
            if (!modal || !form) return;

            form.action = `/user/devices/${payload.id}`;
            document.getElementById('editName').value = payload.name ?? '';
            document.getElementById('editCode').value = payload.device_code ?? '';
            document.getElementById('editLocation').value = payload.location ?? '';
            document.getElementById('editDescription').value = payload.description ?? '';

            modal.classList.remove('hidden');
            modal.style.display = 'grid';
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.style.display = 'none';
            }
        }

        document.getElementById('createDeviceModal')?.addEventListener('click', (e) => {
            if (e.target.id === 'createDeviceModal') closeCreateDeviceModal();
        });
        document.getElementById('editModal')?.addEventListener('click', (e) => {
            if (e.target.id === 'editModal') closeEditModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeCreateDeviceModal();
                closeEditModal();
            }
        });

        @if(request()->has('open_create'))
            openCreateDeviceModal();
        @endif

        const trendCanvas = document.getElementById('qualityTrendChart');
        const trendLabels = @json($trendLabels);
        const trendTemperature = @json($trendTemperature);
        const trendPh = @json($trendPh);
        const trendOxygen = @json($trendOxygen);

        if (trendCanvas && trendLabels.length > 0 && typeof Chart !== 'undefined') {
            new Chart(trendCanvas, {
                type: 'line',
                data: {
                    labels: trendLabels,
                    datasets: [
                        {
                            label: 'Suhu Air (°C)',
                            data: trendTemperature,
                            borderColor: '#E2F2E8',
                            backgroundColor: 'rgba(226, 242, 232, 0.12)',
                            borderWidth: 2.2,
                            pointRadius: 2.5,
                            pointHoverRadius: 5,
                            tension: 0.35,
                            fill: false
                        },
                        {
                            label: 'Oksigen Terlarut (mg/L)',
                            data: trendOxygen,
                            borderColor: '#4ADE80',
                            backgroundColor: 'rgba(74, 222, 128, 0.12)',
                            borderWidth: 2.2,
                            pointRadius: 2.5,
                            pointHoverRadius: 5,
                            tension: 0.35,
                            fill: false
                        },
                        {
                            label: 'Kadar pH',
                            data: trendPh,
                            borderColor: '#FBBF24',
                            backgroundColor: 'rgba(251, 191, 36, 0.12)',
                            borderWidth: 2.2,
                            pointRadius: 2.5,
                            pointHoverRadius: 5,
                            tension: 0.35,
                            fill: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0F1D15',
                            borderColor: 'rgba(134, 239, 172, 0.24)',
                            borderWidth: 1,
                            padding: 10
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#A5BEB0', font: { size: 10 } }
                        },
                        y: {
                            grid: { color: 'rgba(134, 239, 172, 0.10)' },
                            ticks: { color: '#A5BEB0', font: { size: 10 } }
                        }
                    }
                }
            });
        }

        function toggleAquaSound() {
            if (!window.AquaAlert) return;
            window.AquaAlert.setSoundEnabled(!window.AquaAlert.soundEnabled);
        }

        function updateAlertUI(detail) {
            const btnSound = document.getElementById('btnSoundToggle');
            const txtSound = document.getElementById('txtSoundToggle');
            const iconSound = document.getElementById('iconSoundToggle');
            const btnPush = document.getElementById('btnPushPermission');
            const txtPush = document.getElementById('txtPushPermission');
            const emergencyBanner = document.getElementById('aquaEmergencyBanner');
            const emergencyTitle = document.getElementById('emergencyTitle');
            const emergencyDesc = document.getElementById('emergencyDesc');
            const emergencyLink = document.getElementById('emergencyDeviceLink');

            if (btnSound && txtSound && iconSound) {
                btnSound.setAttribute('aria-pressed', detail.soundEnabled ? 'true' : 'false');
                if (detail.soundEnabled) {
                    if (detail.isAlarmPlaying) {
                        txtSound.textContent = 'Hentikan Alarm';
                        iconSound.className = 'fa-solid fa-volume-high animate-pulse';
                    } else {
                        txtSound.textContent = 'Alarm Aktif';
                        iconSound.className = 'fa-solid fa-volume-high';
                    }
                } else {
                    txtSound.textContent = 'Alarm Senyap';
                    iconSound.className = 'fa-solid fa-volume-xmark';
                }
            }

            if (btnPush && txtPush) {
                const perm = detail.notificationPermission;
                if (perm === 'granted') {
                    txtPush.textContent = 'Notifikasi Aktif';
                    btnPush.onclick = null;
                } else if (perm === 'denied') {
                    txtPush.textContent = 'Diblokir';
                } else if (perm === 'unsupported') {
                    btnPush.style.display = 'none';
                } else {
                    txtPush.textContent = 'Notifikasi';
                }
            }

            if (emergencyBanner) {
                if (detail.criticalAlerts && detail.criticalAlerts.length > 0) {
                    const alert = detail.criticalAlerts[0];
                    emergencyBanner.classList.remove('hidden');
                    if (emergencyTitle) emergencyTitle.textContent = `Kondisi Kritis: ${alert.deviceName} (${alert.deviceCode})`;
                    if (emergencyDesc) emergencyDesc.textContent = `Lokasi: ${alert.location || '-'} — Parameter bermasalah: ${alert.issues.join(', ')}. Segera lakukan pengecekan.`;
                    if (emergencyLink && alert.deviceId) emergencyLink.href = `/user/devices/${alert.deviceId}`;
                } else {
                    emergencyBanner.classList.add('hidden');
                }
            }
        }

        window.addEventListener('aqua:state-changed', (e) => updateAlertUI(e.detail));

        document.addEventListener('DOMContentLoaded', () => {
            @php
                $initialServerDevices = $deviceCards->map(fn ($c) => [
                    'device' => [
                        'id' => $c['device']->id,
                        'name' => $c['device']->name,
                        'device_code' => $c['device']->device_code,
                        'location' => $c['device']->location,
                    ],
                    'reading' => $c['reading'] ? [
                        'id' => $c['reading']->id,
                        'reading_time' => optional($c['reading']->reading_time)->format('Y-m-d H:i:s'),
                        'water_temperature' => $c['reading']->water_temperature,
                        'ph' => $c['reading']->ph,
                        'dissolved_oxygen' => $c['reading']->dissolved_oxygen,
                        'turbidity_ntu' => $c['reading']->turbidity_ntu,
                        'risk_level' => $c['reading']->risk_level,
                        'tds_ppm' => $c['reading']->tds_ppm,
                        'ec_s_m' => $c['reading']->ec_s_m,
                        'orp_mv' => $c['reading']->orp_mv,
                    ] : null,
                ])->values();
            @endphp

            const initialData = @json($initialServerDevices);
            if (window.AquaAlert && initialData.length > 0) {
                const alerts = window.AquaAlert.evaluateTelemetry(initialData);
                if (alerts.length > 0) window.AquaAlert.processLiveAlerts(alerts);
            }

            if (window.AquaAlert) {
                updateAlertUI({
                    soundEnabled: window.AquaAlert.soundEnabled,
                    isAlarmPlaying: window.AquaAlert.isAlarmPlaying,
                    notificationPermission: window.AquaAlert.notificationPermission,
                    criticalAlerts: window.AquaAlert.criticalReadings
                });
            }

            const connectDashboardEcho = () => {
                if (window.Echo) {
                    window.Echo.channel('telemetry.user.{{ Auth::id() }}')
                        .listen('.TelemetryReceived', (data) => handleDashboardTelemetry(data));
                } else {
                    setTimeout(connectDashboardEcho, 1000);
                }
            };
            connectDashboardEcho();

            function handleDashboardTelemetry(data) {
                if (!data || !data.device) return;
                const deviceId = data.device.id;
                const reading = data.reading || {};

                if (window.AquaAlert) {
                    const alerts = window.AquaAlert.evaluateTelemetry([{
                        device: {
                            id: data.device.id,
                            name: data.device.name,
                            device_code: data.device.device_code,
                            location: data.device.location || '',
                        },
                        reading: {
                            id: reading.id,
                            reading_time: reading.reading_time,
                            water_temperature: reading.water_temperature,
                            ph: reading.ph,
                            dissolved_oxygen: reading.dissolved_oxygen,
                            turbidity_ntu: reading.turbidity_ntu,
                            risk_level: reading.risk_level,
                            tds_ppm: reading.tds_ppm,
                            ec_s_m: reading.ec_s_m,
                            orp_mv: reading.orp_mv,
                        }
                    }]);
                    if (alerts.length > 0) window.AquaAlert.processLiveAlerts(alerts);
                }

                const timeEl = document.getElementById('dashboard-device-time-' + deviceId);
                if (timeEl) timeEl.textContent = 'Baru saja';

                const pill = document.getElementById('dashboard-device-pill-' + deviceId);
                if (pill) {
                    pill.dataset.state = 'good';
                    pill.innerHTML = '<i class="gd-sdot"></i><span>Optimal</span>';
                }

                const metricsEl = document.getElementById('dashboard-device-metrics-' + deviceId);
                if (metricsEl) {
                    const temp = reading.water_temperature != null ? parseFloat(reading.water_temperature).toFixed(1) + '°C' : '--';
                    const ph = reading.ph != null ? parseFloat(reading.ph).toFixed(1) : '--';
                    const doVal = reading.dissolved_oxygen != null ? parseFloat(reading.dissolved_oxygen).toFixed(1) : '--';
                    metricsEl.innerHTML = `Suhu <strong>${temp}</strong> · pH <strong>${ph}</strong> · DO <strong>${doVal}</strong>`;
                }

                showDashboardToast(`Data baru diterima dari <strong>${data.device.name}</strong> (Suhu ${reading.water_temperature ?? '--'}°C, pH ${reading.ph ?? '--'})`);
            }

            function showDashboardToast(msg) {
                let container = document.getElementById('dashboard-toast-container');
                if (!container) {
                    container = document.createElement('div');
                    container.id = 'dashboard-toast-container';
                    container.className = 'fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none';
                    document.body.appendChild(container);
                }

                const toast = document.createElement('div');
                toast.style.cssText = 'pointer-events:auto; background:#0F1D15; color:#F1F8F4; border:1px solid rgba(134,239,172,0.28); font-size:12px; font-weight:600; padding:10px 14px; border-radius:12px; display:flex; align-items:center; gap:9px;';
                toast.innerHTML = `<span style="width:7px; height:7px; border-radius:50%; background:#4ADE80; display:inline-block;"></span><span>${msg}</span>`;
                container.appendChild(toast);

                setTimeout(() => {
                    toast.style.opacity = '0';
                    toast.style.transition = 'opacity 0.3s ease';
                    setTimeout(() => toast.remove(), 300);
                }, 4000);
            }
        });
    </script>
</x-app-layout>
