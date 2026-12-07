{{-- Minimal Accessibility & Theme Popover (Icon-Only Trigger, 1px Borders, Zero Shadow) --}}
<a href="#main-content" class="aq-skip-link">Lewati ke konten utama</a>

<div id="aqA11yRoot" class="aq-a11y-root" role="region" aria-label="Pengaturan Aksesibilitas">
    <style>
        .aq-skip-link {
            position: fixed;
            top: -100px;
            left: 16px;
            z-index: 10000;
            padding: 8px 14px;
            border-radius: 999px;
            background: #0AB600;
            color: #FFFFFF;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .aq-skip-link:focus {
            top: 14px;
            outline: 2px solid #111827;
            outline-offset: 2px;
        }

        /* Simple Icon-Only Trigger (Primary Color) */
        .aq-a11y-fab {
            position: fixed;
            right: 18px;
            bottom: 18px;
            z-index: 9500;
            width: 40px;
            height: 40px;
            padding: 0;
            border-radius: 50%;
            border: 1px solid #0AB600;
            background: #0AB600;
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: border-color 0.16s ease, background 0.16s ease;
        }
        .aq-a11y-fab:hover,
        .aq-a11y-fab[aria-expanded="true"] {
            background: #089A00;
            border-color: #089A00;
            color: #FFFFFF;
        }
        .aq-a11y-fab i {
            font-size: 18px;
            line-height: 1;
        }

        /* Simple Utility Popover */
        .aq-a11y-panel {
            position: fixed;
            right: 18px;
            bottom: 66px;
            z-index: 9500;
            width: min(290px, calc(100vw - 28px));
            max-height: calc(100svh - 96px);
            overflow-y: auto;
            border-radius: 14px;
            border: 1px solid #DDE6E1;
            background: #FFFFFF;
            color: #111827;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            display: none;
        }
        .aq-a11y-panel.is-open {
            display: block;
        }

        .aq-a11y-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            border-bottom: 1px solid #ECEFED;
        }
        .aq-a11y-head strong {
            font-size: 13px;
            font-weight: 700;
            color: #111827;
        }
        .aq-a11y-close {
            width: 26px;
            height: 26px;
            border-radius: 6px;
            border: 1px solid transparent;
            background: transparent;
            color: #6B7280;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 13px;
        }
        .aq-a11y-close:hover {
            color: #111827;
            background: #F3F6F5;
        }

        .aq-a11y-body {
            padding: 12px 14px 14px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .aq-a11y-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #6B7280;
            margin-bottom: 6px;
        }

        .aq-a11y-seg {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 3px;
            padding: 3px;
            border-radius: 9px;
            background: #F3F6F5;
            border: 1px solid #E5ECE8;
        }
        .aq-a11y-seg button {
            height: 30px;
            border-radius: 7px;
            border: 1px solid transparent;
            background: transparent;
            color: #4B5563;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }
        .aq-a11y-seg button.is-active {
            background: #0AB600;
            color: #FFFFFF;
            border-color: #0AB600;
        }

        .aq-a11y-fontbar {
            display: grid;
            grid-template-columns: 36px 1fr 36px;
            gap: 6px;
            align-items: center;
        }
        .aq-a11y-step-btn {
            height: 32px;
            border-radius: 8px;
            border: 1px solid #DDE6E1;
            background: #FFFFFF;
            color: #111827;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }
        .aq-a11y-step-btn:hover {
            border-color: #0AB600;
            color: #0AB600;
        }
        .aq-a11y-font-val {
            height: 32px;
            border-radius: 8px;
            border: 1px solid #ECEFED;
            background: #F8FAF9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: #111827;
        }

        .aq-a11y-list {
            display: flex;
            flex-direction: column;
            border: 1px solid #ECEFED;
            border-radius: 10px;
            overflow: hidden;
        }
        .aq-a11y-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            width: 100%;
            padding: 9px 11px;
            border: none;
            border-bottom: 1px solid #ECEFED;
            background: #FFFFFF;
            color: #374151;
            font-size: 12.5px;
            font-weight: 500;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
        }
        .aq-a11y-row:last-child {
            border-bottom: none;
        }
        .aq-a11y-row:hover {
            background: #F8FAF9;
        }

        .aq-a11y-switch {
            position: relative;
            width: 32px;
            height: 18px;
            border-radius: 999px;
            background: #D1D5DB;
            flex-shrink: 0;
            transition: background 0.16s ease;
        }
        .aq-a11y-switch::after {
            content: "";
            position: absolute;
            top: 2px;
            left: 2px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #FFFFFF;
            transition: transform 0.16s ease;
        }
        .aq-a11y-row.is-active .aq-a11y-switch {
            background: #0AB600;
        }
        .aq-a11y-row.is-active .aq-a11y-switch::after {
            transform: translateX(14px);
        }

        .aq-a11y-reset {
            width: 100%;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #DDE6E1;
            background: transparent;
            color: #6B7280;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }
        .aq-a11y-reset:hover {
            border-color: #111827;
            color: #111827;
        }

        /* Dark Mode Popover */
        html.aq-dark .aq-a11y-fab {
            background: #0AB600;
            border-color: #0AB600;
            color: #FFFFFF;
        }
        html.aq-dark .aq-a11y-fab:hover,
        html.aq-dark .aq-a11y-fab[aria-expanded="true"] {
            background: #089A00;
            border-color: #089A00;
            color: #FFFFFF;
        }
        html.aq-dark .aq-a11y-panel {
            background: #131C17;
            border-color: #25362B;
            color: #F3F7F4;
        }
        html.aq-dark .aq-a11y-head {
            border-bottom-color: #233329;
        }
        html.aq-dark .aq-a11y-head strong { color: #F3F7F4; }
        html.aq-dark .aq-a11y-close:hover { background: #1C2921; color: #FFFFFF; }
        html.aq-dark .aq-a11y-label { color: #9FB2A7; }
        html.aq-dark .aq-a11y-seg {
            background: #0F1713;
            border-color: #233329;
        }
        html.aq-dark .aq-a11y-seg button { color: #9FB2A7; }
        html.aq-dark .aq-a11y-seg button.is-active {
            background: #0AB600;
            color: #FFFFFF;
            border-color: #0AB600;
        }
        html.aq-dark .aq-a11y-step-btn,
        html.aq-dark .aq-a11y-font-val,
        html.aq-dark .aq-a11y-reset {
            background: #17231C;
            border-color: #273A2E;
            color: #E5EFE9;
        }
        html.aq-dark .aq-a11y-list { border-color: #233329; }
        html.aq-dark .aq-a11y-row {
            background: #131C17;
            border-bottom-color: #233329;
            color: #DCE7E0;
        }
        html.aq-dark .aq-a11y-row:hover { background: #19261E; }
        html.aq-dark .aq-a11y-switch { background: #33483C; }

        /* Global Accessibility Modes */
        html.aq-reduce-motion *,
        html.aq-reduce-motion *::before,
        html.aq-reduce-motion *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }

        html.aq-highlight-links a[href] {
            text-decoration: underline !important;
            text-underline-offset: 3px !important;
            text-decoration-thickness: 1.5px !important;
        }

        html.aq-readable-font body,
        html.aq-readable-font p,
        html.aq-readable-font li,
        html.aq-readable-font span,
        html.aq-readable-font td,
        html.aq-readable-font a {
            letter-spacing: 0.03em !important;
            word-spacing: 0.08em !important;
            line-height: 1.72 !important;
        }

        html.aq-high-contrast {
            filter: contrast(1.15);
        }

        @media (max-width: 760px) {
            body:has(#gdAdminApp) .aq-a11y-fab { bottom: 72px; }
            body:has(#gdAdminApp) .aq-a11y-panel { bottom: 120px; }
        }
    </style>

    {{-- Icon-Only Trigger --}}
    <button type="button"
            id="aqA11yToggle"
            class="aq-a11y-fab"
            aria-expanded="false"
            aria-controls="aqA11yPanel"
            aria-label="Aksesibilitas"
            title="Aksesibilitas (Alt + A)">
        <i class="fa-solid fa-universal-access" aria-hidden="true"></i>
    </button>

    {{-- Simple Utility Popover --}}
    <div id="aqA11yPanel"
         class="aq-a11y-panel"
         role="dialog"
         aria-label="Pengaturan Aksesibilitas">
        <div class="aq-a11y-head">
            <strong>Aksesibilitas</strong>
            <button type="button" id="aqA11yClose" class="aq-a11y-close" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="aq-a11y-body">
            <div>
                <span class="aq-a11y-label">Tema</span>
                <div class="aq-a11y-seg" role="radiogroup" aria-label="Pilih tema">
                    <button type="button" data-aq-theme="system" aria-pressed="false">Sistem</button>
                    <button type="button" data-aq-theme="light" aria-pressed="false">Terang</button>
                    <button type="button" data-aq-theme="dark" aria-pressed="false">Gelap</button>
                </div>
            </div>

            <div>
                <span class="aq-a11y-label">Ukuran Teks</span>
                <div class="aq-a11y-fontbar">
                    <button type="button" id="aqFontDec" class="aq-a11y-step-btn" aria-label="Perkecil teks">A-</button>
                    <div id="aqFontLabel" class="aq-a11y-font-val">100%</div>
                    <button type="button" id="aqFontInc" class="aq-a11y-step-btn" aria-label="Perbesar teks">A+</button>
                </div>
            </div>

            <div>
                <span class="aq-a11y-label">Tampilan</span>
                <div class="aq-a11y-list">
                    <button type="button" class="aq-a11y-row" data-aq-toggle="highContrast" aria-pressed="false">
                        <span>Kontras Tinggi</span>
                        <span class="aq-a11y-switch" aria-hidden="true"></span>
                    </button>
                    <button type="button" class="aq-a11y-row" data-aq-toggle="reduceMotion" aria-pressed="false">
                        <span>Kurangi Animasi</span>
                        <span class="aq-a11y-switch" aria-hidden="true"></span>
                    </button>
                    <button type="button" class="aq-a11y-row" data-aq-toggle="highlightLinks" aria-pressed="false">
                        <span>Sorot Tautan</span>
                        <span class="aq-a11y-switch" aria-hidden="true"></span>
                    </button>
                    <button type="button" class="aq-a11y-row" data-aq-toggle="readableFont" aria-pressed="false">
                        <span>Spasi Baca</span>
                        <span class="aq-a11y-switch" aria-hidden="true"></span>
                    </button>
                </div>
            </div>

            <button type="button" id="aqA11yReset" class="aq-a11y-reset">Reset</button>
        </div>
    </div>
</div>

<script>
    (function () {
        const STORAGE_KEY = 'aq_a11y_prefs_v1';
        const FONT_STEPS = [90, 100, 112, 125];
        const DEFAULTS = {
            theme: 'system',
            fontScale: 100,
            highContrast: false,
            reduceMotion: false,
            highlightLinks: false,
            readableFont: false,
        };

        const mediaDark = window.matchMedia('(prefers-color-scheme: dark)');

        function loadPrefs() {
            try {
                const raw = localStorage.getItem(STORAGE_KEY);
                return raw ? { ...DEFAULTS, ...JSON.parse(raw) } : { ...DEFAULTS };
            } catch (e) {
                return { ...DEFAULTS };
            }
        }

        function savePrefs(prefs) {
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(prefs));
            } catch (e) { /* ignore */ }
        }

        function resolveEffectiveDark(themeMode) {
            if (themeMode === 'dark') return true;
            if (themeMode === 'light') return false;
            return mediaDark.matches;
        }

        function applyPrefs(prefs) {
            const html = document.documentElement;
            const isDark = resolveEffectiveDark(prefs.theme);

            html.classList.toggle('aq-dark', isDark);
            html.dataset.aqTheme = isDark ? 'dark' : 'light';
            html.style.fontSize = prefs.fontScale + '%';

            html.classList.toggle('aq-high-contrast', !!prefs.highContrast);
            html.classList.toggle('aq-reduce-motion', !!prefs.reduceMotion);
            html.classList.toggle('aq-highlight-links', !!prefs.highlightLinks);
            html.classList.toggle('aq-readable-font', !!prefs.readableFont);

            document.querySelectorAll('[data-aq-theme]').forEach((btn) => {
                const active = btn.dataset.aqTheme === prefs.theme;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            document.querySelectorAll('[data-aq-toggle]').forEach((btn) => {
                const key = btn.dataset.aqToggle;
                const active = !!prefs[key];
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            const fontLbl = document.getElementById('aqFontLabel');
            if (fontLbl) fontLbl.textContent = prefs.fontScale + '%';
        }

        let state = loadPrefs();
        applyPrefs(state);

        mediaDark.addEventListener('change', () => {
            if (state.theme === 'system') applyPrefs(state);
        });

        const toggleBtn = document.getElementById('aqA11yToggle');
        const panel = document.getElementById('aqA11yPanel');
        const closeBtn = document.getElementById('aqA11yClose');

        function setOpen(open) {
            if (!panel || !toggleBtn) return;
            panel.classList.toggle('is-open', open);
            toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        toggleBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            setOpen(!panel.classList.contains('is-open'));
        });

        closeBtn?.addEventListener('click', () => setOpen(false));

        document.addEventListener('click', (e) => {
            if (panel?.classList.contains('is-open') && !panel.contains(e.target) && !toggleBtn.contains(e.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && panel?.classList.contains('is-open')) {
                setOpen(false);
                toggleBtn?.focus();
            }
            if (e.altKey && (e.key === 'a' || e.key === 'A')) {
                e.preventDefault();
                setOpen(!panel?.classList.contains('is-open'));
            }
        });

        document.querySelectorAll('[data-aq-theme]').forEach((btn) => {
            btn.addEventListener('click', () => {
                state.theme = btn.dataset.aqTheme;
                savePrefs(state);
                applyPrefs(state);
            });
        });

        document.querySelectorAll('[data-aq-toggle]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const key = btn.dataset.aqToggle;
                state[key] = !state[key];
                savePrefs(state);
                applyPrefs(state);
            });
        });

        document.getElementById('aqFontDec')?.addEventListener('click', () => {
            const idx = FONT_STEPS.indexOf(state.fontScale);
            const nextIdx = idx > 0 ? idx - 1 : 0;
            state.fontScale = FONT_STEPS[nextIdx];
            savePrefs(state);
            applyPrefs(state);
        });

        document.getElementById('aqFontInc')?.addEventListener('click', () => {
            const idx = FONT_STEPS.indexOf(state.fontScale);
            const nextIdx = idx >= 0 && idx < FONT_STEPS.length - 1 ? idx + 1 : FONT_STEPS.length - 1;
            state.fontScale = FONT_STEPS[nextIdx];
            savePrefs(state);
            applyPrefs(state);
        });

        document.getElementById('aqA11yReset')?.addEventListener('click', () => {
            state = { ...DEFAULTS };
            savePrefs(state);
            applyPrefs(state);
        });
    })();
</script>
