<x-app-layout>
    <x-slot name="title">{{ __('ui.profile') }} â€” Pengaturan Profil & Keamanan Akun</x-slot>
    @php
        $profileInitials = collect(explode(' ', trim($user->name ?? 'Akun')))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
        $profileDeviceCount = $user->devices()->count();
        $profileLocaleLabel = 'Indonesia';
        $profileRoleLabel = ($user->role ?? 'user') === 'admin' ? 'Administrator' : 'Pengguna';
        $profilePhoneLabel = filled($user->phone ?? null) ? $user->phone : 'Belum ditambahkan';
        $profileHomeRoute = route('user.dashboard');
    @endphp

    <div class="aq-profile-page">
        <style>
            .aq-profile-page {
                padding: 28px 24px 64px;
                background: #F3F6F5;
                font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            }

            @media (max-width: 640px) {
                .aq-profile-page {
                    padding: 20px 16px 48px;
                }
            }

            .aq-profile-shell {
                max-width: 1280px;
                width: 100%;
                margin: 0 auto;
            }

            .aq-profile-intro {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
                margin-bottom: 24px;
                padding: 22px 26px;
                border-radius: 16px;
                background: #FFFFFF;
                border: 1px solid #E5ECE9;
                box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
            }

            .aq-profile-intro-copy {
                max-width: 680px;
            }

            .aq-profile-kicker {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 5px 12px;
                border-radius: 999px;
                background: #ECFDF5;
                border: 1px solid #D1FAE5;
                color: #15803D;
                font-size: 0.72rem;
                font-weight: 700;
            }

            .aq-profile-intro h1 {
                margin: 10px 0 0;
                color: #111827;
                font-size: clamp(1.35rem, 2.2vw, 1.75rem);
                font-weight: 800;
                letter-spacing: -0.025em;
                line-height: 1.2;
            }

            .aq-profile-intro p {
                margin: 5px 0 0;
                color: #6B7280;
                font-size: 0.88rem;
                line-height: 1.5;
            }

            .aq-profile-chipbar {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                justify-content: flex-end;
            }

            .aq-profile-chip {
                display: inline-flex;
                flex-direction: column;
                min-width: 145px;
                padding: 12px 16px;
                border-radius: 14px;
                background: #F8FAF9;
                border: 1px solid #E5ECE9;
            }

            .aq-profile-chip strong {
                color: #111827;
                font-size: 1.1rem;
                font-weight: 800;
                line-height: 1.1;
            }

            .aq-profile-chip span {
                margin-top: 4px;
                color: #6B7280;
                font-size: 0.75rem;
                font-weight: 600;
            }

            .aq-profile-grid {
                display: grid;
                grid-template-columns: minmax(300px, 360px) minmax(0, 1fr);
                gap: 22px;
                align-items: start;
            }

            .aq-profile-summary,
            .aq-profile-section {
                border-radius: 16px;
                border: 1px solid #E5ECE9;
                background: #FFFFFF;
                box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
            }

            .aq-profile-summary {
                position: sticky;
                top: 84px;
                overflow: hidden;
            }

            .aq-profile-summary-inner {
                position: relative;
                padding: 24px;
            }

            .aq-profile-summary-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }

            .aq-profile-summary-tag {
                display: inline-flex;
                align-items: center;
                padding: 4px 10px;
                border-radius: 999px;
                background: rgba(10, 182, 0, 0.08);
                color: #1B6B2F;
                font-size: 0.72rem;
                font-weight: 700;
                letter-spacing: 0.04em;
                text-transform: uppercase;
            }

            .aq-profile-summary-action {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 38px;
                height: 38px;
                border-radius: 10px;
                background: #F3F4F6;
                color: #4B5563;
                border: 1px solid #E5E7EB;
                transition: all 0.2s ease;
            }

            .aq-profile-summary-action:hover {
                background: rgba(10, 182, 0, 0.08);
                color: #1B6B2F;
                border-color: rgba(10, 182, 0, 0.2);
            }

            .aq-profile-avatar {
                width: 140px;
                height: 140px;
                margin: 18px auto 16px;
                border-radius: 24px;
                background: rgba(10, 182, 0, 0.1);
                border: 1px solid rgba(10, 182, 0, 0.2);
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #1B6B2F;
                font-size: 2.4rem;
                font-weight: 800;
            }

            .aq-profile-avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .aq-profile-summary-copy {
                text-align: center;
            }

            .aq-profile-summary-copy h2 {
                margin: 0;
                color: #111827;
                font-size: 1.25rem;
                font-weight: 800;
                letter-spacing: -0.02em;
            }

            .aq-profile-summary-copy p,
            .aq-profile-summary-copy span {
                display: block;
                margin-top: 4px;
                color: #4B5563;
                font-size: 0.88rem;
                line-height: 1.5;
            }

            .aq-profile-summary-pills {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                justify-content: center;
                margin-top: 14px;
            }

            .aq-profile-summary-pill {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 6px 12px;
                border-radius: 8px;
                background: #F9FAFB;
                border: 1px solid #E5E7EB;
                color: #4B5563;
                font-size: 0.78rem;
                font-weight: 600;
            }

            .aq-profile-summary-stats {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
                margin-top: 18px;
            }

            .aq-profile-stat {
                padding: 12px 14px;
                border-radius: 12px;
                background: #F9FAFB;
                border: 1px solid #E5E7EB;
            }

            .aq-profile-stat span {
                display: block;
                color: #6B7280;
                font-size: 0.7rem;
                font-weight: 700;
                letter-spacing: 0.04em;
                text-transform: uppercase;
            }

            .aq-profile-stat strong {
                display: block;
                margin-top: 4px;
                color: #111827;
                font-size: 0.95rem;
                font-weight: 800;
            }

            .aq-profile-settings {
                display: grid;
                gap: 18px;
            }

            .aq-profile-section {
                padding: 24px;
            }

            .aq-profile-section--danger {
                border-color: #FECACA;
                background: #FFF5F5;
            }

            .aq-profile-section-head {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 16px;
                margin-bottom: 20px;
            }

            .aq-profile-section-head h3 {
                margin: 0;
                color: #111827;
                font-size: 1.18rem;
                font-weight: 800;
                letter-spacing: -0.02em;
            }

            .aq-profile-section-head p {
                margin: 4px 0 0;
                color: #4B5563;
                font-size: 0.88rem;
                line-height: 1.5;
            }

            .aq-profile-section-badge {
                display: inline-flex;
                align-items: center;
                padding: 4px 10px;
                border-radius: 999px;
                background: rgba(10, 182, 0, 0.08);
                color: #1B6B2F;
                font-size: 0.72rem;
                font-weight: 700;
                white-space: nowrap;
            }

            .aq-profile-form-grid {
                display: grid;
                grid-template-columns: minmax(180px, 220px) minmax(0, 1fr);
                gap: 18px;
                align-items: start;
            }

            .aq-profile-upload-card {
                padding: 16px;
                border-radius: 16px;
                background: #FAFBFC;
                border: 1px solid #E5E7EB;
            }

            .aq-profile-preview {
                width: 100%;
                aspect-ratio: 1 / 1;
                border-radius: 16px;
                background: rgba(10, 182, 0, 0.08);
                border: 1px solid rgba(10, 182, 0, 0.16);
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                color: #1B6B2F;
                font-size: 2.2rem;
                font-weight: 800;
            }

            .aq-profile-preview img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .aq-profile-upload-actions {
                margin-top: 14px;
                display: grid;
                gap: 8px;
            }

            .aq-profile-upload-btn,
            .aq-profile-ghost-btn,
            .aq-profile-primary-btn,
            .aq-profile-danger-btn {
                appearance: none;
                border: 0;
                cursor: pointer;
                text-decoration: none;
                transition: all 0.2s ease;
            }

            .aq-profile-upload-btn,
            .aq-profile-ghost-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                padding: 10px 14px;
                border-radius: 10px;
                background: #FFFFFF;
                border: 1px solid #E5E7EB;
                color: #4B5563;
                font-size: 0.86rem;
                font-weight: 600;
            }

            .aq-profile-upload-btn:hover,
            .aq-profile-ghost-btn:hover {
                background: #F3F4F6;
                color: #111827;
            }

            .aq-profile-primary-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 11px 18px;
                border-radius: 10px;
                background: #1B6B2F;
                border: 1px solid #1B6B2F;
                color: #fff;
                font-size: 0.88rem;
                font-weight: 700;
            }

            .aq-profile-primary-btn:hover {
                background: #14532D;
                border-color: #14532D;
                transform: translateY(-1px);
            }

            .aq-profile-danger-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 11px 18px;
                border-radius: 10px;
                background: #EF4444;
                color: #fff;
                font-size: 0.88rem;
                font-weight: 700;
            }

            .aq-profile-danger-btn:hover {
                background: #DC2626;
                transform: translateY(-1px);
            }

            .aq-profile-form-fields {
                display: grid;
                gap: 14px;
            }

            .aq-profile-field {
                display: grid;
                gap: 6px;
            }

            .aq-profile-field label {
                color: #4B5563;
                font-size: 0.76rem;
                font-weight: 700;
                letter-spacing: 0.04em;
                text-transform: uppercase;
            }

            .aq-profile-field input {
                width: 100%;
                padding: 11px 14px;
                border-radius: 10px;
                border: 1px solid #E5E7EB;
                background: #FAFBFC;
                color: #111827;
                font-size: 0.92rem;
                transition: all 0.2s ease;
            }

            .aq-profile-field input:focus {
                border-color: #1B6B2F;
                background: #FFFFFF;
                outline: none;
                box-shadow: 0 0 0 3px rgba(10, 182, 0, 0.12);
            }

            .aq-profile-inline-meta {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-top: 8px;
            }

            .aq-profile-inline-note {
                display: inline-flex;
                align-items: center;
                padding: 6px 10px;
                border-radius: 8px;
                background: #F3F4F6;
                color: #4B5563;
                font-size: 0.74rem;
                font-weight: 600;
            }

            .aq-profile-actions {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 12px;
                margin-top: 8px;
            }

            .aq-profile-success {
                display: inline-flex;
                align-items: center;
                padding: 6px 12px;
                border-radius: 8px;
                background: #ECFDF5;
                color: #15803D;
                font-size: 0.8rem;
                font-weight: 600;
                border: 1px solid #BBF7D0;
            }

            .aq-profile-danger-copy {
                color: #991B1B;
                font-size: 0.88rem;
            }

            .aq-profile-modal-card {
                padding: 24px;
                border-radius: 20px;
                background: #fff;
                border: 1px solid #E5E7EB;
            }

            .aq-profile-modal-card h3 {
                margin: 0;
                color: #111827;
                font-size: 1.2rem;
                font-weight: 800;
            }

            .aq-profile-modal-card p {
                margin: 8px 0 0;
                color: #4B5563;
                line-height: 1.6;
                font-size: 0.9rem;
            }

            .aq-profile-modal-actions {
                display: flex;
                justify-content: flex-end;
                gap: 12px;
                margin-top: 18px;
            }

            @media (max-width: 1100px) {
                .aq-profile-intro {
                    flex-direction: column;
                    align-items: stretch;
                }

                .aq-profile-chipbar {
                    justify-content: flex-start;
                }

                .aq-profile-grid {
                    grid-template-columns: 1fr;
                }

                .aq-profile-summary {
                    position: static;
                }
            }

            @media (max-width: 760px) {
                .aq-profile-page {
                    padding-inline: 14px;
                }

                .aq-profile-section,
                .aq-profile-summary-inner {
                    padding: 18px;
                }

                .aq-profile-form-grid,
                .aq-profile-summary-stats {
                    grid-template-columns: 1fr;
                }

                .aq-profile-chip {
                    min-width: 0;
                    flex: 1 1 150px;
                }
            }
        </style>

        <section class="aq-profile-shell">
            <div class="aq-profile-intro">
                <div class="aq-profile-intro-copy">
                    <span class="aq-profile-kicker">Pengaturan Profil</span>
                    <h1>{{ __('ui.profile_title') }}</h1>
                    <p>
                        {{ __('ui.profile_intro') }}
                    </p>
                </div>

                <div class="aq-profile-chipbar">
                    <div class="aq-profile-chip">
                        <strong>{{ $profileDeviceCount }}</strong>
                        <span>{{ __('ui.devices_connected_label') }}</span>
                    </div>
                    <div class="aq-profile-chip">
                        <strong>{{ $profileLocaleLabel }}</strong>
                        <span>{{ __('ui.active_language_label') }}</span>
                    </div>
                </div>
            </div>

            <div class="aq-profile-grid">
                <aside class="aq-profile-summary">
                    <div class="aq-profile-summary-inner">
                        <div class="aq-profile-summary-top">
                            <span class="aq-profile-summary-tag">{{ $profileRoleLabel }}</span>
                            <a href="{{ $profileHomeRoute }}" class="aq-profile-summary-action" aria-label="{{ __('ui.back_to_dashboard') }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.25 7.5 12 3.75l3.75 3.75M12 4.5v15.75" transform="rotate(-90 12 12)" />
                                </svg>
                            </a>
                        </div>

                        <div class="aq-profile-avatar">
                            @if ($user->photo)
                                <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}">
                            @else
                                <span>{{ $profileInitials }}</span>
                            @endif
                        </div>

                        <div class="aq-profile-summary-copy">
                            <h2>{{ $user->name }}</h2>
                            <p>{{ $user->email }}</p>
                            <span>{{ $profilePhoneLabel }}</span>
                        </div>

                        <div class="aq-profile-summary-pills">
                            <span class="aq-profile-summary-pill">{{ $profileRoleLabel }}</span>
                            <span class="aq-profile-summary-pill">{{ $profileLocaleLabel }}</span>
                        </div>

                        <div class="aq-profile-summary-stats">
                            <div class="aq-profile-stat">
                                <span>{{ __('ui.device') }}</span>
                                <strong>{{ __('ui.active_ponds', ['count' => $profileDeviceCount]) }}</strong>
                            </div>
                            <div class="aq-profile-stat">
                                <span>{{ __('ui.contact') }}</span>
                                <strong>{{ filled($user->phone ?? null) ? __('ui.saved') : __('ui.incomplete') }}</strong>
                            </div>
                            <div class="aq-profile-stat">
                                <span>Login</span>
                                <strong>{{ __('ui.account_protected') }}</strong>
                            </div>
                            <div class="aq-profile-stat">
                                <span>Panel</span>
                                <strong>{{ __('ui.ready_to_use') }}</strong>
                            </div>
                        </div>
                    </div>
                </aside>

                <div class="aq-profile-settings">
                    <div class="aq-profile-section">
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    <div class="aq-profile-section">
                        @include('profile.partials.update-password-form')
                    </div>

                    <div class="aq-profile-section aq-profile-section--danger">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
