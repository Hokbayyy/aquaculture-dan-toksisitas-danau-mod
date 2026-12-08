@props([
    'id' => 'gdMeniscusDock',
    'items' => [],
    'active' => 'dashboard',
    'ariaLabel' => 'Navigasi Mobile',
    'isSpa' => false,
    'spaHandler' => 'window.gdSwitchView',
])

@once
    <style>
        .mn-mobile-wrap {
            display: none;
        }

        @media (max-width: 760px) {
            .gd-dock-bottom {
                display: none !important;
            }
            .mn-mobile-wrap {
                position: fixed;
                left: 10px;
                right: 10px;
                bottom: 10px;
                z-index: 40;
                display: flex;
                justify-content: center;
                pointer-events: none;
            }
            .mn-dock {
                --mn-bead: 52px;
                --mn-rise: 34px;
                --mn-r: 16px;
                --mn-plate-hi: #14261b;
                --mn-plate-lo: #0b150f;
                --mn-rim: #2c4c37;
                --mn-icon-off: #9cb5a6;
                --mn-icon-on: #08140c;
                --mn-label-on: #86efac;
                --mn-bead-hi: #86efac;
                --mn-bead-lo: #0ab600;
                --mn-shadow: rgba(0, 0, 0, 0.42);
                position: relative;
                width: 100%;
                max-width: 460px;
                height: 68px;
                user-select: none;
                pointer-events: auto;
                touch-action: pan-y;
                -webkit-tap-highlight-color: transparent;
            }
            .gd-app.gd-light .mn-dock {
                --mn-plate-hi: #ffffff;
                --mn-plate-lo: #f1f5f3;
                --mn-rim: #cddcd3;
                --mn-icon-off: #6b7280;
                --mn-icon-on: #ffffff;
                --mn-label-on: #0f1a12;
                --mn-bead-hi: #22c55e;
                --mn-bead-lo: #0ab600;
                --mn-shadow: rgba(15, 26, 18, 0.16);
            }
            .mn-svg {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                overflow: visible;
                filter: drop-shadow(0 6px 14px var(--mn-shadow));
            }
            .mn-bead {
                position: absolute;
                left: 0;
                top: 0;
                width: var(--mn-bead);
                height: var(--mn-bead);
                margin: calc(var(--mn-bead) / -2) 0 0 calc(var(--mn-bead) / -2);
                border-radius: 999px;
                pointer-events: none;
                background: linear-gradient(168deg, var(--mn-bead-hi) 0%, var(--mn-bead-lo) 72%);
                border: 1px solid color-mix(in srgb, var(--mn-bead-hi) 65%, #ffffff);
                filter: drop-shadow(0 6px 12px rgba(10, 182, 0, 0.34));
                opacity: 0;
                transition: opacity .25s ease;
                will-change: transform;
            }
            .mn-tablist {
                position: absolute;
                inset: 0;
                display: flex;
                padding-inline: clamp(18px, 6%, 34px);
            }
            .mn-tab {
                --mn-t: 0;
                position: relative;
                display: block;
                height: 100%;
                flex: 1;
                min-width: 0;
                border: 0;
                background: transparent;
                padding: 0;
                border-radius: 14px;
                text-decoration: none;
                outline: none;
                cursor: pointer;
            }
            .mn-icon {
                position: absolute;
                left: 50%;
                top: 50%;
                width: 22px;
                height: 22px;
                transform: translate(-50%, -50%) translateY(calc(var(--mn-t) * var(--mn-rise) * -1));
                color: color-mix(in srgb, var(--mn-icon-off) calc((1 - var(--mn-t)) * 100%), var(--mn-icon-on));
                will-change: transform;
                pointer-events: none;
            }
            .mn-label {
                position: absolute;
                left: 2px;
                right: 2px;
                bottom: 10%;
                text-align: center;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                font-size: 10.5px;
                font-weight: 700;
                letter-spacing: 0.02em;
                color: var(--mn-label-on);
                opacity: 0;
                transform: translateY(calc((1 - var(--mn-t)) * 7px));
                pointer-events: none;
            }
            .mn-tab[aria-selected="true"] .mn-label,
            .mn-dock[data-dragging] .mn-label {
                opacity: var(--mn-t);
            }
        }
    </style>
@endonce

<div class="mn-mobile-wrap" aria-label="{{ $ariaLabel }}">
    <div class="mn-dock" id="{{ $id }}" data-meniscus-dock>
        <svg class="mn-svg" aria-hidden="true" focusable="false" preserveAspectRatio="none">
            <defs>
                <linearGradient id="mn-plate-{{ $id }}" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="var(--mn-plate-hi)" />
                    <stop offset="1" stop-color="var(--mn-plate-lo)" />
                </linearGradient>
            </defs>
            <path class="mn-path" fill="url(#mn-plate-{{ $id }})" stroke="var(--mn-rim)" stroke-width="1" />
        </svg>

        <span class="mn-bead" aria-hidden="true"></span>

        <div role="tablist" aria-label="{{ $ariaLabel }}" class="mn-tablist">
            @foreach ($items as $item)
                @php
                    $isSelected = $active === $item['id'];
                    $shortLabel = $item['short'] ?? $item['label'];
                @endphp
                <a href="{{ $item['href'] }}"
                   role="tab"
                   class="mn-tab"
                   data-meniscus-id="{{ $item['id'] }}"
                   data-meniscus-spa="{{ $isSpa ? 'true' : 'false' }}"
                   aria-label="{{ $item['label'] }}"
                   aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                   tabindex="{{ $isSelected ? '0' : '-1' }}"
                   @if ($isSpa) onclick="{{ $spaHandler }} && (event.preventDefault(), {{ $spaHandler }}('{{ $item['id'] }}'))" @endif>
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="mn-icon" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        @switch($item['id'])
                            @case('dashboard')
                            @case('command')
                                <rect x="3.5" y="3.5" width="7" height="7" rx="1.5" />
                                <rect x="13.5" y="3.5" width="7" height="7" rx="1.5" />
                                <rect x="3.5" y="13.5" width="7" height="7" rx="1.5" />
                                <rect x="13.5" y="13.5" width="7" height="7" rx="1.5" />
                                @break
                            @case('devices')
                                <path d="M3 12h4l2.5-6 4 12 2.5-6h5" />
                                @break
                            @case('reports')
                            @case('trends')
                                <path d="M4 19h16" />
                                <path d="M5 15l4.5-4.5 3.5 3.5L19 7" />
                                @break
                            @case('guide')
                                <path d="M3 6.5A2.5 2.5 0 0 1 5.5 4H11v15H5.5A2.5 2.5 0 0 1 3 16.5Z" />
                                <path d="M21 6.5A2.5 2.5 0 0 0 18.5 4H13v15h5.5a2.5 2.5 0 0 0 2.5-2.5Z" />
                                @break
                            @case('users')
                                <circle cx="9" cy="8.5" r="3" />
                                <path d="M3.5 19a5.5 5.5 0 0 1 11 0" />
                                <circle cx="17" cy="9.5" r="2.2" />
                                <path d="M16 18.5a4.2 4.2 0 0 1 4.5-3.8" />
                                @break
                            @case('operations')
                                <rect x="3.5" y="7" width="17" height="12.5" rx="2" />
                                <path d="M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7" />
                                <path d="M3.5 12h17" />
                                @break
                            @default
                                <path d="M4 8h5M13 8h7" />
                                <circle cx="11" cy="8" r="2" />
                                <path d="M4 16h8M16 16h4" />
                                <circle cx="14" cy="16" r="2" />
                        @endswitch
                    </svg>
                    <span class="mn-label">{{ $shortLabel }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>
