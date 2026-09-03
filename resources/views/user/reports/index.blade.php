<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-2xl font-bold text-[#111827] tracking-tight flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#0AB600] text-white text-sm font-semibold">
                        <i class="fa-solid fa-file-export"></i>
                    </span>
                    {{ __('ui.reports_and_export') }}
                </h1>
                <p class="text-xs text-[#4B5563] mt-1">
                    {{ __('ui.reports_desc') }}
                </p>
            </div>

            <!-- Quick Export Action Buttons conforming to DESIGN.md -->
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('user.reports.export.csv', request()->all()) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white border border-[#E5E7EB] text-[#111827] text-xs font-semibold hover:border-[#D1D5DB] transition-all">
                    <i class="fa-solid fa-file-csv text-[#0AB600]"></i>
                    <span>Export CSV</span>
                </a>

                <a href="{{ route('user.reports.export.excel', request()->all()) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white border border-[#E5E7EB] text-[#111827] text-xs font-semibold hover:border-[#D1D5DB] transition-all">
                    <i class="fa-solid fa-file-excel text-[#089A00]"></i>
                    <span>Export Excel</span>
                </a>

                <a href="{{ route('user.reports.print-pdf', request()->all()) }}" target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#0AB600] hover:bg-[#089A00] text-white text-xs font-semibold transition-all">
                    <i class="fa-solid fa-file-pdf"></i>
                    <span>{{ __('ui.print_pdf_report') }}</span>
                </a>
            </div>
        </div>
    </x-slot>

    <style>
        .aq-filter-pill {
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 0.78rem;
            font-weight: 600;
            border: 1px solid #E5E7EB;
            background: #FFFFFF;
            color: #4B5563;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .aq-filter-pill:hover {
            border-color: #0AB600;
            color: #089A00;
            background: rgba(10, 182, 0, 0.07);
        }

        .aq-filter-pill.active {
            background: #0AB600;
            color: #FFFFFF;
            border-color: #0AB600;
        }
    </style>

    <div class="py-6 sm:py-8 bg-[#F8F9FA]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- 1. Filter Control Panel -->
            <div class="bg-white rounded-2xl p-5 border border-[#E5E7EB]">
                <form method="GET" action="{{ route('user.reports') }}" class="space-y-4">
                    <div class="flex items-center justify-between flex-wrap gap-3 pb-3 border-b border-[#E5E7EB]">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#9CA3AF]">
                            <i class="fa-solid fa-filter mr-1.5 text-[#0AB600]"></i>{{ __('ui.filter_data') }}
                        </span>

                        <!-- Quick Range Pills -->
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <a href="{{ route('user.reports', array_merge(request()->except(['range', 'start_date', 'end_date', 'page']), ['range' => '24h'])) }}"
                               class="aq-filter-pill {{ $range === '24h' ? 'active' : '' }}">
                                24 Jam
                            </a>
                            <a href="{{ route('user.reports', array_merge(request()->except(['range', 'start_date', 'end_date', 'page']), ['range' => '7d'])) }}"
                                class="aq-filter-pill {{ $range === '7d' ? 'active' : '' }}">
                                7 Hari
                            </a>
                            <a href="{{ route('user.reports', array_merge(request()->except(['range', 'start_date', 'end_date', 'page']), ['range' => '30d'])) }}"
                               class="aq-filter-pill {{ $range === '30d' ? 'active' : '' }}">
                                30 Hari
                            </a>
                            <a href="{{ route('user.reports', array_merge(request()->except(['range', 'start_date', 'end_date', 'page']), ['range' => 'month'])) }}"
                               class="aq-filter-pill {{ $range === 'month' ? 'active' : '' }}">
                                Bulan Ini
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <!-- Station Selector -->
                        <div>
                            <label class="block text-xs font-semibold text-[#4B5563] mb-1">{{ __('ui.station_or_device') }}</label>
                            <select name="device_id" class="w-full text-xs rounded-lg border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-1 focus:ring-[#0AB600] font-medium text-[#111827]">
                                <option value="">{{ __('ui.all_stations') }} ({{ $devices->count() }})</option>
                                @foreach ($devices as $d)
                                    <option value="{{ $d->id }}" {{ $selectedDeviceId == $d->id ? 'selected' : '' }}>
                                        {{ $d->name }} ({{ $d->device_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Range Mode -->
                        <div>
                            <label class="block text-xs font-semibold text-[#4B5563] mb-1">{{ __('ui.time_range') }}</label>
                            <select name="range" class="w-full text-xs rounded-lg border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-1 focus:ring-[#0AB600] font-medium text-[#111827]" id="rangeSelector" onchange="toggleCustomDates(this.value)">
                                <option value="24h" {{ $range === '24h' ? 'selected' : '' }}>24 Jam Terakhir</option>
                                <option value="7d" {{ $range === '7d' ? 'selected' : '' }}>7 Hari Terakhir</option>
                                <option value="30d" {{ $range === '30d' ? 'selected' : '' }}>30 Hari Terakhir</option>
                                <option value="month" {{ $range === 'month' ? 'selected' : '' }}>Bulan Berjalan</option>
                                <option value="custom" {{ $range === 'custom' ? 'selected' : '' }}>Kustom Rentang Tanggal</option>
                            </select>
                        </div>

                        <!-- Start Date -->
                        <div id="startDateGroup">
                            <label class="block text-xs font-semibold text-[#4B5563] mb-1">{{ __('ui.start_date') }}</label>
                            <input type="date" name="start_date" value="{{ $startDate }}" class="w-full text-xs rounded-lg border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-1 focus:ring-[#0AB600] text-[#111827]">
                        </div>

                        <!-- End Date -->
                        <div id="endDateGroup">
                            <label class="block text-xs font-semibold text-[#4B5563] mb-1">{{ __('ui.end_date') }}</label>
                            <div class="flex gap-2">
                                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full text-xs rounded-lg border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-1 focus:ring-[#0AB600] text-[#111827]">
                                <button type="submit" class="px-4 py-2 bg-[#0AB600] hover:bg-[#089A00] text-white rounded-lg text-xs font-semibold transition-all flex-shrink-0">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- 2. Statistical Aggregation Metrics Cards (DESIGN.md Tokens) -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB]">
                    <span class="text-[10px] font-bold uppercase text-[#9CA3AF] block tracking-wider">{{ __('ui.total_records') }}</span>
                    <strong class="text-2xl font-bold text-[#111827] mt-1 block">{{ number_format($summary['total_readings']) }}</strong>
                    <span class="text-[11px] text-[#4B5563]">{{ $dates['label'] ?? 'Periode' }}</span>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB]">
                    <span class="text-[10px] font-bold uppercase text-[#9CA3AF] block tracking-wider">Rata-rata WQI</span>
                    <strong class="text-2xl font-bold text-[#0AB600] mt-1 block">
                        {{ $summary['wqi']['has_data'] ? $summary['wqi']['wqi'] : '--' }}
                    </strong>
                    <span class="text-[11px] font-semibold text-[#0AB600]">
                        {{ $summary['wqi']['has_data'] ? $summary['wqi']['category_label'] : '-' }}
                    </span>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB]">
                    <span class="text-[10px] font-bold uppercase text-[#9CA3AF] block tracking-wider">Skor Toksisitas</span>
                    <strong class="text-2xl font-bold {{ $summary['wqi']['toxicity_score'] > 50 ? 'text-[#EF4444]' : 'text-[#111827]' }} mt-1 block">
                        {{ $summary['wqi']['has_data'] ? $summary['wqi']['toxicity_score'] : '--' }}
                    </strong>
                    <span class="text-[11px] text-[#4B5563]">Skala 0-100</span>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB]">
                    <span class="text-[10px] font-bold uppercase text-[#9CA3AF] block tracking-wider">Rata-rata DO</span>
                    <strong class="text-2xl font-bold text-[#111827] mt-1 block">
                        {{ $summary['avg_do'] !== null ? number_format($summary['avg_do'], 2) : '--' }}
                    </strong>
                    <span class="text-[11px] text-[#4B5563]">mg/L (Min: {{ $summary['min_do'] !== null ? number_format($summary['min_do'], 1) : '-' }})</span>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB]">
                    <span class="text-[10px] font-bold uppercase text-[#9CA3AF] block tracking-wider">Rata-rata pH</span>
                    <strong class="text-2xl font-bold text-[#111827] mt-1 block">
                        {{ $summary['avg_ph'] !== null ? number_format($summary['avg_ph'], 2) : '--' }}
                    </strong>
                    <span class="text-[11px] text-[#4B5563]">Kadar Asam-Basa</span>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-[#E5E7EB]">
                    <span class="text-[10px] font-bold uppercase text-[#9CA3AF] block tracking-wider">Rata-rata Suhu</span>
                    <strong class="text-2xl font-bold text-[#111827] mt-1 block">
                        {{ $summary['avg_temp'] !== null ? number_format($summary['avg_temp'], 1) : '--' }}°C
                    </strong>
                    <span class="text-[11px] text-[#4B5563]">Maks: {{ $summary['max_temp'] !== null ? number_format($summary['max_temp'], 1) : '-' }}°C</span>
                </div>
            </div>

            <!-- 3. Telemetry Log Table -->
            <div class="bg-white rounded-2xl border border-[#E5E7EB] overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-[#E5E7EB] flex items-center justify-between flex-wrap gap-2">
                    <div>
                        <h2 class="text-base font-bold text-[#111827] tracking-tight m-0">
                            {{ __('ui.sensor_telemetry_history') }}
                        </h2>
                        <p class="text-xs text-[#4B5563] mt-0.5">
                            Menampilkan {{ $readings->firstItem() ?? 0 }} - {{ $readings->lastItem() ?? 0 }} dari total {{ number_format($readings->total()) }} data terfilter.
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="text-xs text-[#9CA3AF]">
                            Halaman {{ $readings->currentPage() }} dari {{ $readings->lastPage() }}
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-[#111827]">
                        <thead class="bg-[#FAFBFC] border-b border-[#E5E7EB] text-[11px] font-bold uppercase tracking-wider text-[#4B5563]">
                            <tr>
                                <th class="py-3 px-4">Waktu</th>
                                <th class="py-3 px-4">Stasiun</th>
                                <th class="py-3 px-4 text-center">WQI</th>
                                <th class="py-3 px-4 text-center">Status Mutu</th>
                                <th class="py-3 px-4 text-right">DO (mg/L)</th>
                                <th class="py-3 px-4 text-right">pH</th>
                                <th class="py-3 px-4 text-right">Suhu (°C)</th>
                                <th class="py-3 px-4 text-right">Turbidity (NTU)</th>
                                <th class="py-3 px-4 text-right">ORP (mV)</th>
                                <th class="py-3 px-4 text-right">TDS (ppm)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0F1F3]">
                            @forelse ($readings as $r)
                                @php
                                    $wqi = $r->wqi_evaluation;
                                @endphp
                                <tr class="hover:bg-[#FAFBFC] transition-colors">
                                    <td class="py-3 px-4 font-mono text-[11px] text-[#4B5563] whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($r->reading_time ?? $r->created_at)->format('Y-m-d H:i:s') }}
                                    </td>
                                    <td class="py-3 px-4 font-semibold text-[#111827] whitespace-nowrap">
                                        {{ $r->device->name ?? '-' }}
                                    </td>
                                    <td class="py-3 px-4 text-center font-bold {{ ($wqi['wqi'] ?? 0) >= 80 ? 'text-[#0AB600]' : (($wqi['wqi'] ?? 0) >= 50 ? 'text-[#F59E0B]' : 'text-[#EF4444]') }}">
                                        {{ $wqi['wqi'] ?? '--' }}
                                    </td>
                                    <td class="py-3 px-4 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ $wqi['badge_class'] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ $wqi['category_label'] ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right font-semibold {{ $r->dissolved_oxygen < 3.0 ? 'text-[#EF4444] font-bold' : 'text-[#111827]' }}">
                                        {{ number_format($r->dissolved_oxygen, 2) }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-semibold {{ ($r->ph < 6.5 || $r->ph > 8.5) ? 'text-[#F59E0B]' : 'text-[#111827]' }}">
                                        {{ number_format($r->ph, 2) }}
                                    </td>
                                    <td class="py-3 px-4 text-right text-[#4B5563]">
                                        {{ number_format($r->water_temperature, 1) }}
                                    </td>
                                    <td class="py-3 px-4 text-right text-[#4B5563]">
                                        {{ number_format($r->turbidity_ntu, 1) }}
                                    </td>
                                    <td class="py-3 px-4 text-right text-[#4B5563]">
                                        {{ number_format($r->orp_mv, 0) }}
                                    </td>
                                    <td class="py-3 px-4 text-right text-[#4B5563]">
                                        {{ number_format($r->tds_ppm, 0) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="py-12 text-center text-[#9CA3AF] text-xs">
                                        <i class="fa-solid fa-inbox text-3xl mb-2 text-[#D1D5DB] block"></i>
                                        Tidak ada data sensor yang sesuai dengan filter periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($readings->hasPages())
                    <div class="p-4 border-t border-[#E5E7EB] bg-[#FAFBFC]">
                        {{ $readings->appends(request()->all())->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
