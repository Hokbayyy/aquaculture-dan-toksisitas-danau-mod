<x-app-layout>
    <x-slot name="title">{{ $device->name }} ({{ $device->device_code }}) â€” Detail Perangkat</x-slot>

    @php
        $formatMetric = function ($value, $decimals = 1, $suffix = '') {
            if ($value === null) {
                return '--';
            }
            $formatted = number_format((float) $value, $decimals);
            $formatted = rtrim(rtrim($formatted, '0'), '.');
            return $formatted . $suffix;
        };

        $latestChartPoint = $chartLama->last();
        $latestSync = $latestChartPoint?->reading_time
            ? \Carbon\Carbon::parse($latestChartPoint->reading_time)->translatedFormat('d M Y, H:i')
            : 'Belum ada data';
        $isDeviceOnline = $latestChartPoint && $latestChartPoint->reading_time
            && \Carbon\Carbon::parse($latestChartPoint->reading_time)->diffInMinutes(now()) <= 15;

        $rowCount = $combinedReadings->total();
        $pageFirstItem = $combinedReadings->firstItem() ?? 0;
        $pageLastItem = $combinedReadings->lastItem() ?? 0;

        $resolveRiskTone = function ($risk) {
            if ($risk === null) {
                return [
                    'label' => 'Belum Dinilai',
                    'class' => 'bg-gray-100 text-gray-600 border border-gray-200',
                    'score' => '--',
                ];
            }

            $score = number_format((float) $risk * 100, 0) . '%';

            if ($risk >= 0.7) {
                return [
                    'label' => 'Kritis',
                    'class' => 'bg-red-50 text-red-700 border border-red-200',
                    'score' => $score,
                ];
            }

            if ($risk >= 0.35) {
                return [
                    'label' => 'Perhatian',
                    'class' => 'bg-amber-50 text-amber-700 border border-amber-200',
                    'score' => $score,
                ];
            }

            return [
                'label' => 'Optimal',
                'class' => 'bg-[#ECFDF5] text-[#15803D] border border-[#BBF7D0]',
                'score' => $score,
            ];
        };

        $deviceWqi = \App\Services\WaterQualityCalculator::evaluate($latestChartPoint ?? null);
    @endphp

    <div class="py-7" x-data="{ showMoreCharts: false, exportOpen: false }">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 space-y-6">

            {{-- Pesan Sukses / Error --}}
            @if(session('success'))
                <div class="p-4 rounded-xl bg-[#ECFDF5] border border-[#BBF7D0] text-[#15803D] flex items-center gap-3 text-sm font-semibold">
                    <i class="fa-solid fa-circle-check text-base"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 flex items-center gap-3 text-sm font-semibold">
                    <i class="fa-solid fa-circle-exclamation text-base"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Navigasi Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs text-[#6B7280] font-medium">
                <a href="{{ route('user.dashboard') }}" class="hover:text-[#1B6B2F] transition">Dasbor</a>
                <span class="text-[#D1D5DB]">/</span>
                <a href="{{ route('devices.index') }}" class="hover:text-[#1B6B2F] transition">Perangkat</a>
                <span class="text-[#D1D5DB]">/</span>
                <span class="text-[#111827] font-semibold truncate">{{ $device->name }}</span>
            </nav>

            {{-- 1. Header Detail Perangkat (Gaya Referensi CoE STAS-RG) --}}
            <section class="bg-white rounded-2xl border border-[#E5ECE9] p-5 sm:p-6 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                <div class="space-y-2 min-w-0">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span id="device-status-badge"
                              class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $isDeviceOnline ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                            <span class="w-2 h-2 rounded-full {{ $isDeviceOnline ? 'bg-emerald-600' : 'bg-amber-500' }}"></span>
                            <span id="device-status-text">{{ $isDeviceOnline ? 'Alat Sensor Terhubung (Live)' : 'Perangkat Siaga' }}</span>
                        </span>
                    </div>

                    <h1 class="text-xl sm:text-2xl font-extrabold text-[#111827] m-0 leading-tight">
                        {{ $device->name }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-2.5 text-xs text-[#4B5563]">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#F8FAF9] border border-[#E5ECE9] font-mono text-[#111827]">
                            <span>Kode: <strong>{{ $device->device_code }}</strong></span>
                            <button type="button"
                                    onclick="copyDeviceCodeShow('{{ $device->device_code }}', this)"
                                    class="text-[#6B7280] hover:text-[#1B6B2F] bg-transparent border-0 p-0 cursor-pointer"
                                    title="Salin kode perangkat">
                                <i class="fa-regular fa-copy text-xs"></i>
                            </button>
                        </span>

                        <span class="inline-flex items-center gap-1.5 text-[#4B5563]">
                            <i class="fa-solid fa-location-dot text-[#1B6B2F]"></i>
                            <span>{{ $device->location ?: 'Lokasi belum diisi' }}</span>
                        </span>
                    </div>

                    @if($device->description)
                        <p class="text-xs text-[#6B7280] m-0 max-w-2xl leading-relaxed">{{ $device->description }}</p>
                    @endif
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
                    {{-- Dropdown Ekspor --}}
                    <div class="relative" @click.outside="exportOpen = false">
                        <button type="button"
                                @click="exportOpen = !exportOpen"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-[#F8FAF9] border border-[#D8E2DD] text-[#374151] text-xs font-semibold transition">
                            <i class="fa-solid fa-download text-[#4B5563]"></i>
                            <span>Ekspor Data</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-[#9CA3AF]"></i>
                        </button>
                        <div x-show="exportOpen"
                             x-transition
                             style="display: none;"
                             class="absolute right-0 top-[calc(100%+6px)] w-48 py-1.5 bg-white rounded-xl border border-[#E5ECE9] shadow-xl z-30">
                            <a href="{{ route('user.reports.export.csv', ['device_id' => $device->id, 'range' => '7d']) }}"
                               class="flex items-center gap-2.5 px-3.5 py-2 text-xs font-semibold text-[#374151] hover:bg-[#F0F7F2] hover:text-[#1B6B2F] transition">
                                <i class="fa-solid fa-file-csv text-[#1B6B2F] w-4"></i>
                                <span>Unduh CSV (7 Hari)</span>
                            </a>
                            <a href="{{ route('user.reports.export.excel', ['device_id' => $device->id, 'range' => '7d']) }}"
                               class="flex items-center gap-2.5 px-3.5 py-2 text-xs font-semibold text-[#374151] hover:bg-[#F0F7F2] hover:text-[#1B6B2F] transition">
                                <i class="fa-solid fa-file-excel text-emerald-600 w-4"></i>
                                <span>Unduh Excel (7 Hari)</span>
                            </a>
                            <a href="{{ route('user.reports.print-pdf', ['device_id' => $device->id, 'range' => '7d']) }}"
                               target="_blank"
                               class="flex items-center gap-2.5 px-3.5 py-2 text-xs font-semibold text-[#374151] hover:bg-[#F0F7F2] hover:text-[#1B6B2F] transition">
                                <i class="fa-solid fa-file-pdf text-red-500 w-4"></i>
                                <span>Cetak Laporan PDF</span>
                            </a>
                            <div class="my-1 border-t border-[#EEF2F0]"></div>
                            <a href="{{ route('user.reports', ['device_id' => $device->id]) }}"
                               class="flex items-center gap-2.5 px-3.5 py-2 text-xs font-semibold text-[#374151] hover:bg-[#F0F7F2] hover:text-[#1B6B2F] transition">
                                <i class="fa-solid fa-arrow-up-right-from-square text-[#6B7280] w-4"></i>
                                <span>Buka Halaman Laporan</span>
                            </a>
                        </div>
                    </div>

                    <button type="button"
                            onclick="openShowEditModal()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#1B6B2F] hover:bg-[#14532D] text-white text-xs font-bold shadow-xs transition">
                        <i class="fa-regular fa-pen-to-square"></i>
                        <span>Edit Perangkat</span>
                    </button>

                    <button type="button"
                            onclick="confirmShowDelete()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-red-50 border border-red-200 text-red-600 text-xs font-semibold transition">
                        <i class="fa-regular fa-trash-can"></i>
                        <span>Hapus</span>
                    </button>
                </div>
            </section>

            {{-- Peringatan Parameter (Hanya muncul jika ada parameter di luar batas normal) --}}
            @if (count($notifications) > 0)
                <section class="p-4 sm:p-5 rounded-2xl bg-red-50 border border-red-200">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fa-solid fa-triangle-exclamation text-red-600"></i>
                        <h2 class="text-sm font-bold text-red-800 m-0">Peringatan Kualitas Air</h2>
                    </div>
                    <ul class="space-y-1 pl-5 list-disc text-xs font-medium text-red-700 mb-0">
                        @foreach ($notifications as $notification)
                            <li>{{ $notification }}</li>
                        @endforeach
                    </ul>
                </section>
            @endif

            {{-- 2. 4 Kartu Ringkasan Kesehatan Air (Ikon & Badge Pastel) --}}
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 shadow-xs flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Indeks Kualitas (WQI)</span>
                        <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-shield-heart text-sm"></i>
                        </span>
                    </div>
                    <strong id="val-wqi-score" class="block text-3xl font-extrabold text-[#111827] mt-2.5 mb-2">
                        {{ $deviceWqi['has_data'] ? $deviceWqi['wqi'] : '--' }}<span class="text-sm font-semibold text-[#6B7280]">/100</span>
                    </strong>
                    <div>
                        <span id="val-wqi-badge" class="inline-flex items-center text-[11px] font-semibold px-2.5 py-0.5 rounded-md {{ $deviceWqi['badge_class'] }}">
                            {{ $deviceWqi['category_label'] }}
                        </span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 shadow-xs flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Skor Toksisitas</span>
                        <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-flask-vial text-sm"></i>
                        </span>
                    </div>
                    <strong id="val-toxicity-score" class="block text-3xl font-extrabold mt-2.5 mb-2 {{ ($deviceWqi['toxicity_score'] ?? 0) > 50 ? 'text-red-600' : 'text-[#111827]' }}">
                        {{ $deviceWqi['has_data'] ? $deviceWqi['toxicity_score'] : '--' }}<span class="text-sm font-semibold text-[#6B7280]">/100</span>
                    </strong>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700">Batas Bahaya &gt; 50</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 shadow-xs flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Pembaruan Terakhir</span>
                        <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-regular fa-clock text-sm"></i>
                        </span>
                    </div>
                    <strong id="val-hero-last-sync" class="block text-lg font-extrabold text-[#111827] mt-2.5 mb-2">{{ $latestSync }}</strong>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-sky-50 text-sky-700">Sinkron Otomatis</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 shadow-xs flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Total Pembacaan</span>
                        <span class="w-9 h-9 rounded-xl bg-cyan-50 text-cyan-600 border border-cyan-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-database text-sm"></i>
                        </span>
                    </div>
                    <strong id="val-total-readings" class="block text-3xl font-extrabold text-[#111827] mt-2.5 mb-2">{{ number_format($rowCount, 0, ',', '.') }}</strong>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700">Data Tersimpan</span>
                    </div>
                </div>
            </section>

            {{-- Rekomendasi Penanganan (Jika Ada) --}}
            @if ($deviceWqi['has_data'] && !empty($deviceWqi['insights']))
                <section class="bg-white rounded-2xl border border-[#E5E7EB] p-5">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <h2 class="text-sm font-bold text-[#111827] m-0 flex items-center gap-2">
                            <i class="fa-solid fa-lightbulb text-[#1B6B2F]"></i>
                            <span>Rekomendasi Penanganan</span>
                        </h2>
                        <span class="text-xs text-[#6B7280]">{{ count($deviceWqi['insights']) }} saran</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach (array_slice($deviceWqi['insights'], 0, 4) as $insight)
                            <div class="flex items-start gap-3 p-3.5 rounded-xl border {{ $insight['severity'] === 'danger' ? 'bg-red-50/60 border-red-200' : ($insight['severity'] === 'warning' ? 'bg-amber-50/60 border-amber-200' : 'bg-[#ECFDF5]/60 border-[#BBF7D0]') }}">
                                <i class="{{ $insight['icon'] }} text-sm mt-0.5 flex-shrink-0 {{ $insight['severity'] === 'danger' ? 'text-red-600' : ($insight['severity'] === 'warning' ? 'text-amber-600' : 'text-[#1B6B2F]') }}"></i>
                                <div class="min-w-0">
                                    <strong class="block text-xs font-bold text-[#111827]">{{ $insight['title'] }}</strong>
                                    <p class="text-xs text-[#4B5563] mt-0.5 mb-0 leading-relaxed">{{ $insight['action'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- 3. Grafik Parameter Sensor --}}
            <section class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-[#111827] m-0">Grafik Pemantauan Parameter</h2>
                        <p class="text-xs text-[#6B7280] mt-0.5 mb-0">20 data pembacaan terbaru dari perangkat {{ $device->name }}.</p>
                    </div>

                    <button type="button"
                            @click="showMoreCharts = !showMoreCharts"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-[#E5E7EB] text-xs font-semibold text-[#4B5563] hover:border-[#1B6B2F] hover:text-[#1B6B2F] transition cursor-pointer">
                        <span x-text="showMoreCharts ? 'Sembunyikan Parameter Lanjutan' : 'Lihat 4 Parameter Lanjutan (EC, TDS, ORP)'"></span>
                        <i class="fa-solid fa-chevron-down text-[10px] transition-transform" :class="{ 'rotate-180': showMoreCharts }"></i>
                    </button>
                </div>

                {{-- 4 Parameter Utama --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <article class="bg-white rounded-2xl border border-[#DCE6E0] border-t-4 border-t-red-500 p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-red-700 bg-red-50 px-2.5 py-1 rounded-lg">Suhu Air</span>
                            <span class="text-[11px] font-medium text-[#6B7280]">Ideal: 20 â€“ 30 Â°C</span>
                        </div>
                        <div id="val-water-temp" class="text-2xl font-extrabold text-[#0D2016] mt-2">
                            {{ $formatMetric($latestChartPoint?->water_temperature, 1) }} <small class="text-sm font-semibold text-[#6B7280]">Â°C</small>
                        </div>
                        <div class="relative h-[150px] mt-3"><canvas id="tempChart"></canvas></div>
                    </article>

                    <article class="bg-white rounded-2xl border border-[#DCE6E0] border-t-4 border-t-sky-500 p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-sky-700 bg-sky-50 px-2.5 py-1 rounded-lg">Kadar pH</span>
                            <span class="text-[11px] font-medium text-[#6B7280]">Ideal: 6,5 â€“ 8,5</span>
                        </div>
                        <div id="val-ph" class="text-2xl font-extrabold text-[#0D2016] mt-2">
                            {{ $formatMetric($latestChartPoint?->ph, 1) }}
                        </div>
                        <div class="relative h-[150px] mt-3"><canvas id="phChart"></canvas></div>
                    </article>

                    <article class="bg-white rounded-2xl border border-[#DCE6E0] border-t-4 border-t-[#1B6B2F] p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-[#15803D] bg-[#ECFDF5] px-2.5 py-1 rounded-lg">Oksigen Terlarut (DO)</span>
                            <span class="text-[11px] font-medium text-[#6B7280]">Minimal: 5 mg/L</span>
                        </div>
                        <div id="val-do" class="text-2xl font-extrabold text-[#0D2016] mt-2">
                            {{ $formatMetric($latestChartPoint?->dissolved_oxygen, 1) }} <small class="text-sm font-semibold text-[#6B7280]">mg/L</small>
                        </div>
                        <div class="relative h-[150px] mt-3"><canvas id="doChart"></canvas></div>
                    </article>

                    <article class="bg-white rounded-2xl border border-[#DCE6E0] border-t-4 border-t-amber-500 p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-amber-800 bg-amber-50 px-2.5 py-1 rounded-lg">Kekeruhan</span>
                            <span class="text-[11px] font-medium text-[#6B7280]">Ideal: &lt; 5 NTU</span>
                        </div>
                        <div id="val-turbidity" class="text-2xl font-extrabold text-[#0D2016] mt-2">
                            {{ $formatMetric($latestChartPoint?->turbidity_ntu, 1) }} <small class="text-sm font-semibold text-[#6B7280]">NTU</small>
                        </div>
                        <div class="relative h-[150px] mt-3"><canvas id="turbidityChart"></canvas></div>
                    </article>
                </div>

                {{-- 4 Parameter Lanjutan (Bisa Dibuka/Tutup) --}}
                <div x-show="showMoreCharts" x-transition style="display: none;" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <article class="bg-white rounded-2xl border border-[#DCE6E0] border-t-4 border-t-violet-500 p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-violet-700 bg-violet-50 px-2.5 py-1 rounded-lg">Konduktivitas Listrik (EC)</span>
                            <span class="text-[11px] font-medium text-[#6B7280]">Batas normal: &lt; 0,005 S/m</span>
                        </div>
                        <div id="val-ec" class="text-2xl font-extrabold text-[#0D2016] mt-2">
                            {{ $formatMetric($latestChartPoint?->ec_s_m, 4) }} <small class="text-sm font-semibold text-[#6B7280]">S/m</small>
                        </div>
                        <div class="relative h-[150px] mt-3"><canvas id="ecChart"></canvas></div>
                    </article>

                    <article class="bg-white rounded-2xl border border-[#DCE6E0] border-t-4 border-t-pink-500 p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-pink-700 bg-pink-50 px-2.5 py-1 rounded-lg">Padatan Terlarut (TDS)</span>
                            <span class="text-[11px] font-medium text-[#6B7280]">Ideal: &lt; 500 ppm</span>
                        </div>
                        <div id="val-tds" class="text-2xl font-extrabold text-[#0D2016] mt-2">
                            {{ $formatMetric($latestChartPoint?->tds_ppm, 0) }} <small class="text-sm font-semibold text-[#6B7280]">ppm</small>
                        </div>
                        <div class="relative h-[150px] mt-3"><canvas id="tdsChart"></canvas></div>
                    </article>

                    <article class="bg-white rounded-2xl border border-[#DCE6E0] border-t-4 border-t-cyan-500 p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-cyan-700 bg-cyan-50 px-2.5 py-1 rounded-lg">TDS Modifikasi (EC)</span>
                            <span class="text-[11px] font-medium text-[#6B7280]">Nilai turunan</span>
                        </div>
                        <div id="val-tds-ec-mod" class="text-2xl font-extrabold text-[#0D2016] mt-2">
                            {{ $formatMetric($latestChartPoint?->tds_ec_mod, 1) }} <small class="text-sm font-semibold text-[#6B7280]">mg/L</small>
                        </div>
                        <div class="relative h-[150px] mt-3"><canvas id="tdsEcModChart"></canvas></div>
                    </article>

                    <article class="bg-white rounded-2xl border border-[#DCE6E0] border-t-4 border-t-slate-500 p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-lg">Potensial Redoks (ORP)</span>
                            <span class="text-[11px] font-medium text-[#6B7280]">Ideal: 100 â€“ 500 mV</span>
                        </div>
                        <div id="val-orp" class="text-2xl font-extrabold text-[#0D2016] mt-2">
                            {{ $formatMetric($latestChartPoint?->orp_mv, 0) }} <small class="text-sm font-semibold text-[#6B7280]">mV</small>
                        </div>
                        <div class="relative h-[150px] mt-3"><canvas id="orpChart"></canvas></div>
                    </article>
                </div>
            </section>

            {{-- 4. Pengaturan Kalibrasi Sensor (Bisa Dibuka/Tutup) --}}
            <details id="sensor-calibration" class="group rounded-2xl bg-white border border-[#E5E7EB] overflow-hidden" {{ request()->has('open_cal') || $errors->has('settings*') ? 'open' : '' }}>
                <summary class="px-5 sm:px-6 py-4 cursor-pointer select-none hover:bg-[#FAFBFC] transition flex flex-wrap items-center justify-between gap-3 list-none border-b border-transparent group-open:border-[#E5E7EB]">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#ECFDF5] text-[#1B6B2F] flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-sliders text-sm"></i>
                        </span>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h2 class="text-sm sm:text-base font-bold text-[#111827] m-0">Kalibrasi Sensor</h2>
                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full border {{ $activeCalibration ? 'bg-[#ECFDF5] text-[#15803D] border-[#BBF7D0]' : 'bg-gray-100 text-[#6B7280] border-[#E5E7EB]' }}">
                                    {{ $activeCalibration ? 'Aktif sejak ' . $activeCalibration->calibrated_at->translatedFormat('d M Y') : 'Belum dikalibrasi' }}
                                </span>
                            </div>
                            <p class="text-xs text-[#6B7280] mt-0.5 mb-0">Atur koreksi nilai pembacaan sensor jika diperlukan.</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1B6B2F]">
                        <span>Atur Kalibrasi</span>
                        <i class="fa-solid fa-chevron-down text-[10px] transition-transform group-open:rotate-180"></i>
                    </span>
                </summary>

                <form method="POST" action="{{ route('devices.calibration.store', $device) }}" class="p-5 sm:p-6">
                    @csrf
                    @php
                        $calibrationLabels = [
                            'water_temperature' => ['label' => 'Suhu Air', 'unit' => 'Â°C'],
                            'ph' => ['label' => 'Kadar pH', 'unit' => ''],
                            'dissolved_oxygen' => ['label' => 'Oksigen Terlarut', 'unit' => 'mg/L'],
                            'turbidity_ntu' => ['label' => 'Kekeruhan', 'unit' => 'NTU'],
                            'ec_s_m' => ['label' => 'Konduktivitas (EC)', 'unit' => 'S/m'],
                            'tds_ppm' => ['label' => 'Padatan Terlarut (TDS)', 'unit' => 'ppm'],
                            'orp_mv' => ['label' => 'Potensial Redoks (ORP)', 'unit' => 'mV'],
                        ];
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        @foreach($calibrationLabels as $field => $meta)
                            @php
                                $fieldSetting = (array) ($activeCalibration?->settings[$field] ?? []);
                                $slopeVal = $fieldSetting['slope'] ?? 1;
                                $offsetVal = $fieldSetting['offset'] ?? 0;
                            @endphp
                            <div class="rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] p-3">
                                <label class="block text-xs font-bold text-[#374151] mb-2">
                                    {{ $meta['label'] }} @if($meta['unit'])<span class="font-normal text-[#6B7280]">({{ $meta['unit'] }})</span>@endif
                                </label>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label for="{{ $field }}-slope" class="block text-[10px] font-semibold text-[#6B7280] mb-1">Faktor (Slope)</label>
                                        <input id="{{ $field }}-slope" name="settings[{{ $field }}][slope]" type="number" step="0.000001" min="0.000001" max="10" value="{{ old("settings.{$field}.slope", $slopeVal) }}" required class="w-full rounded-lg border border-[#E5E7EB] bg-white px-2.5 py-1.5 text-xs focus:border-[#1B6B2F] outline-none">
                                    </div>
                                    <div>
                                        <label for="{{ $field }}-offset" class="block text-[10px] font-semibold text-[#6B7280] mb-1">Koreksi (Offset)</label>
                                        <input id="{{ $field }}-offset" name="settings[{{ $field }}][offset]" type="number" step="0.000001" min="-10000" max="10000" value="{{ old("settings.{$field}.offset", $offsetVal) }}" required class="w-full rounded-lg border border-[#E5E7EB] bg-white px-2.5 py-1.5 text-xs focus:border-[#1B6B2F] outline-none">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-4">
                        <div class="md:col-span-2">
                            <label for="calibration-notes" class="block text-xs font-bold text-[#374151] mb-1.5">Catatan Kalibrasi</label>
                            <input id="calibration-notes" name="notes" type="text" maxlength="1000" value="{{ old('notes') }}" placeholder="Contoh: dikalibrasi dengan larutan standar pH 7,00" class="w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] px-3.5 py-2 text-xs outline-none">
                        </div>
                        <div>
                            <label for="calibrated-at" class="block text-xs font-bold text-[#374151] mb-1.5">Tanggal Kalibrasi</label>
                            <input id="calibrated-at" name="calibrated_at" type="date" value="{{ old('calibrated_at', now()->format('Y-m-d')) }}" required class="w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] px-3.5 py-2 text-xs outline-none">
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-[#F0F1F3] flex flex-wrap items-center justify-between gap-3">
                        <p class="text-xs text-[#6B7280] m-0">Rumus: nilai akhir = nilai mentah &times; faktor + koreksi. Gunakan faktor 1 dan koreksi 0 untuk tanpa perubahan.</p>
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-[#1B6B2F] hover:bg-[#14532D] text-white px-4 py-2 text-xs font-semibold transition">
                            <i class="fa-solid fa-check"></i>
                            <span>Simpan Kalibrasi</span>
                        </button>
                    </div>
                </form>
            </details>

            {{-- 5. Tabel Riwayat Pembacaan Sensor --}}
            <section id="sensor-table" class="bg-white rounded-2xl border border-[#DCE6E0] shadow-sm overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#DCE6E0] bg-[#F4F9F6] flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-[#111827] m-0">Riwayat Pembacaan Sensor</h2>
                        <p class="text-xs text-[#6B7280] mt-0.5 mb-0">
                            Menampilkan {{ number_format($pageFirstItem, 0, ',', '.') }}â€“{{ number_format($pageLastItem, 0, ',', '.') }} dari {{ number_format($rowCount, 0, ',', '.') }} data.
                        </p>
                    </div>

                    <form method="GET" action="{{ route('devices.show', $device->id) }}" class="flex items-center gap-2">
                        <label for="filter" class="text-xs font-semibold text-[#4B5563]">Rentang Waktu:</label>
                        <select name="filter" id="filter" onchange="this.form.submit()"
                                class="px-3 py-1.5 text-xs font-semibold border border-[#E5E7EB] rounded-xl bg-[#FAFBFC] text-[#111827] focus:bg-white focus:border-[#1B6B2F] outline-none transition">
                            <option value="">Semua Waktu</option>
                            <option value="daily" {{ request('filter') === 'daily' ? 'selected' : '' }}>Hari Ini</option>
                            <option value="weekly" {{ request('filter') === 'weekly' ? 'selected' : '' }}>Minggu Ini</option>
                            <option value="monthly" {{ request('filter') === 'monthly' ? 'selected' : '' }}>Bulan Ini</option>
                            <option value="yearly" {{ request('filter') === 'yearly' ? 'selected' : '' }}>Tahun Ini</option>
                        </select>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-xs text-[#111827]">
                        <thead class="bg-[#FAFBFC] border-b border-[#E5E7EB] text-[11px] font-bold uppercase tracking-wider text-[#6B7280]">
                            <tr>
                                <th class="py-3.5 px-4">Waktu</th>
                                <th class="py-3.5 px-4 text-right">Suhu</th>
                                <th class="py-3.5 px-4 text-right">pH</th>
                                <th class="py-3.5 px-4 text-right">DO</th>
                                <th class="py-3.5 px-4 text-right">Kekeruhan</th>
                                <th class="py-3.5 px-4 text-right">EC</th>
                                <th class="py-3.5 px-4 text-right">TDS</th>
                                <th class="py-3.5 px-4 text-right">ORP</th>
                                <th class="py-3.5 px-4 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody id="sensor-table-tbody" class="divide-y divide-[#F0F1F3]">
                            @forelse ($combinedReadings as $reading)
                                @php $riskTone = $resolveRiskTone($reading->risk_level); @endphp
                                <tr class="hover:bg-[#F9FAFB] transition">
                                    <td class="py-3 px-4 font-mono text-[11px] text-[#4B5563] whitespace-nowrap">
                                        {{ $reading->reading_time ? \Carbon\Carbon::parse($reading->reading_time)->translatedFormat('d M Y, H:i') : '-' }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-semibold whitespace-nowrap">{{ $formatMetric($reading->water_temperature, 1, ' Â°C') }}</td>
                                    <td class="py-3 px-4 text-right font-semibold whitespace-nowrap">{{ $formatMetric($reading->ph, 1) }}</td>
                                    <td class="py-3 px-4 text-right font-semibold whitespace-nowrap">{{ $formatMetric($reading->dissolved_oxygen, 1, ' mg/L') }}</td>
                                    <td class="py-3 px-4 text-right text-[#4B5563] whitespace-nowrap">{{ $formatMetric($reading->turbidity_ntu, 1, ' NTU') }}</td>
                                    <td class="py-3 px-4 text-right text-[#4B5563] whitespace-nowrap">{{ $formatMetric($reading->ec_s_m, 4) }}</td>
                                    <td class="py-3 px-4 text-right text-[#4B5563] whitespace-nowrap">{{ $formatMetric($reading->tds_ppm, 0, ' ppm') }}</td>
                                    <td class="py-3 px-4 text-right text-[#4B5563] whitespace-nowrap">{{ $formatMetric($reading->orp_mv, 0, ' mV') }}</td>
                                    <td class="py-3 px-4 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $riskTone['class'] }}">
                                            {{ $riskTone['label'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="py-14 text-center text-[#9CA3AF]">
                                        <i class="fa-solid fa-chart-line text-2xl mb-2 text-[#D1D5DB] block"></i>
                                        Belum ada data pembacaan sensor untuk perangkat ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($combinedReadings->hasPages())
                    <div class="px-5 py-4 border-t border-[#E5E7EB] bg-[#FAFBFC]">
                        {{ $combinedReadings->onEachSide(1)->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>

    {{-- Modal Edit Perangkat --}}
    <div id="modal-show-edit-device" tabindex="-1" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm p-4 flex items-center justify-center min-h-screen">
        <div class="relative w-full max-w-md bg-white rounded-2xl border border-[#E5E7EB] shadow-xl my-auto overflow-hidden">
            <form action="{{ route('devices.update', $device) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="flex items-center justify-between px-5 py-4 border-b border-[#E5E7EB] bg-[#FAFBFC]">
                    <div>
                        <h3 class="text-sm font-bold text-[#111827] m-0">Edit Perangkat</h3>
                        <span class="font-mono text-[11px] text-[#6B7280]">Kode: {{ $device->device_code }}</span>
                    </div>
                    <button type="button" onclick="closeShowEditModal()" class="text-[#6B7280] hover:text-[#111827] bg-transparent border-0 p-1 cursor-pointer" aria-label="Tutup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="p-5 space-y-4">
                    <div>
                        <label for="show-edit-name" class="block text-xs font-bold text-[#374151] mb-1.5">Nama Perangkat <span class="text-red-500">*</span></label>
                        <input type="text" id="show-edit-name" name="name" value="{{ old('name', $device->name) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 text-sm outline-none transition">
                    </div>

                    <div>
                        <label for="show-edit-location" class="block text-xs font-bold text-[#374151] mb-1.5">Lokasi</label>
                        <input type="text" id="show-edit-location" name="location" value="{{ old('location', $device->location) }}" placeholder="Contoh: Waduk Cirata Blok A-4"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 text-sm outline-none transition">
                    </div>

                    <div>
                        <label for="show-edit-description" class="block text-xs font-bold text-[#374151] mb-1.5">Deskripsi</label>
                        <textarea id="show-edit-description" name="description" rows="3"
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 text-sm outline-none transition resize-none">{{ old('description', $device->description) }}</textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 px-5 py-3.5 border-t border-[#F0F1F3] bg-[#FAFBFC]">
                    <button type="button" onclick="closeShowEditModal()" class="px-4 py-2 rounded-xl border border-[#E5E7EB] bg-white text-[#4B5563] font-semibold text-xs hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1B6B2F] hover:bg-[#14532D] text-white font-semibold text-xs transition">
                        <i class="fa-solid fa-check"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus Perangkat --}}
    <div id="modal-show-delete-device" tabindex="-1" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm p-4 flex items-center justify-center min-h-screen">
        <div class="relative w-full max-w-sm bg-white rounded-2xl border border-[#E5E7EB] shadow-xl p-6 text-center">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-red-50 text-red-600 mb-3 border border-red-100">
                <i class="fa-solid fa-triangle-exclamation text-xl"></i>
            </span>
            <h3 class="text-base font-bold text-[#111827] mb-1.5">Hapus Perangkat?</h3>
            <p class="text-xs text-[#4B5563] mb-5 leading-relaxed">
                Anda yakin ingin menghapus <strong class="text-[#111827]">{{ $device->name }}</strong> (<span class="font-mono">{{ $device->device_code }}</span>)? Seluruh riwayat data sensor perangkat ini akan terhapus permanen.
            </p>

            <form method="POST" action="{{ route('devices.destroy', $device) }}">
                @csrf
                @method('DELETE')
                <div class="flex items-center justify-center gap-2.5">
                    <button type="button" onclick="closeShowDeleteModal()" class="flex-1 px-4 py-2.5 rounded-xl border border-[#E5E7EB] bg-white text-[#4B5563] font-semibold text-xs hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-semibold text-xs transition">
                        <i class="fa-regular fa-trash-can"></i>
                        <span>Ya, Hapus</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        window.deviceCharts = window.deviceCharts || {};

        function safeNum(v) { return v == null ? null : parseFloat(v); }

        function buildLineChart(config) {
            const canvas = document.getElementById(config.id);
            if (!canvas || typeof Chart === 'undefined') return null;

            const ctx = canvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 150);
            gradient.addColorStop(0, config.fillTop);
            gradient.addColorStop(1, 'rgba(255,255,255,0)');

            const instance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: config.labels,
                    datasets: [{
                        label: config.label,
                        data: config.data.map(safeNum),
                        borderColor: config.borderColor,
                        backgroundColor: gradient,
                        borderWidth: 2,
                        pointRadius: 2.5,
                        pointHoverRadius: 4.5,
                        pointBackgroundColor: '#FFFFFF',
                        pointBorderColor: config.borderColor,
                        fill: true,
                        tension: 0.35
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    interaction: { intersect: false, mode: 'index' },
                    plugins: {
                        legend: { display: false },
                        tooltip: { backgroundColor: '#111827', padding: 9, displayColors: false }
                    },
                    scales: {
                        x: { display: false },
                        y: {
                            beginAtZero: config.beginAtZero ?? true,
                            min: config.min,
                            max: config.max,
                            ticks: { color: '#6B7280', font: { size: 10 } },
                            grid: { color: 'rgba(17, 24, 39, 0.06)' }
                        }
                    }
                }
            });

            window.deviceCharts[config.id] = instance;
            return instance;
        }

        const labelsBasic = @json($chartLama->pluck('reading_time')->map(fn($t) => \Carbon\Carbon::parse($t)->format('H:i')));
        const labelsQuality = @json($chartBaru->pluck('reading_time')->map(fn($t) => \Carbon\Carbon::parse($t)->format('H:i')));

        buildLineChart({ id: 'tempChart', labels: labelsBasic, data: @json($chartLama->pluck('water_temperature')), label: 'Suhu Air (Â°C)', borderColor: '#EF4444', fillTop: 'rgba(239,68,68,0.16)' });
        buildLineChart({ id: 'phChart', labels: labelsBasic, data: @json($chartLama->pluck('ph')), label: 'Kadar pH', borderColor: '#0284C7', fillTop: 'rgba(2,132,199,0.16)', beginAtZero: false, min: 0, max: 14 });
        buildLineChart({ id: 'doChart', labels: labelsBasic, data: @json($chartLama->pluck('dissolved_oxygen')), label: 'Oksigen Terlarut (mg/L)', borderColor: '#1B6B2F', fillTop: 'rgba(10,182,0,0.16)' });
        buildLineChart({ id: 'turbidityChart', labels: labelsQuality, data: @json($chartBaru->pluck('turbidity_ntu')), label: 'Kekeruhan (NTU)', borderColor: '#F59E0B', fillTop: 'rgba(245,158,11,0.16)' });
        buildLineChart({ id: 'ecChart', labels: labelsQuality, data: @json($chartBaru->pluck('ec_s_m')), label: 'Konduktivitas (S/m)', borderColor: '#8B5CF6', fillTop: 'rgba(139,92,246,0.16)' });
        buildLineChart({ id: 'tdsChart', labels: labelsQuality, data: @json($chartBaru->pluck('tds_ppm')), label: 'Padatan Terlarut (ppm)', borderColor: '#EC4899', fillTop: 'rgba(236,72,153,0.16)' });
        buildLineChart({ id: 'tdsEcModChart', labels: labelsQuality, data: @json($chartBaru->pluck('tds_ec_mod')), label: 'TDS Modifikasi (mg/L)', borderColor: '#0EA5E9', fillTop: 'rgba(14,165,233,0.16)' });
        buildLineChart({ id: 'orpChart', labels: labelsQuality, data: @json($chartBaru->pluck('orp_mv')), label: 'Redoks ORP (mV)', borderColor: '#4B5563', fillTop: 'rgba(75,85,99,0.16)', beginAtZero: false });

        function pushChartPoint(chartId, label, value) {
            const chart = window.deviceCharts?.[chartId];
            if (!chart || value == null || isNaN(value)) return;
            chart.data.labels.push(label);
            chart.data.datasets[0].data.push(parseFloat(value));
            if (chart.data.labels.length > 25) {
                chart.data.labels.shift();
                chart.data.datasets[0].data.shift();
            }
            chart.update('none');
        }

        function showRealtimeToast(msg) {
            let container = document.getElementById('realtime-toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'realtime-toast-container';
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

        function handleLiveTelemetry(data) {
            if (!data || !data.reading) return;
            const reading = data.reading;
            const wqi = data.wqi || null;
            const fmt = (val, dec = 1, suf = '') => val == null ? '--' : parseFloat(val).toFixed(dec) + suf;

            const badge = document.getElementById('device-status-badge');
            const badgeText = document.getElementById('device-status-text');
            if (badge && badgeText) {
                badge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold border bg-[#ECFDF5] text-[#15803D] border-[#BBF7D0]';
                badgeText.textContent = 'Aktif';
            }

            const setVal = (id, html) => { const el = document.getElementById(id); if (el) el.innerHTML = html; };
            if (reading.water_temperature != null) setVal('val-water-temp', `${fmt(reading.water_temperature, 1)} <small class="text-sm font-semibold text-[#6B7280]">Â°C</small>`);
            if (reading.ph != null) setVal('val-ph', fmt(reading.ph, 1));
            if (reading.dissolved_oxygen != null) setVal('val-do', `${fmt(reading.dissolved_oxygen, 1)} <small class="text-sm font-semibold text-[#6B7280]">mg/L</small>`);
            if (reading.turbidity_ntu != null) setVal('val-turbidity', `${fmt(reading.turbidity_ntu, 1)} <small class="text-sm font-semibold text-[#6B7280]">NTU</small>`);
            if (reading.ec_s_m != null) setVal('val-ec', `${fmt(reading.ec_s_m, 4)} <small class="text-sm font-semibold text-[#6B7280]">S/m</small>`);
            if (reading.tds_ppm != null) setVal('val-tds', `${Math.round(reading.tds_ppm)} <small class="text-sm font-semibold text-[#6B7280]">ppm</small>`);
            if (reading.tds_ec_mod != null) setVal('val-tds-ec-mod', `${fmt(reading.tds_ec_mod, 1)} <small class="text-sm font-semibold text-[#6B7280]">mg/L</small>`);
            if (reading.orp_mv != null) setVal('val-orp', `${Math.round(reading.orp_mv)} <small class="text-sm font-semibold text-[#6B7280]">mV</small>`);

            const nowTime = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            const heroSync = document.getElementById('val-hero-last-sync');
            if (heroSync) heroSync.textContent = 'Baru saja (' + nowTime + ')';

            if (wqi) {
                if (wqi.wqi != null) setVal('val-wqi-score', `${wqi.wqi}/100`);
                if (wqi.toxicity_score != null) setVal('val-toxicity-score', `${wqi.toxicity_score}/100`);
                const wqiBadge = document.getElementById('val-wqi-badge');
                if (wqiBadge && wqi.category_label) wqiBadge.textContent = wqi.category_label;
            }

            pushChartPoint('tempChart', nowTime, reading.water_temperature);
            pushChartPoint('phChart', nowTime, reading.ph);
            pushChartPoint('doChart', nowTime, reading.dissolved_oxygen);
            pushChartPoint('turbidityChart', nowTime, reading.turbidity_ntu);
            pushChartPoint('ecChart', nowTime, reading.ec_s_m);
            pushChartPoint('tdsChart', nowTime, reading.tds_ppm);
            pushChartPoint('tdsEcModChart', nowTime, reading.tds_ec_mod);
            pushChartPoint('orpChart', nowTime, reading.orp_mv);

            const totalEl = document.getElementById('val-total-readings');
            if (totalEl) {
                const nextTotal = parseInt(totalEl.textContent.replace(/\D/g, '') || '0', 10) + 1;
                totalEl.textContent = new Intl.NumberFormat('id-ID').format(nextTotal);
            }

            const tbody = document.getElementById('sensor-table-tbody');
            if (tbody) {
                const tr = document.createElement('tr');
                tr.className = 'bg-[#ECFDF5]/40';
                tr.innerHTML = `
                    <td class="py-3 px-4 font-mono text-[11px] text-[#15803D] font-semibold whitespace-nowrap">Baru saja (${nowTime})</td>
                    <td class="py-3 px-4 text-right font-semibold whitespace-nowrap">${fmt(reading.water_temperature, 1, ' Â°C')}</td>
                    <td class="py-3 px-4 text-right font-semibold whitespace-nowrap">${fmt(reading.ph, 1)}</td>
                    <td class="py-3 px-4 text-right font-semibold whitespace-nowrap">${fmt(reading.dissolved_oxygen, 1, ' mg/L')}</td>
                    <td class="py-3 px-4 text-right text-[#4B5563] whitespace-nowrap">${fmt(reading.turbidity_ntu, 1, ' NTU')}</td>
                    <td class="py-3 px-4 text-right text-[#4B5563] whitespace-nowrap">${fmt(reading.ec_s_m, 4)}</td>
                    <td class="py-3 px-4 text-right text-[#4B5563] whitespace-nowrap">${reading.tds_ppm != null ? Math.round(reading.tds_ppm) + ' ppm' : '--'}</td>
                    <td class="py-3 px-4 text-right text-[#4B5563] whitespace-nowrap">${reading.orp_mv != null ? Math.round(reading.orp_mv) + ' mV' : '--'}</td>
                    <td class="py-3 px-4 text-center whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#ECFDF5] text-[#15803D] border border-[#BBF7D0]">Terbaru</span>
                    </td>
                `;
                tbody.prepend(tr);
            }

            showRealtimeToast(`Data sensor baru diterima (Suhu ${fmt(reading.water_temperature, 1)}Â°C, pH ${fmt(reading.ph, 1)}, DO ${fmt(reading.dissolved_oxygen, 1)} mg/L)`);
        }

        function initEchoListener() {
            const connect = () => {
                if (window.Echo) {
                    window.Echo.channel('telemetry.device.{{ $device->id }}')
                        .listen('.TelemetryReceived', (data) => handleLiveTelemetry(data));
                } else {
                    setTimeout(connect, 1000);
                }
            };
            connect();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initEchoListener);
        } else {
            initEchoListener();
        }

        function copyDeviceCodeShow(code, btn) {
            navigator.clipboard.writeText(code).then(() => {
                const icon = btn.querySelector('i');
                if (icon) {
                    icon.className = 'fa-solid fa-check text-[#1B6B2F] text-xs';
                    setTimeout(() => { icon.className = 'fa-regular fa-copy text-xs'; }, 2000);
                }
            }).catch(err => alert('Gagal menyalin kode: ' + err));
        }

        function openShowEditModal() {
            document.getElementById('modal-show-edit-device')?.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeShowEditModal() {
            document.getElementById('modal-show-edit-device')?.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        function confirmShowDelete() {
            document.getElementById('modal-show-delete-device')?.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeShowDeleteModal() {
            document.getElementById('modal-show-delete-device')?.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        ['modal-show-edit-device', 'modal-show-delete-device'].forEach(id => {
            const modal = document.getElementById(id);
            if (modal) {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        modal.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');
                    }
                });
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeShowEditModal();
                closeShowDeleteModal();
            }
        });
    </script>
</x-app-layout>
