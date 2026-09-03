<x-app-layout>
    <x-slot name="title">{{ __('guide.page_title') }} — AquaSmart Monitor</x-slot>

    <style>
        .guide-page {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: #111827;
        }

        .guide-hero {
            background: linear-gradient(135deg, #0F1A12 0%, #132A18 50%, #0D2414 100%);
            border: 1px solid rgba(10, 182, 0, 0.25);
            border-radius: 28px;
            padding: 2.25rem 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .guide-hero::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(10, 182, 0, 0.18) 0%, transparent 70%);
            pointer-events: none;
        }

        .guide-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.2s ease;
        }

        .guide-card:hover {
            border-color: #D1D5DB;
        }

        .guide-nav-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 999px;
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            color: #4B5563;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .guide-nav-pill:hover,
        .guide-nav-pill.active {
            background: rgba(10, 182, 0, 0.08);
            border-color: rgba(10, 182, 0, 0.25);
            color: #0AB600;
        }

        .param-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .calc-input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 12px;
            border: 1px solid #E5E7EB;
            background: #FAFBFC;
            font-size: 0.88rem;
            font-weight: 600;
            color: #111827;
            outline: none;
            transition: all 0.2s ease;
        }

        .calc-input:focus {
            background: #FFFFFF;
            border-color: #0AB600;
            box-shadow: 0 0 0 3px rgba(10, 182, 0, 0.12);
        }

        .faq-item {
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            background: #FFFFFF;
            overflow: hidden;
            transition: all 0.2s ease;
        }

        .faq-item:hover {
            border-color: #D1D5DB;
        }
    </style>

    <div class="guide-page py-8">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6">

            {{-- 1. HERO HEADER --}}
            <section class="guide-hero mb-8">
                <div class="relative z-10">
                    <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                        {{ __('guide.title') }}
                    </h1>
                    <p class="text-gray-300 text-sm sm:text-base max-w-3xl mt-2 leading-relaxed">
                        {{ __('guide.subtitle') }}
                    </p>

                    {{-- Quick Search Input with Sharp Icon and Clear Button --}}
                    <div class="mt-6 max-w-2xl relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-white flex items-center pointer-events-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text"
                            id="guideSearch"
                            oninput="filterGuideTopics()"
                            placeholder="{{ __('guide.search_placeholder') }}"
                            class="w-full pl-12 pr-10 py-3.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/25 text-white placeholder-gray-300 text-sm focus:bg-white focus:text-gray-900 focus:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#0AB600] transition-all">
                        <button type="button"
                            id="clearSearchBtn"
                            onclick="clearGuideSearch()"
                            title="Hapus pencarian"
                            class="hidden absolute right-3.5 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-white/20 hover:bg-white/40 text-white flex items-center justify-center text-xs font-bold transition">
                            ✕
                        </button>
                    </div>

                    <div id="searchCounterWrap" class="hidden mt-3 flex items-center gap-2">
                        <span id="searchResultsCount" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#0AB600]/25 text-emerald-300 border border-[#0AB600]/40 text-xs font-bold"></span>
                    </div>

                    {{-- Highlights Bar --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6 pt-6 border-t border-white/10">
                        <div class="flex items-center gap-2.5 text-xs font-semibold text-gray-200">
                            <span class="w-2 h-2 rounded-full bg-[#0AB600]"></span>
                            <span>{{ __('guide.stats_parameters') }}</span>
                        </div>
                        <div class="flex items-center gap-2.5 text-xs font-semibold text-gray-200">
                            <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                            <span>{{ __('guide.stats_sensors') }}</span>
                        </div>
                        <div class="flex items-center gap-2.5 text-xs font-semibold text-gray-200">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            <span>{{ __('guide.stats_species') }}</span>
                        </div>
                        <div class="flex items-center gap-2.5 text-xs font-semibold text-gray-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span>{{ __('guide.stats_sync') }}</span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 2. QUICK NAV TABS (HORIZONTAL SCROLLABLE) --}}
            <div class="flex items-center gap-2 overflow-x-auto pb-4 mb-8 no-scrollbar">
                <a href="#section-overview" class="guide-nav-pill active">
                    <i class="fa-solid fa-network-wired text-xs"></i>
                    <span>{{ __('guide.tab_overview') }}</span>
                </a>
                <a href="#section-parameters" class="guide-nav-pill">
                    <i class="fa-solid fa-droplet text-xs"></i>
                    <span>{{ __('guide.tab_parameters') }}</span>
                </a>
                <a href="#section-hardware" class="guide-nav-pill">
                    <i class="fa-solid fa-microchip text-xs"></i>
                    <span>{{ __('guide.tab_hardware') }}</span>
                </a>
                <a href="#section-feeding" class="guide-nav-pill">
                    <i class="fa-solid fa-fish text-xs"></i>
                    <span>{{ __('guide.tab_feeding') }}</span>
                </a>
                <a href="#section-warning" class="guide-nav-pill">
                    <i class="fa-solid fa-triangle-exclamation text-xs"></i>
                    <span>{{ __('guide.tab_early_warning') }}</span>
                </a>
                <a href="#section-faq" class="guide-nav-pill">
                    <i class="fa-solid fa-circle-question text-xs"></i>
                    <span>{{ __('guide.tab_faq') }}</span>
                </a>
            </div>

            <div class="space-y-10">

                {{-- SECTION 1: ARCHITECTURE & QUICK START --}}
                <section id="section-overview" class="guide-section scroll-mt-24">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-[#0AB600] flex items-center justify-center font-extrabold text-sm border border-emerald-200">1</span>
                        <div>
                            <h2 class="text-xl font-bold text-[#111827]">{{ __('guide.overview_title') }}</h2>
                            <p class="text-xs sm:text-sm text-[#6B7280]">{{ __('guide.overview_desc') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="guide-card">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-base mb-3.5">
                                <i class="fa-solid fa-plus-circle"></i>
                            </div>
                            <h3 class="text-base font-bold text-[#111827] mb-1.5">{{ __('guide.step1_title') }}</h3>
                            <p class="text-xs text-[#6B7280] leading-relaxed">{{ __('guide.step1_desc') }}</p>
                        </div>

                        <div class="guide-card">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#0AB600] flex items-center justify-center text-base mb-3.5">
                                <i class="fa-solid fa-satellite-dish"></i>
                            </div>
                            <h3 class="text-base font-bold text-[#111827] mb-1.5">{{ __('guide.step2_title') }}</h3>
                            <p class="text-xs text-[#6B7280] leading-relaxed">{{ __('guide.step2_desc') }}</p>
                        </div>

                        <div class="guide-card">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-base mb-3.5">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>
                            <h3 class="text-base font-bold text-[#111827] mb-1.5">{{ __('guide.step3_title') }}</h3>
                            <p class="text-xs text-[#6B7280] leading-relaxed">{{ __('guide.step3_desc') }}</p>
                        </div>
                    </div>
                </section>

                {{-- SECTION 2: 7 WATER QUALITY STANDARDS --}}
                <section id="section-parameters" class="guide-section scroll-mt-24">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-extrabold text-sm border border-blue-200">2</span>
                        <div>
                            <h2 class="text-xl font-bold text-[#111827]">{{ __('guide.parameters_title') }}</h2>
                            <p class="text-xs sm:text-sm text-[#6B7280]">{{ __('guide.parameters_desc') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- 1. Suhu Air --}}
                        <div class="guide-card topic-card">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#EF4444]"></span>
                                    <h3 class="text-base font-bold text-[#111827]">{{ __('guide.param_temp_name') }}</h3>
                                </div>
                                <span class="param-badge bg-emerald-50 text-emerald-700 border border-emerald-200">{{ __('guide.param_temp_opt') }}</span>
                            </div>
                            <div class="space-y-1.5 text-xs text-[#4B5563] mt-2">
                                <p><strong class="text-red-600">Ambang Kritis:</strong> {{ __('guide.param_temp_crit') }}</p>
                                <p><strong class="text-gray-900">Pengaruh Biologis:</strong> {{ __('guide.param_temp_bio') }}</p>
                                <p><strong class="text-emerald-700">Tindakan Mitigasi:</strong> {{ __('guide.param_temp_mit') }}</p>
                            </div>
                        </div>

                        {{-- 2. pH --}}
                        <div class="guide-card topic-card">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#3B82F6]"></span>
                                    <h3 class="text-base font-bold text-[#111827]">{{ __('guide.param_ph_name') }}</h3>
                                </div>
                                <span class="param-badge bg-blue-50 text-blue-700 border border-blue-200">{{ __('guide.param_ph_opt') }}</span>
                            </div>
                            <div class="space-y-1.5 text-xs text-[#4B5563] mt-2">
                                <p><strong class="text-red-600">Ambang Kritis:</strong> {{ __('guide.param_ph_crit') }}</p>
                                <p><strong class="text-gray-900">Pengaruh Biologis:</strong> {{ __('guide.param_ph_bio') }}</p>
                                <p><strong class="text-emerald-700">Tindakan Mitigasi:</strong> {{ __('guide.param_ph_mit') }}</p>
                            </div>
                        </div>

                        {{-- 3. DO --}}
                        <div class="guide-card topic-card">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#10B981]"></span>
                                    <h3 class="text-base font-bold text-[#111827]">{{ __('guide.param_do_name') }}</h3>
                                </div>
                                <span class="param-badge bg-emerald-50 text-emerald-700 border border-emerald-200">{{ __('guide.param_do_opt') }}</span>
                            </div>
                            <div class="space-y-1.5 text-xs text-[#4B5563] mt-2">
                                <p><strong class="text-red-600">Ambang Kritis:</strong> {{ __('guide.param_do_crit') }}</p>
                                <p><strong class="text-gray-900">Pengaruh Biologis:</strong> {{ __('guide.param_do_bio') }}</p>
                                <p><strong class="text-emerald-700">Tindakan Mitigasi:</strong> {{ __('guide.param_do_mit') }}</p>
                            </div>
                        </div>

                        {{-- 4. Turbidity --}}
                        <div class="guide-card topic-card">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#F59E0B]"></span>
                                    <h3 class="text-base font-bold text-[#111827]">{{ __('guide.param_turbidity_name') }}</h3>
                                </div>
                                <span class="param-badge bg-amber-50 text-amber-700 border border-amber-200">{{ __('guide.param_turbidity_opt') }}</span>
                            </div>
                            <div class="space-y-1.5 text-xs text-[#4B5563] mt-2">
                                <p><strong class="text-red-600">Ambang Kritis:</strong> {{ __('guide.param_turbidity_crit') }}</p>
                                <p><strong class="text-gray-900">Pengaruh Biologis:</strong> {{ __('guide.param_turbidity_bio') }}</p>
                                <p><strong class="text-emerald-700">Tindakan Mitigasi:</strong> {{ __('guide.param_turbidity_mit') }}</p>
                            </div>
                        </div>

                        {{-- 5. EC --}}
                        <div class="guide-card topic-card">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#8B5CF6]"></span>
                                    <h3 class="text-base font-bold text-[#111827]">{{ __('guide.param_ec_name') }}</h3>
                                </div>
                                <span class="param-badge bg-purple-50 text-purple-700 border border-purple-200">{{ __('guide.param_ec_opt') }}</span>
                            </div>
                            <div class="space-y-1.5 text-xs text-[#4B5563] mt-2">
                                <p><strong class="text-red-600">Ambang Kritis:</strong> {{ __('guide.param_ec_crit') }}</p>
                                <p><strong class="text-gray-900">Pengaruh Biologis:</strong> {{ __('guide.param_ec_bio') }}</p>
                                <p><strong class="text-emerald-700">Tindakan Mitigasi:</strong> {{ __('guide.param_ec_mit') }}</p>
                            </div>
                        </div>

                        {{-- 6. TDS --}}
                        <div class="guide-card topic-card">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#EC4899]"></span>
                                    <h3 class="text-base font-bold text-[#111827]">{{ __('guide.param_tds_name') }}</h3>
                                </div>
                                <span class="param-badge bg-pink-50 text-pink-700 border border-pink-200">{{ __('guide.param_tds_opt') }}</span>
                            </div>
                            <div class="space-y-1.5 text-xs text-[#4B5563] mt-2">
                                <p><strong class="text-red-600">Ambang Kritis:</strong> {{ __('guide.param_tds_crit') }}</p>
                                <p><strong class="text-gray-900">Pengaruh Biologis:</strong> {{ __('guide.param_tds_bio') }}</p>
                                <p><strong class="text-emerald-700">Tindakan Mitigasi:</strong> {{ __('guide.param_tds_mit') }}</p>
                            </div>
                        </div>

                        {{-- 7. ORP --}}
                        <div class="guide-card topic-card md:col-span-2">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#64748B]"></span>
                                    <h3 class="text-base font-bold text-[#111827]">{{ __('guide.param_orp_name') }}</h3>
                                </div>
                                <span class="param-badge bg-slate-100 text-slate-700 border border-slate-200">{{ __('guide.param_orp_opt') }}</span>
                            </div>
                            <div class="space-y-1.5 text-xs text-[#4B5563] mt-2">
                                <p><strong class="text-red-600">Ambang Kritis:</strong> {{ __('guide.param_orp_crit') }}</p>
                                <p><strong class="text-gray-900">Pengaruh Biologis:</strong> {{ __('guide.param_orp_bio') }}</p>
                                <p><strong class="text-emerald-700">Tindakan Mitigasi:</strong> {{ __('guide.param_orp_mit') }}</p>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- SECTION 3: SENSOR HARDWARE & CALIBRATION --}}
                <section id="section-hardware" class="guide-section scroll-mt-24">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-extrabold text-sm border border-amber-200">3</span>
                        <div>
                            <h2 class="text-xl font-bold text-[#111827]">{{ __('guide.hardware_title') }}</h2>
                            <p class="text-xs sm:text-sm text-[#6B7280]">{{ __('guide.hardware_desc') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- pH Calibration --}}
                        <div class="guide-card">
                            <div class="flex items-center gap-2 mb-3">
                                <i class="fa-solid fa-vial text-[#3B82F6] text-base"></i>
                                <h3 class="text-base font-bold text-[#111827]">{{ __('guide.calib_ph_title') }}</h3>
                            </div>
                            <ul class="space-y-2 text-xs text-[#4B5563]">
                                <li class="flex items-start gap-2">
                                    <span class="font-bold text-[#3B82F6] flex-shrink-0">Step 1:</span>
                                    <span>{{ __('guide.calib_ph_step1') }}</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="font-bold text-[#3B82F6] flex-shrink-0">Step 2:</span>
                                    <span>{{ __('guide.calib_ph_step2') }}</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="font-bold text-[#3B82F6] flex-shrink-0">Step 3:</span>
                                    <span>{{ __('guide.calib_ph_step3') }}</span>
                                </li>
                            </ul>
                        </div>

                        {{-- DO Optical Calibration --}}
                        <div class="guide-card">
                            <div class="flex items-center gap-2 mb-3">
                                <i class="fa-solid fa-wind text-[#10B981] text-base"></i>
                                <h3 class="text-base font-bold text-[#111827]">{{ __('guide.calib_do_title') }}</h3>
                            </div>
                            <ul class="space-y-2 text-xs text-[#4B5563]">
                                <li class="flex items-start gap-2">
                                    <span class="font-bold text-[#10B981] flex-shrink-0">Step 1:</span>
                                    <span>{{ __('guide.calib_do_step1') }}</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="font-bold text-[#10B981] flex-shrink-0">Step 2:</span>
                                    <span>{{ __('guide.calib_do_step2') }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </section>

                {{-- SECTION 4: FEED MANAGEMENT & INTERACTIVE FCR CALCULATOR --}}
                <section id="section-feeding" class="guide-section scroll-mt-24">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-[#0AB600] flex items-center justify-center font-extrabold text-sm border border-emerald-200">4</span>
                        <div>
                            <h2 class="text-xl font-bold text-[#111827]">{{ __('guide.feeding_title') }}</h2>
                            <p class="text-xs sm:text-sm text-[#6B7280]">{{ __('guide.feeding_desc') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                        {{-- Formula Explanation --}}
                        <div class="lg:col-span-5 space-y-4">
                            <div class="guide-card">
                                <h3 class="text-sm font-bold uppercase tracking-wider text-[#64748B] mb-2">Formula Feed Conversion Ratio (FCR)</h3>
                                <div class="p-3 bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl font-mono text-xs text-[#0F172A] leading-relaxed">
                                    {{ __('guide.fcr_formula') }}
                                </div>
                                <p class="text-xs text-[#6B7280] mt-3 leading-relaxed">
                                    Semakin rendah angka FCR (mendekati 1.0), semakin efisien biaya pakan tambak. Data pembacaan DO yang stabil di atas 5.0 mg/L terbukti secara ilmiah meningkatkan konversi pakan hingga 18%.
                                </p>
                            </div>
                        </div>

                        {{-- Interactive Calculator --}}
                        <div class="lg:col-span-7">
                            <div class="guide-card border-2 border-[#0AB600]/30 bg-white">
                                <div class="flex items-center gap-2 mb-4">
                                    <i class="fa-solid fa-calculator text-[#0AB600] text-lg"></i>
                                    <h3 class="text-base font-bold text-[#111827]">{{ __('guide.calc_title') }}</h3>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mb-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#4B5563] mb-1">{{ __('guide.calc_label_species') }}</label>
                                        <select id="calcSpecies" onchange="autoFillRate()" class="calc-input">
                                            <option value="nila">Ikan Nila (Rate 2.5 - 3.5%)</option>
                                            <option value="vaname">Udang Vaname (Rate 3.0 - 5.0%)</option>
                                            <option value="lele">Ikan Lele Bioflok (Rate 3.0 - 4.5%)</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-[#4B5563] mb-1">{{ __('guide.calc_label_pop') }}</label>
                                        <input type="number" id="calcPop" value="10000" class="calc-input" oninput="calculateFeed()">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-[#4B5563] mb-1">{{ __('guide.calc_label_abw') }}</label>
                                        <input type="number" id="calcAbw" value="120" step="0.1" class="calc-input" oninput="calculateFeed()">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-[#4B5563] mb-1">{{ __('guide.calc_label_rate') }}</label>
                                        <input type="number" id="calcRate" value="3.0" step="0.1" class="calc-input" oninput="calculateFeed()">
                                    </div>
                                </div>

                                {{-- Results Box --}}
                                <div class="p-4 bg-[#F8FAFC] border border-[#E2E8F0] rounded-2xl grid grid-cols-1 sm:grid-cols-3 gap-3 text-center">
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] block">{{ __('guide.calc_result_biomass') }}</span>
                                        <strong id="resBiomass" class="text-base font-extrabold text-[#111827] mt-0.5 block">1.200 kg</strong>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] block">{{ __('guide.calc_result_daily_feed') }}</span>
                                        <strong id="resDaily" class="text-base font-extrabold text-[#0AB600] mt-0.5 block">36,0 kg / hari</strong>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#64748B] block">{{ __('guide.calc_result_per_feeding') }}</span>
                                        <strong id="resSession" class="text-base font-extrabold text-blue-600 mt-0.5 block">12,0 kg / sesi</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- SECTION 5: EARLY WARNING & MITIGATION --}}
                <section id="section-warning" class="guide-section scroll-mt-24">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-xl bg-red-50 text-red-600 flex items-center justify-center font-extrabold text-sm border border-red-200">5</span>
                        <div>
                            <h2 class="text-xl font-bold text-[#111827]">{{ __('guide.warning_title') }}</h2>
                            <p class="text-xs sm:text-sm text-[#6B7280]">{{ __('guide.warning_desc') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        {{-- Safe --}}
                        <div class="guide-card border-emerald-200 bg-[#F0FDF4]">
                            <span class="param-badge bg-emerald-100 text-emerald-800 font-bold mb-2">STATUS 1</span>
                            <h3 class="text-base font-bold text-emerald-950 mb-1.5">{{ __('guide.status_safe_title') }}</h3>
                            <p class="text-xs text-emerald-800 leading-relaxed">{{ __('guide.status_safe_desc') }}</p>
                        </div>

                        {{-- Warning --}}
                        <div class="guide-card border-amber-200 bg-[#FFFBEB]">
                            <span class="param-badge bg-amber-100 text-amber-800 font-bold mb-2">STATUS 2</span>
                            <h3 class="text-base font-bold text-amber-950 mb-1.5">{{ __('guide.status_warn_title') }}</h3>
                            <p class="text-xs text-amber-800 leading-relaxed">{{ __('guide.status_warn_desc') }}</p>
                        </div>

                        {{-- Critical --}}
                        <div class="guide-card border-red-200 bg-[#FEF2F2]">
                            <span class="param-badge bg-red-100 text-red-800 font-bold mb-2">STATUS 3</span>
                            <h3 class="text-base font-bold text-red-950 mb-1.5">{{ __('guide.status_crit_title') }}</h3>
                            <p class="text-xs text-red-800 leading-relaxed">{{ __('guide.status_crit_desc') }}</p>
                        </div>
                    </div>
                </section>

                {{-- SECTION 6: FAQ --}}
                <section id="section-faq" class="guide-section scroll-mt-24">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-extrabold text-sm border border-purple-200">6</span>
                        <div>
                            <h2 class="text-xl font-bold text-[#111827]">{{ __('guide.faq_title') }}</h2>
                            <p class="text-xs sm:text-sm text-[#6B7280]">Jawaban cepat atas kendala teknis dan operasional yang paling sering ditanyakan.</p>
                        </div>
                    </div>

                    <div class="space-y-3" x-data="{ active: null }">
                        <div class="faq-item">
                            <button @click="active = (active === 1 ? null : 1)" type="button" class="w-full px-5 py-4 text-left font-bold text-sm text-[#111827] flex items-center justify-between gap-4">
                                <span>{{ __('guide.faq1_q') }}</span>
                                <i class="fa-solid fa-chevron-down text-xs text-gray-400 transition-transform" :class="{ 'rotate-180': active === 1 }"></i>
                            </button>
                            <div x-show="active === 1" x-collapse class="px-5 pb-4 text-xs text-[#6B7280] leading-relaxed border-t border-[#F1F3F5] pt-3">
                                {{ __('guide.faq1_a') }}
                            </div>
                        </div>

                        <div class="faq-item">
                            <button @click="active = (active === 2 ? null : 2)" type="button" class="w-full px-5 py-4 text-left font-bold text-sm text-[#111827] flex items-center justify-between gap-4">
                                <span>{{ __('guide.faq2_q') }}</span>
                                <i class="fa-solid fa-chevron-down text-xs text-gray-400 transition-transform" :class="{ 'rotate-180': active === 2 }"></i>
                            </button>
                            <div x-show="active === 2" x-collapse class="px-5 pb-4 text-xs text-[#6B7280] leading-relaxed border-t border-[#F1F3F5] pt-3">
                                {{ __('guide.faq2_a') }}
                            </div>
                        </div>

                        <div class="faq-item">
                            <button @click="active = (active === 3 ? null : 3)" type="button" class="w-full px-5 py-4 text-left font-bold text-sm text-[#111827] flex items-center justify-between gap-4">
                                <span>{{ __('guide.faq3_q') }}</span>
                                <i class="fa-solid fa-chevron-down text-xs text-gray-400 transition-transform" :class="{ 'rotate-180': active === 3 }"></i>
                            </button>
                            <div x-show="active === 3" x-collapse class="px-5 pb-4 text-xs text-[#6B7280] leading-relaxed border-t border-[#F1F3F5] pt-3">
                                {{ __('guide.faq3_a') }}
                            </div>
                        </div>

                        <div class="faq-item">
                            <button @click="active = (active === 4 ? null : 4)" type="button" class="w-full px-5 py-4 text-left font-bold text-sm text-[#111827] flex items-center justify-between gap-4">
                                <span>{{ __('guide.faq4_q') }}</span>
                                <i class="fa-solid fa-chevron-down text-xs text-gray-400 transition-transform" :class="{ 'rotate-180': active === 4 }"></i>
                            </button>
                            <div x-show="active === 4" x-collapse class="px-5 pb-4 text-xs text-[#6B7280] leading-relaxed border-t border-[#F1F3F5] pt-3">
                                {{ __('guide.faq4_a') }}
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Search No Results Empty State --}}
                <div id="guideEmptyState" class="hidden py-16 text-center bg-white border border-dashed border-[#E5E7EB] rounded-2xl">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 inline-flex items-center justify-center text-xl mb-3">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <h3 class="text-base font-bold text-[#111827]">Tidak ada topik panduan yang cocok</h3>
                    <p class="text-xs text-[#6B7280] max-w-sm mx-auto mt-1 mb-4">Coba cari dengan kata kunci lain seperti "pH", "DO", "kalibrasi", "pakan", atau "darurat".</p>
                    <button type="button" onclick="clearGuideSearch()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0AB600] hover:bg-[#089A00] text-white text-xs font-semibold shadow-sm transition">
                        <i class="fa-solid fa-rotate-left text-xs"></i>
                        Reset Pencarian
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- Interactive Guide Scripts --}}
    <script>
        function filterGuideTopics() {
            const input = document.getElementById('guideSearch');
            const query = input.value.toLowerCase().trim();
            const clearBtn = document.getElementById('clearSearchBtn');
            const counterWrap = document.getElementById('searchCounterWrap');
            const counterText = document.getElementById('searchResultsCount');
            const emptyState = document.getElementById('guideEmptyState');
            const sections = document.querySelectorAll('.guide-section');
            const cards = document.querySelectorAll('.guide-card, .faq-item');

            if (query.length > 0) {
                clearBtn.classList.remove('hidden');
                counterWrap.classList.remove('hidden');
            } else {
                clearBtn.classList.add('hidden');
                counterWrap.classList.add('hidden');
                emptyState.classList.add('hidden');
                sections.forEach(sec => sec.classList.remove('hidden'));
                cards.forEach(card => card.classList.remove('hidden'));
                return;
            }

            let matchCount = 0;

            sections.forEach(section => {
                let sectionHasMatch = false;
                const sectionCards = section.querySelectorAll('.guide-card, .faq-item');

                sectionCards.forEach(card => {
                    const text = card.textContent.toLowerCase();
                    if (text.includes(query)) {
                        card.classList.remove('hidden');
                        sectionHasMatch = true;
                        matchCount++;
                    } else {
                        card.classList.add('hidden');
                    }
                });

                // Also check section header
                const headerText = (section.querySelector('h2')?.textContent || '').toLowerCase();
                if (headerText.includes(query)) {
                    sectionHasMatch = true;
                    sectionCards.forEach(card => card.classList.remove('hidden'));
                }

                if (sectionHasMatch) {
                    section.classList.remove('hidden');
                } else {
                    section.classList.add('hidden');
                }
            });

            if (matchCount === 0) {
                emptyState.classList.remove('hidden');
                counterText.innerHTML = `<i class="fa-solid fa-circle-exclamation"></i> 0 topik ditemukan`;
            } else {
                emptyState.classList.add('hidden');
                counterText.innerHTML = `<i class="fa-solid fa-check"></i> ${matchCount} topik panduan ditemukan`;
            }
        }

        function clearGuideSearch() {
            const input = document.getElementById('guideSearch');
            input.value = '';
            filterGuideTopics();
            input.focus();
        }

        function autoFillRate() {
            const species = document.getElementById('calcSpecies').value;
            const rateInput = document.getElementById('calcRate');

            if (species === 'nila') rateInput.value = '3.0';
            else if (species === 'vaname') rateInput.value = '4.0';
            else if (species === 'lele') rateInput.value = '3.5';

            calculateFeed();
        }

        function calculateFeed() {
            const pop = parseFloat(document.getElementById('calcPop').value) || 0;
            const abw = parseFloat(document.getElementById('calcAbw').value) || 0;
            const rate = parseFloat(document.getElementById('calcRate').value) || 0;

            const totalBiomassKg = (pop * abw) / 1000;
            const dailyFeedKg = totalBiomassKg * (rate / 100);
            const perSessionKg = dailyFeedKg / 3;

            document.getElementById('resBiomass').innerText = totalBiomassKg.toLocaleString('id-ID', {
                maximumFractionDigits: 1
            }) + ' kg';
            document.getElementById('resDaily').innerText = dailyFeedKg.toLocaleString('id-ID', {
                maximumFractionDigits: 1
            }) + ' kg / hari';
            document.getElementById('resSession').innerText = perSessionKg.toLocaleString('id-ID', {
                maximumFractionDigits: 1
            }) + ' kg / sesi';
        }

        // Active tab scroll spy
        document.querySelectorAll('.guide-nav-pill').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                document.querySelectorAll('.guide-nav-pill').forEach(p => p.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</x-app-layout>