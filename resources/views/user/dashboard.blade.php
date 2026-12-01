<x-app-layout>
    <x-slot name="title">Dasbor Pemantauan Kualitas Air â€” AquaSmart Monitor</x-slot>

    @php
        $timestampOf = fn ($reading) => $reading?->reading_time ?? $reading?->created_at;

        $thresholds = [
            'water_temperature' => ['min' => 20, 'max' => 30],
            'ph' => ['min' => 6.5, 'max' => 8.5],
            'dissolved_oxygen' => ['min' => 5],
            'turbidity_ntu' => ['max' => 5],
            'ec_s_m' => ['max' => 0.005],
            'tds_ppm' => ['max' => 500],
            'orp_mv' => ['min' => 100, 'max' => 500],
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
                return [
                    'label' => 'Belum Ada Data',
                    'tone' => 'muted',
                    'score' => 0,
                    'issues' => [],
                ];
            }

            $issues = [];

            if ($reading->water_temperature !== null &&
                ($reading->water_temperature < $thresholds['water_temperature']['min'] ||
                    $reading->water_temperature > $thresholds['water_temperature']['max'])) {
                $issues[] = 'Suhu Air';
            }
            if ($reading->ph !== null &&
                ($reading->ph < $thresholds['ph']['min'] || $reading->ph > $thresholds['ph']['max'])) {
                $issues[] = 'pH';
            }
            if ($reading->dissolved_oxygen !== null &&
                $reading->dissolved_oxygen < $thresholds['dissolved_oxygen']['min']) {
                $issues[] = 'Oksigen (DO)';
            }
            if ($reading->turbidity_ntu !== null &&
                $reading->turbidity_ntu > $thresholds['turbidity_ntu']['max']) {
                $issues[] = 'Kekeruhan';
            }
            if ($reading->ec_s_m !== null && $reading->ec_s_m > $thresholds['ec_s_m']['max']) {
                $issues[] = 'Konduktivitas (EC)';
            }
            if ($reading->tds_ppm !== null && $reading->tds_ppm > $thresholds['tds_ppm']['max']) {
                $issues[] = 'TDS';
            }
            if ($reading->orp_mv !== null &&
                ($reading->orp_mv < $thresholds['orp_mv']['min'] ||
                    $reading->orp_mv > $thresholds['orp_mv']['max'])) {
                $issues[] = 'ORP';
            }

            $riskScore = (int) round((float) ($reading->risk_level ?? 0) * 100);
            $healthScore = max(12, 100 - (count($issues) * 18) - (int) round($riskScore * 0.35));

            if (count($issues) === 0 && $riskScore < 35) {
                $label = 'Optimal';
                $tone = 'good';
            } elseif (count($issues) <= 2 && $riskScore < 70) {
                $label = 'Perlu Perhatian';
                $tone = 'watch';
            } else {
                $label = 'Kritis';
                $tone = 'risk';
            }

            return [
                'label' => $label,
                'tone' => $tone,
                'score' => $healthScore,
                'issues' => $issues,
            ];
        };

        $deviceCards = $devices->map(function ($device) use ($timestampOf, $evaluateReading) {
            $reading = $device->readings->sortByDesc(function ($item) use ($timestampOf) {
                return optional($timestampOf($item))->timestamp ?? 0;
            })->first();

            return [
                'device' => $device,
                'reading' => $reading,
                'status' => $evaluateReading($reading),
                'wqi' => \App\Services\WaterQualityCalculator::evaluate($reading),
                'timestamp' => $timestampOf($reading),
            ];
        })->values();

        $liveDeviceCards = $deviceCards->filter(fn ($card) => $card['reading'] !== null)->values();

        $primaryCard = $liveDeviceCards->sortByDesc(function ($card) {
            return optional($card['timestamp'])->timestamp ?? 0;
        })->first();

        $primaryWqi = $primaryCard
            ? ($primaryCard['wqi'] ?? \App\Services\WaterQualityCalculator::evaluate($primaryCard['reading']))
            : \App\Services\WaterQualityCalculator::evaluate(null);

        $deviceCount = $deviceCards->count();
        $liveDevicesCount = $liveDeviceCards->count();
        $stableDevicesCount = $liveDeviceCards->filter(fn ($card) => $card['status']['tone'] === 'good')->count();

        $avgPhRaw = $liveDeviceCards->filter(fn ($c) => $c['reading']->ph !== null)->avg(fn ($c) => $c['reading']->ph);
        $avgDoRaw = $liveDeviceCards->filter(fn ($c) => $c['reading']->dissolved_oxygen !== null)->avg(fn ($c) => $c['reading']->dissolved_oxygen);
        $avgTempRaw = $liveDeviceCards->filter(fn ($c) => $c['reading']->water_temperature !== null)->avg(fn ($c) => $c['reading']->water_temperature);

        $latestOverall = $latestReadings->getCollection()->first();
        $latestOverallTime = $latestOverall ? $timestampOf($latestOverall) : null;
        $lastSync = $latestOverallTime ? $latestOverallTime->diffForHumans() : 'Belum ada data';

        if ($liveDevicesCount === 0) {
            $farmTone = 'muted';
            $farmStatus = 'Menunggu Data Sensor';
            $farmMessage = 'Hubungkan perangkat sensor untuk mulai memantau kualitas air secara langsung.';
        } elseif ($stableDevicesCount === $liveDevicesCount) {
            $farmTone = 'good';
            $farmStatus = 'Semua Perairan Stabil';
            $farmMessage = 'Seluruh perangkat aktif melaporkan kondisi air dalam rentang aman.';
        } elseif ($stableDevicesCount >= max(1, (int) ceil($liveDevicesCount / 2))) {
            $farmTone = 'watch';
            $farmStatus = 'Perlu Perhatian';
            $farmMessage = 'Sebagian parameter air perlu dicek agar kualitas tetap terjaga.';
        } else {
            $farmTone = 'risk';
            $farmStatus = 'Kondisi Kritis';
            $farmMessage = 'Terdeteksi anomali pada beberapa lokasi. Segera periksa detail perangkat.';
        }

        $trendLabels = $trendReadings->map(fn ($r) => optional($r->reading_time)->format('H:i'))->values();
        $trendTemperature = $trendReadings->map(fn ($r) => $r->water_temperature !== null ? round($r->water_temperature, 2) : null)->values();
        $trendPh = $trendReadings->map(fn ($r) => $r->ph !== null ? round($r->ph, 2) : null)->values();
        $trendOxygen = $trendReadings->map(fn ($r) => $r->dissolved_oxygen !== null ? round($r->dissolved_oxygen, 2) : null)->values();

        $pillBadgeClass = function ($tone) {
            return match ($tone) {
                'good' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'watch' => 'bg-amber-50 text-amber-700 border-amber-200',
                'risk' => 'bg-red-50 text-red-700 border-red-200',
                default => 'bg-slate-100 text-slate-600 border-slate-200',
            };
        };

        $dotClass = function ($tone) {
            return match ($tone) {
                'good' => 'bg-emerald-600',
                'watch' => 'bg-amber-500',
                'risk' => 'bg-red-500',
                default => 'bg-slate-400',
            };
        };
    @endphp

    <div class="py-7">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 space-y-6">

            {{-- Notifikasi Sukses --}}
            @if (session('status') || session('success'))
                <div class="p-4 rounded-xl bg-[#ECFDF5] border border-[#BBF7D0] text-[#15803D] flex items-center gap-3 text-sm font-semibold">
                    <i class="fa-solid fa-circle-check text-base"></i>
                    <span>{{ session('status') ?? session('success') }}</span>
                </div>
            @endif

            {{-- Banner Peringatan Darurat (Muncul otomatis jika ada kondisi kritis) --}}
            <div id="aquaEmergencyBanner"
                 class="hidden p-4 sm:p-5 rounded-2xl bg-red-600 text-white border border-red-700"
                 role="alert">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <span class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-triangle-exclamation text-lg"></i>
                        </span>
                        <div class="min-w-0">
                            <strong id="emergencyTitle" class="block text-base font-bold leading-snug">
                                Peringatan Kritis Terdeteksi
                            </strong>
                            <p id="emergencyDesc" class="text-xs sm:text-sm text-red-100 mt-0.5 mb-0">
                                Salah satu parameter kualitas air melewati batas aman. Segera lakukan pengecekan.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <button type="button"
                                onclick="window.AquaAlert?.stopAlarm()"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white text-red-700 hover:bg-red-50 text-xs font-bold transition">
                            <i class="fa-solid fa-volume-xmark"></i>
                            <span>Matikan Alarm</span>
                        </button>
                        <a id="emergencyDeviceLink"
                           href="{{ route('devices.index') }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/30 text-xs font-bold transition">
                            <span>Lihat Perangkat</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- 1. Header Ringkasan Status & Aksi Cepat (Referensi CoE STAS-RG) --}}
            <section class="bg-white rounded-2xl border border-[#E5ECE9] p-5 sm:p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold border {{ $pillBadgeClass($farmTone) }}">
                            <span class="w-2 h-2 rounded-full {{ $dotClass($farmTone) }}"></span>
                            <span>{{ $farmStatus }}</span>
                        </span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-[#111827] tracking-tight mt-2.5 mb-0">
                            Pemantauan Sensor Kualitas Air
                        </h2>
                        <p class="text-xs sm:text-sm text-[#6B7280] mt-1 mb-0">
                            {{ $farmMessage }}
                            <span class="text-[#CBD5E1] mx-1.5">&bull;</span>
                            <span>Pembaruan terakhir: <strong class="text-[#374151]">{{ $lastSync }}</strong></span>
                        </p>
                    </div>

                    <div class="flex items-center gap-2 flex-wrap">
                        <button type="button"
                                id="btnPushPermission"
                                onclick="window.AquaAlert?.requestNotificationPermission()"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-[#F8FAF9] border border-[#D8E2DD] text-xs font-semibold text-[#374151] transition"
                                title="Aktifkan notifikasi browser">
                            <i class="fa-regular fa-bell text-[#1B6B2F]"></i>
                            <span id="txtPushPermission">Notifikasi</span>
                        </button>

                        <button type="button"
                                id="btnSoundToggle"
                                onclick="toggleAquaSound()"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-[#F8FAF9] border border-[#D8E2DD] text-xs font-semibold text-[#374151] transition"
                                title="Aktifkan atau matikan suara alarm">
                            <i id="iconSoundToggle" class="fa-solid fa-volume-high text-[#1B6B2F]"></i>
                            <span id="txtSoundToggle">Alarm Aktif</span>
                        </button>

                        <a href="{{ route('user.reports') }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-[#F8FAF9] border border-[#D8E2DD] text-xs font-semibold text-[#374151] transition">
                            <i class="fa-solid fa-download text-[#4B5563]"></i>
                            <span>Unduh Laporan</span>
                        </a>

                        <button type="button"
                                onclick="openCreateDeviceModal()"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1B6B2F] hover:bg-[#14532D] text-white text-xs font-bold shadow-xs transition">
                            <i class="fa-solid fa-plus text-[11px]"></i>
                            <span>Tambah Perangkat</span>
                        </button>
                    </div>
                </div>
            </section>

            {{-- 2. 4 Kartu Metrik Utama (Kartu Putih + Ikon & Badge Pastel) --}}
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 shadow-xs flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Perangkat Aktif</span>
                        <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-microchip text-sm"></i>
                        </span>
                    </div>
                    <div class="mt-3 mb-2.5 flex items-baseline gap-1">
                        <span class="text-3xl font-extrabold text-[#111827] tracking-tight">{{ $liveDevicesCount }}</span>
                        <span class="text-sm font-semibold text-[#6B7280]">/ {{ $deviceCount }} unit</span>
                    </div>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700">
                            {{ $stableDevicesCount }} Kondisi Optimal
                        </span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 shadow-xs flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Rata-rata Suhu Air</span>
                        <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-temperature-half text-sm"></i>
                        </span>
                    </div>
                    <div class="mt-3 mb-2.5 flex items-baseline gap-1">
                        <span class="text-3xl font-extrabold text-[#111827] tracking-tight">{{ $avgTempRaw !== null ? $formatMetric($avgTempRaw, 1) : '--' }}</span>
                        <span class="text-sm font-semibold text-[#6B7280]">Â°C</span>
                    </div>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700">
                            Ideal 20 â€“ 30 Â°C
                        </span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 shadow-xs flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Rata-rata Kadar pH</span>
                        <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-droplet text-sm"></i>
                        </span>
                    </div>
                    <div class="mt-3 mb-2.5 flex items-baseline gap-1">
                        <span class="text-3xl font-extrabold text-[#111827] tracking-tight">{{ $avgPhRaw !== null ? $formatMetric($avgPhRaw, 1) : '--' }}</span>
                        <span class="text-sm font-semibold text-[#6B7280]">pH</span>
                    </div>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-sky-50 text-sky-700">
                            Ideal 6,5 â€“ 8,5
                        </span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 shadow-xs flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Oksigen Terlarut (DO)</span>
                        <span class="w-9 h-9 rounded-xl bg-cyan-50 text-cyan-600 border border-cyan-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-wind text-sm"></i>
                        </span>
                    </div>
                    <div class="mt-3 mb-2.5 flex items-baseline gap-1">
                        <span class="text-3xl font-extrabold text-[#111827] tracking-tight">{{ $avgDoRaw !== null ? $formatMetric($avgDoRaw, 1) : '--' }}</span>
                        <span class="text-sm font-semibold text-[#6B7280]">mg/L</span>
                    </div>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700">
                            Aman â‰¥ 5 mg/L
                        </span>
                    </div>
                </div>
            </section>

            {{-- 3. Grafik Tren & Kesehatan Kualitas Air --}}
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                {{-- Kiri: Grafik Tren Kualitas Air --}}
                <div class="lg:col-span-7 bg-white rounded-2xl border border-[#E5ECE9] p-5 sm:p-6 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-[#1B6B2F] border border-emerald-100 flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-chart-line text-sm"></i>
                                </span>
                                <div>
                                    <h3 class="text-base font-bold text-[#111827] m-0">Tren Kualitas Air Terbaru</h3>
                                    <p class="text-xs text-[#6B7280] mt-0.5 mb-0">Perubahan suhu, pH, dan oksigen terlarut dari pembacaan terakhir.</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 text-xs font-semibold text-[#4B5563]">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#1B6B2F]"></span> Suhu
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#0284C7]"></span> pH
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#10B981]"></span> DO
                                </span>
                            </div>
                        </div>

                        @if ($trendLabels->isNotEmpty())
                            <div class="h-[250px] w-full">
                                <canvas id="qualityTrendChart"></canvas>
                            </div>
                        @else
                            <div class="h-[230px] rounded-xl bg-[#F8FAF9] border border-dashed border-[#D8E2DD] flex flex-col items-center justify-center text-center px-4">
                                <i class="fa-solid fa-chart-line text-2xl text-[#CBD5E1] mb-2"></i>
                                <p class="text-sm font-semibold text-[#4B5563] mb-0.5">Belum ada grafik tren</p>
                                <p class="text-xs text-[#9CA3AF] mb-0">Grafik akan muncul otomatis setelah sensor mulai mengirim data.</p>
                            </div>
                        @endif
                    </div>

                    {{-- Ringkasan 4 Parameter Tambahan dari Stasiun Terbaru --}}
                    @if ($primaryCard)
                        <div class="mt-5 pt-4 border-t border-[#EEF2F0]">
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <span class="text-xs font-semibold text-[#6B7280]">
                                    Parameter tambahan â€” <strong class="text-[#111827]">{{ $primaryCard['device']->name }}</strong>
                                </span>
                                <a href="{{ route('devices.show', $primaryCard['device']->id) }}"
                                   class="text-xs font-bold text-[#1B6B2F] hover:text-[#14532D] transition">
                                    Lihat Detail &rarr;
                                </a>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                <div class="rounded-xl bg-amber-50/70 border border-amber-100 px-3 py-2.5">
                                    <span class="block text-[11px] font-semibold text-amber-800">Kekeruhan</span>
                                    <strong class="text-sm font-bold text-[#111827]">{{ $formatMetric($primaryCard['reading']->turbidity_ntu, 1, ' NTU') }}</strong>
                                </div>
                                <div class="rounded-xl bg-rose-50/70 border border-rose-100 px-3 py-2.5">
                                    <span class="block text-[11px] font-semibold text-rose-800">Padatan (TDS)</span>
                                    <strong class="text-sm font-bold text-[#111827]">{{ $formatMetric($primaryCard['reading']->tds_ppm, 0, ' ppm') }}</strong>
                                </div>
                                <div class="rounded-xl bg-sky-50/70 border border-sky-100 px-3 py-2.5">
                                    <span class="block text-[11px] font-semibold text-sky-800">Redoks (ORP)</span>
                                    <strong class="text-sm font-bold text-[#111827]">{{ $formatMetric($primaryCard['reading']->orp_mv, 0, ' mV') }}</strong>
                                </div>
                                <div class="rounded-xl bg-violet-50/70 border border-violet-100 px-3 py-2.5">
                                    <span class="block text-[11px] font-semibold text-violet-800">Konduktivitas</span>
                                    <strong class="text-sm font-bold text-[#111827]">{{ $formatMetric($primaryCard['reading']->ec_s_m, 4, ' S/m') }}</strong>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Kanan: Indeks Kualitas Air (WQI) & Rekomendasi Singkat --}}
                <div class="lg:col-span-5 bg-white rounded-2xl border border-[#E5ECE9] p-5 sm:p-6 shadow-xs flex flex-col justify-between" x-data="{ showDetail: false }">
                    <div>
                        <div class="flex items-start justify-between gap-2 mb-4">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-[#1B6B2F] border border-emerald-100 flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-shield-heart text-sm"></i>
                                </span>
                                <div>
                                    <h3 class="text-base font-bold text-[#111827] m-0">Kesehatan Air & Toksisitas</h3>
                                    <p class="text-xs text-[#6B7280] mt-0.5 mb-0">
                                        {{ $primaryCard ? $primaryCard['device']->name : 'Belum ada stasiun aktif' }}
                                    </p>
                                </div>
                            </div>
                            @if ($primaryWqi['has_data'])
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border {{ $pillBadgeClass($primaryWqi['tone']) }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $dotClass($primaryWqi['tone']) }}"></span>
                                    {{ $primaryWqi['category_label'] }}
                                </span>
                            @endif
                        </div>

                        {{-- 2 Skor Utama: Kualitas Air & Toksisitas (Pastel Lembut) --}}
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div class="rounded-xl bg-[#F0FDF4] border border-[#BBF7D0] p-4 text-center">
                                <span class="block text-[11px] font-bold text-emerald-800">Indeks Kualitas (WQI)</span>
                                <strong class="block text-2xl font-extrabold text-[#1B6B2F] mt-1">
                                    {{ $primaryWqi['has_data'] ? $primaryWqi['wqi'] : '--' }}<span class="text-xs font-semibold text-emerald-700/70">/100</span>
                                </strong>
                            </div>
                            <div class="rounded-xl bg-[#F8FAF9] border border-[#E5ECE9] p-4 text-center">
                                <span class="block text-[11px] font-bold text-[#4B5563]">Skor Toksisitas</span>
                                <strong class="block text-2xl font-extrabold mt-1 {{ ($primaryWqi['toxicity_score'] ?? 0) > 50 ? 'text-red-600' : (($primaryWqi['toxicity_score'] ?? 0) > 20 ? 'text-amber-600' : 'text-[#1B6B2F]') }}">
                                    {{ $primaryWqi['has_data'] ? $primaryWqi['toxicity_score'] : '--' }}<span class="text-xs font-semibold text-[#9CA3AF]">/100</span>
                                </strong>
                            </div>
                        </div>

                        {{-- Info Callout Biru Muda (Sesuai Gaya Jadwal Operasional Gambar 1) --}}
                        <div class="flex items-start gap-2.5 text-xs text-sky-900 bg-[#F0F9FF] border border-[#BAE6FD] rounded-xl p-3.5 leading-relaxed mb-4">
                            <i class="fa-solid fa-circle-info text-sky-600 text-sm mt-0.5 flex-shrink-0"></i>
                            <p class="m-0">{{ $primaryWqi['action_hint'] }}</p>
                        </div>

                        {{-- Rekomendasi Tindakan (maksimal 2 terpenting agar ringkas) --}}
                        @if ($primaryWqi['has_data'] && !empty($primaryWqi['insights']))
                            <div class="space-y-2.5">
                                <span class="block text-xs font-bold text-[#374151]">Rekomendasi Lapangan</span>
                                @foreach (array_slice($primaryWqi['insights'], 0, 2) as $insight)
                                    <div class="flex items-start gap-2.5 p-3 rounded-xl border {{ $insight['severity'] === 'danger' ? 'bg-red-50/70 border-red-200' : ($insight['severity'] === 'warning' ? 'bg-amber-50/70 border-amber-200' : 'bg-emerald-50/60 border-emerald-200') }}">
                                        <i class="{{ $insight['icon'] }} text-sm mt-0.5 flex-shrink-0 {{ $insight['severity'] === 'danger' ? 'text-red-600' : ($insight['severity'] === 'warning' ? 'text-amber-600' : 'text-[#1B6B2F]') }}"></i>
                                        <div class="min-w-0">
                                            <strong class="block text-xs font-bold text-[#111827]">{{ $insight['title'] }}</strong>
                                            <p class="text-xs text-[#4B5563] mt-0.5 mb-0 leading-relaxed">{{ $insight['action'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Rincian Skor Parameter --}}
                        @if ($primaryWqi['has_data'] && count($primaryWqi['sub_indices']) > 0)
                            <div class="mt-4 pt-3 border-t border-[#EEF2F0]">
                                <button type="button"
                                        @click="showDetail = !showDetail"
                                        class="w-full flex items-center justify-between text-xs font-semibold text-[#4B5563] hover:text-[#1B6B2F] bg-transparent border-0 p-0 cursor-pointer transition">
                                    <span>Rincian Skor per Parameter</span>
                                    <i class="fa-solid fa-chevron-down text-[10px] transition-transform" :class="{ 'rotate-180': showDetail }"></i>
                                </button>

                                <div x-show="showDetail" x-transition class="mt-3 space-y-2.5" style="display: none;">
                                    @foreach ($primaryWqi['sub_indices'] as $sub)
                                        <div>
                                            <div class="flex items-center justify-between text-xs mb-1">
                                                <span class="text-[#4B5563]">{{ $sub['name'] }} <strong class="text-[#111827]">({{ $sub['val'] }} {{ $sub['unit'] }})</strong></span>
                                                <span class="font-bold {{ $sub['status'] === 'good' ? 'text-emerald-700' : ($sub['status'] === 'watch' ? 'text-amber-600' : 'text-red-600') }}">{{ $sub['score'] }}%</span>
                                            </div>
                                            <div class="w-full h-1.5 rounded-full bg-[#EEF2F0] overflow-hidden">
                                                <div class="h-full rounded-full {{ $sub['status'] === 'good' ? 'bg-[#1B6B2F]' : ($sub['status'] === 'watch' ? 'bg-amber-500' : 'bg-red-500') }}" style="width: {{ $sub['score'] }}%;"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            {{-- 4. Daftar Perangkat & Kolam --}}
            <section class="bg-white rounded-2xl border border-[#E5ECE9] shadow-xs overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#EEF2F0] bg-[#F8FAF9] flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-emerald-50 text-[#1B6B2F] border border-emerald-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-server text-xs"></i>
                        </span>
                        <div>
                            <h3 class="text-base font-bold text-[#111827] m-0">Daftar Perangkat & Kolam</h3>
                            <p class="text-xs text-[#6B7280] mt-0.5 mb-0">Pantau kondisi terbaru dari setiap perangkat sensor Anda.</p>
                        </div>
                    </div>
                    <a href="{{ route('devices.index') }}"
                       class="inline-flex items-center gap-1.5 text-xs font-bold text-[#1B6B2F] hover:text-[#14532D] transition">
                        <span>Kelola Semua Perangkat</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                @if ($deviceCards->isEmpty())
                    <div class="px-6 py-14 text-center">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#F8FAF9] border border-[#E5ECE9] text-[#9CA3AF] mb-3">
                            <i class="fa-solid fa-microchip text-xl"></i>
                        </span>
                        <p class="text-sm font-bold text-[#111827] mb-1">Belum ada perangkat terdaftar</p>
                        <p class="text-xs text-[#6B7280] mb-4 max-w-sm mx-auto">
                            Tambahkan perangkat sensor pertama Anda untuk mulai memantau kualitas air secara langsung.
                        </p>
                        <button type="button"
                                onclick="openCreateDeviceModal()"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1B6B2F] hover:bg-[#14532D] text-white text-xs font-semibold transition">
                            <i class="fa-solid fa-plus"></i>
                            <span>Tambah Perangkat</span>
                        </button>
                    </div>
                @else
                    <div class="p-5 sm:p-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                        @foreach ($deviceCards as $card)
                            @php
                                $deviceEditPayload = [
                                    'id' => $card['device']->id,
                                    'name' => $card['device']->name,
                                    'device_code' => $card['device']->device_code,
                                    'location' => $card['device']->location,
                                    'description' => $card['device']->description,
                                ];
                            @endphp
                            <article id="dashboard-device-card-{{ $card['device']->id }}"
                                     class="rounded-2xl border border-[#E5ECE9] bg-[#F8FAF9] hover:border-[#1B6B2F]/40 hover:bg-white p-4 flex flex-col justify-between gap-4 transition">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <a href="{{ route('devices.show', $card['device']->id) }}"
                                               class="block text-sm font-bold text-[#111827] hover:text-[#1B6B2F] truncate transition">
                                                {{ $card['device']->name }}
                                            </a>
                                            <span class="block text-xs text-[#6B7280] truncate mt-0.5">
                                                <i class="fa-solid fa-location-dot text-[10px] text-[#9CA3AF] mr-1"></i>
                                                {{ $card['device']->location ?: 'Lokasi belum diisi' }}
                                            </span>
                                        </div>
                                        <span id="dashboard-device-pill-{{ $card['device']->id }}"
                                              class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-bold border flex-shrink-0 {{ $pillBadgeClass($card['status']['tone']) }}">
                                            {{ $card['status']['label'] }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between gap-2 mt-3 text-[11px] text-[#6B7280]">
                                        <span class="font-mono px-2 py-0.5 rounded-md bg-white border border-[#E5ECE9] text-[#4B5563]">
                                            {{ $card['device']->device_code }}
                                        </span>
                                        <span id="dashboard-device-time-{{ $card['device']->id }}">
                                            {{ $card['timestamp'] ? $card['timestamp']->diffForHumans() : 'Belum ada data' }}
                                        </span>
                                    </div>

                                    <div id="dashboard-device-metrics-{{ $card['device']->id }}" class="mt-3.5">
                                        @if ($card['reading'])
                                            <div class="grid grid-cols-4 gap-2">
                                                <div class="rounded-xl bg-white border border-[#E5ECE9] p-2 text-center">
                                                    <span class="block text-[10px] text-[#6B7280]">Suhu</span>
                                                    <strong class="text-xs font-bold text-[#111827]">{{ $formatMetric($card['reading']->water_temperature, 1, 'Â°C') }}</strong>
                                                </div>
                                                <div class="rounded-xl bg-white border border-[#E5ECE9] p-2 text-center">
                                                    <span class="block text-[10px] text-[#6B7280]">pH</span>
                                                    <strong class="text-xs font-bold text-[#111827]">{{ $formatMetric($card['reading']->ph, 1) }}</strong>
                                                </div>
                                                <div class="rounded-xl bg-white border border-[#E5ECE9] p-2 text-center">
                                                    <span class="block text-[10px] text-[#6B7280]">DO</span>
                                                    <strong class="text-xs font-bold text-[#111827]">{{ $formatMetric($card['reading']->dissolved_oxygen, 1) }}</strong>
                                                </div>
                                                <div class="rounded-xl bg-white border border-[#E5ECE9] p-2 text-center">
                                                    <span class="block text-[10px] text-[#6B7280]">Risiko</span>
                                                    <strong class="text-xs font-bold text-[#111827]">{{ $formatMetric($card['reading']->risk_level !== null ? $card['reading']->risk_level * 100 : null, 0, '%') }}</strong>
                                                </div>
                                            </div>
                                        @else
                                            <div class="rounded-xl bg-white border border-dashed border-[#E5ECE9] py-3 text-center text-xs text-[#9CA3AF]">
                                                Menunggu data pertama dari perangkat
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 pt-3 border-t border-[#E5ECE9]">
                                    <a href="{{ route('devices.show', $card['device']->id) }}"
                                       class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-[#1B6B2F] hover:bg-[#14532D] text-white text-xs font-semibold transition">
                                        <span>Lihat Detail</span>
                                    </a>
                                    <button type="button"
                                            onclick='openEditModal(@json($deviceEditPayload))'
                                            class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-white border border-[#E5ECE9] text-xs font-semibold text-[#374151] hover:border-[#1B6B2F] hover:text-[#1B6B2F] transition"
                                            title="Edit Perangkat">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </button>
                                    <form action="{{ route('devices.destroy', $card['device']->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus perangkat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="redirect_to" value="dashboard">
                                        <button type="submit"
                                                class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-white border border-[#E5ECE9] text-xs font-semibold text-red-600 hover:border-red-300 hover:bg-red-50 transition"
                                                title="Hapus Perangkat">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>

    {{-- Modal Tambah Perangkat --}}
    <div id="createDeviceModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="w-full max-w-md bg-white rounded-2xl border border-[#E5E7EB] overflow-hidden shadow-xl">
            <div class="px-5 py-4 border-b border-[#E5E7EB] flex items-center justify-between bg-[#FAFBFC]">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-[#ECFDF5] text-[#1B6B2F] flex items-center justify-center">
                        <i class="fa-solid fa-microchip text-sm"></i>
                    </span>
                    <h3 class="text-sm font-bold text-[#111827] m-0">Tambah Perangkat Baru</h3>
                </div>
                <button type="button" onclick="closeCreateDeviceModal()" class="text-[#6B7280] hover:text-[#111827] bg-transparent border-0 p-1 cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('devices.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div>
                    <label for="createName" class="block text-xs font-bold text-[#374151] mb-1.5">Nama Perangkat <span class="text-red-500">*</span></label>
                    <input type="text" id="createName" name="name" placeholder="Contoh: Buoy Kolam A1" required
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition">
                </div>
                <div>
                    <label for="createLocation" class="block text-xs font-bold text-[#374151] mb-1.5">Lokasi</label>
                    <input type="text" id="createLocation" name="location" placeholder="Contoh: Waduk Cirata Zona 1"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition">
                </div>
                <div>
                    <label for="createDescription" class="block text-xs font-bold text-[#374151] mb-1.5">Deskripsi</label>
                    <textarea id="createDescription" name="description" rows="3" placeholder="Catatan singkat mengenai perangkat..."
                              class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition"></textarea>
                </div>

                <div class="pt-3 border-t border-[#F0F1F3] flex items-center justify-end gap-2.5">
                    <button type="button" onclick="closeCreateDeviceModal()" class="px-4 py-2 rounded-xl border border-[#E5E7EB] bg-white text-xs font-semibold text-[#4B5563] hover:bg-[#F9FAFB] transition">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1B6B2F] hover:bg-[#14532D] text-white text-xs font-semibold transition">
                        <i class="fa-solid fa-check"></i>
                        <span>Simpan Perangkat</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Perangkat --}}
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="w-full max-w-md bg-white rounded-2xl border border-[#E5E7EB] overflow-hidden shadow-xl">
            <div class="px-5 py-4 border-b border-[#E5E7EB] flex items-center justify-between bg-[#FAFBFC]">
                <h3 class="text-sm font-bold text-[#111827] m-0">Edit Perangkat</h3>
                <button type="button" onclick="closeEditModal()" class="text-[#6B7280] hover:text-[#111827] bg-transparent border-0 p-1 cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form id="editDeviceForm" method="POST" class="p-5 space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="redirect_to" value="dashboard">

                <div>
                    <label for="editName" class="block text-xs font-bold text-[#374151] mb-1.5">Nama Perangkat <span class="text-red-500">*</span></label>
                    <input type="text" id="editName" name="name" required
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition">
                </div>
                <div>
                    <label for="editCode" class="block text-xs font-bold text-[#374151] mb-1.5">Kode Perangkat <span class="font-normal text-[#9CA3AF]">(permanen)</span></label>
                    <input type="text" id="editCode" readonly
                           class="w-full px-3.5 py-2.5 text-sm font-mono rounded-xl border border-[#E5E7EB] bg-[#F3F4F6] text-[#6B7280] cursor-not-allowed">
                </div>
                <div>
                    <label for="editLocation" class="block text-xs font-bold text-[#374151] mb-1.5">Lokasi</label>
                    <input type="text" id="editLocation" name="location"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition">
                </div>
                <div>
                    <label for="editDescription" class="block text-xs font-bold text-[#374151] mb-1.5">Deskripsi</label>
                    <textarea id="editDescription" name="description" rows="3"
                              class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition"></textarea>
                </div>

                <div class="pt-3 border-t border-[#F0F1F3] flex items-center justify-end gap-2.5">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-xl border border-[#E5E7EB] bg-white text-xs font-semibold text-[#4B5563] hover:bg-[#F9FAFB] transition">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1B6B2F] hover:bg-[#14532D] text-white text-xs font-semibold transition">
                        <i class="fa-solid fa-check"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCreateDeviceModal() {
            const modal = document.getElementById('createDeviceModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
                setTimeout(() => document.getElementById('createName')?.focus(), 50);
            }
        }

        function closeCreateDeviceModal() {
            const modal = document.getElementById('createDeviceModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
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
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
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

        // Grafik Tren Kualitas Air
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
                            label: 'Suhu Air (Â°C)',
                            data: trendTemperature,
                            borderColor: '#1B6B2F',
                            backgroundColor: 'rgba(27, 107, 47, 0.08)',
                            borderWidth: 2.5,
                            pointRadius: 3,
                            pointHoverRadius: 5,
                            tension: 0.35,
                            fill: false
                        },
                        {
                            label: 'Kadar pH',
                            data: trendPh,
                            borderColor: '#0284C7',
                            backgroundColor: 'rgba(2, 132, 199, 0.08)',
                            borderWidth: 2.5,
                            pointRadius: 3,
                            pointHoverRadius: 5,
                            tension: 0.35,
                            fill: false
                        },
                        {
                            label: 'Oksigen Terlarut (mg/L)',
                            data: trendOxygen,
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.08)',
                            borderWidth: 2.5,
                            pointRadius: 3,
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
                            backgroundColor: '#111827',
                            padding: 10,
                            titleFont: { family: 'Plus Jakarta Sans', size: 12 },
                            bodyFont: { family: 'Plus Jakarta Sans', size: 12 }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#6B7280', font: { size: 11 } }
                        },
                        y: {
                            grid: { color: 'rgba(17, 24, 39, 0.06)' },
                            ticks: { color: '#6B7280', font: { size: 11 } }
                        }
                    }
                }
            });
        }

        // Kontrol Alarm Suara & Notifikasi Browser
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
                if (detail.soundEnabled) {
                    if (detail.isAlarmPlaying) {
                        txtSound.textContent = 'Hentikan Alarm';
                        iconSound.className = 'fa-solid fa-volume-high text-red-600 animate-pulse';
                    } else {
                        txtSound.textContent = 'Alarm Aktif';
                        iconSound.className = 'fa-solid fa-volume-high text-[#1B6B2F]';
                    }
                } else {
                    txtSound.textContent = 'Alarm Senyap';
                    iconSound.className = 'fa-solid fa-volume-xmark text-slate-400';
                }
            }

            if (btnPush && txtPush) {
                const perm = detail.notificationPermission;
                if (perm === 'granted') {
                    txtPush.textContent = 'Notifikasi Aktif';
                    btnPush.classList.add('border-emerald-200', 'bg-emerald-50', 'text-emerald-700');
                    btnPush.onclick = null;
                } else if (perm === 'denied') {
                    txtPush.textContent = 'Notifikasi Diblokir';
                } else if (perm === 'unsupported') {
                    btnPush.style.display = 'none';
                } else {
                    txtPush.textContent = 'Aktifkan Notifikasi';
                }
            }

            if (emergencyBanner) {
                if (detail.criticalAlerts && detail.criticalAlerts.length > 0) {
                    const alert = detail.criticalAlerts[0];
                    emergencyBanner.classList.remove('hidden');
                    if (emergencyTitle) {
                        emergencyTitle.textContent = `Kondisi Kritis: ${alert.deviceName} (${alert.deviceCode})`;
                    }
                    if (emergencyDesc) {
                        emergencyDesc.textContent = `Lokasi: ${alert.location || '-'} â€” Parameter bermasalah: ${alert.issues.join(', ')}. Segera lakukan pengecekan.`;
                    }
                    if (emergencyLink && alert.deviceId) {
                        emergencyLink.href = `/user/devices/${alert.deviceId}`;
                    }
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

            // Pembaruan Telemetri Real-Time via Laravel Echo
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

                const card = document.getElementById('dashboard-device-card-' + deviceId);
                if (card) {
                    card.classList.add('ring-2', 'ring-[#1B6B2F]/40');
                    setTimeout(() => card.classList.remove('ring-2', 'ring-[#1B6B2F]/40'), 1500);

                    const timeEl = document.getElementById('dashboard-device-time-' + deviceId);
                    if (timeEl) timeEl.textContent = 'Baru saja';

                    const pill = document.getElementById('dashboard-device-pill-' + deviceId);
                    if (pill) {
                        pill.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border flex-shrink-0 bg-[#ECFDF5] text-[#15803D] border-[#BBF7D0]';
                        pill.textContent = 'Optimal';
                    }

                    const metricsEl = document.getElementById('dashboard-device-metrics-' + deviceId);
                    if (metricsEl) {
                        const temp = reading.water_temperature != null ? parseFloat(reading.water_temperature).toFixed(1) + 'Â°C' : '--';
                        const ph = reading.ph != null ? parseFloat(reading.ph).toFixed(1) : '--';
                        const doVal = reading.dissolved_oxygen != null ? parseFloat(reading.dissolved_oxygen).toFixed(1) : '--';
                        const risk = reading.risk_level != null ? Math.round(parseFloat(reading.risk_level) * 100) + '%' : '--';

                        metricsEl.innerHTML = `
                            <div class="grid grid-cols-4 gap-2">
                                <div class="rounded-xl bg-white border border-[#E5E7EB] p-2 text-center">
                                    <span class="block text-[10px] text-[#6B7280]">Suhu</span>
                                    <strong class="text-xs font-bold text-[#111827]">${temp}</strong>
                                </div>
                                <div class="rounded-xl bg-white border border-[#E5E7EB] p-2 text-center">
                                    <span class="block text-[10px] text-[#6B7280]">pH</span>
                                    <strong class="text-xs font-bold text-[#111827]">${ph}</strong>
                                </div>
                                <div class="rounded-xl bg-white border border-[#E5E7EB] p-2 text-center">
                                    <span class="block text-[10px] text-[#6B7280]">DO</span>
                                    <strong class="text-xs font-bold text-[#111827]">${doVal}</strong>
                                </div>
                                <div class="rounded-xl bg-white border border-[#E5E7EB] p-2 text-center">
                                    <span class="block text-[10px] text-[#6B7280]">Risiko</span>
                                    <strong class="text-xs font-bold text-[#111827]">${risk}</strong>
                                </div>
                            </div>
                        `;
                    }
                }

                showDashboardToast(`Data baru diterima dari <strong>${data.device.name}</strong> (Suhu ${reading.water_temperature ?? '--'}Â°C, pH ${reading.ph ?? '--'})`);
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
                toast.className = 'pointer-events-auto bg-[#111827] text-white text-xs font-semibold px-4 py-3 rounded-xl shadow-lg flex items-center gap-2.5';
                toast.innerHTML = `<span class="w-2 h-2 rounded-full bg-[#1B6B2F]"></span><span>${msg}</span>`;
                container.appendChild(toast);

                setTimeout(() => {
                    toast.classList.add('opacity-0', 'transition-opacity', 'duration-300');
                    setTimeout(() => toast.remove(), 300);
                }, 4000);
            }
        });
    </script>
</x-app-layout>
