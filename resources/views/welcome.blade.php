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

 <!-- Stylesheets & Motion Bundle -->
 <link rel="stylesheet" href="{{ asset('assets/css/landing_page.css') }}">
 @vite(['resources/js/app.js'])

 {{-- 3D model viewer (Google) for the hero asset --}}
 <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.5.0/model-viewer.min.js"></script>
</head>

<body>

 {{-- ============================== NAVBAR ============================== --}}
 <header class="nav" id="mainNav">
 <div class="container nav__inner">
 <a href="#top" class="brand">
 <span class="brand__mark">
 <img src="{{ asset('assets/images/logo.png') }}" alt="AquaSmart Logo">
 </span>
 <span class="brand__text">
 <span class="brand__name">AquaSmart</span>
 <span class="brand__sub">CoE STAS-RG</span>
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
 {{-- Mobile Language Selector --}}
 <div style="margin-bottom: 14px;">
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

 {{-- Right Controls (Language, Auth Button, Hamburger) --}}
 <div class="nav__actions">
 <div class="nav__controls">
 {{-- Language Switcher Dropdown with Flags --}}
 <div class="lang-switch-wrap">
 <button type="button" class="lang-btn" id="langBtn" aria-label="Select Language">
 @if(session('locale', app()->getLocale()) === 'id')
 <svg style="width: 18px; height: 12px; border-radius: 2px; flex-shrink: 0;" viewBox="0 0 3 2">
 <rect width="3" height="1" fill="#E70011"/>
 <rect y="1" width="3" height="1" fill="#FFFFFF"/>
 </svg>
 @else
 <svg style="width: 18px; height: 12px; border-radius: 2px; flex-shrink: 0;" viewBox="0 0 60 30">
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
 <svg style="width: 18px; height: 12px; border-radius: 2px; flex-shrink: 0;" viewBox="0 0 3 2">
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
 <svg style="width: 18px; height: 12px; border-radius: 2px; flex-shrink: 0;" viewBox="0 0 60 30">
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
  <div id="main-content"></div>
  <div class="container hero__grid">
   <div class="hero__content">
    <h1 class="hero__title">{{ __('landing.hero_title') }}</h1>
    <p class="hero__text">
     {{ __('landing.hero_desc') }}
    </p>
    <div class="hero__actions">
     @auth
      <a href="{{ url('/user/dashboard') }}" class="btn btn--primary">
       <span>{{ __('landing.open_dashboard') }}</span>
       <i class="fa-solid fa-arrow-right text-xs"></i>
      </a>
     @else
      <a href="{{ route('login') }}" class="btn btn--primary">
       <span>{{ __('landing.view_dashboard') }}</span>
       <i class="fa-solid fa-arrow-right text-xs"></i>
      </a>
     @endauth
     <a href="#about" class="btn btn--outline-light">{{ __('landing.publications') }}</a>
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
     <div slot="poster" class="model-loader">
      <div class="model-loader__spinner"></div>
      <div class="model-loader__text">{{ __('landing.model_loading') }}</div>
     </div>
     <div slot="progress-bar" style="display:none;"></div>
    </model-viewer>

    <div class="live-card" id="liveCard">
     <div class="live-card__head">
      <span class="live-dot"></span>
      {{ __('landing.live_sensor_data') }} &middot; <span id="liveDevice">{{ optional(optional($latestReading)->device)->name ?? 'Kolam #3' }}</span>
     </div>
     <div class="live-card__metrics">
      <div class="metric">
       <span class="metric__label">pH</span>
       <span class="metric__val" id="livePh">{{ $latestReading && $latestReading->ph !== null ? number_format($latestReading->ph, 2) : '—' }}</span>
      </div>
      <div class="metric">
       <span class="metric__label">Suhu</span>
       <span class="metric__val" id="liveTemp">{{ $latestReading && $latestReading->water_temperature !== null ? number_format($latestReading->water_temperature, 1) . '°C' : '—' }}</span>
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

 {{-- ============================== IMPACT STATS (BENTO) ============================== --}}
 <section class="section" id="impact">
  <div class="container">
   <div class="section__head">
    <h2 class="section__title">{{ __('landing.impact_title') }}</h2>
    <p class="section__sub">{{ __('landing.impact_sub') }}</p>
   </div>
   <div class="stats__grid">
    <div class="stat stat--dark">
     <div class="stat__top">
      <span class="stat__tag">SENSOR AKTIF</span>
      <span class="stat__icon">
       <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M3 12h4l3 8 4-16 3 8h4" />
       </svg>
      </span>
     </div>
     <div class="stat__body">
      <div class="stat__value">50+</div>
      <div class="stat__label">{{ __('landing.stat_nodes') }}</div>
     </div>
    </div>

    <div class="stat stat--white">
     <div class="stat__top">
      <span class="stat__tag">KECERDASAN BUATAN</span>
      <span class="stat__icon">
       <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="3" />
        <path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2" />
       </svg>
      </span>
     </div>
     <div class="stat__body">
      <div class="stat__value">{{ __('landing.stat_ai_title') }}</div>
      <div class="stat__label">{{ __('landing.stat_ai_desc') }}</div>
     </div>
    </div>

    <div class="stat stat--soft">
     <div class="stat__top">
      <span class="stat__tag">TELEMETRI CEPAT</span>
      <span class="stat__icon">
       <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M13 2L3 14h7l-1 8 10-12h-7z" />
       </svg>
      </span>
     </div>
     <div class="stat__body">
      <div class="stat__value">{{ __('landing.stat_latency_title') }}</div>
      <div class="stat__label">{{ __('landing.stat_latency_desc') }}</div>
     </div>
    </div>
   </div>
  </div>
 </section>

 {{-- ============================== RESEARCH PILLARS (2x2 BENTO) ============================== --}}
 @php
  $pillarCtaUrl = auth()->check() ? url('/user/dashboard') : route('login');
  $pillarCtaText = session('locale', app()->getLocale()) === 'en' ? 'LEARN MORE' : 'PELAJARI';
 @endphp
 <section class="section pillars" id="about">
  <div class="container">
   <div class="section__head">
    <h2 class="section__title">{{ __('landing.pillars_title') }}</h2>
    <p class="section__sub">{{ __('landing.pillars_sub') }}</p>
   </div>
   <div class="pillars__grid">
    {{-- Card 1: Integrasi IoT --}}
    <a href="{{ $pillarCtaUrl }}" class="pillar pillar--dark">
     <div class="pillar__body">
      <h3 class="pillar__title">{{ __('landing.pillar_1_title') }}</h3>
      <p class="pillar__text">{{ __('landing.pillar_1_desc') }}</p>
     </div>
     <span class="pillar__cta">
      <span>{{ $pillarCtaText }}</span>
      <i class="fa-solid fa-arrow-right"></i>
     </span>
     <img src="{{ asset('assets/images/icon/iot.png') }}" alt="{{ __('landing.pillar_1_title') }}" class="pillar__art" loading="lazy">
    </a>

    {{-- Card 2: AI & Machine Learning --}}
    <a href="{{ $pillarCtaUrl }}" class="pillar pillar--white">
     <div class="pillar__body">
      <h3 class="pillar__title">{{ __('landing.pillar_2_title') }}</h3>
      <p class="pillar__text">{{ __('landing.pillar_2_desc') }}</p>
     </div>
     <span class="pillar__cta">
      <span>{{ $pillarCtaText }}</span>
      <i class="fa-solid fa-arrow-right"></i>
     </span>
     <img src="{{ asset('assets/images/icon/ai-ml.png') }}" alt="{{ __('landing.pillar_2_title') }}" class="pillar__art" loading="lazy">
    </a>

    {{-- Card 3: Dasbor Interaktif --}}
    <a href="{{ $pillarCtaUrl }}" class="pillar pillar--soft">
     <div class="pillar__body">
      <h3 class="pillar__title">{{ __('landing.pillar_3_title') }}</h3>
      <p class="pillar__text">{{ __('landing.pillar_3_desc') }}</p>
     </div>
     <span class="pillar__cta">
      <span>{{ $pillarCtaText }}</span>
      <i class="fa-solid fa-arrow-right"></i>
     </span>
     <img src="{{ asset('assets/images/icon/dashboard.png') }}" alt="{{ __('landing.pillar_3_title') }}" class="pillar__art" loading="lazy">
    </a>

    {{-- Card 4: Fokus Keberlanjutan --}}
    <a href="{{ $pillarCtaUrl }}" class="pillar pillar--emerald">
     <div class="pillar__body">
      <h3 class="pillar__title">{{ __('landing.pillar_4_title') }}</h3>
      <p class="pillar__text">{{ __('landing.pillar_4_desc') }}</p>
     </div>
     <span class="pillar__cta">
      <span>{{ $pillarCtaText }}</span>
      <i class="fa-solid fa-arrow-right"></i>
     </span>
     <img src="{{ asset('assets/images/icon/fokus.png') }}" alt="{{ __('landing.pillar_4_title') }}" class="pillar__art" loading="lazy">
    </a>
   </div>
  </div>
 </section>

 {{-- ============================== TEAM (BENTO 4x2) ============================== --}}
 <section class="section" id="team">
  <div class="container">
   <div class="section__head">
    <h2 class="section__title">{{ __('landing.team_title') }}</h2>
    <p class="section__sub">{{ __('landing.team_sub') }}</p>
   </div>
   <div class="team__grid">
    @php
     $teamVariants = ['dark', 'white', 'soft', 'emerald', 'white', 'soft', 'emerald', 'dark'];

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
     @php
      $variant = $teamVariants[$index % count($teamVariants)];
      $initials = collect(explode(' ', $member['name']))->take(2)->map(fn ($p) => strtoupper(substr($p, 0, 1)))->implode('');
     @endphp
     <div class="member member--{{ $variant }}">
      <div class="member__top">
       <div class="member__photo">{{ $initials }}</div>
       <span class="member__idx">0{{ $index + 1 }}</span>
      </div>
      <div class="member__body">
       <div class="member__name">{{ $member['name'] }}</div>
       <div class="member__role">{{ $member['role'] }}</div>
      </div>
     </div>
    @endforeach
   </div>
  </div>
 </section>

 {{-- ============================== PARTNERS (BENTO) ============================== --}}
 <section class="section partners" id="partners">
  <div class="container">
   <div class="section__head">
    <h2 class="section__title">{{ __('landing.partners_title') }}</h2>
    <p class="section__sub">{{ __('landing.partners_sub') }}</p>
   </div>
   <div class="partners__grid">
    <a href="https://btp.telkomuniversity.ac.id" target="_blank" rel="noopener" class="partner partner--bento">
     <div class="partner__body">
      <span class="partner__tag">MITRA STRATEGIS</span>
      <h3 class="partner__name">Bandung Techno Park</h3>
      <p class="partner__desc">Pusat inovasi, inkubasi teknologi, dan hilirisasi riset Universitas Telkom.</p>
      <span class="partner__cta">
       <span>KUNJUNGI MITRA</span>
       <i class="fa-solid fa-arrow-right"></i>
      </span>
     </div>
     <div class="partner__logo-box">
      <img src="{{ asset('assets/images/btp.png') }}" alt="Bandung Techno Park"
           onerror="this.style.display='none';this.nextElementSibling.style.display='block';">
      <span class="partner__fallback" style="display:none;">Bandung Techno Park</span>
     </div>
    </a>
   </div>
  </div>
 </section>

 {{-- ============================== FOOTER (MINIMALIST) ============================== --}}
 <footer class="footer" id="contact">
  <div class="container">
   <div class="footer__main">
    {{-- Brand & Social Icons --}}
    <div class="footer__col footer__col--brand">
     <a href="#top" class="footer__brand">
      <img src="{{ asset('assets/images/logo.png') }}" alt="AquaSmart Logo" class="footer__brand-logo">
      <span class="footer__brand-name">AquaSmart</span>
     </a>
     <p class="footer__desc">
      {{ __('landing.footer_desc') }}
     </p>
     <div class="footer__socials">
      <a href="https://instagram.com" target="_blank" rel="noopener" class="footer__social-link" aria-label="Instagram">
       <i class="fa-brands fa-instagram"></i>
      </a>
      <a href="https://facebook.com" target="_blank" rel="noopener" class="footer__social-link" aria-label="Facebook">
       <i class="fa-brands fa-facebook"></i>
      </a>
      <a href="https://x.com" target="_blank" rel="noopener" class="footer__social-link" aria-label="Twitter">
       <i class="fa-brands fa-twitter"></i>
      </a>
      <a href="https://linkedin.com" target="_blank" rel="noopener" class="footer__social-link" aria-label="LinkedIn">
       <i class="fa-brands fa-linkedin"></i>
      </a>
     </div>
    </div>

    {{-- Column 1: Platform --}}
    <div class="footer__col">
     <h3 class="footer__title">Platform</h3>
     <ul class="footer__links">
      <li><a href="#top">Ringkasan</a></li>
      <li><a href="#about">{{ __('landing.nav_about') }}</a></li>
      <li><a href="#impact">{{ __('landing.nav_impact') }}</a></li>
      @auth
       <li><a href="{{ url('/user/dashboard') }}">{{ __('landing.nav_dashboard') }}</a></li>
      @else
       <li><a href="{{ route('login') }}">{{ __('landing.nav_login') }}</a></li>
      @endauth
     </ul>
    </div>

    {{-- Column 2: Organisasi --}}
    <div class="footer__col">
     <h3 class="footer__title">Organisasi</h3>
     <ul class="footer__links">
      <li><a href="#team">{{ __('landing.nav_team') }}</a></li>
      <li><a href="#partners">{{ __('landing.nav_partners') }}</a></li>
      <li><a href="https://www.stas-rg.com" target="_blank" rel="noopener">CoE STAS-RG</a></li>
      <li><a href="mailto:userstas@mail.com">Universitas Telkom</a></li>
     </ul>
    </div>

    {{-- Column 3: Sumber Daya --}}
    <div class="footer__col">
     <h3 class="footer__title">Sumber Daya</h3>
     <ul class="footer__links">
      <li><a href="mailto:userstas@mail.com">Email Kami</a></li>
      <li><a href="tel:+6281315143774">+62 813-1514-3774</a></li>
      @if (Route::has('register'))
       <li><a href="{{ route('register') }}">Daftar Akun</a></li>
      @endif
      <li><a href="{{ route('login') }}">Portal Monitoring</a></li>
     </ul>
    </div>
   </div>

   {{-- Bottom Bar --}}
   <div class="footer__bottom">
    <div class="footer__copy">
     &copy; {{ date('Y') }} AquaSmart Monitor &mdash; CoE STAS-RG. All rights reserved.
    </div>
    <div class="footer__legal">
     <a href="#contact">Syarat &amp; Ketentuan</a>
     <a href="#contact">Kebijakan Privasi</a>
    </div>
   </div>
  </div>
 </footer>

 <script>
 // ---- Scroll-Adaptive Navbar (Hero Color at Top -> Translucent White on Scroll) ----
 const mainNav = document.getElementById('mainNav');
 const updateNavScroll = () => {
     if (!mainNav) return;
     mainNav.classList.toggle('is-scrolled', window.scrollY > 24);
 };
 window.addEventListener('scroll', updateNavScroll, { passive: true });
 updateNavScroll();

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
 </script>
 <x-accessibility-widget />
</body>

</html>