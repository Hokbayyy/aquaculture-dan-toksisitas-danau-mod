<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-2xl font-bold text-[#111827] tracking-tight flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#0AB600] text-white text-sm font-semibold">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </span>
                    {{ __('ui.ai_consultant_title') }}
                </h1>
                <p class="text-xs text-[#4B5563] mt-1">
                    {{ __('ui.ai_consultant_subtitle') }}
                </p>
            </div>

            <!-- Model Badge & Quick Actions -->
            <div class="flex items-center gap-2.5 flex-wrap">
                <span id="activeModelBadge" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold border {{ $hasApiKey ? 'bg-[#0AB600]/10 text-[#0AB600] border-[#0AB600]/20' : 'bg-[#F1F3F5] text-[#4B5563] border-[#E5E7EB]' }}">
                    <span id="activeModelDot" class="w-2 h-2 rounded-full {{ $hasApiKey ? 'bg-[#0AB600] aq-pulse-dot' : 'bg-[#9CA3AF]' }}"></span>
                    <span id="activeModelText">{{ $hasApiKey ? 'Google Gemini (' . $currentModel . ')' : 'AquaSmart Heuristic Engine' }}</span>
                </span>

                <button type="button" onclick="openApiSettingsModal()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white border border-[#E5E7EB] text-[#111827] text-xs font-semibold hover:border-[#0AB600] hover:text-[#0AB600] transition-all">
                    <i class="fa-solid fa-key text-[#0AB600]"></i>
                    <span>Pengaturan API</span>
                </button>

                <button type="button" onclick="runStationDiagnosis()" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#0AB600] hover:bg-[#089A00] text-white text-xs font-semibold transition-all">
                    <i class="fa-solid fa-stethoscope"></i>
                    <span>{{ __('ui.ai_run_health_audit') }}</span>
                </button>
            </div>
        </div>
    </x-slot>

    <style>
        /* ── AquaSmart Design System Tokens ── */
        .ai-chat-shell {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 350px;
            gap: 20px;
            align-items: start;
        }

        @media (max-width: 1024px) {
            .ai-chat-shell {
                grid-template-columns: 1fr;
            }
        }

        .ai-chat-container {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid #E5E7EB;
            display: flex;
            flex-direction: column;
            height: calc(100vh - 230px);
            min-height: 580px;
            overflow: hidden;
        }

        .ai-chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            scroll-behavior: smooth;
            background: #FAFBFC;
        }

        .ai-msg-user {
            align-self: flex-end;
            background: #0AB600;
            color: #FFFFFF;
            border-radius: 14px 14px 2px 14px;
            padding: 12px 16px;
            max-width: 82%;
            font-size: 0.88rem;
            line-height: 1.5;
            font-weight: 500;
            word-break: break-word;
        }

        .ai-msg-assistant {
            align-self: flex-start;
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            color: #111827;
            border-radius: 14px 14px 14px 2px;
            padding: 16px 20px;
            max-width: 92%;
            font-size: 0.88rem;
            line-height: 1.6;
            word-break: break-word;
        }

        .ai-msg-assistant:hover {
            border-color: #D1D5DB;
        }

        .ai-msg-assistant h3, .ai-msg-assistant h4 {
            margin-top: 10px;
            margin-bottom: 6px;
            font-weight: 700;
            color: #111827;
        }

        .ai-msg-assistant ul, .ai-msg-assistant ol {
            margin-left: 18px;
            margin-bottom: 8px;
            color: #4B5563;
        }

        .ai-msg-assistant li {
            margin-bottom: 4px;
        }

        .ai-msg-assistant blockquote {
            background: #F8F9FA;
            border-left: 3px solid #0AB600;
            padding: 8px 12px;
            border-radius: 6px;
            margin: 8px 0;
            font-size: 0.82rem;
            color: #111827;
        }

        .ai-prompt-chip {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 9999px;
            padding: 6px 14px;
            font-size: 0.78rem;
            font-weight: 600;
            color: #4B5563;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .ai-prompt-chip:hover {
            background: rgba(10, 182, 0, 0.07);
            border-color: #0AB600;
            color: #089A00;
            transform: translateY(-1px);
        }

        /* Pulse Dot conforming to DESIGN.md */
        .aq-pulse-dot {
            position: relative;
        }
        .aq-pulse-dot::after {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 9999px;
            border: 1.5px solid #0AB600;
            animation: aqOutlinePulse 2s ease-out infinite;
        }

        @keyframes aqOutlinePulse {
            0% { transform: scale(1); opacity: 0.8; }
            100% { transform: scale(2.2); opacity: 0; }
        }

        .ai-typing-indicator span {
            display: inline-block;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #0AB600;
            margin: 0 2px;
            animation: aiBounce 1.4s infinite ease-in-out both;
        }
        .ai-typing-indicator span:nth-child(1) { animation-delay: -0.32s; }
        .ai-typing-indicator span:nth-child(2) { animation-delay: -0.16s; }

        @keyframes aiBounce {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }
    </style>

    <div class="py-6 sm:py-8 bg-[#F8F9FA]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Station Filter Pills -->
            <div class="flex items-center gap-2 mb-4 overflow-x-auto pb-1">
                <span class="text-xs font-bold text-[#9CA3AF] uppercase tracking-wider whitespace-nowrap">Konteks Stasiun:</span>
                @foreach ($devices as $d)
                    <a href="{{ route('user.ai.index', ['device_id' => $d->id]) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-bold border transition-all whitespace-nowrap {{ ($selectedDevice && $selectedDevice->id == $d->id) ? 'bg-[#0AB600] text-white border-[#0AB600]' : 'bg-white text-[#4B5563] border-[#E5E7EB] hover:border-[#D1D5DB]' }}">
                        <i class="fa-solid fa-microchip mr-1 {{ ($selectedDevice && $selectedDevice->id == $d->id) ? 'text-white' : 'text-[#9CA3AF]' }}"></i>
                        {{ $d->name }}
                    </a>
                @endforeach
            </div>

            <div class="ai-chat-shell">

                <!-- 1. MAIN CHAT CONTAINER -->
                <div class="ai-chat-container">

                    <!-- Chat Header -->
                    <div class="p-4 px-6 border-b border-[#E5E7EB] flex items-center justify-between bg-white">
                        <div class="flex items-center gap-3">
                            <div class="relative">
                                <div class="w-9 h-9 rounded-lg bg-[#0AB600] flex items-center justify-center text-white text-sm">
                                    <i class="fa-solid fa-robot"></i>
                                </div>
                                <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-[#0AB600] border-2 border-white"></span>
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-[#111827] tracking-tight m-0">AquaSmart AI Limnologist</h2>
                                <span class="text-[11px] text-[#0AB600] font-semibold flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#0AB600]"></span>
                                    Terhubung ke Telemetri IoT Real-time
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button" onclick="openApiSettingsModal()" class="text-xs text-[#0AB600] bg-[#0AB600]/10 hover:bg-[#0AB600]/20 font-semibold px-3 py-1.5 rounded-lg border border-[#0AB600]/20 transition-all flex items-center gap-1.5">
                                <i class="fa-solid fa-sliders"></i>
                                <span>Konfigurasi Key</span>
                            </button>

                            <button type="button" onclick="clearChat()" class="text-xs text-[#9CA3AF] hover:text-[#111827] font-semibold p-1.5 rounded-lg hover:bg-[#F1F3F5] transition-all" title="Hapus Percakapan">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Chat Messages Stream -->
                    <div class="ai-chat-messages" id="chatMessages">

                        <!-- Welcome Intro Bubble -->
                        <div class="ai-msg-assistant">
                            <div class="flex items-center gap-2 mb-2 text-[#0AB600] font-bold text-xs">
                                <i class="fa-solid fa-sparkles"></i>
                                <span>Halo, {{ auth()->user()->name }}! Saya asisten AI Limnologi & Budidaya Perikanan Anda.</span>
                            </div>
                            <p class="m-0 mb-3 text-[#4B5563]">
                                Saya telah membaca telemetri stasiun <strong>{{ $selectedDevice ? $selectedDevice->name : 'Danau Anda' }}</strong> secara langsung. Tanyakan apa saja mengenai kondisi oksigen terlarut, prediksi toksisitas amonia, dosis kapur, pencegahan blooming alga, atau strategi pemberian pakan.
                            </p>

                            <!-- Quick Suggestion Chips (Font Awesome Icons) -->
                            <div class="flex flex-wrap gap-1.5 pt-2 border-t border-[#E5E7EB]">
                                <button type="button" onclick="sendQuickPrompt('Berdasarkan data sensor stasiun ini, apakah kondisi oksigen (DO) dan pH aman untuk pemberian pakan sekarang?')" class="ai-prompt-chip">
                                    <i class="fa-solid fa-fish text-[#0AB600]"></i>
                                    <span>Analisis kecukupan DO & pakan hari ini</span>
                                </button>
                                <button type="button" onclick="sendQuickPrompt('Berapa takaran kapur dolomit yang harus saya berikan untuk menstabilkan pH dan alkalinitas perairan saat ini?')" class="ai-prompt-chip">
                                    <i class="fa-solid fa-flask text-[#0AB600]"></i>
                                    <span>Hitung dosis pengapuran dolomit</span>
                                </button>
                                <button type="button" onclick="sendQuickPrompt('Apakah ada risiko pembusukan lumpur dasar atau kenaikan gas beracun H2S berdasarkan nilai ORP dan DO saat ini?')" class="ai-prompt-chip">
                                    <i class="fa-solid fa-triangle-exclamation text-[#0AB600]"></i>
                                    <span>Deteksi risiko gas beracun H2S</span>
                                </button>
                                <button type="button" onclick="sendQuickPrompt('Jelaskan hubungan antara suhu air dan kekeruhan terhadap laju metabolisme ikan di stasiun ini.')" class="ai-prompt-chip">
                                    <i class="fa-solid fa-chart-line text-[#0AB600]"></i>
                                    <span>Korelasi Suhu & Turbidity</span>
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- Typing Loading Animation (Hidden by default) -->
                    <div id="aiTypingBox" class="px-6 py-2 bg-[#FAFBFC] border-t border-[#E5E7EB] flex items-center gap-2.5 text-xs text-[#0AB600] font-semibold" style="display: none;">
                        <div class="ai-typing-indicator">
                            <span></span><span></span><span></span>
                        </div>
                        <span id="aiTypingText">AquaSmart AI sedang menganalisis telemetri...</span>
                    </div>

                    <!-- Prompt Input Form -->
                    <div class="p-3.5 border-t border-[#E5E7EB] bg-white">
                        <form id="aiChatForm" onsubmit="handleChatSubmit(event)" class="flex items-end gap-2.5">
                            <div class="flex-1 bg-[#FAFBFC] border border-[#E5E7EB] rounded-xl p-2 px-3.5 focus-within:border-[#0AB600] focus-within:bg-white focus-within:ring-1 focus-within:ring-[#0AB600] transition-all">
                                <textarea id="aiUserInput"
                                          rows="2"
                                          placeholder="Ketik pertanyaan atau minta analisis perairan..."
                                          class="w-full bg-transparent border-none p-0 text-xs sm:text-sm text-[#111827] focus:ring-0 resize-none font-normal placeholder-[#9CA3AF]"
                                          onkeydown="handleTextareaKeydown(event)"></textarea>
                            </div>

                            <button type="submit" id="btnSendAi" class="h-10 px-4 rounded-lg bg-[#0AB600] hover:bg-[#089A00] text-white font-semibold text-xs transition-all flex items-center justify-center flex-shrink-0 disabled:opacity-50">
                                <i class="fa-solid fa-paper-plane mr-1.5 text-xs"></i>
                                <span>Kirim</span>
                            </button>
                        </form>
                    </div>

                </div>

                <!-- 2. SIDEBAR: API KEY MANAGER & TELEMETRY SNAPSHOT -->
                <div class="space-y-4">

                    <!-- ⚙️ GOOGLE GEMINI API CONTROLLER CARD -->
                    <div class="bg-white rounded-2xl p-5 border border-[#E5E7EB] relative">
                        <div class="flex items-center justify-between mb-3 pb-2.5 border-b border-[#E5E7EB]">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-md bg-[#0AB600]/10 text-[#0AB600] flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-key"></i>
                                </span>
                                <strong class="text-xs font-bold text-[#111827]">Koneksi Gemini API</strong>
                            </div>
                            <span id="sidebarStatusPill" class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $hasApiKey ? 'bg-[#0AB600]/10 text-[#0AB600]' : 'bg-[#F1F3F5] text-[#4B5563]' }}">
                                {{ $hasApiKey ? 'Terkonfigurasi' : 'Heuristic Mode' }}
                            </span>
                        </div>

                        <!-- API Key Input Form -->
                        <form id="sidebarApiForm" onsubmit="handleSaveApiSettings(event)" class="space-y-3">
                            <div>
                                <label for="inputSidebarApiKey" class="text-[11px] font-semibold text-[#4B5563] block mb-1">
                                    Google Gemini API Key:
                                </label>
                                <div class="relative">
                                    <input type="password"
                                           id="inputSidebarApiKey"
                                           name="api_key"
                                           value="{{ $currentApiKey }}"
                                           placeholder="AIzaSy..."
                                           class="w-full text-xs font-mono bg-[#FAFBFC] border border-[#E5E7EB] rounded-lg pr-9 py-2 px-3 text-[#111827] focus:bg-white focus:ring-1 focus:ring-[#0AB600] focus:border-[#0AB600]">
                                    <button type="button" onclick="toggleApiKeyVisibility('inputSidebarApiKey', this)" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[#9CA3AF] hover:text-[#111827] text-xs">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="selectSidebarModel" class="text-[11px] font-semibold text-[#4B5563] block mb-1">
                                    Pilihan Model AI:
                                </label>
                                <select id="selectSidebarModel" name="model" class="w-full text-xs bg-[#FAFBFC] border border-[#E5E7EB] rounded-lg py-2 px-3 text-[#111827] focus:bg-white focus:ring-1 focus:ring-[#0AB600] focus:border-[#0AB600]">
                                    <option value="gemini-2.0-flash" {{ $currentModel === 'gemini-2.0-flash' ? 'selected' : '' }}>Gemini 2.0 Flash (Direkomendasikan)</option>
                                    <option value="gemini-1.5-flash" {{ $currentModel === 'gemini-1.5-flash' ? 'selected' : '' }}>Gemini 1.5 Flash (Stabil)</option>
                                    <option value="gemini-1.5-pro" {{ $currentModel === 'gemini-1.5-pro' ? 'selected' : '' }}>Gemini 1.5 Pro (Kompleks)</option>
                                </select>
                            </div>

                            <!-- Test Result Feedback Box -->
                            <div id="apiTestFeedback" class="text-xs p-2.5 rounded-lg hidden" style="line-height: 1.4;"></div>

                            <!-- Action Buttons conforming to 8px radius and Design Tokens -->
                            <div class="grid grid-cols-2 gap-2 pt-1">
                                <button type="button" id="btnTestApi" onclick="handleTestConnection()" class="w-full py-2 px-3 rounded-lg bg-[#FAFBFC] hover:bg-[#F1F3F5] text-[#111827] font-semibold text-xs border border-[#E5E7EB] transition-all flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-vial text-[#4B5563]"></i>
                                    <span>Uji Koneksi</span>
                                </button>
                                <button type="submit" id="btnSaveApi" class="w-full py-2 px-3 rounded-lg bg-[#0AB600] hover:bg-[#089A00] text-white font-semibold text-xs transition-all flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    <span>Simpan</span>
                                </button>
                            </div>

                            <div class="text-[10px] text-[#9CA3AF] pt-1 text-center">
                                Dapatkan key gratis di <a href="https://aistudio.google.com/app/apikey" target="_blank" class="text-[#0AB600] font-semibold hover:underline">Google AI Studio &rarr;</a>
                            </div>
                        </form>
                    </div>

                    <!-- 📡 LIVE TELEMETRY CARD -->
                    <div class="bg-white rounded-2xl p-5 border border-[#E5E7EB]">
                        <div class="flex items-center justify-between mb-3 pb-2.5 border-b border-[#E5E7EB]">
                            <span class="text-xs font-bold uppercase tracking-wider text-[#9CA3AF]">
                                <i class="fa-solid fa-satellite-dish mr-1 text-[#0AB600]"></i>Telemetri Aktif
                            </span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#0AB600]/10 text-[#0AB600]">
                                Live
                            </span>
                        </div>

                        <h3 class="text-base font-bold text-[#111827] m-0 truncate">
                            {{ $selectedDevice ? $selectedDevice->name : 'Semua Stasiun' }}
                        </h3>
                        <p class="text-[11px] text-[#4B5563] mt-0.5">
                            {{ $selectedDevice ? $selectedDevice->location : 'Danau / Tambak Budidaya' }}
                        </p>

                        @if ($latestReading)
                            <!-- Quick Gauges -->
                            <div class="grid grid-cols-2 gap-2.5 my-3.5">
                                <div class="bg-[#FAFBFC] border border-[#E5E7EB] rounded-xl p-2.5 text-center">
                                    <span class="text-[10px] font-bold text-[#4B5563] uppercase block">Skor WQI</span>
                                    <strong class="text-xl font-bold text-[#0AB600] block mt-0.5">
                                        {{ $wqiEval['wqi'] ?? '--' }}
                                    </strong>
                                    <span class="text-[9px] font-semibold text-[#4B5563]">{{ $wqiEval['category_label'] ?? '-' }}</span>
                                </div>

                                <div class="bg-[#FAFBFC] border border-[#E5E7EB] rounded-xl p-2.5 text-center">
                                    <span class="text-[10px] font-bold text-[#4B5563] uppercase block">Toksisitas</span>
                                    <strong class="text-xl font-bold {{ ($wqiEval['toxicity_score'] ?? 0) > 50 ? 'text-[#EF4444]' : 'text-[#111827]' }} block mt-0.5">
                                        {{ $wqiEval['toxicity_score'] ?? '--' }}
                                    </strong>
                                    <span class="text-[9px] text-[#9CA3AF]">/ 100</span>
                                </div>
                            </div>

                            <!-- Sensor Metrics Checklist -->
                            <div class="space-y-1.5 text-xs">
                                <div class="flex items-center justify-between p-2 rounded-lg bg-[#FAFBFC] border border-[#F0F1F3]">
                                    <span class="text-[#4B5563]">Dissolved Oxygen (DO)</span>
                                    <strong class="font-bold {{ $latestReading->dissolved_oxygen < 3.0 ? 'text-[#EF4444]' : 'text-[#111827]' }}">{{ $latestReading->dissolved_oxygen }} mg/L</strong>
                                </div>
                                <div class="flex items-center justify-between p-2 rounded-lg bg-[#FAFBFC] border border-[#F0F1F3]">
                                    <span class="text-[#4B5563]">pH Level</span>
                                    <strong class="font-bold text-[#111827]">{{ $latestReading->ph }}</strong>
                                </div>
                                <div class="flex items-center justify-between p-2 rounded-lg bg-[#FAFBFC] border border-[#F0F1F3]">
                                    <span class="text-[#4B5563]">Suhu Air</span>
                                    <strong class="font-bold text-[#111827]">{{ $latestReading->water_temperature }} °C</strong>
                                </div>
                                <div class="flex items-center justify-between p-2 rounded-lg bg-[#FAFBFC] border border-[#F0F1F3]">
                                    <span class="text-[#4B5563]">Kekeruhan (Turbidity)</span>
                                    <strong class="font-bold text-[#111827]">{{ $latestReading->turbidity_ntu }} NTU</strong>
                                </div>
                                <div class="flex items-center justify-between p-2 rounded-lg bg-[#FAFBFC] border border-[#F0F1F3]">
                                    <span class="text-[#4B5563]">ORP (Redoks)</span>
                                    <strong class="font-bold text-[#111827]">{{ $latestReading->orp_mv }} mV</strong>
                                </div>
                            </div>
                        @else
                            <div class="py-8 text-center text-[#9CA3AF] text-xs">
                                <i class="fa-solid fa-satellite-dish text-2xl mb-1 text-[#D1D5DB] block"></i>
                                Belum ada telemetri stasiun.
                            </div>
                        @endif
                    </div>

                </div>

            </div>

        </div>
    </div>

    <!-- 3. JAVASCRIPT AI CHAT & API CONNECTION TESTERS -->
    <script>
        const currentDeviceId = @json($selectedDevice ? $selectedDevice->id : null);
        let conversationHistory = [];

        function toggleApiKeyVisibility(inputId, btn) {
            const el = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (el.type === 'password') {
                el.type = 'text';
                icon.className = 'fa-solid fa-eye-slash text-[#0AB600]';
            } else {
                el.type = 'password';
                icon.className = 'fa-solid fa-eye text-[#9CA3AF]';
            }
        }

        function openApiSettingsModal() {
            const input = document.getElementById('inputSidebarApiKey');
            input.focus();
            input.scrollIntoView({ behavior: 'smooth', block: 'center' });
            input.classList.add('ring-2', 'ring-[#0AB600]');
            setTimeout(() => input.classList.remove('ring-2', 'ring-[#0AB600]'), 1500);
        }

        async function handleTestConnection() {
            const apiKey = document.getElementById('inputSidebarApiKey').value.trim();
            const model = document.getElementById('selectSidebarModel').value;
            const btn = document.getElementById('btnTestApi');
            const feedback = document.getElementById('apiTestFeedback');

            if (!apiKey) {
                feedback.className = 'text-xs p-2.5 rounded-lg bg-[#FEF2F2] border border-[#FCA5A5] text-[#991B1B] block';
                feedback.innerHTML = '<i class="fa-solid fa-triangle-exclamation mr-1.5 text-[#DC2626]"></i><strong>Peringatan:</strong> Harap masukkan API Key terlebih dahulu sebelum menguji.';
                return;
            }

            const origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> <span>Menguji...</span>';
            feedback.style.display = 'none';

            try {
                const response = await fetch("{{ route('user.ai.test-connection') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ api_key: apiKey, model: model })
                });

                const data = await response.json();
                btn.disabled = false;
                btn.innerHTML = origHtml;

                if (data.status === 'success') {
                    feedback.className = 'text-xs p-2.5 rounded-lg bg-[#F0FDF4] border border-[#86EFAC] text-[#166534] block';
                    feedback.innerHTML = `<i class="fa-solid fa-circle-check mr-1.5 text-[#0AB600]"></i><strong>${data.message}</strong><div class="text-[10px] text-[#15803D] mt-1">Respons Uji: "${data.sample}"</div>`;
                    
                    // Update header pill
                    document.getElementById('activeModelBadge').className = 'inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold border bg-[#0AB600]/10 text-[#0AB600] border-[#0AB600]/20';
                    document.getElementById('activeModelDot').className = 'w-2 h-2 rounded-full bg-[#0AB600] aq-pulse-dot';
                    document.getElementById('activeModelText').innerText = `Google Gemini (${model})`;
                    document.getElementById('sidebarStatusPill').className = 'text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#0AB600]/10 text-[#0AB600]';
                    document.getElementById('sidebarStatusPill').innerText = 'Terkoneksi';
                } else {
                    feedback.className = 'text-xs p-2.5 rounded-lg bg-[#FEF2F2] border border-[#FCA5A5] text-[#991B1B] block';
                    feedback.innerHTML = `<i class="fa-solid fa-circle-xmark mr-1.5 text-[#DC2626]"></i><strong>Gagal:</strong> ${data.message}`;
                }
            } catch (err) {
                console.error(err);
                btn.disabled = false;
                btn.innerHTML = origHtml;
                feedback.className = 'text-xs p-2.5 rounded-lg bg-[#FEF2F2] border border-[#FCA5A5] text-[#991B1B] block';
                feedback.innerHTML = '<i class="fa-solid fa-circle-xmark mr-1.5 text-[#DC2626]"></i><strong>Gagal:</strong> Terjadi kesalahan jaringan saat menguji koneksi.';
            }
        }

        async function handleSaveApiSettings(e) {
            e.preventDefault();
            const apiKey = document.getElementById('inputSidebarApiKey').value.trim();
            const model = document.getElementById('selectSidebarModel').value;
            const btn = document.getElementById('btnSaveApi');
            const feedback = document.getElementById('apiTestFeedback');

            const origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> <span>Menyimpan...</span>';

            try {
                const response = await fetch("{{ route('user.ai.save-settings') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ api_key: apiKey, model: model })
                });

                const data = await response.json();
                btn.disabled = false;
                btn.innerHTML = origHtml;

                if (data.status === 'success') {
                    feedback.className = 'text-xs p-2.5 rounded-lg bg-[#F0FDF4] border border-[#86EFAC] text-[#166534] block';
                    feedback.innerHTML = `<i class="fa-solid fa-circle-check mr-1.5 text-[#0AB600]"></i><strong>Sukses:</strong> ${data.message}`;

                    if (apiKey) {
                        document.getElementById('activeModelBadge').className = 'inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold border bg-[#0AB600]/10 text-[#0AB600] border-[#0AB600]/20';
                        document.getElementById('activeModelDot').className = 'w-2 h-2 rounded-full bg-[#0AB600] aq-pulse-dot';
                        document.getElementById('activeModelText').innerText = `Google Gemini (${model})`;
                        document.getElementById('sidebarStatusPill').className = 'text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#0AB600]/10 text-[#0AB600]';
                        document.getElementById('sidebarStatusPill').innerText = 'Tersimpan & Aktif';
                    } else {
                        document.getElementById('activeModelBadge').className = 'inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold border bg-[#F1F3F5] text-[#4B5563] border-[#E5E7EB]';
                        document.getElementById('activeModelDot').className = 'w-2 h-2 rounded-full bg-[#9CA3AF]';
                        document.getElementById('activeModelText').innerText = 'AquaSmart Heuristic Engine';
                        document.getElementById('sidebarStatusPill').className = 'text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#F1F3F5] text-[#4B5563]';
                        document.getElementById('sidebarStatusPill').innerText = 'Heuristic Mode';
                    }
                }
            } catch (err) {
                console.error(err);
                btn.disabled = false;
                btn.innerHTML = origHtml;
                feedback.className = 'text-xs p-2.5 rounded-lg bg-[#FEF2F2] border border-[#FCA5A5] text-[#991B1B] block';
                feedback.innerHTML = '<i class="fa-solid fa-circle-xmark mr-1.5 text-[#DC2626]"></i><strong>Gagal:</strong> Terjadi kendala saat menyimpan pengaturan.';
            }
        }

        function handleTextareaKeydown(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                document.getElementById('aiChatForm').dispatchEvent(new Event('submit'));
            }
        }

        function sendQuickPrompt(promptText) {
            document.getElementById('aiUserInput').value = promptText;
            document.getElementById('aiChatForm').dispatchEvent(new Event('submit'));
        }

        function formatMarkdownToHtml(markdown) {
            if (!markdown) return '';
            let html = markdown;

            // Alert block replacements conforming to DESIGN.md (Font Awesome Icons)
            html = html.replace(/>\s*\[!NOTE\]\s*\n>\s*(.+)/g, '<div class="p-3 my-2 rounded-lg bg-[#F8F9FA] border-l-4 border-[#0AB600] text-[#111827] text-xs leading-relaxed"><i class="fa-solid fa-lightbulb text-[#0AB600] mr-1.5"></i><strong>Catatan Sistem:</strong> $1</div>');
            html = html.replace(/>\s*\[!WARNING\]\s*\n>\s*(.+)/g, '<div class="p-3 my-2 rounded-lg bg-[#FFFBEB] border-l-4 border-[#F59E0B] text-[#92400E] text-xs leading-relaxed"><i class="fa-solid fa-triangle-exclamation text-[#F59E0B] mr-1.5"></i><strong>Peringatan:</strong> $1</div>');
            html = html.replace(/>\s*\[!IMPORTANT\]\s*\n>\s*(.+)/g, '<div class="p-3 my-2 rounded-lg bg-[#FEF2F2] border-l-4 border-[#EF4444] text-[#991B1B] text-xs leading-relaxed"><i class="fa-solid fa-circle-exclamation text-[#EF4444] mr-1.5"></i><strong>Penting:</strong> $1</div>');

            // Headers
            html = html.replace(/^#### (.+)$/gm, '<h4 class="text-xs font-bold uppercase tracking-wider text-[#4B5563] mt-3 mb-1.5">$1</h4>');
            html = html.replace(/^### (.+)$/gm, '<h3 class="text-sm font-bold text-[#111827] mt-3 mb-2">$1</h3>');
            html = html.replace(/^## (.+)$/gm, '<h2 class="text-base font-bold text-[#111827] mt-4 mb-2">$1</h2>');

            // Bold & Italics
            html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
            html = html.replace(/\*(.+?)\*/g, '<em>$1</em>');

            // Inline Code
            html = html.replace(/`([^`]+)`/g, '<code class="bg-[#F1F3F5] text-[#111827] px-1.5 py-0.5 rounded text-[11px] font-mono">$1</code>');

            // Bullet lists
            html = html.replace(/^\s*-\s+(.+)$/gm, '<li class="ml-4 list-disc text-[#4B5563] leading-relaxed">$1</li>');

            // Numbered lists
            html = html.replace(/^\s*(\d+)\.\s+(.+)$/gm, '<li class="ml-4 list-decimal text-[#4B5563] leading-relaxed">$2</li>');

            // Line breaks
            html = html.replace(/\n{2,}/g, '<br><br>');
            html = html.replace(/\n/g, '<br>');

            return html;
        }

        async function handleChatSubmit(e) {
            e.preventDefault();
            const input = document.getElementById('aiUserInput');
            const message = input.value.trim();
            if (!message) return;

            input.value = '';
            appendUserMessage(message);

            // Show Typing Indicator
            const typingBox = document.getElementById('aiTypingBox');
            const btnSend = document.getElementById('btnSendAi');
            typingBox.style.display = 'flex';
            btnSend.disabled = true;

            try {
                const response = await fetch("{{ route('user.ai.chat') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        message: message,
                        history: conversationHistory,
                        device_id: currentDeviceId
                    })
                });

                const data = await response.json();
                typingBox.style.display = 'none';
                btnSend.disabled = false;

                if (data.reply) {
                    appendAssistantMessage(data.reply);
                    conversationHistory.push({ role: 'user', content: message });
                    conversationHistory.push({ role: 'assistant', content: data.reply });
                } else {
                    appendAssistantMessage("Maaf, terjadi kendala saat memproses jawaban. Silakan coba kembali.");
                }
            } catch (err) {
                console.error(err);
                typingBox.style.display = 'none';
                btnSend.disabled = false;
                appendAssistantMessage("Gagal terhubung ke layanan AI. Pastikan koneksi internet aktif.");
            }
        }

        function appendUserMessage(text) {
            const container = document.getElementById('chatMessages');
            const div = document.createElement('div');
            div.className = 'ai-msg-user';
            div.textContent = text;
            container.appendChild(div);
            container.scrollTop = container.scrollHeight;
        }

        function appendAssistantMessage(markdown) {
            const container = document.getElementById('chatMessages');
            const div = document.createElement('div');
            div.className = 'ai-msg-assistant';
            div.innerHTML = formatMarkdownToHtml(markdown);

            // Add action tools (Copy)
            const actions = document.createElement('div');
            actions.className = 'mt-3 pt-2 border-t border-[#E5E7EB] flex items-center justify-end gap-2 text-[11px] text-[#9CA3AF]';
            actions.innerHTML = `
                <button type="button" onclick="copyAiText(this)" class="hover:text-[#0AB600] font-semibold flex items-center gap-1">
                    <i class="fa-solid fa-copy"></i> Salin
                </button>
            `;
            div.appendChild(actions);

            container.appendChild(div);
            container.scrollTop = container.scrollHeight;
        }

        function copyAiText(btn) {
            const parentMsg = btn.closest('.ai-msg-assistant');
            const text = parentMsg.innerText.replace('Salin', '').trim();
            navigator.clipboard.writeText(text).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-check text-[#0AB600]"></i> Tersalin!';
                setTimeout(() => btn.innerHTML = orig, 2000);
            });
        }

        function clearChat() {
            if (confirm('Bersihkan riwayat percakapan AI saat ini?')) {
                conversationHistory = [];
                const container = document.getElementById('chatMessages');
                container.innerHTML = `
                    <div class="ai-msg-assistant">
                        <div class="flex items-center gap-2 mb-1 text-[#0AB600] font-bold text-xs">
                            <i class="fa-solid fa-sparkles"></i>
                            <span>Percakapan telah dibersihkan. Silakan ajukan pertanyaan baru Anda.</span>
                        </div>
                    </div>
                `;
            }
        }

        async function runStationDiagnosis() {
            sendQuickPrompt("Lakukan Audit Kesehatan Menyeluruh untuk stasiun ini: Evaluasi tingkat toksisitas, kecukupan oksigen, risiko amonia bebas, dosis kapur jika diperlukan, serta rekomendasi mitigasi pakan.");
        }
    </script>
</x-app-layout>
