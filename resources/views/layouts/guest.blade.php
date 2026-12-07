<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' — AquaSmart Monitor | CoE STAS-RG' : 'AquaSmart Monitor — Portal Akun | CoE STAS-RG' }}</title>

    <meta name="description" content="{{ $metaDescription ?? 'Portal autentikasi AquaSmart Monitor by CoE STAS-RG. Pantau kualitas air secara real-time.' }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --lg-bg: #F3F6F5;
            --lg-surface: #FFFFFF;
            --lg-ink: #111827;
            --lg-muted: #6B7280;
            --lg-label: #374151;
            --lg-input-bg: #FFFFFF;
            --lg-input-border: #D8E2DD;
            --lg-input-focus: #0AB600;
            --lg-primary: #0AB600;
            --lg-primary-hover: #089A00;
            --lg-primary-ink: #FFFFFF;
            --lg-pill-bg: #FFFFFF;
            --lg-pill-border: #DDE7E2;
            --lg-pill-ink: #374151;
            --lg-divider: #E2EAE6;
            --lg-error: #DC2626;
        }

        html.aq-dark {
            --lg-bg: #0D120F;
            --lg-surface: #131B16;
            --lg-ink: #F3F7F4;
            --lg-muted: #93A399;
            --lg-label: #D1DDD5;
            --lg-input-bg: #151E19;
            --lg-input-border: #25342B;
            --lg-input-focus: #0AB600;
            --lg-primary: #0AB600;
            --lg-primary-hover: #089A00;
            --lg-primary-ink: #FFFFFF;
            --lg-pill-bg: #16201A;
            --lg-pill-border: #26362C;
            --lg-pill-ink: #D8E6DD;
            --lg-divider: #202D25;
            --lg-error: #F87171;
        }

        * {
            box-sizing: border-box;
            box-shadow: none !important;
            text-shadow: none !important;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            background: var(--lg-bg);
            color: var(--lg-ink);
            transition: background 0.25s ease, color 0.25s ease;
        }

        .lg-shell {
            min-height: 100svh;
            display: grid;
            grid-template-columns: minmax(0, 1.02fr) minmax(0, 1fr);
            padding: 14px;
            gap: 14px;
            background: var(--lg-bg);
        }

        /* ---------- Left Visual Art Card ---------- */
        .lg-visual {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            background: #0A140E;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 28px 30px;
            min-height: calc(100svh - 28px);
        }

        .lg-visual-video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.42;
            filter: saturate(1.15) contrast(1.08);
            pointer-events: none;
        }

        .lg-fluid {
            position: absolute;
            inset: -25%;
            pointer-events: none;
            background:
                radial-gradient(45% 42% at 24% 28%, rgba(34, 197, 94, 0.46) 0%, rgba(27, 107, 47, 0.16) 45%, transparent 72%),
                radial-gradient(50% 48% at 78% 18%, rgba(74, 222, 128, 0.34) 0%, rgba(20, 83, 45, 0.24) 48%, transparent 74%),
                radial-gradient(55% 50% at 52% 68%, rgba(16, 185, 129, 0.24) 0%, rgba(13, 38, 24, 0.55) 55%, transparent 80%),
                radial-gradient(42% 38% at 15% 82%, rgba(27, 107, 47, 0.45) 0%, transparent 70%);
            filter: blur(42px);
            animation: lgFluidDrift 18s ease-in-out infinite alternate;
        }

        .lg-fluid-2 {
            position: absolute;
            inset: -20%;
            pointer-events: none;
            background:
                radial-gradient(36% 44% at 68% 45%, rgba(110, 231, 183, 0.28) 0%, transparent 65%),
                radial-gradient(40% 35% at 32% 52%, rgba(27, 107, 47, 0.5) 0%, transparent 68%);
            filter: blur(55px);
            mix-blend-mode: screen;
            animation: lgFluidDrift2 22s ease-in-out infinite alternate;
        }

        .lg-visual-vignette {
            position: absolute;
            inset: 0;
            pointer-events: none;
            background:
                linear-gradient(180deg, rgba(8, 16, 11, 0.42) 0%, rgba(8, 16, 11, 0.12) 45%, rgba(6, 14, 9, 0.84) 100%);
        }

        @keyframes lgFluidDrift {
            0% { transform: translate3d(-2%, -2%, 0) scale(1) rotate(0deg); }
            50% { transform: translate3d(3%, 2%, 0) scale(1.06) rotate(3deg); }
            100% { transform: translate3d(-1%, 4%, 0) scale(1.03) rotate(-2deg); }
        }

        @keyframes lgFluidDrift2 {
            0% { transform: translate3d(3%, 1%, 0) scale(1.04); }
            100% { transform: translate3d(-3%, -3%, 0) scale(0.98); }
        }

        .lg-brand-top {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #FFFFFF;
            width: fit-content;
        }

        .lg-brand-top img {
            width: 30px;
            height: 30px;
            object-fit: contain;
        }

        .lg-brand-top span {
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #FFFFFF;
        }

        .lg-visual-copy {
            position: relative;
            z-index: 2;
            max-width: 440px;
        }

        .lg-visual-copy h2 {
            margin: 0;
            color: #FFFFFF;
            font-size: clamp(1.65rem, 2.3vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.18;
        }

        .lg-visual-copy p {
            margin: 10px 0 0;
            color: rgba(226, 240, 232, 0.72);
            font-size: 0.9rem;
            font-weight: 500;
            line-height: 1.55;
        }

        /* ---------- Right Form Area ---------- */
        .lg-right {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 64px 28px 36px;
        }

        .lg-top-bar {
            position: absolute;
            top: 14px;
            left: 20px;
            right: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .lg-mobile-brand {
            display: none;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: var(--lg-ink);
            font-weight: 800;
            font-size: 0.95rem;
        }

        .lg-mobile-brand img {
            width: 28px;
            height: 28px;
            object-fit: contain;
        }

        .lg-theme-btn {
            margin-left: auto;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid var(--lg-pill-border);
            background: var(--lg-pill-bg);
            color: var(--lg-pill-ink);
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .lg-theme-btn:hover {
            border-color: var(--lg-input-focus);
            color: var(--lg-input-focus);
        }

        .lg-form-wrap {
            width: 100%;
            max-width: 380px;
        }

        .lg-title {
            margin: 0;
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: -0.035em;
            color: var(--lg-ink);
            line-height: 1.15;
        }

        .lg-subtitle {
            margin: 8px 0 26px;
            font-size: 0.88rem;
            color: var(--lg-muted);
            font-weight: 500;
            line-height: 1.55;
        }

        .lg-status {
            margin-bottom: 18px;
            padding: 11px 14px;
            border-radius: 12px;
            background: rgba(10, 182, 0, 0.08);
            border: 1px solid rgba(10, 182, 0, 0.25);
            color: #088E00;
            font-size: 0.82rem;
            font-weight: 600;
            line-height: 1.5;
        }

        .lg-field {
            margin-bottom: 15px;
        }

        .lg-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 7px;
        }

        .lg-label {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--lg-label);
        }

        .lg-forgot {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--lg-muted);
            text-decoration: none;
            transition: color 0.16s ease;
        }

        .lg-forgot:hover {
            color: var(--lg-input-focus);
        }

        .lg-input-box {
            position: relative;
        }

        .lg-input {
            width: 100%;
            height: 45px;
            padding: 0 14px;
            border-radius: 12px;
            border: 1px solid var(--lg-input-border);
            background: var(--lg-input-bg);
            color: var(--lg-ink);
            font-size: 0.9rem;
            font-weight: 500;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }

        .lg-input--pw {
            padding-right: 44px;
        }

        .lg-input::placeholder {
            color: var(--lg-muted);
            opacity: 0.7;
        }

        .lg-input:focus {
            border-color: var(--lg-input-focus);
        }

        .lg-eye-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--lg-muted);
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
            transition: color 0.16s ease;
        }

        .lg-eye-btn:hover {
            color: var(--lg-ink);
        }

        .lg-error {
            margin: 6px 0 0;
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--lg-error);
        }

        .lg-remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 4px 0 20px;
        }

        .lg-remember-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #0AB600;
            cursor: pointer;
            border-radius: 4px;
        }

        .lg-remember-row label {
            font-size: 0.8rem;
            color: var(--lg-muted);
            font-weight: 500;
            cursor: pointer;
            user-select: none;
        }

        .lg-submit {
            width: 100%;
            height: 47px;
            border: none;
            border-radius: 12px;
            background: var(--lg-primary);
            color: var(--lg-primary-ink);
            font-size: 0.9rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: background 0.18s ease, transform 0.16s ease;
        }

        .lg-submit:hover {
            background: var(--lg-primary-hover);
            transform: translateY(-1px);
        }

        .lg-submit:active {
            transform: translateY(0);
        }

        .lg-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 22px 0;
            color: var(--lg-muted);
            font-size: 0.76rem;
            font-weight: 600;
        }

        .lg-divider::before,
        .lg-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--lg-divider);
        }

        .lg-secondary-links {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .lg-ghost-btn {
            height: 42px;
            width: 100%;
            border-radius: 11px;
            border: 1px solid var(--lg-pill-border);
            background: var(--lg-pill-bg);
            color: var(--lg-ink);
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
            transition: border-color 0.16s ease, color 0.16s ease, background 0.16s ease;
        }

        .lg-ghost-btn:hover {
            border-color: var(--lg-input-focus);
            color: var(--lg-input-focus);
        }

        .lg-footer-note {
            margin-top: 22px;
            text-align: center;
            font-size: 0.82rem;
            color: var(--lg-muted);
            font-weight: 500;
        }

        .lg-footer-note a {
            color: var(--lg-ink);
            font-weight: 700;
            text-decoration: none;
            transition: color 0.16s ease;
        }

        .lg-footer-note a:hover {
            color: var(--lg-input-focus);
        }

        @media (max-width: 900px) {
            .lg-shell {
                grid-template-columns: 1fr;
                padding: 0;
            }

            .lg-visual {
                display: none;
            }

            .lg-right {
                min-height: 100svh;
                padding: 84px 22px 32px;
            }

            .lg-mobile-brand {
                display: inline-flex;
            }
        }
    </style>
</head>
<body>
    <div class="lg-shell">
        {{-- KIRI: Visual Fluid Emerald Panel --}}
        <section class="lg-visual" aria-label="AquaSmart Monitor">
            <video autoplay muted loop playsinline class="lg-visual-video">
                <source src="{{ asset('assets/videos/auth-bg.webm') }}" type="video/webm">
            </video>
            <div class="lg-fluid" aria-hidden="true"></div>
            <div class="lg-fluid-2" aria-hidden="true"></div>
            <div class="lg-visual-vignette" aria-hidden="true"></div>

            <a href="/" class="lg-brand-top">
                <img src="{{ asset('assets/images/logo.png') }}" alt="AquaSmart Logo">
                <span>AquaSmart</span>
            </a>

            <div class="lg-visual-copy">
                <h2>{{ $heroTitle ?? 'Pantau kualitas air lebih tenang dan akurat.' }}</h2>
                <p>{{ $heroSubtitle ?? 'Telemetri sensor real-time, peringatan dini, dan laporan otomatis dari CoE STAS-RG.' }}</p>
            </div>
        </section>

        {{-- KANAN: Form Auth Minimalis --}}
        <main id="main-content" class="lg-right">
            <div class="lg-top-bar">
                <a href="/" class="lg-mobile-brand">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="AquaSmart Logo">
                    <span>AquaSmart</span>
                </a>
            </div>

            <div class="lg-form-wrap">
                {{ $slot }}
            </div>
        </main>
    </div>

    <script>
        function toggleAuthPassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            if (icon) {
                icon.className = isHidden ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
            }
        }
    </script>
    <x-accessibility-widget />
</body>
</html>
