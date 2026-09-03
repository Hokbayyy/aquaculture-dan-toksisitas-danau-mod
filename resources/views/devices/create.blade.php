<x-app-layout>
    <x-slot name="title">{{ __('ui.add_new_device') }} — Registrasi Perangkat Sensor Baru</x-slot>
    <style>
        .dc-page {
            --dc-ink: #111827;
            --dc-muted: #4B5563;
            --dc-accent: #0AB600;
            min-height: calc(100vh - 80px);
            padding: 32px 24px 64px;
            background: #F8F9FA;
        }

        @media (max-width: 640px) {
            .dc-page {
                padding: 20px 16px 48px;
            }
        }

        .dc-shell {
            max-width: 640px;
            margin: 0 auto;
        }

        /* ── Page intro ── */
        .dc-intro {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 24px;
        }

        .dc-intro-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: rgba(10, 182, 0, 0.12);
            color: #0AB600;
            flex-shrink: 0;
        }

        .dc-intro-copy {
            min-width: 0;
        }

        .dc-intro-copy h1 {
            margin: 0;
            color: var(--dc-ink);
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.2;
        }

        .dc-intro-copy p {
            margin: 4px 0 0;
            color: var(--dc-muted);
            font-size: 0.88rem;
            line-height: 1.55;
        }

        /* ── Form card ── */
        .dc-card {
            padding: 28px;
            border-radius: 20px;
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
        }

        /* ── Fields ── */
        .dc-field {
            display: grid;
            gap: 7px;
            margin-bottom: 18px;
        }

        .dc-field:last-of-type {
            margin-bottom: 0;
        }

        .dc-label {
            color: #4B5563;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .dc-label .dc-required {
            color: #ef4444;
            margin-left: 2px;
        }

        .dc-input,
        .dc-textarea {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #E5E7EB;
            background: #FAFBFC;
            color: var(--dc-ink);
            font-size: 0.92rem;
            font-family: inherit;
            transition: all 0.2s ease;
            outline: none;
        }

        .dc-input:focus,
        .dc-textarea:focus {
            border-color: #0AB600;
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(10, 182, 0, 0.12);
        }

        .dc-textarea {
            resize: vertical;
            min-height: 90px;
        }

        .dc-hint {
            color: #9CA3AF;
            font-size: 0.76rem;
            margin-top: 2px;
        }

        /* ── Divider ── */
        .dc-divider {
            height: 1px;
            background: #E5E7EB;
            margin: 24px 0;
        }

        /* ── Actions ── */
        .dc-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        .dc-btn-cancel {
            display: inline-flex;
            align-items: center;
            padding: 11px 18px;
            border-radius: 10px;
            border: 1px solid #E5E7EB;
            background: #FFFFFF;
            color: var(--dc-muted);
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .dc-btn-cancel:hover {
            background: #F3F4F6;
            color: var(--dc-ink);
        }

        .dc-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: 10px;
            border: 1px solid #0AB600;
            cursor: pointer;
            font-family: inherit;
            background: #0AB600;
            color: #fff;
            font-size: 0.88rem;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .dc-btn-primary:hover {
            background: #089A00;
            border-color: #089A00;
            transform: translateY(-1px);
        }

        @media (max-width: 520px) {
            .dc-card {
                padding: 20px;
                border-radius: 16px;
            }
            .dc-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }
            .dc-btn-cancel,
            .dc-btn-primary {
                justify-content: center;
            }
        }
    </style>

    <div class="dc-page">
        <div class="dc-shell">
            <div class="dc-intro">
                <span class="dc-intro-icon">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
                <div class="dc-intro-copy">
                    <h1>{{ __('ui.add_new_device') }}</h1>
                    <p>{{ __('ui.devices_subtitle') }}</p>
                </div>
            </div>

            <div class="dc-card">
                <form method="POST" action="{{ route('devices.store') }}">
                    @csrf

                    <div class="dc-field">
                        <label class="dc-label" for="name">
                            {{ __('ui.device_name') }}<span class="dc-required">*</span>
                        </label>
                        <input
                            id="name"
                            class="dc-input"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            placeholder="e.g. Buoy A1"
                        >
                        <x-input-error :messages="$errors->get('name')" class="dc-hint" />
                    </div>

                    <div class="dc-field">
                        <label class="dc-label" for="location">
                            {{ __('ui.location') }}
                        </label>
                        <input
                            id="location"
                            class="dc-input"
                            type="text"
                            name="location"
                            value="{{ old('location') }}"
                            placeholder="e.g. Pond Zone 1"
                        >
                        <x-input-error :messages="$errors->get('location')" class="dc-hint" />
                    </div>

                    <div class="dc-field">
                        <label class="dc-label" for="description">
                            {{ __('ui.description') }}
                        </label>
                        <textarea
                            id="description"
                            class="dc-textarea"
                            name="description"
                            placeholder="Optional notes about this device…"
                        >{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="dc-hint" />
                    </div>

                    <div class="dc-divider"></div>

                    <div class="dc-actions">
                        <a href="{{ route('devices.index') }}" class="dc-btn-cancel">
                            {{ __('ui.cancel') }}
                        </a>
                        <button type="submit" class="dc-btn-primary">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            {{ __('ui.save_device') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
