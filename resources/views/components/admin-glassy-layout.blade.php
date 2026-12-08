@props([
 'title' => 'Panel Admin - AquaSmart',
 'activeDock' => 'command',
 'isWorkspace' => false,
 'alertCount' => 0,
])
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <title>{{ $title }} - AquaSmart Admin</title>

 <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
 --gd-dark-shadow: 8 16 11;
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
 .gd-app.gd-light .gd-background {
 opacity: 0.24;
 filter: saturate(0.9) brightness(1.12);
 }

 .gd-app *, .gd-app *::before, .gd-app *::after {
 box-sizing: border-box;
 }
 .gd-app :where(button, input, select, textarea) { color: inherit; font: inherit; }
 .gd-app :where(button, a, input, select, textarea):focus-visible { outline: 2px solid var(--gd-focus); outline-offset: 3px; }
 .gd-app a { color: inherit; text-decoration: none; }
 .gd-app button { cursor: pointer; }
 .gd-app :where(h1, h2, h3, p, figure) { margin: 0; }
 .gd-app svg { flex: none; }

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
 grid-template-columns: minmax(0, 1fr) minmax(240px, 410px) minmax(0, 1fr);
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
 .gd-logo img {
 width: 22px;
 height: 22px;
 object-fit: contain;
 }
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
 color: var(--gd-ink);
 padding: 4px 14px 4px 9px;
 text-align: start;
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
 animation: gd-prompt-in .65s ease both;
 }
 @keyframes gd-prompt-in {
 from { opacity: 0; transform: translateX(-4px); }
 to { opacity: 1; transform: translateX(0); }
 }

 .gd-ask-search {
 margin-inline-start: auto;
 font-size: 13px;
 color: var(--gd-muted);
 }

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
 .gd-icon-button:active { transform: scale(.96); }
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
 .gd-top-pill-link {
 display: inline-flex;
 align-items: center;
 gap: 6px;
 min-block-size: 40px;
 padding: 0 13px;
 border-radius: 999px;
 border: 1px solid var(--gd-line);
 background: var(--gd-inner);
 color: var(--gd-ink);
 font-size: 11px;
 font-weight: 750;
 white-space: nowrap;
 transition: background .18s ease, border-color .18s ease;
 }
 .gd-top-pill-link:hover {
 background: var(--gd-raised);
 border-color: color-mix(in srgb, var(--gd-primary) 42%, var(--gd-line));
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
 backdrop-filter: blur(var(--gd-panel-frost, 12px)) saturate(1.24);
 -webkit-backdrop-filter: blur(var(--gd-panel-frost, 12px)) saturate(1.24);
 }
 .gd-stage-scroll {
 flex: 1;
 inline-size: 100%;
 max-inline-size: 100%;
 min-inline-size: 0;
 overflow-x: hidden;
 border-radius: inherit;
 padding: clamp(20px, 2.15vw, 35px) clamp(24px, 3.1vw, 48px) 52px;
 }
 .gd-stage-scroll > * {
 min-inline-size: 0;
 max-inline-size: 100%;
 }

 /* ---------- View Header ---------- */
 .gd-view-head {
 display: flex;
 align-items: flex-end;
 justify-content: space-between;
 gap: 12px 22px;
 margin-block-end: 19px;
 }
 .gd-view-head h1 {
 font-size: clamp(28px, 3.2vw, 44px);
 font-weight: 800;
 line-height: 1.05;
 letter-spacing: -.05em;
 }
 .gd-view-head p {
 color: var(--gd-muted);
 font-size: 13px;
 margin-block-start: 7px;
 font-weight: 500;
 }
 .gd-view-actions {
 display: flex;
 align-items: center;
 flex-wrap: wrap;
 justify-content: flex-end;
 gap: 7px;
 }

 .gd-period {
 display: inline-flex;
 align-items: center;
 padding: 3px;
 border-radius: 999px;
 border: 1px solid var(--gd-rim);
 background: var(--gd-inner);
 }
 .gd-period button {
 min-block-size: 34px;
 min-inline-size: 62px;
 border: 0;
 border-radius: 999px;
 background: transparent;
 padding: 0 12px;
 font-size: 11px;
 font-weight: 750;
 white-space: nowrap;
 transition: background .16s ease, color .16s ease;
 }
 .gd-period button[aria-pressed="true"] {
 background: var(--gd-primary);
 color: var(--gd-primary-ink);
 }
 .gd-period button[aria-pressed="false"]:hover {
 background: var(--gd-inner);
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
 .gd-primary {
 background: var(--gd-primary);
 color: var(--gd-primary-ink);
 }
 .gd-secondary {
 background: var(--gd-inner);
 border-color: var(--gd-rim);
 color: var(--gd-ink);
 }
 .gd-danger-btn {
 background: color-mix(in srgb, var(--gd-coral) 16%, var(--gd-raised));
 border-color: color-mix(in srgb, var(--gd-coral) 35%, transparent);
 color: var(--gd-coral);
 }
 .gd-primary:hover { filter: brightness(0.96); transform: translateY(-1px); }
 .gd-secondary:hover { background: var(--gd-raised); transform: translateY(-1px); }
 .gd-danger-btn:hover { background: var(--gd-coral); color: #fff; }

 /* ---------- Grid Layouts ---------- */
 .gd-analytics, .gd-command-grid, .gd-command-side, .gd-summary, .gd-metric-grid, .gd-analytics-grid {
 display: grid;
 gap: 12px;
 }
 .gd-command-grid {
 grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr) minmax(0, 1.05fr);
 align-items: stretch;
 }
 .gd-command-side { grid-column: 1; align-content: start; }
 .gd-command-grid > .gd-activity { grid-column: 2 / -1; }
 .gd-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 7px; padding: 6px; }
 .gd-analytics-grid { grid-template-columns: minmax(0, 1.75fr) minmax(0, 1fr); }
 .gd-metric-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }

 /* ---------- Glass Cards & Metrics ---------- */
 .gd-panel, .gd-metric, .gd-summary {
 min-inline-size: 0;
 border: 1px solid var(--gd-rim);
 border-radius: 20px;
 background: linear-gradient(144deg, var(--gd-card-light), transparent 66%), var(--gd-card);
 }
 .gd-summary { border-radius: 20px; background: var(--gd-inner); }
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
 .gd-panel-head h2 {
 font-size: 14px;
 font-weight: 800;
 letter-spacing: -.02em;
 }
 .gd-panel-head p {
 font-size: 11px;
 color: var(--gd-muted);
 margin-block-start: 3px;
 }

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
 .gd-metric-head {
 display: flex;
 justify-content: space-between;
 align-items: center;
 gap: 4px;
 min-inline-size: 0;
 font-size: 11px;
 font-weight: 700;
 }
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
 .gd-metric[data-tone="teal"] .gd-metric-icon {
 background: rgb(235 255 247 / 16%);
 }
 .gd-metric-value {
 display: block;
 font-size: clamp(22px, 2.35vw, 34px);
 line-height: 1.05;
 margin-block: 4px 7px;
 letter-spacing: -.045em;
 font-weight: 800;
 }
 .gd-summary .gd-metric-value {
 font-size: clamp(20px, 2vw, 30px);
 }
 .gd-metric-caption, .gd-balance-change {
 display: flex;
 flex-wrap: wrap;
 align-items: center;
 gap: 5px;
 color: var(--gd-muted);
 font-size: 10.5px;
 font-weight: 600;
 }
 .gd-delta {
 display: inline-flex;
 align-items: center;
 gap: 3px;
 color: var(--gd-teal);
 font-weight: 800;
 border-radius: 6px;
 padding: 2px 5px;
 background: color-mix(in srgb, var(--gd-teal) 13%, transparent);
 }
 .gd-delta[data-attention="true"] {
 color: var(--gd-coral);
 background: color-mix(in srgb, var(--gd-coral) 12%, transparent);
 }

 /* ---------- Hero Balance Card ---------- */
 .gd-balance .gd-panel-head { align-items: center; margin-block-end: 9px; }
 .gd-unit {
 border-radius: 6px;
 padding: 4px 7px;
 background: var(--gd-raised);
 font-size: 10px;
 font-weight: 800;
 letter-spacing: .04em;
 }
 .gd-balance-number {
 font-size: clamp(28px, 3.6vw, 52px);
 font-weight: 800;
 letter-spacing: -.065em;
 line-height: 1.02;
 }
 .gd-balance-change { margin-block-start: 7px; }
 .gd-balance-actions {
 display: grid;
 grid-template-columns: 1fr 1fr;
 gap: 6px;
 margin-block: 13px 12px;
 }
 .gd-streams {
 display: flex;
 border-radius: 12px;
 background: var(--gd-inner);
 padding: 9px 2px;
 }
 .gd-streams div { flex: 1; min-inline-size: 0; padding: 0 8px; }
 .gd-streams div + div { border-inline-start: 1px solid var(--gd-line); }
 .gd-streams span, .gd-streams strong { display: block; }
 .gd-streams span { font-size: 9.5px; color: var(--gd-muted); font-weight: 600; }
 .gd-streams strong { font-size: 12px; font-weight: 800; margin-block-start: 3px; }

 .gd-capacity-track, .gd-mix-track {
 display: block;
 height: 7px;
 border-radius: 999px;
 overflow: hidden;
 background: var(--gd-track);
 }
 .gd-capacity-track .gd-fill, .gd-mix-track .gd-fill {
 display: block;
 block-size: 100%;
 border-radius: inherit;
 background: var(--gd-teal);
 transform-origin: left center;
 transition: width .6s cubic-bezier(.22, 1, .36, 1);
 }
 .gd-capacity-label {
 display: flex;
 justify-content: space-between;
 flex-wrap: wrap;
 gap: 4px;
 color: var(--gd-muted);
 font-size: 10.5px;
 margin-top: 8px;
 }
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
 .gd-approval-content strong { display: block; font-size: 12.5px; font-weight: 800; }
 .gd-approval-content small { display: block; margin-top: 3px; font-size: 10.5px; color: var(--gd-muted); }

 /* ---------- Table & Filters ---------- */
 .gd-table-tools {
 display: flex;
 flex-wrap: wrap;
 align-items: center;
 gap: 7px;
 max-inline-size: 100%;
 }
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
 .gd-search input {
 width: 145px;
 flex: 1;
 min-inline-size: 0;
 border: 0;
 background: transparent;
 min-block-size: 34px;
 font-size: 11.5px;
 outline: none;
 }
 .gd-search input::placeholder { color: var(--gd-muted); opacity: .85; }
 .gd-filter select {
 border: 0;
 background: transparent;
 padding: 5px 0;
 min-inline-size: 0;
 font-size: 11.5px;
 font-weight: 650;
 outline: none;
 }
 .gd-filter select option { color: var(--gd-ink); background: var(--gd-surface); }
 .gd-search:focus-within, .gd-filter:focus-within { outline: 2px solid var(--gd-focus); }

 .gd-table-scroll { max-inline-size: 100%; overflow: auto; }
 .gd-table-scroll table { inline-size: 100%; border-spacing: 0; text-align: start; border-collapse: separate; }
 .gd-table-scroll th, .gd-table-scroll td { padding: 10px 11px; text-align: start; vertical-align: middle; }
 .gd-table-scroll th {
 background: transparent;
 border-bottom: 1px solid var(--gd-line);
 font-size: 10.5px;
 color: var(--gd-muted);
 font-weight: 700;
 letter-spacing: .02em;
 }
 .gd-table-scroll td { white-space: nowrap; font-size: 12px; }
 .gd-table-scroll tr + tr td { border-top: 1px solid var(--gd-line); }
 .gd-table-scroll tbody tr:hover td { background: color-mix(in srgb, var(--gd-inner) 65%, transparent); }

 .gd-status {
 --gd-status-color: var(--gd-graph-ink);
 display: inline-flex;
 align-items: center;
 gap: 5px;
 padding: 4px 8px;
 border-radius: 999px;
 font-size: 10.5px;
 font-weight: 750;
 background: color-mix(in srgb, var(--gd-status-color) 12%, var(--gd-inner));
 color: var(--gd-status-color);
 white-space: nowrap;
 }
 .gd-status[data-state="teal"] { --gd-status-color: var(--gd-teal); }
 .gd-status[data-state="coral"] { --gd-status-color: var(--gd-coral); }
 .gd-status[data-state="ochre"] { --gd-status-color: var(--gd-ochre); }
 .gd-status i.gd-sdot { inline-size: 6px; block-size: 6px; border-radius: 50%; background: currentColor; display: inline-block; }

 .gd-avatar {
 inline-size: 32px;
 block-size: 32px;
 border-radius: 50%;
 display: inline-grid;
 place-items: center;
 font-size: 11px;
 font-weight: 800;
 background: color-mix(in srgb, var(--gd-teal) 18%, var(--gd-raised));
 color: var(--gd-teal);
 border: 1px solid color-mix(in srgb, var(--gd-teal) 28%, transparent);
 flex-shrink: 0;
 }

 .gd-empty { padding: 16px 4px; color: var(--gd-muted); font-size: 12px; }

 /* ---------- Charts ---------- */
 .gd-app [data-tone="ink"] { --gd-series: var(--gd-graph-ink); }
 .gd-app [data-tone="coral"] { --gd-series: var(--gd-coral); }
 .gd-app [data-tone="teal"] { --gd-series: var(--gd-teal); }
 .gd-app [data-tone="ochre"] { --gd-series: var(--gd-ochre); }

 .gd-legend { display: inline-flex; flex-wrap: wrap; align-items: center; gap: 6px 12px; color: var(--gd-muted); }
 .gd-legend span, .gd-device-list button span:first-child { display: inline-flex; align-items: center; gap: 5px; font-size: 10.5px; font-weight: 700; }
 .gd-legend i, .gd-device-list button span:first-child i { inline-size: 7px; block-size: 7px; border-radius: 50%; background: var(--gd-series); display: inline-block; }

 .gd-stack-meta { display: flex; justify-content: space-between; align-items: center; min-height: 20px; gap: 6px; }
 .gd-chart-readout { font-size: 10.5px; font-weight: 800; white-space: nowrap; }
 .gd-stack-plot {
 display: grid;
 grid-template-columns: repeat(7, minmax(0, 1fr));
 gap: 5px;
 block-size: 152px;
 margin-top: 6px;
 }
 .gd-stack-column {
 display: flex;
 flex-direction: column;
 align-items: center;
 min-inline-size: 0;
 border: 0;
 border-radius: 8px;
 background: transparent;
 padding: 4px 0 2px;
 }
 .gd-stack-column:hover, .gd-stack-column[aria-pressed="true"] { background: var(--gd-inner); }
 .gd-stack-track {
 display: flex;
 justify-content: center;
 align-items: flex-end;
 flex: 1;
 inline-size: 100%;
 }
 .gd-stack-bar {
 display: flex;
 flex-direction: column;
 transform-origin: center bottom;
 inline-size: min(64%, 34px);
 min-inline-size: 10px;
 border-radius: 10px 10px 5px 5px;
 overflow: hidden;
 transition: height .45s cubic-bezier(.22, 1, .36, 1);
 }
 .gd-stack-bar i { display: block; flex-basis: 0; background: var(--gd-series); min-block-size: 4px; }
 .gd-stack-bar i:first-child {
 background: var(--gd-series);
 }
 .gd-stack-label { font-size: 9.5px; color: var(--gd-muted); margin-top: 6px; white-space: nowrap; font-weight: 600; }

 .gd-revenue-main { display: grid; grid-template-columns: 36px minmax(0, 1fr); }
 .gd-chart-y { display: flex; flex-direction: column; justify-content: space-between; font-size: 10px; color: var(--gd-muted); }
 .gd-line-plot { position: relative; min-inline-size: 0; block-size: 205px; }
 .gd-line-plot svg { display: block; width: 100%; height: 100%; overflow: visible; }
 .gd-grid-line { stroke: var(--gd-grid); stroke-dasharray: 3 4; vector-effect: non-scaling-stroke; }
 .gd-chart-path { fill: none; stroke: var(--gd-series); stroke-width: 2.5; stroke-linecap: round; vector-effect: non-scaling-stroke; }
 .gd-line-cursor { stroke: var(--gd-muted); stroke-dasharray: 2 4; vector-effect: non-scaling-stroke; }
 .gd-chart-zones { position: absolute; inset: 0; display: flex; align-items: stretch; }
 .gd-chart-zones button { flex: 1; min-inline-size: 0; border: 0; background: transparent; padding: 0; }
 .gd-line-tooltip {
 pointer-events: none;
 position: absolute;
 top: 6px;
 left: clamp(74px, var(--gd-tooltip-x), calc(100% - 74px));
 transform: translateX(-50%);
 display: grid;
 gap: 2px;
 min-inline-size: 142px;
 padding: 8px 10px;
 background: var(--gd-surface);
 border: 1px solid var(--gd-line);
 border-radius: 10px;
 font-size: 10.5px;
 z-index: 4;
 }
 .gd-line-tooltip span { display: flex; justify-content: space-between; gap: 10px; }
 .gd-chart-axis { display: flex; justify-content: space-between; margin: 9px 0 0 36px; font-size: 9.5px; color: var(--gd-muted); font-weight: 600; }

 .gd-device { display: grid; gap: 10px; justify-items: stretch; }
 .gd-device-ring { position: relative; inline-size: min(100%, 154px); aspect-ratio: 1; justify-self: center; }
 .gd-device-ring svg { display: block; inline-size: 100%; block-size: 100%; }
 .gd-device-segment { stroke: var(--gd-series); transition: opacity .2s ease; }
 .gd-device-segment[data-muted="true"] { opacity: .28; }
 .gd-device-total { position: absolute; inset: 0; display: flex; flex-direction: column; justify-content: center; align-items: center; pointer-events: none; }
 .gd-device-total strong { font-size: 24px; line-height: 1.05; letter-spacing: -.04em; font-weight: 800; }
 .gd-device-total > span { font-size: 10px; margin-top: 4px; color: var(--gd-muted); font-weight: 700; }
 .gd-device-list { display: grid; gap: 3px; }
 .gd-device-list button {
 display: grid;
 grid-template-columns: 78px minmax(0, 1fr) 36px;
 gap: 8px;
 align-items: center;
 min-block-size: 32px;
 text-align: start;
 background: transparent;
 border: 0;
 border-radius: 8px;
 padding: 3px 6px;
 }
 .gd-device-list button:hover, .gd-device-list button[aria-pressed="true"] { background: var(--gd-inner); }
 .gd-device-list button strong { text-align: end; font-weight: 800; font-size: 11px; }
 .gd-mix-track { height: 5px; }
 .gd-mix-track .gd-fill { background: var(--gd-series); }

 /* ---------- Operations Lanes Board ---------- */
 .gd-lanes { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 9px; }
 .gd-lanes[data-filtered="true"] { grid-template-columns: minmax(0, 1fr); }
 .gd-lane {
 min-inline-size: 0;
 border: 1px solid var(--gd-line);
 background: var(--gd-inner);
 padding: 8px;
 border-radius: 15px;
 }
 .gd-lane header { display: flex; align-items: center; gap: 6px; padding: 3px 4px 9px; }
 .gd-lane header i.gd-lane-ico {
 display: inline-grid;
 place-items: center;
 border-radius: 7px;
 width: 24px;
 height: 24px;
 font-size: 11px;
 color: var(--gd-series);
 background: color-mix(in srgb, var(--gd-series) 14%, transparent);
 }
 .gd-lane header h3 { min-inline-size: 0; font-size: 11.5px; font-weight: 800; }
 .gd-lane header span { margin-inline-start: auto; color: var(--gd-muted); font-size: 10.5px; font-weight: 700; }
 .gd-work-item {
 display: grid;
 gap: 5px;
 width: 100%;
 text-align: start;
 border-radius: 12px;
 padding: 10px;
 border: 1px solid var(--gd-rim);
 background: var(--gd-card);
 transition: background .15s ease, transform .15s ease;
 }
 .gd-work-item + .gd-work-item { margin-top: 6px; }
 .gd-work-item:hover { background: var(--gd-raised); transform: translateY(-1px); }
 .gd-work-titlerow, .gd-work-meta { display: flex; align-items: flex-start; justify-content: space-between; gap: 6px; }
 .gd-work-titlerow strong { font-size: 12px; font-weight: 800; }
 .gd-work-detail { font-size: 10.5px; line-height: 1.45; color: var(--gd-muted); }
 .gd-work-meta { font-size: 9.5px; font-weight: 700; margin-top: 2px; color: var(--gd-muted); }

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
 .gd-footer {
 padding: 16px 4px 4px;
 display: flex;
 justify-content: space-between;
 align-items: center;
 gap: 10px;
 flex-wrap: wrap;
 }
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
 .gd-footer a:hover { text-decoration: underline; }

 /* ---------- Form Inputs & Alerts (For Create / Edit User) ---------- */
 .gd-field-label {
 display: block;
 font-size: 11px;
 font-weight: 800;
 color: var(--gd-muted);
 margin-bottom: 6px;
 letter-spacing: .02em;
 }
 .gd-field-input {
 width: 100%;
 padding: 11px 13px;
 border-radius: 12px;
 border: 1px solid var(--gd-line);
 background: var(--gd-inner);
 color: var(--gd-ink);
 font-size: 13px;
 font-weight: 600;
 outline: none;
 transition: background .16s ease, border-color .16s ease;
 }
 .gd-field-input::placeholder { color: var(--gd-muted); opacity: .7; }
 .gd-field-input:focus {
 background: var(--gd-raised);
 border-color: var(--gd-focus);
 }

 .gd-flash {
 display: flex;
 align-items: center;
 gap: 10px;
 padding: 11px 14px;
 border-radius: 14px;
 font-size: 12px;
 font-weight: 700;
 margin-bottom: 14px;
 border: 1px solid var(--gd-rim);
 }
 .gd-flash--ok {
 background: color-mix(in srgb, var(--gd-teal) 14%, var(--gd-raised));
 color: var(--gd-teal);
 }
 .gd-flash--err {
 background: color-mix(in srgb, var(--gd-coral) 14%, var(--gd-raised));
 color: var(--gd-coral);
 }

 /* ---------- Dialogs / Modals ---------- */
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
 .gd-dialog-card {
 max-inline-size: min(calc(100vw - 28px), 490px);
 inline-size: 100%;
 max-block-size: calc(100svh - 32px);
 overflow-y: auto;
 border-radius: 24px;
 border: 1px solid var(--gd-rim);
 color: var(--gd-ink);
 background: var(--gd-surface);
 padding: 20px;
 }
 .gd-dialog-card > header {
 display: flex;
 gap: 10px;
 align-items: center;
 justify-content: space-between;
 margin-bottom: 14px;
 }
 .gd-dialog-card h2 {
 font-size: 21px;
 font-weight: 800;
 letter-spacing: -.035em;
 }
 .gd-quick-list { display: grid; gap: 6px; max-height: 300px; overflow-y: auto; }
 .gd-quick-list button, .gd-quick-list a {
 display: flex;
 align-items: center;
 gap: 10px;
 width: 100%;
 padding: 10px 12px;
 text-align: start;
 border: 1px solid var(--gd-line);
 border-radius: 12px;
 background: var(--gd-inner);
 transition: background .15s ease;
 }
 .gd-quick-list button:hover, .gd-quick-list a:hover { background: var(--gd-raised); }
 .gd-quick-list strong, .gd-quick-list small { display: block; }
 .gd-quick-list strong { font-size: 12.5px; font-weight: 800; }
 .gd-quick-list small { color: var(--gd-muted); margin-top: 2px; font-size: 11px; }
 .gd-work-facts {
 display: grid;
 grid-template-columns: repeat(3, minmax(0, 1fr));
 gap: 7px;
 margin: 12px 0 16px;
 }
 .gd-work-facts div {
 border: 1px solid var(--gd-line);
 border-radius: 10px;
 padding: 9px;
 background: var(--gd-inner);
 }
 .gd-work-facts dt { font-size: 10.5px; color: var(--gd-muted); font-weight: 600; }
 .gd-work-facts dd { margin: 4px 0 0; font-weight: 800; font-size: 12px; }

 /* ---------- Subtle Entrance Animation ---------- */
 @keyframes gd-fade-slide {
 from { opacity: 0; transform: translateY(10px); }
 to { opacity: 1; transform: translateY(0); }
 }
 .gd-enter {
 animation: gd-fade-slide .38s cubic-bezier(.22, 1, .36, 1) both;
 }

 /* ---------- Responsive ---------- */
 @media (max-width: 1080px) {
 .gd-surround { inline-size: calc(100% - 36px); }
 .gd-stage-scroll { padding-inline: 24px; }
 .gd-command-grid { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); }
 .gd-command-grid > .gd-command-chart { grid-column: 1; }
 .gd-command-side { grid-column: 2; }
 .gd-command-grid > .gd-activity { grid-column: 1 / -1; }
 .gd-lanes { grid-template-columns: repeat(2, minmax(0, 1fr)); }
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
 .gd-top-pill-link { min-inline-size: 34px; min-block-size: 34px; padding: 0; justify-content: center; }
 .gd-top-pill-link span { display: none; }
 .gd-stage { border-radius: 24px; }
 .gd-stage-scroll { padding: 16px 14px 24px; }
 .gd-view-head { align-items: flex-start; flex-direction: column; gap: 10px; }
 .gd-command-grid, .gd-analytics-grid { grid-template-columns: minmax(0, 1fr); }
 .gd-command-side, .gd-command-grid > .gd-activity { grid-column: 1; }
 .gd-metric-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
 .gd-lanes { grid-template-columns: 1fr; }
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
 .gd-dock-bottom .gd-dock-text { display: none; }
 .gd-dock-bottom .gd-dock-short { display: inline; max-width: 100%; overflow: hidden; text-overflow: ellipsis; }
 .gd-footer { padding-top: 12px; }
 }
 @media (max-width: 420px) {
 .gd-logo { inline-size: 32px; block-size: 32px; }
 .gd-brand strong { font-size: 11px; letter-spacing: .12em; }
 .gd-brand small { font-size: 9.5px; }
 .gd-top-actions { gap: 3px; }
 .gd-top .gd-icon-button,
 .gd-top-pill-link { min-inline-size: 32px; min-block-size: 32px; font-size: 12px; }
 }
 @media (prefers-reduced-motion: reduce) {
 .gd-app *, .gd-app *::before, .gd-app *::after {
 animation-duration: .01ms !important;
 transition-duration: .01ms !important;
 }
 }
 </style>
