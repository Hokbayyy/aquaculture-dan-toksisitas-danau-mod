{{-- ============================== GLOBAL USER FOOTER & CONTACT ============================== --}}
<footer class="aq-user-footer">
    <style>
        .aq-user-footer {
            background: linear-gradient(180deg, #0D1610 0%, #080E0A 100%);
            color: rgba(255, 255, 255, 0.9);
            padding-top: 56px;
            padding-bottom: 32px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            margin-top: 48px;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        .aq-user-footer__container {
            max-width: 1280px;
            margin-inline: auto;
            padding-inline: 24px;
        }

        .aq-user-footer__main {
            display: grid;
            grid-template-columns: 1.35fr 0.85fr 1.25fr 1.15fr;
            gap: 36px;
            padding-bottom: 40px;
        }

        @media (max-width: 1024px) {
            .aq-user-footer__main {
                grid-template-columns: 1fr 1fr;
                gap: 32px;
            }
        }

        @media (max-width: 640px) {
            .aq-user-footer__main {
                grid-template-columns: 1fr;
                gap: 28px;
            }
        }

        /* Col 1: Brand */
        .aq-user-footer__brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            margin-bottom: 6px;
        }
        .aq-user-footer__brand img {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }
        .aq-user-footer__brand-title {
            font-size: 16px;
            font-weight: 700;
            color: #FFFFFF;
            display: block;
            line-height: 1.2;
        }
        .aq-user-footer__brand-sub {
            font-size: 11px;
            font-weight: 600;
            color: #0AB600;
            display: block;
        }
        .aq-user-footer__desc {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.65);
            line-height: 1.65;
            margin-top: 12px;
            margin-bottom: 20px;
            max-width: 320px;
        }
        .aq-user-footer__socials {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .aq-user-footer__social-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            display: grid;
            place-items: center;
            color: rgba(255, 255, 255, 0.75);
            transition: all 0.2s ease;
            text-decoration: none;
        }
        .aq-user-footer__social-btn:hover {
            background: rgba(10, 182, 0, 0.15);
            border-color: #0AB600;
            color: #0AB600;
            transform: translateY(-2px);
        }

        /* Titles */
        .aq-user-footer__title {
            font-size: 15px;
            font-weight: 700;
            color: #FFFFFF;
            letter-spacing: -0.1px;
            margin-bottom: 16px;
            position: relative;
            padding-bottom: 8px;
        }
        .aq-user-footer__title::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 24px;
            height: 2px;
            background: #0AB600;
            border-radius: 9999px;
        }

        /* Links */
        .aq-user-footer__links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .aq-user-footer__links a {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-block;
        }
        .aq-user-footer__links a:hover {
            color: #0AB600;
            transform: translateX(3px);
        }

        /* Contact List */
        .aq-user-footer__contact-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .aq-user-footer__contact-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .aq-user-footer__contact-icon {
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            border-radius: 6px;
            background: rgba(10, 182, 0, 0.12);
            border: 1px solid rgba(10, 182, 0, 0.25);
            display: grid;
            place-items: center;
            color: #0AB600;
            margin-top: 2px;
            font-size: 13px;
        }
        .aq-user-footer__contact-label {
            display: block;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.45);
            margin-bottom: 1px;
        }
        .aq-user-footer__contact-val {
            font-size: 13px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.4;
            text-decoration: none;
            transition: color 0.2s ease;
            word-break: break-word;
        }
        .aq-user-footer__contact-val:hover {
            color: #0AB600;
        }

        /* Map Card */
        .aq-user-footer__map-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            padding: 6px;
            transition: border-color 0.2s ease;
        }
        .aq-user-footer__map-card:hover {
            border-color: rgba(10, 182, 0, 0.5);
        }
        .aq-user-footer__map-caption {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 4px 2px;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.65);
        }
        .aq-user-footer__map-caption i {
            color: #0AB600;
        }

        /* Bottom Bar */
        .aq-user-footer__bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .aq-user-footer__copy {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.55);
        }
        .aq-user-footer__copy strong {
            color: #0AB600;
            font-weight: 600;
        }
        .aq-user-footer__legal {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.45);
        }
    </style>

    <div class="aq-user-footer__container">
        <div class="aq-user-footer__main">

            {{-- Col 1: Brand & Socials --}}
            <div>
                <a href="{{ route('user.dashboard') }}" class="aq-user-footer__brand">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="AquaSmart Logo">
                    <div>
                        <span class="aq-user-footer__brand-title">Aqua Smart Monitor</span>
                        <span class="aq-user-footer__brand-sub">by CoE STAS-RG</span>
                    </div>
                </a>
                <p class="aq-user-footer__desc">
                    {{ __('landing.footer_desc') }}
                </p>
                <div class="aq-user-footer__socials">
                    <a href="https://instagram.com" target="_blank" rel="noopener" class="aq-user-footer__social-btn" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://linkedin.com" target="_blank" rel="noopener" class="aq-user-footer__social-btn" aria-label="LinkedIn">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                    <a href="https://github.com" target="_blank" rel="noopener" class="aq-user-footer__social-btn" aria-label="GitHub">
                        <i class="fa-brands fa-github"></i>
                    </a>
                    <a href="https://youtube.com" target="_blank" rel="noopener" class="aq-user-footer__social-btn" aria-label="YouTube">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                    <a href="https://www.stas-rg.com" target="_blank" rel="noopener" class="aq-user-footer__social-btn" aria-label="Website">
                        <i class="fa-solid fa-globe"></i>
                    </a>
                </div>
            </div>

            {{-- Col 2: Navigation Links --}}
            <div>
                <h3 class="aq-user-footer__title">{{ __('landing.footer_nav') }}</h3>
                <ul class="aq-user-footer__links">
                    <li><a href="{{ route('user.dashboard') }}">{{ __('navigation.dashboard') }}</a></li>
                    <li><a href="{{ route('index-fish') }}">{{ __('navigation.growth_chart') }}</a></li>
                    <li><a href="{{ route('devices.index') }}">{{ __('navigation.devices') }}</a></li>
                    <li><a href="{{ route('user.reports') }}">{{ __('navigation.reports') }}</a></li>
                    <li><a href="{{ route('user.ai.index') }}">{{ __('navigation.ai_consultant') }}</a></li>
                    <li><a href="{{ route('user.guide') }}">{{ __('navigation.guide') }}</a></li>
                </ul>
            </div>

            {{-- Col 3: Contact Details --}}
            <div>
                <h3 class="aq-user-footer__title">{{ __('landing.footer_contact') }}</h3>
                <ul class="aq-user-footer__contact-list">
                    <li>
                        <span class="aq-user-footer__contact-icon">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                        <div>
                            <span class="aq-user-footer__contact-label">Email</span>
                            <a class="aq-user-footer__contact-val" href="mailto:userstas@mail.com">userstas@mail.com</a>
                        </div>
                    </li>
                    <li>
                        <span class="aq-user-footer__contact-icon">
                            <i class="fa-solid fa-phone"></i>
                        </span>
                        <div>
                            <span class="aq-user-footer__contact-label">Phone</span>
                            <a class="aq-user-footer__contact-val" href="tel:+6281315143774">+62 813-1514-3774</a>
                        </div>
                    </li>
                    <li>
                        <span class="aq-user-footer__contact-icon">
                            <i class="fa-solid fa-globe"></i>
                        </span>
                        <div>
                            <span class="aq-user-footer__contact-label">Website</span>
                            <a class="aq-user-footer__contact-val" href="https://www.stas-rg.com" target="_blank" rel="noopener">www.stas-rg.com</a>
                        </div>
                    </li>
                    <li>
                        <span class="aq-user-footer__contact-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </span>
                        <div>
                            <span class="aq-user-footer__contact-label">Location</span>
                            <span class="aq-user-footer__contact-val">Universitas Telkom, Bandung</span>
                        </div>
                    </li>
                </ul>
            </div>

            {{-- Col 4: Map Card --}}
            <div>
                <h3 class="aq-user-footer__title">{{ __('landing.footer_location') }}</h3>
                <div class="aq-user-footer__map-card">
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
                    <div class="aq-user-footer__map-caption">
                        <i class="fa-solid fa-location-dot text-xs"></i>
                        <span>Jl. Telekomunikasi No. 1, Bandung</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="aq-user-footer__bottom">
            <div class="aq-user-footer__copy">
                {!! __('landing.copyright') !!}
            </div>
            <div class="aq-user-footer__legal">
                <span>{!! __('landing.telemetry_badge') !!}</span>
            </div>
        </div>
    </div>
</footer>
