@php
    $navUser = Auth::user();
    $navDeviceCount = $navUser?->devices()->count() ?? 0;
    $isAdminUser = ($navUser->role ?? 'user') === 'admin';
@endphp

<div x-data="{ mobileOpen: false }"
     @toggle-mobile-sidebar.window="mobileOpen = !mobileOpen"
     @keydown.escape.window="mobileOpen = false"
     class="aq-sidebar-root">

    <style>
        :root {
            --aq-sidebar-w: 238px;
        }

        .aq-app-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #F3F6F5;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        .aq-main-shell {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            margin-left: var(--aq-sidebar-w);
            width: calc(100% - var(--aq-sidebar-w));
        }

        /* ---------- Backdrop (Mobile Drawer) ---------- */
        .aq-sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 55;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
        }

        /* ---------- Clean White Sidebar (CoE STAS-RG Reference Style) ---------- */
        .aq-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 40;
            width: var(--aq-sidebar-w);
            background: #FFFFFF;
            border-right: 1px solid #E5ECE9;
            display: flex;
            flex-direction: column;
            transition: transform 0.24s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        /* ---------- Centered Brand Header ---------- */
        .aq-sidebar__head {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px 16px 18px;
            border-bottom: 1px solid #EEF2F0;
            flex-shrink: 0;
        }

        .aq-sidebar__brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            gap: 8px;
        }

        .aq-sidebar__brand-logo {
            width: 44px;
            height: 44px;
            object-fit: contain;
            display: block;
        }

        .aq-sidebar__brand-copy {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .aq-sidebar__brand-copy strong {
            color: #1B6B2F;
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .aq-sidebar__brand-copy span {
            margin-top: 2px;
            color: #6B7280;
            font-size: 0.74rem;
            font-weight: 500;
            line-height: 1.2;
        }

        .aq-sidebar__close-btn {
            display: none;
            position: absolute;
            top: 12px;
            right: 12px;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border: 1px solid #E5ECE9;
            background: #F8FAF9;
            color: #4B5563;
            border-radius: 8px;
            cursor: pointer;
        }

        .aq-sidebar__close-btn:hover {
            color: #1B6B2F;
            border-color: #1B6B2F;
        }

        /* ---------- Sidebar Navigation ---------- */
        .aq-sidebar__nav {
            flex: 1;
            overflow-y: auto;
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .aq-sidebar__link {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            min-height: 42px;
            padding: 10px 14px;
            border-radius: 10px;
            color: #374151;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.16s ease, color 0.16s ease, box-shadow 0.16s ease;
        }

        .aq-sidebar__link:hover {
            background: #F0F7F2;
            color: #1B6B2F;
        }

        .aq-sidebar__link.is-active {
            background: #1B6B2F;
            color: #FFFFFF;
            font-weight: 700;
            box-shadow: 0 4px 12px -3px rgba(27, 107, 47, 0.35);
        }

        .aq-sidebar__link-icon {
            width: 20px;
            height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.92rem;
            flex-shrink: 0;
            color: #6B7280;
            transition: color 0.16s ease;
        }

        .aq-sidebar__link:hover .aq-sidebar__link-icon {
            color: #1B6B2F;
        }

        .aq-sidebar__link.is-active .aq-sidebar__link-icon {
            color: #FFFFFF;
        }

        .aq-sidebar__link-text {
            flex: 1;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .aq-sidebar__pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 20px;
            padding: 0 7px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            background: #ECFDF5;
            color: #1B6B2F;
            flex-shrink: 0;
        }

        .aq-sidebar__link.is-active .aq-sidebar__pill {
            background: rgba(255, 255, 255, 0.22);
            color: #FFFFFF;
        }

        /* ---------- Sidebar Bottom CTA + CoE Badge ---------- */
        .aq-sidebar__foot {
            padding: 12px;
            border-top: 1px solid #EEF2F0;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex-shrink: 0;
            background: #FFFFFF;
        }

        .aq-sidebar__cta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 11px 14px;
            border-radius: 10px;
            background: #1B6B2F;
            color: #FFFFFF;
            font-size: 0.84rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 4px 10px -2px rgba(27, 107, 47, 0.28);
            transition: background 0.16s ease, transform 0.16s ease;
        }

        .aq-sidebar__cta:hover {
            background: #14532D;
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .aq-sidebar__credit {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 11px;
            border-radius: 10px;
            background: #F8FAF9;
            border: 1px solid #E5ECE9;
        }

        .aq-sidebar__credit img {
            width: 26px;
            height: 26px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .aq-sidebar__credit-copy {
            display: flex;
            flex-direction: column;
            min-width: 0;
            line-height: 1.25;
        }

        .aq-sidebar__credit-copy span {
            font-size: 0.6rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #6B7280;
        }

        .aq-sidebar__credit-copy strong {
            font-size: 0.78rem;
            font-weight: 800;
            color: #111827;
        }

        /* ---------- Mobile / Tablet Breakpoint (< 1024px) ---------- */
        @media (max-width: 1023px) {
            .aq-main-shell {
                margin-left: 0 !important;
                width: 100% !important;
            }

            .aq-sidebar {
                width: 256px !important;
                z-index: 60;
                transform: translateX(-100%);
                box-shadow: 12px 0 32px rgba(15, 23, 42, 0.18);
            }

            .aq-sidebar.is-mobile-open {
                transform: translateX(0);
            }

            .aq-sidebar-backdrop.is-mobile-open {
                display: block;
            }

            .aq-sidebar__close-btn {
                display: inline-flex;
            }
        }
    </style>

    {{-- Mobile Backdrop --}}
    <div class="aq-sidebar-backdrop"
         :class="{ 'is-mobile-open': mobileOpen }"
         @click="mobileOpen = false"></div>

    {{-- Main Left Sidebar --}}
    <aside class="aq-sidebar"
           :class="{ 'is-mobile-open': mobileOpen }"
           aria-label="Navigasi Utama">
        {{-- Brand Header --}}
        <div class="aq-sidebar__head">
            <a href="{{ route('user.dashboard') }}" class="aq-sidebar__brand">
                <img src="{{ asset('assets/images/logo.png') }}" alt="AquaSmart Logo" class="aq-sidebar__brand-logo">
                <span class="aq-sidebar__brand-copy">
                    <strong>AquaSmart</strong>
                    <span>Monitoring Kualitas Air</span>
                </span>
            </a>

            <button type="button"
                    @click="mobileOpen = false"
                    class="aq-sidebar__close-btn"
                    aria-label="Tutup menu">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        {{-- Navigation Links --}}
        <nav class="aq-sidebar__nav">
            <a href="{{ route('user.dashboard') }}"
               class="aq-sidebar__link {{ request()->routeIs('user.dashboard') ? 'is-active' : '' }}"
               @click="mobileOpen = false">
                <span class="aq-sidebar__link-icon"><i class="fa-solid fa-table-cells-large"></i></span>
                <span class="aq-sidebar__link-text">Dasbor</span>
            </a>

            <a href="{{ route('devices.index') }}"
               class="aq-sidebar__link {{ request()->routeIs('devices.*') ? 'is-active' : '' }}"
               @click="mobileOpen = false">
                <span class="aq-sidebar__link-icon"><i class="fa-solid fa-wave-square"></i></span>
                <span class="aq-sidebar__link-text">Perangkat</span>
                @if ($navDeviceCount > 0)
                    <span class="aq-sidebar__pill">{{ $navDeviceCount }}</span>
                @endif
            </a>

            <a href="{{ route('user.reports') }}"
               class="aq-sidebar__link {{ request()->routeIs('user.reports*') ? 'is-active' : '' }}"
               @click="mobileOpen = false">
                <span class="aq-sidebar__link-icon"><i class="fa-regular fa-clock"></i></span>
                <span class="aq-sidebar__link-text">Laporan & Riwayat</span>
            </a>

            <a href="{{ route('user.guide') }}"
               class="aq-sidebar__link {{ request()->routeIs('user.guide') ? 'is-active' : '' }}"
               @click="mobileOpen = false">
                <span class="aq-sidebar__link-icon"><i class="fa-solid fa-book-open"></i></span>
                <span class="aq-sidebar__link-text">SOP & Panduan</span>
            </a>

            @if ($isAdminUser)
                <a href="{{ route('users.index') }}"
                   class="aq-sidebar__link {{ request()->routeIs('users.*') ? 'is-active' : '' }}"
                   @click="mobileOpen = false">
                    <span class="aq-sidebar__link-icon"><i class="fa-solid fa-users"></i></span>
                    <span class="aq-sidebar__link-text">Pengguna</span>
                </a>
            @endif
        </nav>

        {{-- Bottom CTA & CoE STAS-RG Credit --}}
        <div class="aq-sidebar__foot">
            <a href="{{ route('devices.index') }}" class="aq-sidebar__cta">
                <i class="fa-solid fa-play text-[11px]"></i>
                <span>Kelola Perangkat</span>
            </a>

            <div class="aq-sidebar__credit">
                <img src="{{ asset('assets/images/logo.png') }}" alt="CoE STAS-RG">
                <div class="aq-sidebar__credit-copy">
                    <span>Hardware & App By</span>
                    <strong>CoE STAS-RG</strong>
                </div>
            </div>
        </div>
    </aside>
</div>
