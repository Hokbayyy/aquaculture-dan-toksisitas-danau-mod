{{-- 🤖 AquaSmart Floating AI Copilot Widget (Global Bottom-Right) --}}
<div id="aquaFloatingAiRoot" class="fixed bottom-6 right-6 z-[9999] font-sans antialiased">

    <!-- 1. Floating Toggle Button -->
    <button type="button"
            id="aquaFloatingAiBtn"
            onclick="toggleAquaFloatingAi()"
            class="flex items-center gap-2.5 px-4 py-3 rounded-full bg-[#0AB600] hover:bg-[#089A00] text-white font-bold text-xs shadow-lg shadow-[#0AB600]/30 hover:scale-105 active:scale-95 transition-all cursor-pointer group"
            aria-label="Tanya AquaSmart AI">
        <span class="relative flex items-center justify-center w-6 h-6 rounded-full bg-white/20">
            <i class="fa-solid fa-wand-magic-sparkles text-sm text-white"></i>
            <span class="absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-white border-2 border-[#0AB600] animate-ping"></span>
        </span>
        <span class="tracking-wide">Tanya AI</span>
    </button>

    <!-- 2. Floating AI Chat Popover Window -->
    <div id="aquaFloatingAiWindow"
         class="hidden absolute bottom-16 right-0 w-[360px] sm:w-[390px] h-[520px] max-h-[82vh] bg-white rounded-2xl border border-[#E5E7EB] shadow-2xl flex-col overflow-hidden transition-all duration-300 transform origin-bottom-right">

        <!-- Window Header -->
        <div class="p-3.5 px-4 bg-[#FAFBFC] border-b border-[#E5E7EB] flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#0AB600] flex items-center justify-center text-white text-xs">
                    <i class="fa-solid fa-robot"></i>
                </div>
                <div>
                    <h3 class="text-xs font-bold text-[#111827] m-0 leading-tight">AquaSmart AI</h3>
                    <span class="text-[10px] text-[#0AB600] font-semibold flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#0AB600]"></span>
                        Live Telemetri Terhubung
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-1.5">
                <a href="{{ route('user.ai.index') }}" target="_blank" class="w-7 h-7 rounded-lg hover:bg-[#F1F3F5] text-[#4B5563] flex items-center justify-center text-xs transition-colors" title="Buka Halaman Lengkap">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
                <button type="button" onclick="toggleAquaFloatingAi()" class="w-7 h-7 rounded-lg hover:bg-[#F1F3F5] text-[#4B5563] flex items-center justify-center text-xs transition-colors" title="Tutup">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        </div>

        <!-- Chat Stream Messages -->
        <div id="floatingAiMessages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-[#FAFBFC] text-xs">
            <!-- Welcome Assistant Bubble -->
            <div class="bg-white border border-[#E5E7EB] rounded-xl p-3 text-[#111827] leading-relaxed shadow-sm">
                <div class="text-[#0AB600] font-bold mb-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-sparkles text-[11px]"></i>
                    <span>Halo, {{ auth()->user()->name ?? 'User' }}!</span>
                </div>
                <p class="text-[#4B5563] m-0 mb-2.5">
                    Saya asisten AI Limnologi perairan. Butuh analisis oksigen, pakan, kapur, atau prediksi kualitas air danau saat ini?
                </p>

                <!-- Mini Quick Suggestion Chips (Font Awesome Icons) -->
                <div class="flex flex-wrap gap-1 pt-1.5 border-t border-[#F0F1F3]">
                    <button type="button" onclick="sendFloatingQuickPrompt('Analisis kecukupan oksigen (DO) dan takaran pakan ikan hari ini')" class="px-2 py-1 rounded-full bg-[#F8F9FA] border border-[#E5E7EB] text-[#4B5563] hover:border-[#0AB600] hover:text-[#089A00] text-[10px] font-semibold transition-all inline-flex items-center gap-1">
                        <i class="fa-solid fa-fish text-[#0AB600]"></i>
                        <span>Cek Oksigen & Pakan</span>
                    </button>
                    <button type="button" onclick="sendFloatingQuickPrompt('Berapa takaran kapur dolomit yang harus diberikan berdasarkan pH saat ini?')" class="px-2 py-1 rounded-full bg-[#F8F9FA] border border-[#E5E7EB] text-[#4B5563] hover:border-[#0AB600] hover:text-[#089A00] text-[10px] font-semibold transition-all inline-flex items-center gap-1">
                        <i class="fa-solid fa-flask text-[#0AB600]"></i>
                        <span>Takaran Kapur</span>
                    </button>
                    <button type="button" onclick="sendFloatingQuickPrompt('Apakah ada indikasi gas beracun H2S atau anoksia dasar air?')" class="px-2 py-1 rounded-full bg-[#F8F9FA] border border-[#E5E7EB] text-[#4B5563] hover:border-[#0AB600] hover:text-[#089A00] text-[10px] font-semibold transition-all inline-flex items-center gap-1">
                        <i class="fa-solid fa-triangle-exclamation text-[#0AB600]"></i>
                        <span>Bahaya Gas H2S</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Typing Indicator -->
        <div id="floatingAiTyping" class="px-4 py-1.5 bg-white border-t border-[#E5E7EB] flex items-center gap-2 text-[11px] text-[#0AB600] font-semibold" style="display: none;">
            <i class="fa-solid fa-circle-notch fa-spin text-xs"></i>
            <span>AI sedang menganalisis telemetri...</span>
        </div>

        <!-- Input Box -->
        <div class="p-2.5 bg-white border-t border-[#E5E7EB]">
            <form id="floatingAiForm" onsubmit="handleFloatingAiSubmit(event)" class="flex items-center gap-1.5">
                <input type="text"
                       id="floatingAiInput"
                       placeholder="Ketik pertanyaan perairan..."
                       class="flex-1 bg-[#FAFBFC] border border-[#E5E7EB] rounded-lg px-3 py-2 text-xs text-[#111827] focus:bg-white focus:border-[#0AB600] focus:ring-1 focus:ring-[#0AB600] placeholder-[#9CA3AF]">

                <button type="submit" id="btnSendFloatingAi" class="h-8 px-3 rounded-lg bg-[#0AB600] hover:bg-[#089A00] text-white text-xs font-bold transition-all flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-paper-plane text-[10px]"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    let isFloatingAiOpen = false;
    let floatingAiHistory = [];

    function toggleAquaFloatingAi() {
        const win = document.getElementById('aquaFloatingAiWindow');
        const btn = document.getElementById('aquaFloatingAiBtn');
        isFloatingAiOpen = !isFloatingAiOpen;

        if (isFloatingAiOpen) {
            win.classList.remove('hidden');
            win.classList.add('flex');
            setTimeout(() => document.getElementById('floatingAiInput').focus(), 100);
        } else {
            win.classList.add('hidden');
            win.classList.remove('flex');
        }
    }

    function sendFloatingQuickPrompt(text) {
        document.getElementById('floatingAiInput').value = text;
        document.getElementById('floatingAiForm').dispatchEvent(new Event('submit'));
    }

    function parseMiniMarkdown(text) {
        if (!text) return '';
        let html = text;
        html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        html = html.replace(/\*(.+?)\*/g, '<em>$1</em>');
        html = html.replace(/`([^`]+)`/g, '<code class="bg-[#F1F3F5] text-[#111827] px-1 py-0.5 rounded font-mono text-[10px]">$1</code>');
        html = html.replace(/^\s*-\s+(.+)$/gm, '<li class="ml-3 list-disc">$1</li>');
        html = html.replace(/\n{2,}/g, '<br><br>');
        html = html.replace(/\n/g, '<br>');
        return html;
    }

    async function handleFloatingAiSubmit(e) {
        e.preventDefault();
        const input = document.getElementById('floatingAiInput');
        const message = input.value.trim();
        if (!message) return;

        input.value = '';
        appendFloatingUserMsg(message);

        const typing = document.getElementById('floatingAiTyping');
        const btn = document.getElementById('btnSendFloatingAi');
        typing.style.display = 'flex';
        btn.disabled = true;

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
                    history: floatingAiHistory
                })
            });

            const data = await response.json();
            typing.style.display = 'none';
            btn.disabled = false;

            if (data.reply) {
                appendFloatingAssistantMsg(data.reply);
                floatingAiHistory.push({ role: 'user', content: message });
                floatingAiHistory.push({ role: 'assistant', content: data.reply });
            } else {
                appendFloatingAssistantMsg("Maaf, terjadi kendala saat memproses jawaban. Silakan coba kembali.");
            }
        } catch (err) {
            console.error(err);
            typing.style.display = 'none';
            btn.disabled = false;
            appendFloatingAssistantMsg("Gagal terhubung ke layanan AI. Pastikan koneksi internet aktif.");
        }
    }

    function appendFloatingUserMsg(text) {
        const c = document.getElementById('floatingAiMessages');
        const div = document.createElement('div');
        div.className = 'ml-auto max-w-[85%] bg-[#0AB600] text-white rounded-xl rounded-tr-none p-2.5 text-xs leading-relaxed font-medium';
        div.textContent = text;
        c.appendChild(div);
        c.scrollTop = c.scrollHeight;
    }

    function appendFloatingAssistantMsg(text) {
        const c = document.getElementById('floatingAiMessages');
        const div = document.createElement('div');
        div.className = 'mr-auto max-w-[92%] bg-white border border-[#E5E7EB] rounded-xl rounded-tl-none p-3 text-xs text-[#111827] leading-relaxed shadow-sm';
        div.innerHTML = parseMiniMarkdown(text);
        c.appendChild(div);
        c.scrollTop = c.scrollHeight;
    }
</script>
