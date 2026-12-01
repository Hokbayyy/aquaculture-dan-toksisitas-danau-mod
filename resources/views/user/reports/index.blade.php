<x-app-layout>
    <x-slot name="title">Laporan & Ekspor Data â€” AquaSmart Monitor</x-slot>

    <div class="py-7" x-data="{ range: '{{ $range }}' }">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 space-y-6">

            {{-- Header Halaman & Tombol Ekspor (Gaya Referensi CoE STAS-RG) --}}
            <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 sm:p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>Riwayat & Ekspor Telemetri</span>
                        </span>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-[#111827] leading-tight mt-2.5 mb-0">
                            Laporan & Ekspor Data
                        </h1>
                        <p class="text-xs sm:text-sm text-[#6B7280] mt-1 mb-0">
                            Saring riwayat pembacaan sensor berdasarkan perangkat atau periode, lalu unduh sebagai CSV, Excel, atau PDF.
                        </p>
                    </div>

                    <div class="flex items-center gap-2 flex-wrap">
                        <a href="{{ route('user.reports.export.csv', request()->all()) }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-[#F8FAF9] border border-[#D8E2DD] text-[#374151] text-xs font-semibold transition">
                            <i class="fa-solid fa-file-csv text-[#1B6B2F]"></i>
                            <span>Unduh CSV</span>
                        </a>

                        <a href="{{ route('user.reports.export.excel', request()->all()) }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-[#F8FAF9] border border-[#D8E2DD] text-[#374151] text-xs font-semibold transition">
                            <i class="fa-solid fa-file-excel text-emerald-600"></i>
                            <span>Unduh Excel</span>
                        </a>

                        <a href="{{ route('user.reports.print-pdf', request()->all()) }}"
                           target="_blank"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#1B6B2F] hover:bg-[#14532D] text-white text-xs sm:text-sm font-bold shadow-xs transition">
                            <i class="fa-solid fa-file-pdf text-xs"></i>
                            <span>Cetak PDF</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- 1. Filter Periode & Perangkat --}}
            <div class="bg-white rounded-2xl border border-[#E5ECE9] shadow-xs p-5">
                <form method="GET" action="{{ route('user.reports') }}" class="space-y-4">
                    <input type="hidden" name="range" x-model="range">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        {{-- Pilihan Cepat Rentang Waktu --}}
                        <div class="flex items-center gap-1.5 flex-wrap">
                            @php
                                $presets = [
                                    '24h' => '24 Jam',
                                    '7d' => '7 Hari',
                                    '30d' => '30 Hari',
                                    'month' => 'Bulan Ini',
                                ];
                            @endphp
                            @foreach ($presets as $key => $label)
                                <a href="{{ route('user.reports', array_merge(request()->except(['range', 'start_date', 'end_date', 'page']), ['range' => $key])) }}"
                                   class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition {{ $range === $key ? 'bg-[#1B6B2F] text-white border-[#1B6B2F]' : 'bg-[#F8FAF9] text-[#4B5563] border-[#E5ECE9] hover:border-[#1B6B2F] hover:text-[#1B6B2F]' }}">
                                    {{ $label }}
                                </a>
                            @endforeach

                            <button type="button"
                                    @click="range = 'custom'"
                                    :class="range === 'custom' ? 'bg-[#1B6B2F] text-white border-[#1B6B2F]' : 'bg-[#F8FAF9] text-[#4B5563] border-[#E5ECE9] hover:border-[#1B6B2F] hover:text-[#1B6B2F]'"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold border transition">
                                <i class="fa-regular fa-calendar text-[11px]"></i>
                                <span>Pilih Tanggal</span>
                            </button>
                        </div>

                        {{-- Pilih Perangkat --}}
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <select name="device_id"
                                    onchange="if(this.form.range.value !== 'custom') this.form.submit()"
                                    class="flex-1 sm:w-64 px-3 py-2 text-xs font-semibold rounded-xl border border-[#D8E2DD] bg-[#F8FAF9] text-[#111827] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition">
                                <option value="">Semua Perangkat ({{ $devices->count() }})</option>
                                @foreach ($devices as $d)
                                    <option value="{{ $d->id }}" {{ $selectedDeviceId == $d->id ? 'selected' : '' }}>
                                        {{ $d->name }} ({{ $d->device_code }})
                                    </option>
                                @endforeach
                            </select>

                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1B6B2F] hover:bg-[#14532D] text-white text-xs font-semibold transition flex-shrink-0">
                                <i class="fa-solid fa-filter text-[11px]"></i>
                                <span>Terapkan</span>
                            </button>
                        </div>
                    </div>

                    {{-- Input Tanggal Kustom --}}
                    <div x-show="range === 'custom'"
                         x-transition
                         style="{{ $range === 'custom' ? '' : 'display: none;' }}"
                         class="pt-4 border-t border-[#EEF2F0] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 items-end">
                        <div>
                            <label class="block text-xs font-bold text-[#374151] mb-1.5">Tanggal Mulai</label>
                            <input type="date"
                                   name="start_date"
                                   value="{{ $startDate }}"
                                   class="w-full px-3.5 py-2 text-xs rounded-xl border border-[#D8E2DD] bg-[#F8FAF9] text-[#111827] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#374151] mb-1.5">Tanggal Selesai</label>
                            <input type="date"
                                   name="end_date"
                                   value="{{ $endDate }}"
                                   class="w-full px-3.5 py-2 text-xs rounded-xl border border-[#D8E2DD] bg-[#F8FAF9] text-[#111827] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition">
                        </div>

                        <div>
                            <button type="submit"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-5 py-2 rounded-xl bg-[#1B6B2F] hover:bg-[#14532D] text-white text-xs font-semibold transition">
                                <i class="fa-solid fa-magnifying-glass text-[11px]"></i>
                                <span>Tampilkan Data</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- 2. 4 Kartu Ringkasan Statistik (Ikon & Badge Pastel) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-[#E5ECE9] shadow-xs p-5 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Total Data</span>
                        <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center">
                            <i class="fa-solid fa-database text-xs"></i>
                        </span>
                    </div>
                    <strong class="block text-2xl sm:text-3xl font-extrabold text-[#111827] mt-2.5 mb-2">{{ number_format($summary['total_readings']) }}</strong>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700">{{ $dates['label'] ?? 'Periode terpilih' }}</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5ECE9] shadow-xs p-5 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Rata-rata WQI</span>
                        <span class="w-9 h-9 rounded-xl bg-cyan-50 text-cyan-600 border border-cyan-100 flex items-center justify-center">
                            <i class="fa-solid fa-droplet text-xs"></i>
                        </span>
                    </div>
                    <div class="flex items-baseline gap-2 mt-2.5 mb-2">
                        <strong class="text-2xl sm:text-3xl font-extrabold text-[#111827]">
                            {{ $summary['wqi']['has_data'] ? $summary['wqi']['wqi'] : '--' }}
                        </strong>
                        @if($summary['wqi']['has_data'])
                            <span class="text-xs font-bold text-emerald-700">{{ $summary['wqi']['category_label'] }}</span>
                        @endif
                    </div>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-cyan-50 text-cyan-700">
                            Toksisitas: {{ $summary['wqi']['has_data'] ? $summary['wqi']['toxicity_score'] : '--' }}/100
                        </span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5ECE9] shadow-xs p-5 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Rata-rata Oksigen</span>
                        <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center">
                            <i class="fa-solid fa-wind text-xs"></i>
                        </span>
                    </div>
                    <strong class="block text-2xl sm:text-3xl font-extrabold text-[#111827] mt-2.5 mb-2">
                        {{ $summary['avg_do'] !== null ? number_format($summary['avg_do'], 2) : '--' }}
                        <span class="text-sm font-semibold text-[#6B7280]">mg/L</span>
                    </strong>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-sky-50 text-sky-700">
                            Terendah: {{ $summary['min_do'] !== null ? number_format($summary['min_do'], 1) . ' mg/L' : '-' }}
                        </span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5ECE9] shadow-xs p-5 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Rata-rata Suhu & pH</span>
                        <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center">
                            <i class="fa-solid fa-temperature-half text-xs"></i>
                        </span>
                    </div>
                    <strong class="block text-2xl sm:text-3xl font-extrabold text-[#111827] mt-2.5 mb-2">
                        {{ $summary['avg_temp'] !== null ? number_format($summary['avg_temp'], 1) . 'Â°C' : '--' }}
                        <span class="text-sm font-semibold text-[#6B7280]">/ pH {{ $summary['avg_ph'] !== null ? number_format($summary['avg_ph'], 1) : '--' }}</span>
                    </strong>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700">
                            Tertinggi: {{ $summary['max_temp'] !== null ? number_format($summary['max_temp'], 1) . 'Â°C' : '-' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- 3. Tabel Riwayat Data Sensor --}}
            <div class="bg-white rounded-2xl border border-[#E5ECE9] shadow-xs overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#EEF2F0] bg-[#F8FAF9] flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-bold text-[#111827] m-0">Riwayat Data Sensor</h2>
                        <p class="text-xs text-[#6B7280] mt-0.5 mb-0">
                            Menampilkan {{ $readings->firstItem() ?? 0 }}â€“{{ $readings->lastItem() ?? 0 }} dari {{ number_format($readings->total()) }} data.
                        </p>
                    </div>

                    <span class="text-xs font-semibold text-[#6B7280]">
                        Halaman {{ $readings->currentPage() }} dari {{ $readings->lastPage() }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-xs text-[#111827]">
                        <thead class="bg-[#FAFBFC] border-b border-[#E5E7EB] text-[11px] font-bold uppercase tracking-wider text-[#6B7280]">
                            <tr>
                                <th class="py-3.5 px-4">Waktu</th>
                                <th class="py-3.5 px-4">Perangkat</th>
                                <th class="py-3.5 px-4 text-center">WQI</th>
                                <th class="py-3.5 px-4 text-center">Status</th>
                                <th class="py-3.5 px-4 text-right">DO (mg/L)</th>
                                <th class="py-3.5 px-4 text-right">pH</th>
                                <th class="py-3.5 px-4 text-right">Suhu (Â°C)</th>
                                <th class="py-3.5 px-4 text-right">Kekeruhan (NTU)</th>
                                <th class="py-3.5 px-4 text-right">ORP (mV)</th>
                                <th class="py-3.5 px-4 text-right">TDS (ppm)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0F1F3]">
                            @forelse ($readings as $r)
                                @php
                                    $wqi = $r->wqi_evaluation;
                                @endphp
                                <tr class="hover:bg-[#F9FAFB] transition">
                                    <td class="py-3.5 px-4 font-mono text-[11px] text-[#4B5563] whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($r->reading_time ?? $r->created_at)->translatedFormat('d M Y, H:i') }}
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-[#111827] whitespace-nowrap">
                                        {{ $r->device->name ?? '-' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center font-bold {{ ($wqi['wqi'] ?? 0) >= 80 ? 'text-[#1B6B2F]' : (($wqi['wqi'] ?? 0) >= 50 ? 'text-amber-600' : 'text-red-600') }}">
                                        {{ $wqi['wqi'] ?? '--' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $wqi['badge_class'] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ $wqi['category_label'] ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-semibold {{ $r->dissolved_oxygen !== null && $r->dissolved_oxygen < 3.0 ? 'text-red-600 font-bold' : 'text-[#111827]' }}">
                                        {{ $r->dissolved_oxygen !== null ? number_format($r->dissolved_oxygen, 2) : '--' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-semibold {{ $r->ph !== null && ($r->ph < 6.5 || $r->ph > 8.5) ? 'text-amber-600' : 'text-[#111827]' }}">
                                        {{ $r->ph !== null ? number_format($r->ph, 2) : '--' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right text-[#4B5563]">
                                        {{ $r->water_temperature !== null ? number_format($r->water_temperature, 1) : '--' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right text-[#4B5563]">
                                        {{ $r->turbidity_ntu !== null ? number_format($r->turbidity_ntu, 1) : '--' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right text-[#4B5563]">
                                        {{ $r->orp_mv !== null ? number_format($r->orp_mv, 0) : '--' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right text-[#4B5563]">
                                        {{ $r->tds_ppm !== null ? number_format($r->tds_ppm, 0) : '--' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="py-14 text-center text-[#9CA3AF] text-xs">
                                        <i class="fa-solid fa-inbox text-2xl mb-2 text-[#D1D5DB] block"></i>
                                        Tidak ada data sensor yang sesuai dengan filter periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($readings->hasPages())
                    <div class="px-5 py-4 border-t border-[#E5E7EB] bg-[#FAFBFC]">
                        {{ $readings->appends(request()->all())->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
