@php
    $topUser = Auth::user();
    $topInitials = collect(explode(' ', trim($topUser->name ?? 'Akun')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $topRoleLabel = strtoupper(($topUser->role ?? 'user') === 'admin' ? 'ADMINISTRATOR' : 'OPERATOR');
    $topNotifCount = is_array($latestNotifications ?? null) ? count($latestNotifications) : 0;

    $topDevices = $topUser?->devices()->get() ?? collect();
    $topOnlineDevices = $topDevices->filter(fn ($d) => method_exists($d, 'isOnline') ? $d->isOnline() : (($d->status ?? '') === 'online'))->count();

    $topPageTitle = match (true) {
        request()->routeIs('user.dashboard') => 'Dasbor Monitoring',
        request()->routeIs('devices.*') => 'Perangkat IoT',
        request()->routeIs('user.reports*') => 'Laporan & Riwayat',
        request()->routeIs('user.guide') => 'SOP & Panduan',
        request()->routeIs('profile.*') => 'Profil Akun',
        request()->routeIs('users.*') => 'Manajemen Pengguna',
        default => 'AquaSmart Monitor',
    };
@endphp

<header x-data="{ notifOpen: false, profileOpen: false }"
        @keydown.escape.window="notifOpen = false; profileOpen = false"
        class="aq-topbar">
    <style>
        .aq-topbar {
            position: sticky;
            top: 0;
            z-index: 35;
            height: 64px;
            padding: 0 24px;
            background: #FFFFFF;
            border-bottom: 1px solid #E5ECE9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        .aq-topbar__left {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .aq-topbar__menu-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border: 1px solid #E5ECE9;
            background: #F8FAF9;
            color: #374151;
            border-radius: 9px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.16s ease;
        }

        .aq-topbar__menu-btn:hover {
            border-color: #1B6B2F;
            color: #1B6B2F;
        }

        .aq-topbar__status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: #ECFDF5;
            border: 1px solid #D1FAE5;
            color: #166534;
            font-size: 0.78rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .aq-topbar__status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #16A34A;
            flex-shrink: 0;
        }

        .aq-topbar__status-sep {
            color: #A7F3D0;
            font-weight: 400;
        }

        .aq-topbar__status-sub {
            color: #4B5563;
            font-weight: 600;
        }

        .aq-topbar__conn-strip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 6px 14px;
            border-radius: 999px;
            background: #F8FAF9;
            border: 1px solid #E5ECE9;
            font-size: 0.75rem;
            color: #4B5563;
            white-space: nowrap;
        }

        .aq-topbar__conn-item {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .aq-topbar__conn-item strong {
            color: #15803D;
            font-weight: 700;
        }

        .aq-topbar__conn-div {
            width: 1px;
            height: 12px;
            background: #D1DDD8;
        }

        .aq-topbar__right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .aq-topbar__rel {
            position: relative;
        }

        .aq-topbar__iconbtn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border: none;
            background: transparent;
            color: #374151;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1.08rem;
            transition: background 0.16s ease, color 0.16s ease;
        }

        .aq-topbar__iconbtn:hover,
        .aq-topbar__iconbtn.is-open {
            background: #F0F7F2;
            color: #1B6B2F;
        }

        .aq-topbar__badge-count {
            position: absolute;
            top: 4px;
            right: 4px;
            min-width: 16px;
            height: 16px;
            padding: 0 4px;
            border-radius: 999px;
            background: #EF4444;
            color: #FFFFFF;
            font-size: 0.62rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #FFFFFF;
        }

        .aq-topbar__profile-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 4px 8px 4px 4px;
            border: none;
            background: transparent;
            border-radius: 999px;
            cursor: pointer;
            transition: background 0.16s ease;
            font-family: inherit;
        }

        .aq-topbar__profile-btn:hover {
            background: #F8FAF9;
        }

        .aq-topbar__avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #1B6B2F;
            color: #FFFFFF;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            flex-shrink: 0;
        }

        .aq-topbar__profile-copy {
            display: flex;
            flex-direction: column;
            text-align: left;
            line-height: 1.2;
        }

        .aq-topbar__profile-name {
            color: #111827;
            font-size: 0.84rem;
            font-weight: 700;
            max-width: 170px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .aq-topbar__profile-role {
            color: #6B7280;
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            margin-top: 2px;
        }

        .aq-topbar__chev {
            font-size: 0.68rem;
            color: #9CA3AF;
            transition: transform 0.18s ease, color 0.16s ease;
        }

        .aq-topbar__profile-btn.is-open .aq-topbar__chev {
            transform: rotate(180deg);
            color: #1B6B2F;
        }

        /* ---------- Dropdowns ---------- */
        .aq-topbar__dropdown {
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            background: #FFFFFF;
            border: 1px solid #E5ECE9;
            border-radius: 14px;
            box-shadow: 0 14px 32px -10px rgba(15, 23, 42, 0.14);
            z-index: 60;
            overflow: hidden;
        }

        .aq-topbar__dropdown--notif {
            width: 320px;
            max-width: calc(100vw - 24px);
        }

        .aq-topbar__dropdown--profile {
            width: 244px;
        }

        .aq-topbar__drop-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 15px;
            border-bottom: 1px solid #EEF2F0;
            background: #F8FAF9;
        }

        .aq-topbar__drop-title {
            margin: 0;
            font-size: 0.85rem;
            font-weight: 700;
            color: #111827;
        }

        .aq-topbar__drop-chip {
            padding: 2px 8px;
            border-radius: 999px;
            background: #FEE2E2;
            color: #DC2626;
            font-size: 0.7rem;
            font-weight: 700;
        }

        .aq-topbar__notif-list {
            max-height: 290px;
            overflow-y: auto;
            padding: 6px;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .aq-topbar__notif-item {
            padding: 9px 11px;
            border-radius: 9px;
            transition: background 0.15s ease;
        }

        .aq-topbar__notif-item:hover {
            background: #F8FAF9;
        }

        .aq-topbar__notif-item strong {
            display: block;
            font-size: 0.82rem;
            font-weight: 700;
            color: #111827;
            line-height: 1.3;
        }

        .aq-topbar__notif-item span {
            display: block;
            font-size: 0.76rem;
            color: #4B5563;
            line-height: 1.45;
            margin-top: 2px;
        }

        .aq-topbar__profile-head {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            border-bottom: 1px solid #EEF2F0;
            background: #F8FAF9;
        }

        .aq-topbar__profile-head-copy {
            min-width: 0;
        }

        .aq-topbar__profile-head-copy strong {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: #111827;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .aq-topbar__profile-head-copy span {
            display: block;
            font-size: 0.73rem;
            color: #6B7280;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-top: 1px;
        }

        .aq-topbar__menu-list {
            padding: 6px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .aq-topbar__menu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 9px 11px;
            border-radius: 9px;
            border: none;
            background: transparent;
            color: #374151;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .aq-topbar__menu-item:hover {
            background: #F0F7F2;
            color: #1B6B2F;
        }

        .aq-topbar__menu-item i {
            width: 16px;
            text-align: center;
            font-size: 0.85rem;
            color: #6B7280;
        }

        .aq-topbar__menu-item:hover i {
            color: #1B6B2F;
        }

        .aq-topbar__menu-item--danger {
            color: #DC2626;
        }

        .aq-topbar__menu-item--danger i {
            color: #EF4444;
        }

        .aq-topbar__menu-item--danger:hover {
            background: #FEF2F2;
            color: #B91C1C;
        }

        .aq-topbar__menu-item--danger:hover i {
            color: #DC2626;
        }

        @media (max-width: 1180px) {
            .aq-topbar__conn-strip {
                display: none;
            }
        }

        @media (max-width: 1023px) {
            .aq-topbar {
                padding: 0 14px;
            }

            .aq-topbar__menu-btn {
                display: inline-flex;
            }
        }

        @media (max-width: 639px) {
            .aq-topbar__status-sep,
            .aq-topbar__status-sub,
            .aq-topbar__profile-copy,
            .aq-topbar__chev {
                display: none;
            }
        }
    </style>

    {{-- Left: Mobile Hamburger + System Status Pills --}}
    <div class="aq-topbar__left">
        <button type="button"
                @click="$dispatch('toggle-mobile-sidebar')"
                class="aq-topbar__menu-btn"
                aria-label="Buka menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="aq-topbar__status-pill">
            <span class="aq-topbar__status-dot"></span>
            <span>Sistem Aktif</span>
            <span class="aq-topbar__status-sep">|</span>
            <span class="aq-topbar__status-sub">{{ $topPageTitle }}</span>
        </div>

        <div class="aq-topbar__conn-strip">
            <span class="aq-topbar__conn-item">
                <i class="fa-solid fa-wifi text-emerald-600 text-[11px]"></i>
                <span>Cloud:</span>
                <strong>Terhubung</strong>
            </span>
            <span class="aq-topbar__conn-div"></span>
            <span class="aq-topbar__conn-item">
                <i class="fa-solid fa-microchip text-emerald-600 text-[11px]"></i>
                <span>MQTT:</span>
                <strong>Online</strong>
            </span>
            <span class="aq-topbar__conn-div"></span>
            <span class="aq-topbar__conn-item">
                <span class="w-1.5 h-1.5 rounded-full {{ $topOnlineDevices > 0 ? 'bg-emerald-500' : 'bg-amber-400' }}"></span>
                <span>Perangkat:</span>
                <strong class="{{ $topOnlineDevices > 0 ? '!text-emerald-700' : '!text-amber-600' }}">
                    {{ $topOnlineDevices > 0 ? $topOnlineDevices . ' Aktif' : 'Siaga' }}
                </strong>
            </span>
        </div>
    </div>

    {{-- Right: Notifications & Profile --}}
    <div class="aq-topbar__right">
        {{-- Notifications --}}
        <div class="aq-topbar__rel" @click.outside="notifOpen = false">
            <button type="button"
                    @click.stop="notifOpen = !notifOpen; profileOpen = false"
                    class="aq-topbar__iconbtn"
                    :class="{ 'is-open': notifOpen }"
                    title="Notifikasi"
                    aria-label="Notifikasi">
                <i class="{{ $topNotifCount > 0 ? 'fa-regular' : 'fa-regular' }} fa-bell"></i>
                @if ($topNotifCount > 0)
                    <span class="aq-topbar__badge-count">{{ $topNotifCount }}</span>
                @endif
            </button>

            <div x-show="notifOpen"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="aq-topbar__dropdown aq-topbar__dropdown--notif"
                 style="display: none;">
                <div class="aq-topbar__drop-head">
                    <h4 class="aq-topbar__drop-title">Notifikasi Terbaru</h4>
                    @if ($topNotifCount > 0)
                        <span class="aq-topbar__drop-chip">{{ $topNotifCount }} Baru</span>
                    @endif
                </div>
                <div class="aq-topbar__notif-list">
                    @forelse ($latestNotifications ?? [] as $notif)
                        <div class="aq-topbar__notif-item">
                            <div class="flex items-start gap-2">
                                <span class="w-1.5 h-1.5 rounded-full mt-1.5 flex-shrink-0 {{ ($notif['type'] ?? '') === 'danger' ? 'bg-red-500' : 'bg-amber-500' }}"></span>
                                <div class="min-w-0">
                                    <strong>{{ is_array($notif) ? $notif['title'] : 'Peringatan Sensor' }}</strong>
                                    <span>{{ is_array($notif) ? $notif['message'] : $notif }}</span>
                                    @if (is_array($notif) && !empty($notif['time']))
                                        <small class="text-[10px] text-gray-400 block mt-0.5">{{ $notif['time'] }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-gray-400 text-xs">
                            <i class="fa-regular fa-bell-slash text-lg mb-1 text-gray-300 block"></i>
                            Belum ada notifikasi baru.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Profile Dropdown --}}
        <div class="aq-topbar__rel" @click.outside="profileOpen = false">
            <button type="button"
                    @click.stop="profileOpen = !profileOpen; notifOpen = false"
                    class="aq-topbar__profile-btn"
                    :class="{ 'is-open': profileOpen }"
                    aria-label="Profil">
                <span class="aq-topbar__avatar">{{ $topInitials }}</span>
                <span class="aq-topbar__profile-copy">
                    <span class="aq-topbar__profile-name">{{ $topUser->name }}</span>
                    <span class="aq-topbar__profile-role">{{ $topRoleLabel }}</span>
                </span>
                <i class="fa-solid fa-chevron-down aq-topbar__chev"></i>
            </button>

            <div x-show="profileOpen"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="aq-topbar__dropdown aq-topbar__dropdown--profile"
                 style="display: none;">
                <div class="aq-topbar__profile-head">
                    <span class="aq-topbar__avatar">{{ $topInitials }}</span>
                    <div class="aq-topbar__profile-head-copy">
                        <strong>{{ $topUser->name }}</strong>
                        <span>{{ $topUser->email }}</span>
                    </div>
                </div>

                <div class="aq-topbar__menu-list">
                    <a href="{{ route('profile.edit') }}" class="aq-topbar__menu-item">
                        <i class="fa-solid fa-user-gear"></i>
                        <span>Profil & Keamanan</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="aq-topbar__menu-item aq-topbar__menu-item--danger">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
