<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Page Title & SEO Meta Tags -->
    <title>{{ __('landing.seo_title') }}</title>
    <meta name="description" content="{{ __('landing.seo_desc') }}">
    <meta name="keywords" content="AquaSmart Buoy, monitoring kualitas air, IoT perikanan, smart aquaculture, kualitas air danau, sensor pH air, dissolved oxygen, STAS-RG Telkom University">
    <meta name="author" content="Center of Excellence STAS-RG Telkom University">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Favicon & App Icons -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logo.png') }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="AquaSmart Monitor — Real-Time IoT Water Quality Intelligence">
    <meta property="og:description" content="{{ __('landing.seo_desc') }}">
    <meta property="og:image" content="{{ asset('assets/images/logo.png') }}">
    <meta property="og:site_name" content="AquaSmart Monitor">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="AquaSmart Monitor — Real-Time IoT Water Quality Intelligence">
    <meta name="twitter:description" content="{{ __('landing.seo_desc') }}">
    <meta name="twitter:image" content="{{ asset('assets/images/logo.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ asset('assets/css/landing_page.css') }}">

    {{-- Early Dark Theme Init Script (Prevent Theme Flash) --}}
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                document.documentElement.classList.add('dark-theme');
            } else {
                document.documentElement.classList.remove('dark-theme');
            }
        })();
    </script>

    {{-- 3D model viewer (Google) for the hero asset --}}
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.5.0/model-viewer.min.js"></script>
</head>