</head>
<body>
 <div id="gdAdminApp"
 class="gd-app"
 :class="{ 'gd-light': lightTheme }"
 x-data="{
 searchModal: false,
 notifModal: false,
 quickQuery: '',
 lightTheme: localStorage.getItem('gd_admin_theme') === 'light',
 toggleTheme() {
 this.lightTheme = !this.lightTheme;
 localStorage.setItem('gd_admin_theme', this.lightTheme ? 'light' : 'dark');
 }
 }"
 @keydown.escape.window="searchModal = false; notifModal = false">

 {{-- Spatial Studio Video Backdrop --}}
 <video autoplay muted loop playsinline class="gd-background" aria-hidden="true">
 <source src="{{ asset('assets/videos/auth-bg.webm') }}" type="video/webm">
 </video>

 <div class="gd-surround">
 {{-- Floating Top Glass Bar --}}
 <header class="gd-top">
 <a href="{{ route('admin.dashboard') }}" class="gd-brand">
 <span class="gd-logo" aria-hidden="true">
 <img src="{{ asset('assets/images/logo.png') }}" alt="AquaSmart">
 </span>
 <div>
 <strong>AQUASMART</strong>
 <small>Panel Admin · {{ Auth::user()->name }}</small>
 </div>
 </a>

 {{-- Center Glowing Orb Command Trigger --}}
 <button type="button"
 class="gd-ask"
 aria-label="Cari menu dan tindakan cepat"
 @click="searchModal = true; $nextTick(() => $refs.gdQuickInput?.focus())">
 <span class="gd-orb" aria-hidden="true"></span>
 <span class="gd-prompt" id="gdPromptLabel">Tampilkan ringkasan sistem dan perangkat aktif...</span>
 <i class="fa-solid fa-magnifying-glass gd-ask-search" aria-hidden="true"></i>
 </button>

 {{-- Right Actions --}}
 <div class="gd-top-actions">
 <a href="{{ route('user.dashboard') }}"
 class="gd-icon-button"
 title="Buka Dasbor Pemantauan Kualitas Air">
 <i class="fa-solid fa-water"></i>
 </a>

 <button type="button"
 class="gd-icon-button"
 title="Ganti Tema Gelap / Terang"
 @click="toggleTheme()">
 <i class="fa-regular" :class="lightTheme ? 'fa-moon' : 'fa-sun'"></i>
 </button>

 <button type="button"
 class="gd-icon-button gd-notices"
 title="Notifikasi Sistem"
 @click="notifModal = true">
 <i class="fa-regular fa-bell"></i>
 @if($alertCount > 0)
 <i class="gd-dot" aria-hidden="true"></i>
 @endif
 </button>

 <a href="{{ route('profile.edit') }}"
 class="gd-icon-button"
 title="Pengaturan Profil">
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
 @php
 $dockItems = [
 ['id' => 'command', 'label' => 'Pusat Kendali', 'short' => 'Kendali', 'icon' => 'fa-table-cells-large', 'href' => route('admin.dashboard') . '#command'],
 ['id' => 'users', 'label' => 'Pengguna', 'short' => 'Pengguna', 'icon' => 'fa-users', 'href' => route('users.index') . '#users'],
 ['id' => 'trends', 'label' => 'Tren & Perangkat', 'short' => 'Tren', 'icon' => 'fa-chart-line', 'href' => route('admin.dashboard') . '#trends'],
 ['id' => 'operations', 'label' => 'Operasional', 'short' => 'Operasi', 'icon' => 'fa-briefcase', 'href' => route('admin.dashboard') . '#operations'],
 ];
 @endphp

 {{-- Frosted Glass Stage --}}
 <main id="main-content" class="gd-stage">
 <div class="gd-stage-scroll" id="gdStageScroll">
 {{ $slot }}
 </div>
 </main>

 {{-- Bottom Pill Dock (Desktop) & Meniscus Liquid Bar (Mobile) --}}
 <nav class="gd-dock gd-dock-bottom" id="gdDockBottom" aria-label="Navigasi Panel Admin">
 <span class="gd-dock-indicator" aria-hidden="true"></span>
 @foreach($dockItems as $item)
 <a href="{{ $item['href'] }}"
 data-gd-dock-id="{{ $item['id'] }}"
 aria-label="{{ $item['label'] }}"
 @if($activeDock === $item['id']) aria-current="page" @endif
 @if($isWorkspace) onclick="window.gdSwitchView && (event.preventDefault(), window.gdSwitchView('{{ $item['id'] }}'))" @endif>
 <i class="fa-solid {{ $item['icon'] }}" aria-hidden="true"></i>
 <span class="gd-dock-text" aria-hidden="true">{{ $item['label'] }}</span>
 <span class="gd-dock-short" aria-hidden="true">{{ $item['short'] }}</span>
 </a>
 @endforeach
 </nav>

 <x-meniscus-mobile-dock
 id="gdAdminMeniscusDock"
 :items="$dockItems"
 :active="$activeDock"
 :is-spa="$isWorkspace"
 aria-label="Navigasi Mobile Panel Admin"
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
 <h2>Pencarian Cepat Admin</h2>
 <button type="button" class="gd-icon-button" @click="searchModal = false" aria-label="Tutup">
 <i class="fa-solid fa-xmark"></i>
 </button>
 </header>

 <label class="gd-search" style="width:100%; margin-bottom:10px; min-block-size:44px; padding-inline:12px;">
 <i class="fa-solid fa-magnifying-glass"></i>
 <input type="search"
 x-ref="gdQuickInput"
 x-model="quickQuery"
 placeholder="Cari halaman, pengguna, tren, atau aksi...">
 </label>

 <div class="gd-quick-list">
 @foreach([
 ['id' => 'command', 'title' => 'Pusat Kendali', 'desc' => 'Ringkasan sistem, perangkat aktif, dan telemetri terbaru', 'icon' => 'fa-table-cells-large', 'href' => route('admin.dashboard') . '#command', 'workspace' => true],
 ['id' => 'users', 'title' => 'Manajemen Pengguna', 'desc' => 'Kelola daftar akun, edit kontak, atau hapus pengguna', 'icon' => 'fa-users', 'href' => route('users.index') . '#users', 'workspace' => true],
 ['id' => 'trends', 'title' => 'Tren & Kesehatan Perangkat', 'desc' => 'Grafik pembacaan sensor & distribusi kondisi air', 'icon' => 'fa-chart-line', 'href' => route('admin.dashboard') . '#trends', 'workspace' => true],
 ['id' => 'operations', 'title' => 'Papan Operasional', 'desc' => 'Pantau perangkat kritis, perlu perhatian, dan optimal', 'icon' => 'fa-briefcase', 'href' => route('admin.dashboard') . '#operations', 'workspace' => true],
 ['id' => 'create', 'title' => 'Tambah Pengguna Baru', 'desc' => 'Buat akun operator/pengguna baru di AquaSmart', 'icon' => 'fa-user-plus', 'href' => route('users.create'), 'workspace' => false],
 ['id' => 'monitoring', 'title' => 'Dasbor Monitoring Air', 'desc' => 'Beralih ke tampilan pemantauan sensor kolam', 'icon' => 'fa-water', 'href' => route('user.dashboard'), 'workspace' => false],
 ] as $q)
 <a href="{{ $q['href'] }}"
 x-show="quickQuery.trim() === '' || '{{ strtolower($q['title'] . ' ' . $q['desc']) }}'.includes(quickQuery.toLowerCase().trim())"
 @if($isWorkspace && $q['workspace'])
 @click.prevent="searchModal = false; window.gdSwitchView && window.gdSwitchView('{{ $q['id'] }}')"
 @else
 @click="searchModal = false"
 @endif>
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
 <h2>Notifikasi Sistem</h2>
 <button type="button" class="gd-icon-button" @click="notifModal = false" aria-label="Tutup">
 <i class="fa-solid fa-xmark"></i>
 </button>
 </header>

 <div class="gd-quick-list">
 @if(isset($notifSlot))
 {{ $notifSlot }}
 @else
 <p class="gd-empty">Semua sistem berjalan normal. Tidak ada peringatan baru.</p>
 @endif
 </div>
 </div>
 </div>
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

 window.gdSyncDocks = function (activeId) {
 ['gdDockBottom'].forEach((navId) => {
 const nav = document.getElementById(navId);
 if (!nav) return;
 if (activeId) {
 nav.querySelectorAll('a[data-gd-dock-id]').forEach((a) => {
 if (a.dataset.gdDockId === activeId) {
 a.setAttribute('aria-current', 'page');
 } else {
 a.removeAttribute('aria-current');
 }
 });
 }
 syncDock(navId);
 });
 if (window.gdSyncMeniscusDocks) {
 window.gdSyncMeniscusDocks(activeId);
 }
 };

 const adminDockEl = document.getElementById('gdDockBottom');
 if (adminDockEl && typeof ResizeObserver !== 'undefined') {
 new ResizeObserver(() => window.gdSyncDocks()).observe(adminDockEl);
 }
 if (document.fonts && document.fonts.ready) {
 document.fonts.ready.then(() => window.gdSyncDocks());
 }
 window.addEventListener('load', () => window.gdSyncDocks());
 window.addEventListener('resize', () => window.gdSyncDocks());
 document.addEventListener('DOMContentLoaded', () => {
 setTimeout(() => window.gdSyncDocks(), 60);
 });
 })();
 </script>
</body>
</html>
