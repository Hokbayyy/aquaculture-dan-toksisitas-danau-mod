@php
    $navUser = Auth::user();
    $navInitials = collect(explode(' ', trim($navUser->name ?? 'Akun')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $navDeviceCount = $navUser?->devices()->count() ?? 0;
    $navLocaleLabel = session('locale', app()->getLocale()) === 'id' ? 'Indonesia' : 'English';
    $navLocaleSwitch = session('locale', app()->getLocale()) === 'id' ? 'en' : 'id';
    $navLocaleSwitchLabel = $navLocaleSwitch === 'id' ? 'Bahasa Indonesia' : 'English';
    $navRoleLabel = ucfirst(str_replace('_', ' ', $navUser->role ?? 'member'));
    $navPhoneLabel = filled($navUser->phone ?? null) ? $navUser->phone : __('navigation.add_in_profile');
@endphp

<nav x-data="{ open: false }" class="aq-topnav">
    <style>
        .aq-topnav {
            position: sticky;
            top: 0;
            z-index: 50;
            padding: 12px 24px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid #E5E7EB;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        @media (max-width: 640px) {
            .aq-topnav {
                padding: 12px 16px;
            }
        }

        .aq-topnav__bar {
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 18px;
            padding: 0;
            border: none;
            background: transparent;
            box-shadow: none;
        }

        .aq-topnav__brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            min-width: 0;
        }

        .aq-topnav__brand-logo {
            width: 36px;
            height: 36px;
            object-fit: contain;
            flex-shrink: 0;
            display: block;
        }

        .aq-topnav__brand-copy {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .aq-topnav__brand-copy strong {
            color: #111827;
            font-size: 0.98rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.15;
        }

        .aq-topnav__brand-copy span {
            margin-top: 1px;
            color: #4B5563;
            font-size: 0.74rem;
            font-weight: 500;
            line-height: 1.2;
        }

        .aq-topnav__links {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 0;
        }

        .aq-topnav__link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 16px;
            border-radius: 999px;
            color: #4B5563;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .aq-topnav__link:hover {
            color: #111827;
            background: rgba(10, 182, 0, 0.06);
        }

        .aq-topnav__link.is-active {
            color: #0AB600;
            background: rgba(10, 182, 0, 0.08);
            border-color: rgba(10, 182, 0, 0.22);
        }

        .aq-topnav__actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .aq-topnav__iconbtn,
        .aq-topnav__textbtn,
        .aq-topnav__accountbtn,
        .aq-topnav__mobile-toggle {
            outline: none;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: none;
            font-family: inherit;
        }

        .aq-topnav__iconbtn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: none;
            background: transparent;
            color: #4B5563;
        }

        .aq-topnav__mobile-toggle {
            display: none;
            position: relative;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: none;
            background: transparent;
            color: #111827;
            padding: 8px;
        }

        .aq-topnav__mobile-toggle span {
            display: block;
            width: 20px;
            height: 2px;
            background: #374151;
            border-radius: 2px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .aq-topnav__mobile-toggle.is-open span:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }

        .aq-topnav__mobile-toggle.is-open span:nth-child(2) {
            opacity: 0;
            transform: scaleX(0);
        }

        .aq-topnav__mobile-toggle.is-open span:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }

        .aq-topnav__iconbtn:hover,
        .aq-topnav__textbtn:hover,
        .aq-topnav__mobile-toggle:hover {
            background: rgba(0, 0, 0, 0.05);
            color: #111827;
        }

        .aq-topnav__textbtn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            padding: 0 10px;
            border-radius: 10px;
            border: none;
            background: transparent;
            color: #4B5563;
            font-size: 0.84rem;
            font-weight: 700;
        }

        .aq-topnav__accountbtn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            height: 38px;
            padding: 0 12px 0 4px;
            border-radius: 999px;
            border: 1px solid #E5E7EB;
            background: #FFFFFF;
            color: #111827;
        }

        .aq-topnav__accountbtn:hover {
            border-color: rgba(10, 182, 0, 0.35);
            background: #FAFBFC;
        }

        .aq-topnav__accountbtn svg {
            color: #9CA3AF;
            flex-shrink: 0;
        }

        .aq-topnav__account-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #E8F8E8;
            color: #088E00;
            border: 1px solid #BBEABE;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            flex-shrink: 0;
        }

        .aq-topnav__account-copy {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            min-width: 0;
            line-height: 1.1;
        }

        .aq-topnav__account-copy strong {
            max-width: 100px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 0.82rem;
            font-weight: 700;
            color: #111827;
        }

        .aq-topnav__account-copy span {
            margin-top: 1px;
            color: #9CA3AF;
            font-size: 0.65rem;
            font-weight: 600;
        }

        .aq-topnav__badge {
            position: absolute;
            top: 7px;
            right: 7px;
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #EF4444;
            box-shadow: 0 0 0 2px #FFFFFF;
        }

        .aq-topnav__notif-wrap {
            position: relative;
        }

        .aq-topnav__notif-dropdown {
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            width: 340px;
            border-radius: 16px;
            border: 1px solid #E5E7EB;
            background: #FFFFFF;
            padding: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
            z-index: 60;
        }

        .aq-topnav__notif-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 10px;
            border-bottom: 1px solid #F3F4F6;
        }

        .aq-topnav__notif-title {
            color: #111827;
            font-size: 0.9rem;
            font-weight: 700;
            margin: 0;
        }

        .aq-topnav__notif-chip {
            padding: 3px 8px;
            border-radius: 999px;
            background: #E8F8E8;
            color: #088E00;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .aq-topnav__notif-list {
            display: grid;
            gap: 8px;
            margin-top: 12px;
            max-height: 280px;
            overflow-y: auto;
        }

        .aq-topnav__notif-item {
            padding: 10px 12px;
            border-radius: 12px;
            background: #F9FAFB;
            border: 1px solid #F3F4F6;
        }

        .aq-topnav__notif-item strong {
            display: block;
            color: #111827;
            font-size: 0.82rem;
            font-weight: 600;
        }

        .aq-topnav__notif-item span {
            display: block;
            margin-top: 2px;
            color: #6B7280;
            font-size: 0.74rem;
        }

        .aq-topnav__account-wrap {
            position: relative;
        }

        .aq-topnav__account-dropdown {
            position: absolute;
            right: 0;
            top: calc(100% + 12px);
            width: 320px;
            border-radius: 20px;
            border: 1px solid #E5E7EB;
            background: #FFFFFF;
            padding: 18px;
            box-shadow: none;
            z-index: 60;
        }

        .aq-topnav__account-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 14px;
            border-bottom: 1px solid #F3F4F6;
        }

        .aq-topnav__account-card-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #E8F8E8;
            color: #088E00;
            border: 1px solid #BBEABE;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .aq-topnav__account-card-copy strong {
            display: block;
            color: #111827;
            font-size: 0.94rem;
            font-weight: 700;
        }

        .aq-topnav__account-card-copy span {
            display: block;
            color: #6B7280;
            font-size: 0.78rem;
            margin-top: 1px;
        }

        .aq-topnav__account-meta {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-top: 14px;
        }

        .aq-topnav__account-meta-item {
            padding: 8px 10px;
            border-radius: 12px;
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            text-align: center;
        }

        .aq-topnav__account-meta-item span {
            display: block;
            color: #9CA3AF;
            font-size: 0.62rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .aq-topnav__account-meta-item strong {
            display: block;
            margin-top: 2px;
            color: #111827;
            font-size: 0.84rem;
            font-weight: 700;
        }

        .aq-topnav__account-links {
            display: grid;
            gap: 8px;
            margin-top: 14px;
        }

        .aq-topnav__account-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 10px 12px;
            border-radius: 12px;
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            color: #111827;
            text-decoration: none;
            transition: all 0.2s ease;
            gap: 10px;
        }

        .aq-topnav__account-link:hover {
            background: #E8F8E8;
            border-color: #BBEABE;
            color: #088E00;
        }

        .aq-topnav__account-link-main {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            min-width: 0;
            flex: 1;
        }

        .aq-topnav__account-link-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: rgba(10, 182, 0, 0.1);
            color: #0AB600;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .aq-topnav__account-link-copy {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            min-width: 0;
            text-align: left;
        }

        .aq-topnav__account-link-copy strong {
            display: block;
            color: #111827;
            font-size: 0.84rem;
            font-weight: 700;
            line-height: 1.25;
        }

        .aq-topnav__account-link-copy span {
            display: block;
            margin-top: 2px;
            color: #6B7280;
            font-size: 0.72rem;
            font-weight: 400;
            line-height: 1.35;
        }

        .aq-topnav__account-link-arrow {
            color: #9CA3AF;
            flex-shrink: 0;
        }

        .aq-topnav__account-linkbtn {
            appearance: none;
            cursor: pointer;
            text-align: left;
        }

        .aq-topnav__mobile-panel {
            max-width: 1320px;
            margin: 12px auto 0;
            padding: 16px;
            border-radius: 20px;
            border: 1px solid #E5E7EB;
            background: #FFFFFF;
            box-shadow: none;
        }

        .aq-topnav__mobile-links,
        .aq-topnav__mobile-group {
            display: grid;
            gap: 8px;
        }

        .aq-topnav__mobile-group {
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid #F3F4F6;
        }

        .aq-topnav__mobile-link,
        .aq-topnav__mobile-ghost,
        .aq-topnav__mobile-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 11px 14px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
        }

        .aq-topnav__mobile-link,
        .aq-topnav__mobile-ghost {
            border: 1px solid #E5E7EB;
            background: #F9FAFB;
            color: #4B5563;
        }

        .aq-topnav__mobile-link.is-active {
            background: #E8F8E8;
            color: #088E00;
            border-color: #BBEABE;
        }

        .aq-topnav__mobile-primary {
            border: 1px solid #0AB600;
            background: #0AB600;
            color: #FFFFFF;
        }

        .aq-topnav__mobile-label {
            margin-bottom: 4px;
            color: #9CA3AF;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        @media (max-width: 1023px) {
            .aq-topnav { padding-inline: 12px; }
            .aq-topnav__bar {
                grid-template-columns: auto 1fr auto;
            }
            .aq-topnav__links {
                display: none !important;
            }
            .aq-topnav__mobile-toggle {
                display: inline-flex !important;
            }
        }
    </style>

    <div class="aq-topnav__bar">
        <a href="{{ route('user.dashboard') }}" class="aq-topnav__brand">
            <img src="{{ asset('assets/images/logo.png') }}" alt="AquaSmart Logo" class="aq-topnav__brand-logo">
            <span class="aq-topnav__brand-copy">
                <strong>Aqua Smart Monitor</strong>
                <span>by CoE STAS-RG</span>
            </span>
        </a>

        <div class="aq-topnav__links hidden lg:flex">
            <a href="{{ route('user.dashboard') }}" class="aq-topnav__link {{ request()->routeIs('user.dashboard') ? 'is-active' : '' }}">
                {{ __('navigation.dashboard') }}
            </a>
            <a href="{{ route('index-fish') }}" class="aq-topnav__link {{ request()->routeIs('index-fish') ? 'is-active' : '' }}">
                {{ __('navigation.growth_chart') }}
            </a>
            <a href="{{ route('devices.index') }}" class="aq-topnav__link {{ request()->routeIs('devices.*') ? 'is-active' : '' }}">
                {{ __('navigation.devices') }}
            </a>
            <a href="{{ route('user.reports') }}" class="aq-topnav__link {{ request()->routeIs('user.reports*') ? 'is-active' : '' }}">
                {{ __('navigation.reports') }}
            </a>
        </div>

        <div class="aq-topnav__actions">
            <div x-data="{ notifOpen: false }" class="aq-topnav__notif-wrap" @click.outside="notifOpen = false">
                <button @click="notifOpen = !notifOpen" class="aq-topnav__iconbtn" type="button" aria-label="{{ __('navigation.notifications') }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.3-1.3a2 2 0 0 1-.6-1.42V11a6 6 0 0 0-4-5.66V5a2 2 0 1 0-4 0v.34A6 6 0 0 0 6 11v3.28c0 .53-.21 1.04-.58 1.42L4 17h5" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.5 17a2.5 2.5 0 0 0 5 0" />
                    </svg>
                    @if (!empty($latestNotifications))
                        <span class="aq-topnav__badge"></span>
                    @endif
                </button>

                <div x-show="notifOpen"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="aq-topnav__notif-dropdown"
                     style="display: none;">
                    <div class="aq-topnav__notif-head">
                        <h4 class="aq-topnav__notif-title">{{ __('navigation.latest_notifications') }}</h4>
                        @if(!empty($latestNotifications))
                            <span class="aq-topnav__notif-chip">{{ count($latestNotifications) }} baru</span>
                        @endif
                    </div>
                    <div class="aq-topnav__notif-list">
                        @forelse($latestNotifications ?? [] as $notif)
                            <div class="aq-topnav__notif-item">
                                <div class="flex items-start gap-2.5">
                                    <span class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0 {{ ($notif['type'] ?? '') === 'danger' ? 'bg-red-500' : 'bg-amber-500' }}"></span>
                                    <div class="min-w-0">
                                        <strong>{{ is_array($notif) ? $notif['title'] : 'Peringatan Sensor' }}</strong>
                                        <span>{{ is_array($notif) ? $notif['message'] : $notif }}</span>
                                        @if(is_array($notif) && !empty($notif['time']))
                                            <small class="text-[10px] text-gray-400 block mt-1">{{ $notif['time'] }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="py-6 text-center text-gray-400 text-xs">
                                <i class="fa-regular fa-bell-slash text-xl mb-1.5 text-gray-300 block"></i>
                                {{ __('navigation.no_notifications') }}
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div x-data="{ langOpen: false }" class="relative hidden lg:block" @click.outside="langOpen = false">
                <button @click="langOpen = !langOpen" type="button" class="aq-topnav__textbtn">
                    @if(session('locale', app()->getLocale()) === 'id')
                    <svg class="w-4 h-3 rounded-[2px] shadow-sm inline-block flex-shrink-0" viewBox="0 0 3 2">
                        <rect width="3" height="1" fill="#E70011"/>
                        <rect y="1" width="3" height="1" fill="#FFFFFF"/>
                    </svg>
                    @else
                    <svg class="w-4 h-3 rounded-[2px] shadow-sm inline-block flex-shrink-0" viewBox="0 0 60 30">
                        <clipPath id="uk-flag-nav"><path d="M0 0v30h60V0z"/></clipPath>
                        <path d="M0 0v30h60V0z" fill="#012169"/>
                        <path d="M0 0l60 30m0-30L0 30" stroke="#fff" stroke-width="6"/>
                        <path d="M0 0l60 30m0-30L0 30" stroke="#C8102E" stroke-width="4" clip-path="url(#uk-flag-nav)"/>
                        <path d="M30 0v30M0 15h60" stroke="#fff" stroke-width="10"/>
                        <path d="M30 0v30M0 15h60" stroke="#C8102E" stroke-width="6"/>
                    </svg>
                    @endif
                    <span>{{ session('locale', app()->getLocale()) === 'id' ? 'ID' : 'EN' }}</span>
                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 9 6 6 6-6" />
                    </svg>
                </button>

                <div x-show="langOpen"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute right-0 top-[calc(100%+10px)] w-48 py-1.5 bg-white rounded-xl border border-[#E5E7EB] shadow-xl z-50"
                     style="display: none;">
                    <a href="{{ route('language.switch', ['locale' => 'id']) }}" class="flex items-center justify-between px-4 py-2 text-sm {{ session('locale', app()->getLocale()) === 'id' ? 'font-bold text-[#0AB600] bg-[#E8F8E8]' : 'text-gray-700 hover:bg-gray-50' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-3 rounded-[2px] shadow-sm inline-block flex-shrink-0" viewBox="0 0 3 2">
                                <rect width="3" height="1" fill="#E70011"/>
                                <rect y="1" width="3" height="1" fill="#FFFFFF"/>
                            </svg>
                            Bahasa Indonesia
                        </span>
                        @if(session('locale', app()->getLocale()) === 'id')
                            <i class="fa-solid fa-check text-xs"></i>
                        @endif
                    </a>
                    <a href="{{ route('language.switch', ['locale' => 'en']) }}" class="flex items-center justify-between px-4 py-2 text-sm {{ session('locale', app()->getLocale()) === 'en' ? 'font-bold text-[#0AB600] bg-[#E8F8E8]' : 'text-gray-700 hover:bg-gray-50' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-3 rounded-[2px] shadow-sm inline-block flex-shrink-0" viewBox="0 0 60 30">
                                <clipPath id="uk-flag-nav-dd"><path d="M0 0v30h60V0z"/></clipPath>
                                <path d="M0 0v30h60V0z" fill="#012169"/>
                                <path d="M0 0l60 30m0-30L0 30" stroke="#fff" stroke-width="6"/>
                                <path d="M0 0l60 30m0-30L0 30" stroke="#C8102E" stroke-width="4" clip-path="url(#uk-flag-nav-dd)"/>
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

            <div x-data="{ accountOpen: false }" class="aq-topnav__account-wrap hidden lg:block" @click.outside="accountOpen = false">
                <button @click="accountOpen = !accountOpen" type="button" class="aq-topnav__accountbtn">
                    <span class="aq-topnav__account-avatar">{{ $navInitials }}</span>
                    <span class="aq-topnav__account-copy">
                        <strong>{{ $navUser->name }}</strong>
                        <span>{{ $navRoleLabel }}</span>
                    </span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 9 6 6 6-6" />
                    </svg>
                </button>

                <div x-show="accountOpen"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="aq-topnav__account-dropdown"
                     style="display: none;">
                    <div class="aq-topnav__account-card">
                        <span class="aq-topnav__account-card-avatar">{{ $navInitials }}</span>
                        <div class="aq-topnav__account-card-copy">
                            <strong>{{ $navUser->name }}</strong>
                            <span>{{ $navUser->email }}</span>
                        </div>
                    </div>

                    <div class="aq-topnav__account-meta">
                        <div class="aq-topnav__account-meta-item">
                            <span>{{ __('navigation.access') }}</span>
                            <strong>{{ $navRoleLabel }}</strong>
                        </div>
                        <div class="aq-topnav__account-meta-item">
                            <span>{{ __('navigation.device') }}</span>
                            <strong>{{ $navDeviceCount }}</strong>
                        </div>
                        <div class="aq-topnav__account-meta-item">
                            <span>{{ __('navigation.language') }}</span>
                            <strong>{{ $navLocaleLabel }}</strong>
                        </div>
                    </div>

                    <div class="aq-topnav__account-links">
                        <a href="{{ route('profile.edit') }}" class="aq-topnav__account-link">
                            <span class="aq-topnav__account-link-main">
                                <span class="aq-topnav__account-link-icon">
                                    <i class="fa-solid fa-user-gear text-xs"></i>
                                </span>
                                <span class="aq-topnav__account-link-copy">
                                    <strong>{{ __('navigation.profile_security') }}</strong>
                                    <span>{{ __('navigation.profile_security_desc') }}</span>
                                </span>
                            </span>
                            <i class="fa-solid fa-chevron-right text-xs text-gray-400"></i>
                        </a>

                        <a href="{{ route('devices.index') }}" class="aq-topnav__account-link">
                            <span class="aq-topnav__account-link-main">
                                <span class="aq-topnav__account-link-icon">
                                    <i class="fa-solid fa-microchip text-xs"></i>
                                </span>
                                <span class="aq-topnav__account-link-copy">
                                    <strong>{{ __('navigation.devices_ponds') }}</strong>
                                    <span>{{ __('navigation.devices_ponds_desc') }}</span>
                                </span>
                            </span>
                            <i class="fa-solid fa-chevron-right text-xs text-gray-400"></i>
                        </a>

                        <a href="{{ route('user.ai.index') }}" class="aq-topnav__account-link">
                            <span class="aq-topnav__account-link-main">
                                <span class="aq-topnav__account-link-icon text-[#0AB600] bg-[#0AB600]/10">
                                    <i class="fa-solid fa-wand-magic-sparkles text-xs"></i>
                                </span>
                                <span class="aq-topnav__account-link-copy">
                                    <strong>{{ __('navigation.ai_consultant') }}</strong>
                                    <span>Asisten AI Limnologi & Analisis IoT</span>
                                </span>
                            </span>
                            <i class="fa-solid fa-chevron-right text-xs text-gray-400"></i>
                        </a>

                        <a href="{{ route('user.guide') }}" class="aq-topnav__account-link">
                            <span class="aq-topnav__account-link-main">
                                <span class="aq-topnav__account-link-icon">
                                    <i class="fa-solid fa-book-open text-xs"></i>
                                </span>
                                <span class="aq-topnav__account-link-copy">
                                    <strong>{{ __('navigation.guide') }}</strong>
                                    <span>Panduan penggunaan & instruksi sistem</span>
                                </span>
                            </span>
                            <i class="fa-solid fa-chevron-right text-xs text-gray-400"></i>
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="mt-1">
                            @csrf
                            <button type="submit" class="aq-topnav__account-link aq-topnav__account-linkbtn">
                                <span class="aq-topnav__account-link-main">
                                    <span class="aq-topnav__account-link-icon text-red-500 bg-red-50">
                                        <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                                    </span>
                                    <span class="aq-topnav__account-link-copy">
                                        <strong class="text-red-600">{{ __('navigation.log_out') }}</strong>
                                        <span>{{ __('navigation.logout_desc') }}</span>
                                    </span>
                                </span>
                                <i class="fa-solid fa-chevron-right text-xs text-gray-400"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <button @click="open = ! open" type="button" class="aq-topnav__mobile-toggle" :class="{ 'is-open': open }" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="aq-topnav__mobile-panel"
         style="display: none;">
        <div class="flex items-center gap-3 p-3 bg-gray-50/80 rounded-2xl border border-[#E5E7EB] mb-3">
            <span class="aq-topnav__account-card-avatar w-10 h-10 text-sm">{{ $navInitials }}</span>
            <div class="min-w-0 flex-1">
                <div class="flex items-center justify-between gap-2">
                    <strong class="text-sm font-bold text-gray-900 truncate">{{ $navUser->name }}</strong>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#E8F8E8] text-[#088E00] border border-[#BBEABE]">{{ $navRoleLabel }}</span>
                </div>
                <span class="text-xs text-gray-500 truncate block">{{ $navUser->email }}</span>
            </div>
        </div>

        <div class="aq-topnav__mobile-links">
            <a href="{{ route('user.dashboard') }}" class="aq-topnav__mobile-link {{ request()->routeIs('user.dashboard') ? 'is-active' : '' }}">
                <i class="fa-solid fa-house text-sm {{ request()->routeIs('user.dashboard') ? 'text-[#0AB600]' : 'text-gray-400' }}"></i>
                <span>{{ __('navigation.dashboard') }}</span>
            </a>
            <a href="{{ route('index-fish') }}" class="aq-topnav__mobile-link {{ request()->routeIs('index-fish') ? 'is-active' : '' }}">
                <i class="fa-solid fa-chart-line text-sm {{ request()->routeIs('index-fish') ? 'text-[#0AB600]' : 'text-gray-400' }}"></i>
                <span>{{ __('navigation.growth_chart') }}</span>
            </a>
            <a href="{{ route('devices.index') }}" class="aq-topnav__mobile-link {{ request()->routeIs('devices.*') ? 'is-active' : '' }}">
                <i class="fa-solid fa-microchip text-sm {{ request()->routeIs('devices.*') ? 'text-[#0AB600]' : 'text-gray-400' }}"></i>
                <span>{{ __('navigation.devices') }}</span>
            </a>
            <a href="{{ route('user.reports') }}" class="aq-topnav__mobile-link {{ request()->routeIs('user.reports*') ? 'is-active' : '' }}">
                <i class="fa-solid fa-file-export text-sm {{ request()->routeIs('user.reports*') ? 'text-[#0AB600]' : 'text-gray-400' }}"></i>
                <span>{{ __('navigation.reports') }}</span>
            </a>
            <a href="{{ route('user.ai.index') }}" class="aq-topnav__mobile-link {{ request()->routeIs('user.ai.*') ? 'is-active' : '' }}">
                <i class="fa-solid fa-wand-magic-sparkles text-sm text-purple-500"></i>
                <span class="font-bold text-purple-700">{{ __('navigation.ai_consultant') }}</span>
            </a>
            <a href="{{ route('user.guide') }}" class="aq-topnav__mobile-link {{ request()->routeIs('user.guide') ? 'is-active' : '' }}">
                <i class="fa-solid fa-book-open text-sm {{ request()->routeIs('user.guide') ? 'text-[#0AB600]' : 'text-gray-400' }}"></i>
                <span>{{ __('navigation.guide') }}</span>
            </a>
        </div>

        <div class="aq-topnav__mobile-group">
            <span class="aq-topnav__mobile-label">{{ __('navigation.language') }}</span>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('language.switch', ['locale' => 'id']) }}" class="aq-topnav__mobile-link justify-center text-xs gap-2 {{ session('locale', app()->getLocale()) === 'id' ? 'is-active font-bold' : '' }}">
                    <svg class="w-4 h-3 rounded-[2px] shadow-sm inline-block flex-shrink-0" viewBox="0 0 3 2">
                        <rect width="3" height="1" fill="#E70011"/>
                        <rect y="1" width="3" height="1" fill="#FFFFFF"/>
                    </svg>
                    <span>Bahasa Indonesia</span>
                </a>
                <a href="{{ route('language.switch', ['locale' => 'en']) }}" class="aq-topnav__mobile-link justify-center text-xs gap-2 {{ session('locale', app()->getLocale()) === 'en' ? 'is-active font-bold' : '' }}">
                    <svg class="w-4 h-3 rounded-[2px] shadow-sm inline-block flex-shrink-0" viewBox="0 0 60 30">
                        <clipPath id="uk-flag-mob-nav"><path d="M0 0v30h60V0z"/></clipPath>
                        <path d="M0 0v30h60V0z" fill="#012169"/>
                        <path d="M0 0l60 30m0-30L0 30" stroke="#fff" stroke-width="6"/>
                        <path d="M0 0l60 30m0-30L0 30" stroke="#C8102E" stroke-width="4" clip-path="url(#uk-flag-mob-nav)"/>
                        <path d="M30 0v30M0 15h60" stroke="#fff" stroke-width="10"/>
                        <path d="M30 0v30M0 15h60" stroke="#C8102E" stroke-width="6"/>
                    </svg>
                    <span>English</span>
                </a>
            </div>
        </div>

        <div class="aq-topnav__mobile-group">
            <a href="{{ route('profile.edit') }}" class="aq-topnav__mobile-link">
                <i class="fa-solid fa-user-gear text-sm text-gray-400"></i>
                <span>{{ __('navigation.profile') }}</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="aq-topnav__mobile-primary">
                    <i class="fa-solid fa-arrow-right-from-bracket text-sm mr-2"></i>
                    <span>{{ __('navigation.log_out') }}</span>
                </button>
            </form>
        </div>
    </div>
</nav>