<body>

    {{-- ============================== NAVBAR ============================== --}}
    <header class="nav">
        <div class="container nav__inner">
            <a href="#top" class="brand">
                <span class="brand__mark">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="AquaSmart Logo">
                </span>
                <span class="brand__text">
                    <span class="brand__name">Aqua Smart Monitor</span>
                    <span class="brand__sub">by CoE STAS-RG</span>
                </span>
            </a>

            {{-- Desktop Navigation Links --}}
            <nav class="nav__links" id="navLinks">
                <div class="nav__links-group">
                    <a href="#about">{{ __('landing.nav_about') }}</a>
                    <a href="#impact">{{ __('landing.nav_impact') }}</a>
                    <a href="#team">{{ __('landing.nav_team') }}</a>
                    <a href="#partners">{{ __('landing.nav_partners') }}</a>
                    <a href="#contact">{{ __('landing.nav_contact') }}</a>
                </div>

                {{-- Mobile Controls & Actions --}}
                <div class="nav__mobile-action">
                    {{-- Mobile Theme & Language Selector --}}
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px;">
                        <button type="button" class="theme-toggle-btn w-full" id="mobileThemeToggle" style="width: 100%; height: 42px; font-size: 13px; font-weight: 600; gap: 8px;">
                            <i class="fa-solid fa-circle-half-stroke"></i>
                            <span id="mobileThemeLabel">{{ __('landing.dark_mode') }}</span>
                        </button>

                        <div style="display: flex; border: 1px solid var(--border); border-radius: 10px; overflow: hidden; background: var(--surface);">
                            <a href="{{ route('language.switch', ['locale' => 'id']) }}" style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 6px; font-size: 13px; font-weight: 700; height: 42px; {{ session('locale', app()->getLocale()) === 'id' ? 'background: var(--primary); color: #fff;' : 'color: var(--text-secondary);' }}">
                                <svg style="width: 16px; height: 11px; border-radius: 2px; flex-shrink: 0;" viewBox="0 0 3 2">
                                    <rect width="3" height="1" fill="#E70011"/>
                                    <rect y="1" width="3" height="1" fill="#FFFFFF"/>
                                </svg>
                                <span>ID</span>
                            </a>
                            <a href="{{ route('language.switch', ['locale' => 'en']) }}" style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 6px; font-size: 13px; font-weight: 700; height: 42px; {{ session('locale', app()->getLocale()) === 'en' ? 'background: var(--primary); color: #fff;' : 'color: var(--text-secondary);' }}">
                                <svg style="width: 16px; height: 11px; border-radius: 2px; flex-shrink: 0;" viewBox="0 0 60 30">
                                    <clipPath id="uk-flag-mob"><path d="M0 0v30h60V0z"/></clipPath>
                                    <path d="M0 0v30h60V0z" fill="#012169"/>
                                    <path d="M0 0l60 30m0-30L0 30" stroke="#fff" stroke-width="6"/>
                                    <path d="M0 0l60 30m0-30L0 30" stroke="#C8102E" stroke-width="4" clip-path="url(#uk-flag-mob)"/>
                                    <path d="M30 0v30M0 15h60" stroke="#fff" stroke-width="10"/>
                                    <path d="M30 0v30M0 15h60" stroke="#C8102E" stroke-width="6"/>
                                </svg>
                                <span>EN</span>
                            </a>
                        </div>
                    </div>

                    @auth
                    <a href="{{ url('/user/dashboard') }}" class="btn btn--primary btn--mobile-auth">{{ __('landing.nav_dashboard') }}</a>
                    @else
                    <a href="{{ route('login') }}" class="btn btn--primary btn--mobile-auth">{{ __('landing.nav_login') }}</a>
                    @endauth
                </div>
            </nav>

            {{-- Right Controls (Theme, Language, Auth Button, Hamburger) --}}
            <div class="nav__actions">
                <div class="nav__controls">
                    {{-- Dark / Light Mode Toggle --}}
                    <button type="button" class="theme-toggle-btn" id="themeToggleBtn" aria-label="Toggle Theme" title="{{ __('landing.dark_mode') }}">
                        <i class="fa-solid fa-moon text-sm theme-icon-moon"></i>
                        <i class="fa-solid fa-sun text-sm theme-icon-sun" style="display: none;"></i>
                    </button>

                    {{-- Language Switcher Dropdown with Flags --}}
                    <div class="lang-switch-wrap">
                        <button type="button" class="lang-btn" id="langBtn" aria-label="Select Language">
                            @if(session('locale', app()->getLocale()) === 'id')
                            <svg style="width: 18px; height: 12px; border-radius: 2px; flex-shrink: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.15);" viewBox="0 0 3 2">
                                <rect width="3" height="1" fill="#E70011"/>
                                <rect y="1" width="3" height="1" fill="#FFFFFF"/>
                            </svg>
                            @else
                            <svg style="width: 18px; height: 12px; border-radius: 2px; flex-shrink: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.15);" viewBox="0 0 60 30">
                                <clipPath id="uk-flag-top"><path d="M0 0v30h60V0z"/></clipPath>
                                <path d="M0 0v30h60V0z" fill="#012169"/>
                                <path d="M0 0l60 30m0-30L0 30" stroke="#fff" stroke-width="6"/>
                                <path d="M0 0l60 30m0-30L0 30" stroke="#C8102E" stroke-width="4" clip-path="url(#uk-flag-top)"/>
                                <path d="M30 0v30M0 15h60" stroke="#fff" stroke-width="10"/>
                                <path d="M30 0v30M0 15h60" stroke="#C8102E" stroke-width="6"/>
                            </svg>
                            @endif
                            <span>{{ strtoupper(session('locale', app()->getLocale())) }}</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-gray-400"></i>
                        </button>
                        <div class="lang-dropdown" id="langDropdown">
                            <a href="{{ route('language.switch', ['locale' => 'id']) }}" class="lang-dropdown-item {{ session('locale', app()->getLocale()) === 'id' ? 'active' : '' }}">
                                <span style="display: flex; align-items: center; gap: 8px;">
                                    <svg style="width: 18px; height: 12px; border-radius: 2px; flex-shrink: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.15);" viewBox="0 0 3 2">
                                        <rect width="3" height="1" fill="#E70011"/>
                                        <rect y="1" width="3" height="1" fill="#FFFFFF"/>
                                    </svg>
                                    Bahasa Indonesia
                                </span>
                                @if(session('locale', app()->getLocale()) === 'id')
                                <i class="fa-solid fa-check text-xs"></i>
                                @endif
                            </a>
                            <a href="{{ route('language.switch', ['locale' => 'en']) }}" class="lang-dropdown-item {{ session('locale', app()->getLocale()) === 'en' ? 'active' : '' }}">
                                <span style="display: flex; align-items: center; gap: 8px;">
                                    <svg style="width: 18px; height: 12px; border-radius: 2px; flex-shrink: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.15);" viewBox="0 0 60 30">
                                        <clipPath id="uk-flag-dd"><path d="M0 0v30h60V0z"/></clipPath>
                                        <path d="M0 0v30h60V0z" fill="#012169"/>
                                        <path d="M0 0l60 30m0-30L0 30" stroke="#fff" stroke-width="6"/>
                                        <path d="M0 0l60 30m0-30L0 30" stroke="#C8102E" stroke-width="4" clip-path="url(#uk-flag-dd)"/>
                                        <path d="M30 0v30M0 15h60" stroke="#fff" stroke-width="10"/>
                                        <path d="M30 0v30M0 15h60" stroke="#C8102E" stroke-width="6"/>
                                    </svg>
                                    English
                                </span>
                                @if(session('locale', app()->getLocale()) === 'en')
                                <i class="fa-solid fa-check text-xs"></i>
                                @endif
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Desktop Auth Button --}}
                <div class="nav__desktop-action">
                    @auth
                    <a href="{{ url('/user/dashboard') }}" class="btn btn--primary btn--nav">{{ __('landing.nav_dashboard') }}</a>
                    @else
                    <a href="{{ route('login') }}" class="btn btn--primary btn--nav">{{ __('landing.nav_login') }}</a>
                    @endauth
                </div>

                {{-- Mobile Hamburger Toggle --}}
                <button class="nav__toggle" id="navToggle" aria-label="Toggle menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    {{-- ============================== HERO ============================== --}}
    <section class="hero" id="top">
        <div class="container hero__grid">
            <div class="hero__content">
                <h1 class="hero__title">{{ __('landing.hero_title') }}</h1>
                <p class="hero__text">
                    {{ __('landing.hero_desc') }}
                </p>
                <div class="hero__actions">
                    @auth
                    <a href="{{ url('/user/dashboard') }}" class="btn btn--primary">{{ __('landing.view_dashboard') }}</a>
                    @else
                    <a href="{{ route('login') }}" class="btn btn--primary">{{ __('landing.view_dashboard') }}</a>
                    @endauth
                    <a href="#about" class="btn btn--light">{{ __('landing.publications') }}</a>
                </div>
            </div>

            <div class="hero__visual">
                <model-viewer
                    class="hero__model"
                    src="{{ asset('assets/models/aquasmart-buoy.glb') }}"
                    alt="AquaSmart Buoy 3D"
                    camera-controls
                    auto-rotate
                    auto-rotate-delay="0"
                    rotation-per-second="20deg"
                    interaction-prompt="none"
                    shadow-intensity="1"
                    exposure="1"
                    environment-image="neutral"
                    loading="eager"
                    reveal="auto">
                    {{-- Custom Modern Loading Component --}}
                    <div slot="poster" class="model-loader">
                        <div class="model-loader__spinner"></div>
                        <div class="model-loader__text">{{ __('landing.model_loading') }}</div>
                    </div>
                    <div slot="progress-bar" style="display:none;"></div>
                </model-viewer>

                <div class="live-card" id="liveCard">
                    <div class="live-card__head">
                        <span class="live-dot"></span>
                        {{ __('landing.live_sensor_data') }} - <span id="liveDevice">{{ optional(optional($latestReading)->device)->name ?? 'Pond #3' }}</span>
                    </div>
                    <div class="live-card__metrics">
                        <div class="metric">
                            <span class="metric__label">pH</span>
                            <span class="metric__val" id="livePh">{{ $latestReading && $latestReading->ph !== null ? number_format($latestReading->ph, 2) : '—' }}</span>
                        </div>
                        <div class="metric">
                            <span class="metric__label">Suhu</span>
                            <span class="metric__val" id="liveTemp">{{ $latestReading && $latestReading->water_temperature !== null ? number_format($latestReading->water_temperature, 1) . '°' : '—' }}</span>
                        </div>
                        <div class="metric">
                            <span class="metric__label">DO</span>
                            <span class="metric__val" id="liveDo">{{ $latestReading && $latestReading->dissolved_oxygen !== null ? number_format($latestReading->dissolved_oxygen, 1) : '—' }}</span>
                        </div>
                    </div>
                    <div class="live-card__time" id="liveTime">
                        {{ $latestReading && $latestReading->reading_time ? __('landing.update_at') . ' ' . $latestReading->reading_time->format('H:i:s') : __('landing.no_data_yet') }}
                    </div>
                </div>
                <span class="hero__connector" aria-hidden="true"></span>
            </div>
        </div>
    </section>

    {{-- ============================== IMPACT STATS ============================== --}}
    <section class="section" id="impact">
        <div class="container">
            <h2 class="section__title">{{ __('landing.impact_title') }}</h2>
            <div class="stats__grid">
                <div class="stat">
                    <span class="stat__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 12h4l3 8 4-16 3 8h4" />
                        </svg>
                    </span>
                    <div>
                        <div class="stat__value">50+</div>
                        <div class="stat__label">{{ __('landing.stat_nodes') }}</div>
                    </div>
                </div>
                <div class="stat">
                    <span class="stat__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="3" />
                            <path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2" />
                        </svg>
                    </span>
                    <div>
                        <div class="stat__value">{{ __('landing.stat_ai_title') }}</div>
                        <div class="stat__label">{{ __('landing.stat_ai_desc') }}</div>
                    </div>
                </div>
                <div class="stat">
                    <span class="stat__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M13 2L3 14h7l-1 8 10-12h-7z" />
                        </svg>
                    </span>
                    <div>
                        <div class="stat__value">{{ __('landing.stat_latency_title') }}</div>
                        <div class="stat__label">{{ __('landing.stat_latency_desc') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================== RESEARCH PILLARS ============================== --}}
    <section class="section pillars" id="about">
        <div class="container">
            <h2 class="section__title">{{ __('landing.pillars_title') }}</h2>
            <div class="pillars__grid">
                <article class="pillar">
                    <span class="pillar__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="4" y="4" width="16" height="16" rx="2" />
                            <path d="M9 2v2M15 2v2M9 20v2M15 20v2M2 9h2M2 15h2M20 9h2M20 15h2" />
                            <rect x="9" y="9" width="6" height="6" rx="1" />
                        </svg>
                    </span>
                    <h3 class="pillar__title">{{ __('landing.pillar_1_title') }}</h3>
                    <p class="pillar__text">{{ __('landing.pillar_1_desc') }}</p>
                </article>
                <article class="pillar">
                    <span class="pillar__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="2" />
                            <path d="M12 2a4 4 0 0 0-4 4 4 4 0 0 0-2 7 4 4 0 0 0 6 5 4 4 0 0 0 6-5 4 4 0 0 0-2-7 4 4 0 0 0-4-4z" />
                        </svg>
                    </span>
                    <h3 class="pillar__title">{{ __('landing.pillar_2_title') }}</h3>
                    <p class="pillar__text">{{ __('landing.pillar_2_desc') }}</p>
                </article>
                <article class="pillar">
                    <span class="pillar__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="18" height="14" rx="2" />
                            <path d="M7 13l3-3 2 2 4-4M3 21h18" />
                        </svg>
                    </span>
                    <h3 class="pillar__title">{{ __('landing.pillar_3_title') }}</h3>
                    <p class="pillar__text">{{ __('landing.pillar_3_desc') }}</p>
                </article>
                <article class="pillar">
                    <span class="pillar__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2s7 4 7 11a7 7 0 0 1-14 0c0-7 7-11 7-11z" />
                            <path d="M12 22V12" />
                        </svg>
                    </span>
                    <h3 class="pillar__title">{{ __('landing.pillar_4_title') }}</h3>
                    <p class="pillar__text">{{ __('landing.pillar_4_desc') }}</p>
                </article>
            </div>
        </div>
    </section>

    {{-- ============================== TEAM ============================== --}}
    <section class="section" id="team">
        <div class="container">
            <h2 class="section__title">{{ __('landing.team_title') }}</h2>
            <div class="team__grid">
                @php
                $colors = ['green', 'blue', 'purple', 'amber', 'teal', 'indigo', 'pink', 'rose'];

                $team = [
                    ['name' => 'Fatin Muflihuts Tsani', 'role' => 'Full Stack Developer'],
                    ['name' => 'Geo Bayu Febriando Dunggio', 'role' => 'UI UX Designer'],
                    ['name' => 'Chimika Bintang Fadjirijah', 'role' => 'IoT Developer'],
                    ['name' => 'Puteri Chika Arwana', 'role' => 'IoT Developer'],
                    ['name' => 'Erlangga Birawa Doza', 'role' => 'IoT Developer'],
                    ['name' => 'Renaldy Ariel Santoso', 'role' => 'Back End Developer'],
                    ['name' => 'Iffati Feruzia Putri', 'role' => 'IoT Developer'],
                    ['name' => 'Idris Syaifulloh', 'role' => 'Front End Developer'],
                ];
                @endphp
                @foreach ($team as $index => $member)
                <div class="member">
                    <div class="member__photo member__photo--{{ $colors[$index % count($colors)] }}">
                        {{ strtoupper(substr($member['name'], 0, 1)) }}
                    </div>
                    <div>
                        <div class="member__name">{{ $member['name'] }}</div>
                        <div class="member__role">{{ $member['role'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================== PARTNERS ============================== --}}
    <section class="section partners" id="partners">
        <div class="container">
            <h2 class="section__title">{{ __('landing.partners_title') }}</h2>
            <div class="partners__grid">
                <div class="partner">
                    <img src="{{ asset('assets/images/btp.png') }}" alt="Bandung Techno Park"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='block';">
                    <span class="partner__fallback" style="display:none;">Bandung Techno Park</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================== FOOTER & CONTACT ============================== --}}
    <footer class="footer" id="contact">
        <div class="container">
            <div class="footer__main">
                {{-- Col 1: Brand & Socials --}}
                <div class="footer__col footer__col--brand">
                    <a href="#top" class="brand brand--footer">
                        <span class="brand__mark">
                            <img src="{{ asset('assets/images/logo.png') }}" alt="AquaSmart Logo">
                        </span>
                        <span class="brand__text">
                            <span class="brand__name brand__name--footer">Aqua Smart Monitor</span>
                            <span class="brand__sub brand__sub--footer">by CoE STAS-RG</span>
                        </span>
                    </a>
                    <p class="footer__desc">
                        {{ __('landing.footer_desc') }}
                    </p>
                    <div class="footer__socials">
                        <a href="https://instagram.com" target="_blank" rel="noopener" class="footer__social-btn" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="https://linkedin.com" target="_blank" rel="noopener" class="footer__social-btn" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                        <a href="https://github.com" target="_blank" rel="noopener" class="footer__social-btn" aria-label="GitHub">
                            <i class="fa-brands fa-github"></i>
                        </a>
                        <a href="https://youtube.com" target="_blank" rel="noopener" class="footer__social-btn" aria-label="YouTube">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                        <a href="https://www.stas-rg.com" target="_blank" rel="noopener" class="footer__social-btn" aria-label="Website">
                            <i class="fa-solid fa-globe"></i>
                        </a>
                    </div>
                </div>

                {{-- Col 2: Navigation Links --}}
                <div class="footer__col">
                    <h3 class="footer__title">{{ __('landing.footer_nav') }}</h3>
                    <ul class="footer__links">
                        <li><a href="#about">{{ __('landing.nav_about') }}</a></li>
                        <li><a href="#impact">{{ __('landing.nav_impact') }}</a></li>
                        <li><a href="#team">{{ __('landing.nav_team') }}</a></li>
                        <li><a href="#partners">{{ __('landing.nav_partners') }}</a></li>
                        @auth
                        <li><a href="{{ url('/user/dashboard') }}">{{ __('landing.nav_dashboard') }}</a></li>
                        @else
                        <li><a href="{{ route('login') }}">{{ __('landing.nav_login') }}</a></li>
                        @endauth
                    </ul>
                </div>

                {{-- Col 3: Contact Details --}}
                <div class="footer__col">
                    <h3 class="footer__title">{{ __('landing.footer_contact') }}</h3>
                    <ul class="footer__contact-list">
                        <li>
                            <span class="footer__contact-icon">
                                <i class="fa-regular fa-envelope"></i>
                            </span>
                            <div>
                                <span class="footer__contact-label">Email</span>
                                <a class="footer__contact-val" href="mailto:userstas@mail.com">userstas@mail.com</a>
                            </div>
                        </li>
                        <li>
                            <span class="footer__contact-icon">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <div>
                                <span class="footer__contact-label">Phone</span>
                                <a class="footer__contact-val" href="tel:+6281315143774">+62 813-1514-3774</a>
                            </div>
                        </li>
                        <li>
                            <span class="footer__contact-icon">
                                <i class="fa-solid fa-globe"></i>
                            </span>
                            <div>
                                <span class="footer__contact-label">Website</span>
                                <a class="footer__contact-val" href="https://www.stas-rg.com" target="_blank" rel="noopener">www.stas-rg.com</a>
                            </div>
                        </li>
                        <li>
                            <span class="footer__contact-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </span>
                            <div>
                                <span class="footer__contact-label">Location</span>
                                <span class="footer__contact-val">Universitas Telkom, Bandung</span>
                            </div>
                        </li>
                    </ul>
                </div>

                {{-- Col 4: Map Card --}}
                <div class="footer__col footer__col--map">
                    <h3 class="footer__title">{{ __('landing.footer_location') }}</h3>
                    <div class="footer__map-card">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.3074543324317!2d107.62911767587635!3d-6.973006968278275!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e9adf177bf8d%3A0x43739c3ad8f0962!2sTelkom%20University!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid"
                            width="100%"
                            height="130"
                            style="border:0; border-radius: 8px; display:block;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Telkom University Map">
                        </iframe>
                        <div class="footer__map-caption">
                            <i class="fa-solid fa-location-dot text-xs"></i>
                            <span>Jl. Telekomunikasi No. 1, Bandung</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bottom Bar --}}
            <div class="footer__bottom">
                <div class="footer__copy">
                    {!! __('landing.copyright') !!}
                </div>
                <div class="footer__legal">
                    <span>{!! __('landing.telemetry_badge') !!}</span>
                </div>
            </div>
        </div>
    </footer>

    {{-- Framer Motion (Motion by Framer) --}}
    <script src="https://cdn.jsdelivr.net/npm/motion@11.11.17/dist/motion.js"></script>

    <script>
        // ---- Theme System (Dark / Light) ----
        const isDark = () => document.documentElement.classList.contains('dark-theme');

        const updateThemeUI = (dark) => {
            const moonIcon = document.querySelector('.theme-icon-moon');
            const sunIcon = document.querySelector('.theme-icon-sun');
            const mobileLabel = document.getElementById('mobileThemeLabel');

            if (dark) {
                if (moonIcon) moonIcon.style.display = 'none';
                if (sunIcon) sunIcon.style.display = 'inline-block';
                if (mobileLabel) mobileLabel.textContent = "{{ __('landing.light_mode') }}";
            } else {
                if (moonIcon) moonIcon.style.display = 'inline-block';
                if (sunIcon) sunIcon.style.display = 'none';
                if (mobileLabel) mobileLabel.textContent = "{{ __('landing.dark_mode') }}";
            }
        };

        const toggleTheme = () => {
            const dark = !isDark();
            if (dark) {
                document.documentElement.classList.add('dark-theme');
                localStorage.setItem('theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark-theme');
                localStorage.setItem('theme', 'light');
            }
            updateThemeUI(dark);
        };

        document.getElementById('themeToggleBtn')?.addEventListener('click', toggleTheme);
        document.getElementById('mobileThemeToggle')?.addEventListener('click', toggleTheme);
        updateThemeUI(isDark());

        // ---- Language Switcher Dropdown ----
        const langBtn = document.getElementById('langBtn');
        const langDropdown = document.getElementById('langDropdown');

        langBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            langDropdown?.classList.toggle('show');
        });

        document.addEventListener('click', (e) => {
            if (!langDropdown?.contains(e.target) && e.target !== langBtn) {
                langDropdown?.classList.remove('show');
            }
        });

        // ---- Mobile Navigation Drawer Toggle ----
        const toggle = document.getElementById('navToggle');
        const links = document.getElementById('navLinks');
        toggle?.addEventListener('click', () => {
            toggle.classList.toggle('open');
            links.classList.toggle('open');
            document.body.classList.toggle('nav-open');
        });
        links?.querySelectorAll('a:not([href*="language"])').forEach(a => a.addEventListener('click', () => {
            toggle?.classList.remove('open');
            links?.classList.remove('open');
            document.body.classList.remove('nav-open');
        }));

        // ---- Live sensor card: poll latest reading every 10s ----
        (function() {
            const url = "{{ url('/api/sensor-data/latest') }}";
            const fmt = (v, dec, suffix = '') =>
                (v === null || v === undefined || v === '') ? '—' : Number(v).toFixed(dec) + suffix;
            const setText = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = val;
            };

            async function refreshLive() {
                try {
                    const res = await fetch(url, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    if (!res.ok) return;
                    const { data } = await res.json();
                    if (!data) return;
                    setText('liveDevice', (data.device && data.device.name) ? data.device.name : 'Pond #3');
                    setText('livePh', fmt(data.ph, 2));
                    setText('liveTemp', fmt(data.water_temperature, 1, '°'));
                    setText('liveDo', fmt(data.dissolved_oxygen, 1));
                    if (data.reading_time) {
                        const t = new Date(data.reading_time);
                        setText('liveTime', "{{ __('landing.update_at') }} " + t.toLocaleTimeString('id-ID'));
                    }
                } catch (e) {
                    /* silent catch */
                }
            }

            refreshLive();
            setInterval(refreshLive, 10000);
        })();

        // =========================================================================
        // FRAMER MOTION ANIMATIONS
        // =========================================================================
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof Motion !== 'undefined') {
                const { animate, inView, scroll, stagger } = Motion;

                // 1. Scroll-linked Progress Bar
                const progressBar = document.createElement('div');
                progressBar.id = 'framerScrollProgress';
                progressBar.style.cssText = 'position:fixed;top:0;left:0;right:0;height:3px;background:#0AB600;transform-origin:0%;z-index:9999;pointer-events:none;';
                document.body.prepend(progressBar);

                scroll(animate(progressBar, { scaleX: [0, 1] }));

                // 2. Navbar entrance
                animate('.nav', { y: [-24, 0], opacity: [0, 1] }, { duration: 0.6, easing: [0.22, 1, 0.36, 1] });

                // 3. Hero Section Staggered Entrance
                animate('.hero__title', { opacity: [0, 1], y: [35, 0] }, { duration: 0.85, easing: [0.22, 1, 0.36, 1] });
                animate('.hero__text', { opacity: [0, 1], y: [25, 0] }, { delay: 0.18, duration: 0.85, easing: [0.22, 1, 0.36, 1] });
                animate('.hero__actions', { opacity: [0, 1], y: [20, 0] }, { delay: 0.32, duration: 0.85, easing: [0.22, 1, 0.36, 1] });
                animate('.hero__visual', { opacity: [0, 1], scale: [0.92, 1], y: [30, 0] }, { delay: 0.25, duration: 0.9, easing: [0.22, 1, 0.36, 1] });

                // 4. Live Sensor Card Floating animation
                const liveCard = document.getElementById('liveCard');
                if (liveCard) {
                    animate(liveCard, { y: [0, -8, 0] }, { duration: 4.8, repeat: Infinity, easing: 'ease-in-out' });
                }

                // 5. Impact Stats Section
                inView('#impact', () => {
                    animate('#impact .section__title', { opacity: [0, 1], y: [30, 0] }, { duration: 0.6 });
                    animate('.stats__grid .stat', { opacity: [0, 1], y: [40, 0], scale: [0.94, 1] }, {
                        delay: stagger(0.12),
                        duration: 0.7,
                        easing: [0.22, 1, 0.36, 1]
                    });
                }, { amount: 0.2 });

                // 6. Research Pillars
                inView('#about', () => {
                    animate('#about .section__title', { opacity: [0, 1], y: [30, 0] }, { duration: 0.6 });
                    animate('.pillars__grid .pillar', { opacity: [0, 1], y: [45, 0], scale: [0.95, 1] }, {
                        delay: stagger(0.1),
                        duration: 0.7,
                        easing: [0.22, 1, 0.36, 1]
                    });
                }, { amount: 0.2 });

                // 7. Team Section
                inView('#team', () => {
                    animate('#team .section__title', { opacity: [0, 1], y: [30, 0] }, { duration: 0.6 });
                    animate('.team__grid .member', { opacity: [0, 1], y: [35, 0], scale: [0.93, 1] }, {
                        delay: stagger(0.06),
                        duration: 0.6,
                        easing: [0.22, 1, 0.36, 1]
                    });
                }, { amount: 0.2 });

                // 8. Partners Section
                inView('#partners', () => {
                    animate('#partners .section__title', { opacity: [0, 1], y: [30, 0] }, { duration: 0.6 });
                    animate('.partners__grid .partner', { opacity: [0, 1], scale: [0.9, 1], y: [20, 0] }, {
                        delay: stagger(0.1),
                        duration: 0.6,
                        easing: [0.22, 1, 0.36, 1]
                    });
                }, { amount: 0.2 });

                // 9. Footer Section
                inView('.footer', () => {
                    animate('.footer__col', { opacity: [0, 1], y: [30, 0] }, {
                        delay: stagger(0.1),
                        duration: 0.6,
                        easing: [0.22, 1, 0.36, 1]
                    });
                }, { amount: 0.1 });

                // 10. Spring Hover Gestures
                const addSpringHover = (selector, scaleFactor = 1.03) => {
                    document.querySelectorAll(selector).forEach(el => {
                        el.addEventListener('mouseenter', () => {
                            animate(el, { scale: scaleFactor }, { duration: 0.3, easing: [0.25, 1, 0.5, 1] });
                        });
                        el.addEventListener('mouseleave', () => {
                            animate(el, { scale: 1 }, { duration: 0.3, easing: [0.25, 1, 0.5, 1] });
                        });
                    });
                };

                addSpringHover('.stat', 1.03);
                addSpringHover('.pillar', 1.02);
                addSpringHover('.member', 1.04);
                addSpringHover('.btn--primary', 1.04);
            }
        });
    </script>
</body>

</html>