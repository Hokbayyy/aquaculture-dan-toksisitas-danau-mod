@php
    $appUser = Auth::user();
    $isAdminUser = ($appUser->role ?? 'user') === 'admin';
    $appNotifCount = is_array($latestNotifications ?? null) ? count($latestNotifications) : 0;

    $activeDock = match (true) {
        request()->routeIs('user.dashboard') => 'dashboard',
        request()->routeIs('devices.*') => 'devices',
        request()->routeIs('user.reports*') => 'reports',
        request()->routeIs('user.guide') => 'guide',
        request()->routeIs('admin.*') || request()->routeIs('users.*') => 'admin',
        default => 'dashboard',
    };

    $dockItems = [
        ['id' => 'dashboard', 'label' => 'Command Center', 'short' => 'Dasbor', 'icon' => 'fa-table-cells-large', 'href' => route('user.dashboard')],
        ['id' => 'devices', 'label' => 'Perangkat', 'short' => 'Perangkat', 'icon' => 'fa-wave-square', 'href' => route('devices.index')],
        ['id' => 'reports', 'label' => 'Laporan', 'short' => 'Laporan', 'icon' => 'fa-chart-line', 'href' => route('user.reports')],
        ['id' => 'guide', 'label' => 'SOP & Panduan', 'short' => 'Panduan', 'icon' => 'fa-book-open', 'href' => route('user.guide')],
    ];

    if ($isAdminUser) {
        $dockItems[] = ['id' => 'admin', 'label' => 'Panel Admin', 'short' => 'Admin', 'icon' => 'fa-sliders', 'href' => route('admin.dashboard')];
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' - ' . config('app.name', 'AquaSmart Monitor') : (config('app.name', 'AquaSmart Monitor') . ' - Real-Time IoT Water Quality Intelligence | CoE STAS-RG') }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'AquaSmart Monitor - Platform pemantauan kualitas air real-time berbasis IoT dan AI dari CoE STAS-RG.' }}">
    <meta name="author" content="Center of Excellence STAS-RG">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            max-width: 100%;
            min-height: 100%;
            overflow-x: clip;
            background: #0A140E;
        }

        .gd-app {
            --gd-ink: #F1F8F4;
            --gd-muted: #A5BEB0;
            --gd-line: rgba(134, 239, 172, 0.14);
            --gd-grid: rgba(134, 239, 172, 0.14);
            --gd-rim: rgba(134, 239, 172, 0.22);
            --gd-edge-light: rgba(187, 247, 208, 0.35);
            --gd-edge-shade: rgba(5, 12, 8, 0.45);
            --gd-gloss: rgba(74, 222, 128, 0.08);
            --gd-frame: rgba(12, 22, 16, 0.64);
            --gd-rail: rgba(14, 26, 19, 0.68);
            --gd-card: rgba(17, 31, 23, 0.58);
            --gd-card-light: rgba(34, 197, 94, 0.10);
            --gd-raised: rgba(24, 44, 32, 0.78);
            --gd-inner: rgba(20, 37, 27, 0.52);
            --gd-surface: #0F1D15;
            --gd-dialog-border: rgba(134, 239, 172, 0.24);
            --gd-input-bg: rgba(20, 37, 27, 0.68);
            --gd-input-border: rgba(134, 239, 172, 0.24);
            --gd-track: rgba(134, 239, 172, 0.14);
            --gd-primary: #0AB600;
            --gd-primary-ink: #FFFFFF;
            --gd-pick: #F0FDF4;
            --gd-pick-ink: #0F1A12;
            --gd-coral: #F87171;
            --gd-teal: #4ADE80;
            --gd-ochre: #FBBF24;
            --gd-graph-ink: #E2F2E8;
            --gd-focus: #4ADE80;
            --gd-panel-frost: 16px;
            inline-size: 100%;
            max-inline-size: 100%;
            min-inline-size: 0;
            overflow-x: clip;
            position: relative;
            isolation: isolate;
            min-block-size: 100svh;
            background: #0A140E;
            color: var(--gd-ink);
            color-scheme: dark;
            font-family: "Plus Jakarta Sans", "Manrope", system-ui, -apple-system, sans-serif;
            font-size: 13px;
            font-weight: 500;
            font-variant-numeric: tabular-nums;
        }

        .gd-app.gd-light {
            --gd-ink: #111827;
            --gd-muted: #4B5563;
            --gd-line: rgba(17, 24, 39, 0.10);
            --gd-grid: rgba(17, 24, 39, 0.10);
            --gd-rim: rgba(255, 255, 255, 0.65);
            --gd-edge-light: rgba(255, 255, 255, 0.90);
            --gd-edge-shade: rgba(15, 26, 18, 0.12);
            --gd-gloss: rgba(255, 255, 255, 0.50);
            --gd-frame: rgba(243, 246, 245, 0.62);
            --gd-rail: rgba(255, 255, 255, 0.72);
            --gd-card: rgba(255, 255, 255, 0.74);
            --gd-card-light: rgba(255, 255, 255, 0.45);
            --gd-raised: rgba(255, 255, 255, 0.92);
            --gd-inner: rgba(248, 250, 249, 0.72);
            --gd-surface: #FFFFFF;
            --gd-dialog-border: #DDE6E1;
            --gd-input-bg: #F8FAF9;
            --gd-input-border: #CBD8D2;
            --gd-track: rgba(27, 107, 47, 0.14);
            --gd-primary: #0AB600;
            --gd-primary-ink: #FFFFFF;
            --gd-pick: #0AB600;
            --gd-pick-ink: #FFFFFF;
            --gd-coral: #DC2626;
            --gd-teal: #1B6B2F;
            --gd-ochre: #D97706;
            --gd-graph-ink: #111827;
            --gd-focus: #0AB600;
            background: #E8F0EB;
            color-scheme: light;
        }

        .gd-app *, .gd-app *::before, .gd-app *::after { box-sizing: border-box; }
        .gd-app a { color: inherit; text-decoration: none; }
        .gd-app button { cursor: pointer; }
        .gd-app :where(h1, h2, h3, p, figure) { margin-top: 0; }

        .gd-background, .gd-app::before {
            position: fixed;
            z-index: -2;
            inset: 0;
            inline-size: 100%;
            block-size: 100%;
            pointer-events: none;
        }
        .gd-background {
            object-fit: cover;
            object-position: center center;
            opacity: 0.48;
            filter: saturate(1.15) contrast(1.06);
            transition: filter .35s ease, opacity .35s ease;
        }
        .gd-app.gd-light .gd-background {
            opacity: 0.24;
            filter: saturate(0.9) brightness(1.12);
        }
        .gd-app::before {
            content: "";
            z-index: -1;
            background:
                radial-gradient(46% 44% at 22% 24%, rgba(34, 197, 94, 0.22) 0%, transparent 70%),
                radial-gradient(48% 46% at 80% 18%, rgba(10, 182, 0, 0.16) 0%, transparent 72%),
                linear-gradient(160deg, rgba(10, 20, 14, 0.66) 0%, rgba(15, 26, 18, 0.56) 50%, rgba(8, 16, 11, 0.78) 100%);
        }
        .gd-app.gd-light::before {
            background:
                radial-gradient(46% 44% at 22% 24%, rgba(10, 182, 0, 0.12) 0%, transparent 70%),
                linear-gradient(160deg, rgba(243, 246, 245, 0.74) 0%, rgba(232, 240, 235, 0.68) 100%);
        }

        .gd-surround {
            inline-size: min(calc(100% - 48px), 1380px);
            max-inline-size: 100%;
            min-inline-size: 0;
            min-block-size: 100svh;
            margin-inline: auto;
            padding-block: 18px 18px;
            display: flex;
            flex-direction: column;
        }

        /* ---------- Theme-Adaptive Glass Nav & Bottom Dock ---------- */
        .gd-top, .gd-dock {
            border: 1px solid var(--gd-line);
            background: linear-gradient(180deg, color-mix(in srgb, var(--gd-rail) 96%, transparent), var(--gd-rail));
            color: var(--gd-ink);
            box-shadow: 0 8px 24px rgba(10, 20, 14, 0.14);
            backdrop-filter: blur(18px) saturate(1.28);
            -webkit-backdrop-filter: blur(18px) saturate(1.28);
        }
        .gd-app.gd-light .gd-top,
        .gd-app.gd-light .gd-dock {
            border-color: #D5E2DA;
            background: rgba(255, 255, 255, 0.90);
            color: #111827;
            box-shadow: 0 6px 20px rgba(15, 26, 18, 0.08);
        }

        .gd-top {
            position: sticky;
            top: 12px;
            z-index: 30;
            inline-size: 100%;
            max-inline-size: 100%;
            min-inline-size: 0;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(240px, 430px) minmax(0, 1fr);
            align-items: center;
            gap: 12px;
            min-block-size: 60px;
            border-radius: 999px;
            padding: 6px 9px 6px 13px;
        }

        .gd-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            min-inline-size: 0;
            max-inline-size: 100%;
            overflow: hidden;
            padding-inline-start: 3px;
        }
        .gd-brand > div {
            min-inline-size: 0;
            flex: 1 1 0%;
            overflow: hidden;
        }
        .gd-logo {
            inline-size: 36px;
            block-size: 36px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #FFFFFF;
            border: 1px solid rgba(10, 182, 0, 0.24);
            color: #0F1A12;
            overflow: hidden;
            flex-shrink: 0;
        }
        .gd-logo img { width: 22px; height: 22px; object-fit: contain; }
        .gd-brand strong {
            display: block;
            font-size: 12px;
            letter-spacing: .16em;
            line-height: 1.1;
            font-weight: 800;
            text-transform: uppercase;
            color: var(--gd-ink);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .gd-brand small {
            display: block;
            margin-block-start: 3px;
            font-size: 10px;
            color: var(--gd-muted);
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .gd-ask {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            min-block-size: 43px;
            max-inline-size: 100%;
            border: 1px solid var(--gd-line);
            border-radius: 999px;
            background: var(--gd-inner);
            padding: 4px 14px 4px 9px;
            text-align: start;
            color: var(--gd-ink);
            transition: background .18s ease, border-color .18s ease;
        }
        .gd-ask:hover, .gd-top .gd-icon-button:hover {
            background: var(--gd-raised);
            border-color: color-mix(in srgb, var(--gd-primary) 42%, var(--gd-line));
        }

        .gd-orb {
            flex: none;
            inline-size: 25px;
            block-size: 25px;
            border-radius: 50%;
            background:
                radial-gradient(ellipse at 32% 24%, #f0fdf4 6%, #4ade80 28%, transparent 60%),
                radial-gradient(ellipse at 67% 54%, #34d399, #0ab600 52%, #0f2918 82%);
        }
        .gd-prompt {
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            font-size: 12px;
            font-weight: 700;
        }
        .gd-ask-search { margin-inline-start: auto; font-size: 13px; color: var(--gd-muted); }

        .gd-top-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 6px;
        }
        .gd-icon-button {
            position: relative;
            min-inline-size: 42px;
            min-block-size: 42px;
            display: inline-grid;
            place-items: center;
            border-radius: 999px;
            border: 1px solid var(--gd-line);
            padding: 0;
            background: var(--gd-inner);
            color: var(--gd-ink);
            font-size: 14px;
            transition: background .18s ease, border-color .18s ease, transform .18s ease;
        }
        .gd-icon-button:hover { background: var(--gd-raised); }
        .gd-top .gd-icon-button {
            border-color: var(--gd-line);
            background: var(--gd-inner);
            color: var(--gd-ink);
        }
        .gd-top .gd-notices { background: var(--gd-inner); }
        .gd-notices i.gd-dot {
            position: absolute;
            block-size: 7px;
            inline-size: 7px;
            inset: 8px 9px auto auto;
            border-radius: 50%;
            background: var(--gd-coral);
        }

        /* ---------- Spatial Stage ---------- */
        .gd-stage-wrap {
            position: relative;
            flex: 1;
            inline-size: 100%;
            max-inline-size: 100%;
            min-inline-size: 0;
            display: flex;
            flex-direction: column;
            margin-block: 12px 0;
        }
        .gd-stage {
            position: relative;
            z-index: 1;
            flex: 1;
            inline-size: 100%;
            max-inline-size: 100%;
            min-inline-size: 0;
            overflow-x: clip;
            display: flex;
            flex-direction: column;
            color: var(--gd-ink);
            border-radius: 34px;
        }
        .gd-stage::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            border-radius: inherit;
            border: 1px solid var(--gd-rim);
            background:
                linear-gradient(148deg, var(--gd-gloss), transparent 19% 77%, color-mix(in srgb, var(--gd-gloss) 48%, transparent)),
                var(--gd-frame);
            backdrop-filter: blur(var(--gd-panel-frost, 16px)) saturate(1.24);
            -webkit-backdrop-filter: blur(var(--gd-panel-frost, 16px)) saturate(1.24);
        }
        .gd-stage-scroll {
            flex: 1;
            inline-size: 100%;
            max-inline-size: 100%;
            min-inline-size: 0;
            overflow-x: hidden;
            border-radius: inherit;
            padding: clamp(20px, 2.15vw, 32px) clamp(24px, 3vw, 46px) 52px;
        }
        .gd-stage-scroll > * {
            min-inline-size: 0;
            max-inline-size: 100%;
        }

        /* ---------- Shared Glassy Command Center Tokens ---------- */
        .gd-view-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px 22px;
            margin-block-end: 19px;
        }
        .gd-view-head h1 {
            font-size: clamp(28px, 3.1vw, 42px);
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: -.05em;
            color: var(--gd-ink);
            margin: 0;
        }
        .gd-view-head p {
            color: var(--gd-muted);
            font-size: 13px;
            margin: 7px 0 0;
            font-weight: 500;
        }
        .gd-view-actions { display: flex; align-items: center; flex-wrap: wrap; justify-content: flex-end; gap: 7px; }

        .gd-period {
            display: inline-flex;
            align-items: center;
            padding: 3px;
            border-radius: 999px;
            border: 1px solid var(--gd-rim);
            background: var(--gd-inner);
        }
        .gd-period button, .gd-period a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-block-size: 34px;
            border: 0;
            border-radius: 999px;
            background: transparent;
            color: var(--gd-ink);
            padding: 0 13px;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
            transition: background .16s ease, color .16s ease;
        }
        .gd-period button[aria-pressed="true"], .gd-period a[aria-current="true"] {
            background: var(--gd-primary);
            color: var(--gd-primary-ink);
        }

        .gd-primary, .gd-secondary, .gd-danger-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            min-block-size: 40px;
            padding: 7px 14px;
            font-size: 11.5px;
            font-weight: 750;
            line-height: 1.2;
            border-radius: 999px;
            border: 1px solid transparent;
            white-space: nowrap;
            transition: filter .16s ease, background .16s ease, transform .16s ease;
        }
        .gd-primary { background: var(--gd-primary); color: var(--gd-primary-ink); }
        .gd-secondary { background: var(--gd-inner); border-color: var(--gd-rim); color: var(--gd-ink); }
        .gd-danger-btn {
            background: color-mix(in srgb, var(--gd-coral) 16%, var(--gd-raised));
            border-color: color-mix(in srgb, var(--gd-coral) 35%, transparent);
            color: var(--gd-coral);
        }
        .gd-primary:hover { filter: brightness(0.96); transform: translateY(-1px); }
        .gd-secondary:hover { background: var(--gd-raised); transform: translateY(-1px); }
        .gd-danger-btn:hover { background: var(--gd-coral); color: #fff; }

        .gd-command-grid, .gd-command-side, .gd-summary { display: grid; gap: 12px; }
        .gd-command-grid { grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr) minmax(0, 1.05fr); align-items: stretch; }
        .gd-command-side { grid-column: 1; align-content: start; }
        .gd-command-grid > .gd-activity { grid-column: 2 / -1; }
        .gd-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 7px; padding: 6px; }

        .gd-panel, .gd-metric, .gd-summary {
            min-inline-size: 0;
            border: 1px solid var(--gd-rim);
            border-radius: 20px;
            background: linear-gradient(144deg, var(--gd-card-light), transparent 66%), var(--gd-card);
        }
        .gd-summary { background: var(--gd-inner); }
        .gd-summary .gd-metric { border-radius: 15px; }
        .gd-panel { padding: 16px 17px; }
        .gd-panel-head {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-start;
            gap: 7px 12px;
            margin-block-end: 12px;
        }
        .gd-panel-head h2 { font-size: 14px; font-weight: 800; letter-spacing: -.02em; color: var(--gd-ink); margin: 0; }
        .gd-panel-head p { font-size: 11px; color: var(--gd-muted); margin: 3px 0 0; }

        .gd-metric {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-block-size: 112px;
            padding: 12px 13px;
        }
        .gd-metric[data-tone="teal"] {
            --gd-coral: #fecaca;
            --gd-teal: #86efac;
            --gd-muted: #dcfce7;
            color: #fff;
            border-color: rgba(134, 239, 172, 0.42);
            background:
                radial-gradient(ellipse at 10% -15%, rgba(10, 182, 0, 0.72), transparent 66%),
                linear-gradient(150deg, #1b6b2f, #0d3a1e);
        }
        .gd-metric-head { display: flex; justify-content: space-between; align-items: center; gap: 4px; font-size: 11px; font-weight: 700; }
        .gd-metric-icon, .gd-list-icon {
            display: grid;
            place-items: center;
            flex: none;
            color: inherit;
            inline-size: 28px;
            block-size: 28px;
            border-radius: 10px;
            background: var(--gd-inner);
            font-size: 12px;
        }
        .gd-metric[data-tone="teal"] .gd-metric-icon { background: rgb(235 255 247 / 16%); }
        .gd-metric-value { display: block; font-size: clamp(21px, 2.15vw, 32px); line-height: 1.05; margin-block: 4px 7px; letter-spacing: -.045em; font-weight: 800; }
        .gd-metric-caption, .gd-balance-change { display: flex; flex-wrap: wrap; align-items: center; gap: 5px; color: var(--gd-muted); font-size: 10.5px; font-weight: 600; }
        .gd-delta {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            color: var(--gd-teal);
            font-weight: 800;
            border-radius: 6px;
            padding: 2px 6px;
            background: color-mix(in srgb, var(--gd-teal) 14%, transparent);
        }
        .gd-delta[data-attention="true"] { color: var(--gd-coral); background: color-mix(in srgb, var(--gd-coral) 14%, transparent); }

        .gd-unit { border-radius: 6px; padding: 4px 7px; background: var(--gd-raised); font-size: 10px; font-weight: 800; letter-spacing: .04em; color: var(--gd-ink); }
        .gd-balance-number { font-size: clamp(28px, 3.5vw, 50px); font-weight: 800; letter-spacing: -.065em; line-height: 1.02; color: var(--gd-ink); }
        .gd-balance-change { margin-block-start: 7px; }
        .gd-balance-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-block: 13px 12px; }
        .gd-streams { display: flex; border-radius: 12px; background: var(--gd-inner); padding: 9px 2px; }
        .gd-streams div { flex: 1; min-inline-size: 0; padding: 0 8px; }
        .gd-streams div + div { border-inline-start: 1px solid var(--gd-line); }
        .gd-streams span, .gd-streams strong { display: block; }
        .gd-streams span { font-size: 9.5px; color: var(--gd-muted); font-weight: 600; }
        .gd-streams strong { font-size: 12px; font-weight: 800; margin-block-start: 3px; color: var(--gd-ink); }

        .gd-capacity-track { display: block; height: 7px; border-radius: 999px; overflow: hidden; background: var(--gd-track); }
        .gd-capacity-track .gd-fill { display: block; block-size: 100%; border-radius: inherit; background: var(--gd-teal); transition: width .6s cubic-bezier(.22, 1, .36, 1); }
        .gd-capacity-label { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 4px; color: var(--gd-muted); font-size: 10.5px; margin-top: 8px; }
        .gd-capacity-label strong { color: var(--gd-ink); }

        .gd-approval-content {
            display: flex;
            align-items: center;
            gap: 11px;
            min-inline-size: 0;
            padding: 11px 12px;
            border-radius: 14px;
            border: 1px solid var(--gd-line);
            background: var(--gd-inner);
        }
        .gd-approval-content .gd-list-icon {
            inline-size: 38px;
            block-size: 38px;
            color: var(--gd-teal);
            background: color-mix(in srgb, var(--gd-teal) 13%, var(--gd-inner));
            font-size: 15px;
        }
        .gd-approval-content > div { flex: 1; min-inline-size: 0; }
        .gd-approval-content strong { display: block; font-size: 12.5px; font-weight: 800; color: var(--gd-ink); }
        .gd-approval-content small { display: block; margin-top: 3px; font-size: 10.5px; color: var(--gd-muted); line-height: 1.4; }

        .gd-table-tools { display: flex; flex-wrap: wrap; align-items: center; gap: 7px; max-inline-size: 100%; }
        .gd-search, .gd-filter {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: 1px solid var(--gd-line);
            border-radius: 10px;
            background: var(--gd-inner);
            min-block-size: 36px;
            padding: 0 10px;
        }
        .gd-search i, .gd-filter i { font-size: 12px; color: var(--gd-muted); }
        .gd-search input { width: 145px; flex: 1; min-inline-size: 0; border: 0; background: transparent; color: var(--gd-ink); min-block-size: 34px; font-size: 11.5px; outline: none; }
        .gd-search input::placeholder { color: var(--gd-muted); opacity: .85; }
        .gd-filter select { border: 0; background: transparent; color: var(--gd-ink); padding: 5px 0; min-inline-size: 0; font-size: 11.5px; font-weight: 650; outline: none; }
        .gd-filter select option { color: var(--gd-ink); background: var(--gd-surface); }

        .gd-table-scroll { max-inline-size: 100%; overflow: auto; }
        .gd-table-scroll table { inline-size: 100%; border-spacing: 0; text-align: start; border-collapse: separate; }
        .gd-table-scroll th, .gd-table-scroll td { padding: 10px 11px; text-align: start; vertical-align: middle; }
        .gd-table-scroll th { background: transparent; border-bottom: 1px solid var(--gd-line); font-size: 10.5px; color: var(--gd-muted); font-weight: 700; letter-spacing: .02em; }
        .gd-table-scroll td { white-space: nowrap; font-size: 12px; color: var(--gd-ink); }
        .gd-table-scroll tr + tr td { border-top: 1px solid var(--gd-line); }
        .gd-table-scroll tbody tr:hover td { background: color-mix(in srgb, var(--gd-inner) 65%, transparent); }

        .gd-status {
            --gd-status-color: var(--gd-graph-ink);
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 750;
            background: color-mix(in srgb, var(--gd-status-color) 15%, var(--gd-inner));
            color: var(--gd-status-color);
            white-space: nowrap;
        }
        .gd-status[data-state="teal"], .gd-status[data-state="good"] { --gd-status-color: var(--gd-teal); }
        .gd-status[data-state="coral"], .gd-status[data-state="risk"] { --gd-status-color: var(--gd-coral); }
        .gd-status[data-state="ochre"], .gd-status[data-state="watch"] { --gd-status-color: var(--gd-ochre); }
        .gd-status i.gd-sdot { inline-size: 6px; block-size: 6px; border-radius: 50%; background: currentColor; display: inline-block; }

        /* ---------- Floating Bottom Dock ---------- */
        .gd-dock {
            display: flex;
            align-items: center;
            gap: 3px;
            padding: 4px;
            border-radius: 999px;
        }
        .gd-dock-bottom {
            position: sticky;
            bottom: 14px;
            align-self: center;
            margin-top: -26px;
            z-index: 25;
        }
        .gd-dock a {
            z-index: 1;
            position: relative;
            display: flex;
            gap: 7px;
            justify-content: center;
            align-items: center;
            min-inline-size: 44px;
            min-block-size: 42px;
            padding: 0 15px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 800;
            white-space: nowrap;
            color: var(--gd-muted);
            transition: color .2s ease, background .18s ease;
        }
        .gd-dock a i { font-size: 14px; }
        .gd-dock a[aria-current="page"] { color: #FFFFFF; }
        .gd-dock a:not([aria-current="page"]):hover {
            background: color-mix(in srgb, var(--gd-primary) 12%, var(--gd-inner));
            color: var(--gd-ink);
        }
        .gd-dock-badge {
            font-size: 9.5px;
            padding: 1px 6px;
            border-radius: 999px;
            background: color-mix(in srgb, var(--gd-primary) 16%, transparent);
            color: var(--gd-teal);
            font-weight: 800;
        }
        .gd-dock a[aria-current="page"] .gd-dock-badge {
            background: rgba(255, 255, 255, 0.24);
            color: #FFFFFF;
        }

        .gd-dock-indicator {
            position: absolute;
            inset: 0 auto auto 0;
            pointer-events: none;
            visibility: hidden;
            border-radius: 999px;
            background: var(--gd-primary);
            border: 1px solid color-mix(in srgb, var(--gd-primary) 65%, #FFFFFF);
        }
        .gd-dock-indicator[data-ready="true"] {
            visibility: visible;
            transition: transform .36s cubic-bezier(.24, .89, .26, 1), width .36s cubic-bezier(.24, .89, .26, 1), height .36s cubic-bezier(.24, .89, .26, 1);
        }
        .gd-dock-short { display: none; }

        /* ---------- Footer ---------- */
        .gd-footer { padding: 16px 4px 4px; display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
        .gd-footer > * {
            border-radius: 999px;
            padding: 5px 11px;
            color: var(--gd-ink);
            font-size: 10.5px;
            font-weight: 700;
            background: var(--gd-raised);
            min-block-size: 26px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* ---------- Modals ---------- */
        .gd-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: grid;
            place-items: center;
            padding: 16px;
            overflow-y: auto;
            background: rgba(8, 16, 11, 0.62);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        .gd-stage .fixed.inset-0 {
            z-index: 9999 !important;
        }
        .gd-dialog-card {
            max-inline-size: min(calc(100vw - 28px), 490px);
            inline-size: 100%;
            max-block-size: calc(100svh - 32px);
            overflow-y: auto;
            border-radius: 24px;
            border: 1px solid var(--gd-dialog-border);
            color: var(--gd-ink);
            background: var(--gd-surface);
            padding: 20px;
        }
        .gd-dialog-card > header { display: flex; gap: 10px; align-items: center; justify-content: space-between; margin-bottom: 14px; }
        .gd-dialog-card h2 { font-size: 20px; font-weight: 800; letter-spacing: -.03em; margin: 0; }
        .gd-quick-list { display: grid; gap: 6px; max-height: 320px; overflow-y: auto; }
        .gd-quick-list a, .gd-quick-list button {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 10px 12px;
            text-align: start;
            border: 1px solid var(--gd-line);
            border-radius: 12px;
            background: var(--gd-inner);
            color: var(--gd-ink);
            transition: background .15s ease;
        }
        .gd-quick-list a:hover, .gd-quick-list button:hover { background: var(--gd-raised); }
        .gd-quick-list strong, .gd-quick-list small { display: block; }
        .gd-quick-list strong { font-size: 12.5px; font-weight: 800; }
        .gd-quick-list small { color: var(--gd-muted); margin-top: 2px; font-size: 11px; }
        .gd-empty { padding: 14px 4px; color: var(--gd-muted); font-size: 12px; }

        /* ---------- Glassy Adaptation for Existing Inner Pages (Devices, Reports, Guide, Profile) ---------- */
        .gd-stage .py-7, .gd-stage .py-8, .gd-stage .aq-profile-page { padding-block: 0 !important; background: transparent !important; min-height: auto !important; }
        .gd-stage .max-w-\[1280px\], .gd-stage .max-w-4xl, .gd-stage .max-w-7xl { max-width: 100% !important; padding-inline: 0 !important; }
        .gd-app:not(.gd-light) .gd-stage .bg-white,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-intro,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-summary,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-section {
            background: linear-gradient(144deg, var(--gd-card-light), transparent 66%), var(--gd-card) !important;
            border-color: var(--gd-rim) !important;
            color: var(--gd-ink) !important;
        }
        .gd-app:not(.gd-light) .gd-stage .bg-\[\#F8FAF9\],
        .gd-app:not(.gd-light) .gd-stage .bg-\[\#F8F9FA\],
        .gd-app:not(.gd-light) .gd-stage .bg-\[\#F4F9F6\],
        .gd-app:not(.gd-light) .gd-stage .bg-\[\#F3F6F5\],
        .gd-app:not(.gd-light) .gd-stage .bg-\[\#F3F4F6\],
        .gd-app:not(.gd-light) .gd-stage .bg-\[\#F0F7F2\],
        .gd-app:not(.gd-light) .gd-stage .bg-\[\#FAFBFC\],
        .gd-app:not(.gd-light) .gd-stage .bg-\[\#F9FAFB\],
        .gd-app:not(.gd-light) .gd-stage .bg-gray-50,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-chip,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-stat,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-summary-pill,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-upload-card {
            background: var(--gd-inner) !important;
            border-color: var(--gd-line) !important;
            color: var(--gd-ink) !important;
        }
        .gd-app:not(.gd-light) .gd-stage .text-\[\#111827\],
        .gd-app:not(.gd-light) .gd-stage .text-\[\#0D2016\],
        .gd-app:not(.gd-light) .gd-stage .text-gray-900,
        .gd-app:not(.gd-light) .gd-stage .text-gray-800,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-intro h1,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-summary-copy h2,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-section-head h3,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-chip strong,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-stat strong { color: var(--gd-ink) !important; }
        .gd-app:not(.gd-light) .gd-stage .text-\[\#374151\],
        .gd-app:not(.gd-light) .gd-stage .text-\[\#4B5563\],
        .gd-app:not(.gd-light) .gd-stage .text-\[\#6B7280\],
        .gd-app:not(.gd-light) .gd-stage .text-\[\#9CA3AF\],
        .gd-app:not(.gd-light) .gd-stage .text-gray-700,
        .gd-app:not(.gd-light) .gd-stage .text-gray-600,
        .gd-app:not(.gd-light) .gd-stage .text-gray-500,
        .gd-app:not(.gd-light) .gd-stage .text-gray-400,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-intro p,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-summary-copy p,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-section-head p,
        .gd-app:not(.gd-light) .gd-stage .aq-profile-field label { color: var(--gd-muted) !important; }
        .gd-app:not(.gd-light) .gd-stage .border-\[\#E5ECE9\],
        .gd-app:not(.gd-light) .gd-stage .border-\[\#EEF2F0\],
        .gd-app:not(.gd-light) .gd-stage .border-\[\#DCE6E0\],
        .gd-app:not(.gd-light) .gd-stage .border-\[\#D8E2DD\],
        .gd-app:not(.gd-light) .gd-stage .border-\[\#E5E7EB\],
        .gd-app:not(.gd-light) .gd-stage .border-\[\#F0F1F3\],
        .gd-app:not(.gd-light) .gd-stage .border-gray-200,
        .gd-app:not(.gd-light) .gd-stage .border-gray-100,
        .gd-app:not(.gd-light) .gd-stage .divide-\[\#E5E7EB\] > :not([hidden]) ~ :not([hidden]),
        .gd-app:not(.gd-light) .gd-stage .divide-\[\#F0F1F3\] > :not([hidden]) ~ :not([hidden]) { border-color: var(--gd-line) !important; }
        .gd-app:not(.gd-light) .gd-stage input:not([type="checkbox"]):not([type="radio"]),
        .gd-app:not(.gd-light) .gd-stage select,
        .gd-app:not(.gd-light) .gd-stage textarea {
            background-color: var(--gd-inner) !important;
            border-color: var(--gd-rim) !important;
            color: var(--gd-ink) !important;
        }
        .gd-app:not(.gd-light) .gd-stage input:not([type="checkbox"]):not([type="radio"]):focus,
        .gd-app:not(.gd-light) .gd-stage select:focus,
        .gd-app:not(.gd-light) .gd-stage textarea:focus {
            background-color: var(--gd-raised) !important;
            border-color: var(--gd-teal) !important;
            color: var(--gd-ink) !important;
        }
        .gd-app:not(.gd-light) .gd-stage select option {
            background-color: var(--gd-surface) !important;
            color: var(--gd-ink) !important;
        }
        .gd-app:not(.gd-light) .gd-stage .bg-\[\#1B6B2F\],
        .gd-app:not(.gd-light) .gd-stage .bg-\[\#0AB600\],
        .gd-app:not(.gd-light) .gd-stage .bg-\[\#1B6B2F\].text-white,
        .gd-app:not(.gd-light) .gd-stage .bg-\[\#0AB600\].text-white {
            background-color: var(--gd-primary) !important;
            border-color: var(--gd-primary) !important;
            color: var(--gd-primary-ink) !important;
        }
        .gd-app:not(.gd-light) .gd-stage .bg-\[\#1B6B2F\] *,
        .gd-app:not(.gd-light) .gd-stage .bg-\[\#0AB600\] * {
            color: var(--gd-primary-ink) !important;
        }
        .gd-app:not(.gd-light) .gd-stage [class*="bg-[#F0F9FF]"],
        .gd-app:not(.gd-light) .gd-stage [class*="bg-sky-50"],
        .gd-app:not(.gd-light) .gd-stage [class*="bg-sky-100"],
        .gd-app:not(.gd-light) .gd-stage [class*="bg-blue-50"],
        .gd-app:not(.gd-light) .gd-stage [class*="bg-violet-50"] {
            background-color: rgba(56, 189, 248, 0.13) !important;
            border-color: rgba(125, 211, 252, 0.30) !important;
            color: var(--gd-ink) !important;
        }
        .gd-app:not(.gd-light) .gd-stage [class*="bg-emerald-50"],
        .gd-app:not(.gd-light) .gd-stage [class*="bg-[#ECFDF5]"],
        .gd-app:not(.gd-light) .gd-stage [class*="bg-[#EAF8E8]"] {
            background-color: rgba(16, 185, 129, 0.14) !important;
            border-color: rgba(74, 222, 128, 0.34) !important;
            color: var(--gd-ink) !important;
        }
        .gd-app:not(.gd-light) .gd-stage [class*="bg-amber-50"] {
            background-color: rgba(245, 158, 11, 0.14) !important;
            border-color: rgba(251, 191, 36, 0.36) !important;
            color: var(--gd-ink) !important;
        }
        .gd-app:not(.gd-light) .gd-stage [class*="bg-red-50"],
        .gd-app:not(.gd-light) .gd-stage [class*="bg-rose-50"] {
            background-color: rgba(239, 68, 68, 0.14) !important;
            border-color: rgba(248, 113, 113, 0.36) !important;
            color: var(--gd-ink) !important;
        }
        .gd-app:not(.gd-light) .gd-stage [class*="bg-gray-100"],
        .gd-app:not(.gd-light) .gd-stage [class*="bg-slate-100"] {
            background-color: var(--gd-inner) !important;
            border-color: var(--gd-line) !important;
            color: var(--gd-ink) !important;
        }
        .gd-app:not(.gd-light) .gd-stage .border-\[\#BBF7D0\],
        .gd-app:not(.gd-light) .gd-stage .border-\[\#BBEABE\] { border-color: rgba(74, 222, 128, 0.34) !important; }
        .gd-app:not(.gd-light) .gd-stage .border-amber-100,
        .gd-app:not(.gd-light) .gd-stage .border-amber-200 { border-color: rgba(251, 191, 36, 0.34) !important; }
        .gd-app:not(.gd-light) .gd-stage .border-red-100,
        .gd-app:not(.gd-light) .gd-stage .border-red-200 { border-color: rgba(248, 113, 113, 0.34) !important; }
        .gd-app:not(.gd-light) .gd-stage .border-blue-100,
        .gd-app:not(.gd-light) .gd-stage .border-blue-200,
        .gd-app:not(.gd-light) .gd-stage .border-sky-200,
        .gd-app:not(.gd-light) .gd-stage .border-\[\#BAE6FD\] { border-color: rgba(125, 211, 252, 0.30) !important; }
        .gd-app:not(.gd-light) .gd-stage .text-emerald-700,
        .gd-app:not(.gd-light) .gd-stage .text-emerald-800,
        .gd-app:not(.gd-light) .gd-stage .text-\[\#1B6B2F\],
        .gd-app:not(.gd-light) .gd-stage .text-\[\#15803D\],
        .gd-app:not(.gd-light) .gd-stage .text-\[\#088E00\] { color: var(--gd-teal) !important; }
        .gd-app:not(.gd-light) .gd-stage .text-red-600,
        .gd-app:not(.gd-light) .gd-stage .text-red-700,
        .gd-app:not(.gd-light) .gd-stage .text-red-800 { color: #FCA5A5 !important; }
        .gd-app:not(.gd-light) .gd-stage .text-amber-600,
        .gd-app:not(.gd-light) .gd-stage .text-amber-700,
        .gd-app:not(.gd-light) .gd-stage .text-amber-800 { color: #FCD34D !important; }
        .gd-app:not(.gd-light) .gd-stage .text-\[\#0C4A6E\],
        .gd-app:not(.gd-light) .gd-stage .text-sky-700,
        .gd-app:not(.gd-light) .gd-stage .text-sky-800,
        .gd-app:not(.gd-light) .gd-stage [class*="text-sky-900"],
        .gd-app:not(.gd-light) .gd-stage .text-blue-700,
        .gd-app:not(.gd-light) .gd-stage .text-blue-900,
        .gd-app:not(.gd-light) .gd-stage .text-blue-950 { color: #BAE6FD !important; }
        .gd-app:not(.gd-light) .gd-stage [class*="hover:bg-[#F9FAFB]"]:hover,
        .gd-app:not(.gd-light) .gd-stage [class*="hover:bg-[#F8FAF9]"]:hover,
        .gd-app:not(.gd-light) .gd-stage [class*="hover:bg-[#FAFBFC]"]:hover,
        .gd-app:not(.gd-light) .gd-stage [class*="hover:bg-[#F0F7F2]"]:hover,
        .gd-app:not(.gd-light) .gd-stage [class*="hover:bg-gray-50"]:hover,
        .gd-app:not(.gd-light) .gd-stage [class*="hover:bg-gray-100"]:hover,
        .gd-app:not(.gd-light) .gd-stage [class*="hover:bg-white"]:hover {
            background-color: var(--gd-raised) !important;
            color: var(--gd-ink) !important;
        }
        .gd-app:not(.gd-light) .gd-stage tr:hover td {
            background-color: rgba(34, 197, 94, 0.08) !important;
        }
        .gd-app:not(.gd-light) .gd-stage [class*="hover:bg-[#ECFDF5]"]:hover,
        .gd-app:not(.gd-light) .gd-stage .group:hover [class*="group-hover:bg-[#ECFDF5]"] {
            background-color: rgba(16, 185, 129, 0.22) !important;
            color: var(--gd-teal) !important;
        }
        .gd-app:not(.gd-light) .gd-stage [class*="hover:bg-red-50"]:hover {
            background-color: rgba(239, 68, 68, 0.22) !important;
            border-color: rgba(248, 113, 113, 0.55) !important;
            color: #FCA5A5 !important;
        }
        .gd-app:not(.gd-light) .gd-stage [class*="hover:text-[#111827]"]:hover { color: var(--gd-ink) !important; }
        .gd-app:not(.gd-light) .gd-stage [class*="hover:text-[#1B6B2F]"]:hover,
        .gd-app:not(.gd-light) .gd-stage .group:hover [class*="group-hover:text-[#1B6B2F]"] { color: var(--gd-teal) !important; }

        @media (max-width: 1080px) {
            .gd-surround { inline-size: calc(100% - 36px); }
            .gd-stage-scroll { padding-inline: 24px; }
            .gd-command-grid { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); }
            .gd-command-grid > .gd-command-chart { grid-column: 1; }
            .gd-command-side { grid-column: 2; }
            .gd-command-grid > .gd-activity { grid-column: 1 / -1; }
        }
        @media (max-width: 760px) {
            .gd-surround { padding-top: 11px; padding-bottom: 106px; inline-size: calc(100% - 22px); max-inline-size: 100%; }
            .gd-top { position: static; grid-template-columns: minmax(0, 1fr) auto; padding: 8px 10px; gap: 7px 8px; border-radius: 22px; }
            .gd-brand { grid-area: 1 / 1; width: 100%; gap: 8px; padding-inline-start: 0; }
            .gd-brand > div { width: 0; }
            .gd-logo { inline-size: 34px; block-size: 34px; }
            .gd-ask { grid-area: 2 / 1 / 3 / -1; min-block-size: 40px; min-inline-size: 0; }
            .gd-top-actions { grid-area: 1 / 2; gap: 4px; flex-shrink: 0; }
            .gd-top .gd-icon-button { min-inline-size: 34px; min-block-size: 34px; font-size: 13px; }
            .gd-stage { border-radius: 24px; }
            .gd-stage-scroll { padding: 16px 14px 24px; }
            .gd-view-head { align-items: flex-start; flex-direction: column; gap: 10px; }
            .gd-command-grid { grid-template-columns: minmax(0, 1fr); }
            .gd-command-side, .gd-command-grid > .gd-activity { grid-column: 1; }
            .gd-dock-bottom {
                position: fixed;
                left: 10px;
                right: 10px;
                bottom: 10px;
                top: auto;
                inline-size: auto;
                max-inline-size: calc(100vw - 20px);
                margin-top: 0;
                transform: none;
                display: grid;
                grid-auto-flow: column;
                grid-auto-columns: minmax(0, 1fr);
                gap: 3px;
                overflow: hidden;
            }
            .gd-dock-bottom a {
                position: relative;
                min-inline-size: 0;
                width: 100%;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                gap: 3px;
                padding: 6px 4px;
                min-block-size: 50px;
                font-size: 10px;
                line-height: 1.1;
            }
            .gd-dock-bottom .gd-dock-badge {
                position: absolute;
                top: 3px;
                right: 8px;
                font-size: 9px;
                padding: 0 5px;
                line-height: 1.35;
            }
            .gd-dock-bottom .gd-dock-text { display: none; }
            .gd-dock-bottom .gd-dock-short { display: inline; max-width: 100%; overflow: hidden; text-overflow: ellipsis; }
            .gd-footer { padding-top: 12px; }
        }
        @media (max-width: 420px) {
            .gd-logo { inline-size: 32px; block-size: 32px; }
            .gd-brand strong { font-size: 11px; letter-spacing: .12em; }
            .gd-brand small { font-size: 9.5px; }
            .gd-top-actions { gap: 3px; }
            .gd-top .gd-icon-button { min-inline-size: 32px; min-block-size: 32px; font-size: 12px; }
        }
    </style>
</head>
<body class="antialiased">
    <div id="gdUserApp"
         class="gd-app"
         :class="{ 'gd-light': lightTheme }"
         x-data="{
             searchModal: false,
             notifModal: false,
             quickQuery: '',
             lightTheme: localStorage.getItem('gd_workspace_theme') === 'light',
             toggleTheme() {
                 this.lightTheme = !this.lightTheme;
                 localStorage.setItem('gd_workspace_theme', this.lightTheme ? 'light' : 'dark');
             }
         }"
         @keydown.escape.window="searchModal = false; notifModal = false">

        <video autoplay muted loop playsinline class="gd-background" aria-hidden="true">
            <source src="{{ asset('assets/videos/auth-bg.webm') }}" type="video/webm">
        </video>

        <div class="gd-surround">
            {{-- Floating Top Glass Bar --}}
            <header class="gd-top">
                <a href="{{ route('user.dashboard') }}" class="gd-brand">
                    <span class="gd-logo" aria-hidden="true">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="AquaSmart">
                    </span>
                    <div>
                        <strong>AQUASMART</strong>
                        <small>Workspace · {{ $appUser->name ?? 'Operator' }}</small>
                    </div>
                </a>

                {{-- Center Orb Quick Search Trigger --}}
                <button type="button"
                        class="gd-ask"
                        aria-label="Cari menu dan tindakan cepat"
                        @click="searchModal = true; $nextTick(() => $refs.gdUserQuickInput?.focus())">
                    <span class="gd-orb" aria-hidden="true"></span>
                    <span class="gd-prompt">Tampilkan perangkat dan kualitas air yang perlu perhatian...</span>
                    <i class="fa-solid fa-magnifying-glass gd-ask-search" aria-hidden="true"></i>
                </button>

                {{-- Right Circular Controls --}}
                <div class="gd-top-actions">
                    <button type="button"
                            class="gd-icon-button"
                            title="Ganti Tema Gelap / Terang"
                            @click="toggleTheme()">
                        <i class="fa-regular" :class="lightTheme ? 'fa-moon' : 'fa-sun'"></i>
                    </button>

                    <button type="button"
                            class="gd-icon-button gd-notices"
                            title="Notifikasi Kualitas Air"
                            @click="notifModal = true">
                        <i class="fa-regular fa-bell"></i>
                        @if ($appNotifCount > 0)
                            <i class="gd-dot" aria-hidden="true"></i>
                        @endif
                    </button>

                    <a href="{{ route('profile.edit') }}"
                       class="gd-icon-button"
                       title="Profil Akun">
                        <i class="fa-regular fa-user"></i>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit"
                                class="gd-icon-button"
                                title="Keluar dari Akun">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </header>

            {{-- Main Stage + Bottom Floating Dock --}}
            <div class="gd-stage-wrap">
                <main id="main-content" class="gd-stage">
                    <div class="gd-stage-scroll" id="gdUserStageScroll">
                        {{ $slot }}
                    </div>
                </main>

                <nav class="gd-dock gd-dock-bottom" id="gdUserDockBottom" aria-label="Navigasi Workspace">
                    <span class="gd-dock-indicator" aria-hidden="true"></span>
                    @foreach ($dockItems as $item)
                        <a href="{{ $item['href'] }}"
                           data-gd-dock-id="{{ $item['id'] }}"
                           aria-label="{{ $item['label'] }}"
                           @if ($activeDock === $item['id']) aria-current="page" @endif>
                            <i class="fa-solid {{ $item['icon'] }}" aria-hidden="true"></i>
                            <span class="gd-dock-text" aria-hidden="true">{{ $item['label'] }}</span>
                            <span class="gd-dock-short" aria-hidden="true">{{ $item['short'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <x-meniscus-mobile-dock
                    id="gdUserMeniscusDock"
                    :items="$dockItems"
                    :active="$activeDock"
                    aria-label="Navigasi Mobile Workspace"
                />
            </div>
        </div>

        {{-- Quick Command / Search Modal --}}
        <div x-show="searchModal"
             x-transition.opacity
             style="display: none;"
             class="gd-modal-overlay"
             @click.self="searchModal = false">
            <div class="gd-dialog-card">
                <header>
                    <h2>Navigasi Cepat Workspace</h2>
                    <button type="button" class="gd-icon-button" @click="searchModal = false" aria-label="Tutup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </header>

                <label class="gd-search" style="width:100%; margin-bottom:10px; min-block-size:44px; padding-inline:12px;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search"
                           x-ref="gdUserQuickInput"
                           x-model="quickQuery"
                           placeholder="Cari halaman, perangkat, laporan, atau panduan...">
                </label>

                <div class="gd-quick-list">
                    @foreach ([
                        ['title' => 'Command Center', 'desc' => 'Ringkasan WQI, perangkat aktif, tren kualitas air, dan aktivitas terbaru', 'icon' => 'fa-table-cells-large', 'href' => route('user.dashboard')],
                        ['title' => 'Perangkat IoT', 'desc' => 'Kelola stasiun buoy, konfigurasi MQTT, dan kalibrasi sensor', 'icon' => 'fa-wave-square', 'href' => route('devices.index')],
                        ['title' => 'Tambah Perangkat Baru', 'desc' => 'Daftarkan perangkat sensor baru untuk mendapatkan kode unik', 'icon' => 'fa-plus', 'href' => route('devices.index', ['open_create' => 1])],
                        ['title' => 'Laporan & Ekspor', 'desc' => 'Unduh riwayat kualitas air dalam format CSV, Excel, atau PDF', 'icon' => 'fa-chart-line', 'href' => route('user.reports')],
                        ['title' => 'SOP & Panduan Penggunaan', 'desc' => 'Standar 7 parameter kualitas air, kalibrasi, dan FAQ lapangan', 'icon' => 'fa-book-open', 'href' => route('user.guide')],
                        ['title' => 'Pengaturan Profil', 'desc' => 'Perbarui informasi akun, foto profil, dan kata sandi', 'icon' => 'fa-user', 'href' => route('profile.edit')],
                    ] as $q)
                        <a href="{{ $q['href'] }}"
                           x-show="quickQuery.trim() === '' || '{{ strtolower($q['title'] . ' ' . $q['desc']) }}'.includes(quickQuery.toLowerCase().trim())"
                           @click="searchModal = false">
                            <i class="fa-solid {{ $q['icon'] }}" style="width:18px; text-align:center; color:var(--gd-muted);"></i>
                            <div style="flex:1;">
                                <strong>{{ $q['title'] }}</strong>
                                <small>{{ $q['desc'] }}</small>
                            </div>
                            <i class="fa-solid fa-chevron-right" style="font-size:11px; color:var(--gd-muted);"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Notifications Modal --}}
        <div x-show="notifModal"
             x-transition.opacity
             style="display: none;"
             class="gd-modal-overlay"
             @click.self="notifModal = false">
            <div class="gd-dialog-card">
                <header>
                    <h2>Peringatan Kualitas Air</h2>
                    <button type="button" class="gd-icon-button" @click="notifModal = false" aria-label="Tutup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </header>

                <div class="gd-quick-list">
                    @forelse ($latestNotifications ?? [] as $notif)
                        <a href="{{ route('user.dashboard') }}" @click="notifModal = false">
                            <i class="fa-solid fa-triangle-exclamation" style="color: {{ ($notif['type'] ?? '') === 'danger' ? 'var(--gd-coral)' : 'var(--gd-ochre)' }}; font-size:14px;"></i>
                            <div style="flex:1;">
                                <strong>{{ $notif['title'] ?? 'Peringatan' }}</strong>
                                <small>{{ $notif['message'] ?? '' }} · {{ $notif['time'] ?? '' }}</small>
                            </div>
                        </a>
                    @empty
                        <p class="gd-empty">Semua perangkat berjalan normal. Tidak ada peringatan kualitas air saat ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        @stack('modals')
    </div>

    <script>
        (function () {
            function syncDock(navId) {
                const nav = document.getElementById(navId);
                if (!nav) return;
                const indicator = nav.querySelector('.gd-dock-indicator');
                const current = nav.querySelector('a[aria-current="page"]');
                if (!indicator || !current) return;
                indicator.style.width = current.offsetWidth + 'px';
                indicator.style.height = current.offsetHeight + 'px';
                indicator.style.transform = `translate(${current.offsetLeft}px, ${current.offsetTop}px)`;
                indicator.dataset.ready = 'true';
            }

            window.gdSyncUserDocks = function () {
                syncDock('gdUserDockBottom');
            };

            const dockEl = document.getElementById('gdUserDockBottom');
            if (dockEl && typeof ResizeObserver !== 'undefined') {
                new ResizeObserver(() => window.gdSyncUserDocks()).observe(dockEl);
            }
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(() => window.gdSyncUserDocks());
            }
            window.addEventListener('load', () => window.gdSyncUserDocks());
            window.addEventListener('resize', () => window.gdSyncUserDocks());
            document.addEventListener('DOMContentLoaded', () => setTimeout(() => window.gdSyncUserDocks(), 60));
        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/aqua-alert.js') }}"></script>
</body>
</html>
