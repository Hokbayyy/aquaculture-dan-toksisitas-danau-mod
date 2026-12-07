@php
 $initialView = $initialView ?? 'users';
 $attentionOps = collect($operationItems)->filter(fn ($i) => in_array($i['lane'], ['Kritis', 'Perlu Perhatian']))->values();
 $alertCount = $attentionOps->count();
@endphp

<x-admin-glassy-layout title="Panel Admin" :active-dock="$initialView" :is-workspace="true" :alert-count="$alertCount">
 <x-slot name="notifSlot">
 @forelse($attentionOps as $item)
 <a href="{{ $item['detail_url'] }}">
 <i class="fa-solid fa-triangle-exclamation" style="color: {{ $item['lane'] === 'Kritis' ? 'var(--gd-coral)' : 'var(--gd-ochre)' }}; font-size: 14px;"></i>
 <div style="flex:1;">
 <strong>{{ $item['name'] }} ({{ $item['lane'] }})</strong>
 <small>{{ $item['description'] }}</small>
 </div>
 <i class="fa-solid fa-arrow-right" style="font-size: 11px; color: var(--gd-muted);"></i>
 </a>
 @empty
 <p class="gd-empty">Semua perangkat dalam kondisi aman. Tidak ada peringatan baru.</p>
 @endforelse
 </x-slot>

 <div x-data="gdAdminWorkspace()"
 x-init="init()"
 @keydown.escape.window="deleteModal = false; inspectItem = null">

 {{-- Flash Messages --}}
 @if(session('success'))
 <div class="gd-flash gd-flash--ok">
 <i class="fa-solid fa-circle-check"></i>
 <span>{{ session('success') }}</span>
 </div>
 @endif

 @if(session('error'))
 <div class="gd-flash gd-flash--err">
 <i class="fa-solid fa-circle-exclamation"></i>
 <span>{{ session('error') }}</span>
 </div>
 @endif

 {{-- View Header --}}
 <header class="gd-view-head">
 <div>
 <h1 x-text="viewMeta[view].title"></h1>
 <p x-text="viewMeta[view].desc"></p>
 </div>
 <div class="gd-view-actions">
 {{-- Period Switcher (for Command & Trends) --}}
 <div class="gd-period" role="group" aria-label="Periode laporan" x-show="view === 'command' || view === 'trends'">
 <button type="button" :aria-pressed="period === '7d'" @click="period = '7d'">7 Hari</button>
 <button type="button" :aria-pressed="period === '30d'" @click="period = '30d'">30 Hari</button>
 <button type="button" :aria-pressed="period === '90d'" @click="period = '90d'">90 Hari</button>
 </div>

 {{-- View-specific Primary CTA --}}
 <a href="{{ route('users.create') }}" class="gd-primary" x-show="view === 'users'">
 <i class="fa-solid fa-user-plus"></i>
 <span>Tambah Pengguna</span>
 </a>

 <button type="button" class="gd-secondary" x-show="view === 'users'" @click="exportUsersCsv()">
 <i class="fa-solid fa-download"></i>
 <span>Ekspor CSV</span>
 </button>

 <button type="button" class="gd-primary" x-show="view === 'trends'" @click="exportTrendsCsv()">
 <i class="fa-solid fa-download"></i>
 <span>Ekspor CSV Tren</span>
 </button>

 <button type="button" class="gd-primary" x-show="view === 'operations'" @click="exportOperationsCsv()">
 <i class="fa-solid fa-download"></i>
 <span>Ekspor Operasional</span>
 </button>
 </div>
 </header>

 {{-- ============================================================
 VIEW 1: PUSAT KENDALI (COMMAND CENTER)
 ============================================================ --}}
 <div x-show="view === 'command'" class="gd-command-grid gd-enter" :key="'cmd-' + period">
 {{-- Hero Metric Card (Left) --}}
 <section class="gd-panel gd-balance">
 <header class="gd-panel-head">
 <div>
 <h2>Total Data Sensor</h2>
 <p x-text="'Rekaman telemetri periode ' + periodLabel()"></p>
 </div>
 <span class="gd-unit">LIVE</span>
 </header>

 <div class="gd-balance-number" x-text="fmtNum(currentStats().readings)"></div>

 <div class="gd-balance-change">
 <span class="gd-delta" :data-attention="currentStats().alerts > 0">
 <i class="fa-solid" :class="currentStats().alerts > 0 ? 'fa-triangle-exclamation' : 'fa-arrow-trend-up'" style="font-size:10px;"></i>
 <span x-text="currentStats().alerts + ' peringatan'"></span>
 </span>
 <span x-text="'dari ' + fmtNum(totalReadings) + ' total tersimpan'"></span>
 </div>

 <div class="gd-balance-actions">
 <button type="button" class="gd-primary" @click="switchView('users')">
 <span>Kelola Pengguna</span>
 <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:11px;"></i>
 </button>
 <button type="button" class="gd-secondary" @click="switchView('trends')">
 <span>Lihat Tren</span>
 <i class="fa-solid fa-arrow-right" style="font-size:11px;"></i>
 </button>
 </div>

 <div class="gd-streams" aria-label="Ringkasan sistem">
 <div>
 <span>Online</span>
 <strong>{{ $activeDevicesCount }} unit</strong>
 </div>
 <div>
 <span>Total Perangkat</span>
 <strong>{{ $totalDevices }} unit</strong>
 </div>
 <div>
 <span>Pengguna</span>
 <strong>{{ $totalUsers }} akun</strong>
 </div>
 </div>
 </section>

 {{-- 2x2 Summary KPI Grid (Center) --}}
 <div class="gd-summary">
 <article class="gd-metric" data-tone="teal">
 <div class="gd-metric-head">
 <span>Perangkat Aktif</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-bolt"></i></span>
 </div>
 <strong class="gd-metric-value">{{ $activeDevicesCount }}/{{ $totalDevices }}</strong>
 <div class="gd-metric-caption">
 <span class="gd-delta">
 <i class="fa-solid fa-signal" style="font-size:9px;"></i>
 {{ $totalDevices > 0 ? round($activeDevicesCount / $totalDevices * 100) : 0 }}%
 </span>
 <span>terhubung aktif</span>
 </div>
 </article>

 <article class="gd-metric">
 <div class="gd-metric-head">
 <span>Total Pengguna</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-users"></i></span>
 </div>
 <strong class="gd-metric-value">{{ $totalUsers }}</strong>
 <div class="gd-metric-caption">
 <span class="gd-delta">{{ $usersWithDevices }} aktif</span>
 <span>punya perangkat</span>
 </div>
 </article>

 <article class="gd-metric" data-tone="coral">
 <div class="gd-metric-head">
 <span>Perlu Perhatian</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
 </div>
 <strong class="gd-metric-value">{{ $healthCounts['critical'] + $healthCounts['attention'] }}</strong>
 <div class="gd-metric-caption">
 <span class="gd-delta" data-attention="true">{{ $healthCounts['critical'] }} kritis</span>
 <span>{{ $healthCounts['attention'] }} waspada</span>
 </div>
 </article>

 <article class="gd-metric">
 <div class="gd-metric-head">
 <span>Skor WQI Sistem</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-droplet"></i></span>
 </div>
 <strong class="gd-metric-value" x-text="currentStats().avg_wqi + '/100'"></strong>
 <div class="gd-metric-caption">
 <span>{{ $totalAdmins }} admin terdaftar</span>
 </div>
 </article>
 </div>

 {{-- Stacked Bar Chart (Right) --}}
 <section class="gd-panel gd-command-chart">
 <header class="gd-panel-head">
 <div>
 <h2>Aktivitas Telemetri</h2>
 <p x-text="'Pembacaan normal vs peringatan · ' + periodLabel()"></p>
 </div>
 </header>

 <div class="gd-stack-meta">
 <div class="gd-legend">
 <span><i data-tone="ink"></i>Normal</span>
 <span><i data-tone="teal"></i>Peringatan</span>
 </div>
 <span class="gd-chart-readout"
 x-show="activeStack !== null"
 x-text="activeStack !== null ? (currentStats().axis[activeStack] + ' · ' + (currentStats().normal_series[activeStack] + currentStats().alert_series[activeStack]) + ' data') : ''"></span>
 </div>

 <div class="gd-stack-plot" @mouseleave="activeStack = null">
 <template x-for="(label, idx) in currentStats().axis" :key="label + '-' + idx">
 <button type="button"
 class="gd-stack-column"
 :aria-pressed="activeStack === idx"
 @mouseenter="activeStack = idx"
 @click="activeStack = idx">
 <span class="gd-stack-track">
 <span class="gd-stack-bar" :style="'height:' + stackHeightPct(idx) + '%'">
 <i data-tone="teal" :style="'flex-grow:' + Math.max(0.01, currentStats().alert_series[idx])" x-show="currentStats().alert_series[idx] > 0"></i>
 <i data-tone="ink" :style="'flex-grow:' + Math.max(0.01, currentStats().normal_series[idx])"></i>
 </span>
 </span>
 <span class="gd-stack-label" x-text="label"></span>
 </button>
 </template>
 </div>
 </section>

 {{-- Bottom Left Side Column --}}
 <div class="gd-command-side">
 <section class="gd-panel gd-capacity">
 <header class="gd-panel-head">
 <div><h2>Kesiapan Perangkat Optimal</h2></div>
 </header>
 @php
 $optimalPct = $totalDevices > 0 ? round(($healthCounts['optimal'] / $totalDevices) * 100) : 0;
 @endphp
 <div class="gd-capacity-track" role="meter" aria-valuenow="{{ $optimalPct }}" aria-valuemin="0" aria-valuemax="100">
 <span class="gd-fill" style="width: {{ $optimalPct }}%;"></span>
 </div>
 <div class="gd-capacity-label">
 <span><strong>{{ $healthCounts['optimal'] }}</strong> perangkat optimal</span>
 <span>dari {{ $totalDevices }} unit</span>
 </div>
 </section>

 <section class="gd-panel gd-approvals">
 <header class="gd-panel-head">
 <div>
 <h2>Tindakan Cepat</h2>
 <p>Pantau anomali atau kelola akun</p>
 </div>
 </header>
 <div class="gd-approval-content">
 <span class="gd-list-icon"><i class="fa-solid fa-shield-halved"></i></span>
 <div>
 <strong>Papan Operasional</strong>
 <small>{{ $alertCount }} perangkat perlu dicek</small>
 </div>
 <button type="button" class="gd-icon-button" aria-label="Buka Papan Operasional" @click="switchView('operations')">
 <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:12px;"></i>
 </button>
 </div>
 </section>
 </div>

 {{-- Bottom Right: Recent Telemetry Activity Table --}}
 <section class="gd-panel gd-activity">
 <header class="gd-panel-head">
 <div>
 <h2>Aktivitas Sensor Terbaru</h2>
 <p>Rekaman kualitas air lintas seluruh perangkat</p>
 </div>
 <div class="gd-table-tools">
 <label class="gd-search">
 <i class="fa-solid fa-magnifying-glass"></i>
 <input type="search" placeholder="Cari perangkat..." x-model="activityQuery">
 </label>
 <label class="gd-filter">
 <i class="fa-solid fa-filter"></i>
 <select x-model="activityStatus">
 <option value="Semua">Semua Status</option>
 <option value="Optimal">Optimal</option>
 <option value="Perhatian">Perhatian</option>
 <option value="Kritis">Kritis</option>
 </select>
 </label>
 </div>
 </header>

 <div class="gd-table-scroll">
 <table>
 <thead>
 <tr>
 <th>Perangkat</th>
 <th>Pembacaan</th>
 <th>Status</th>
 <th>Waktu</th>
 </tr>
 </thead>
 <tbody>
 <template x-for="row in filteredActivity()" :key="row.id">
 <tr>
 <td>
 <strong x-text="row.device_name"></strong>
 <div style="font-size:10px; color:var(--gd-muted); font-family:monospace;" x-text="row.device_code"></div>
 </td>
 <td x-text="row.summary"></td>
 <td>
 <span class="gd-status"
 :data-state="row.status === 'Optimal' ? 'teal' : (row.status === 'Kritis' ? 'coral' : 'ochre')">
 <i class="gd-sdot"></i>
 <span x-text="row.status"></span>
 </span>
 </td>
 <td x-text="row.time"></td>
 </tr>
 </template>
 </tbody>
 </table>
 </div>
 <p class="gd-empty" x-show="filteredActivity().length === 0">Tidak ada aktivitas sensor yang cocok.</p>
 </section>
 </div>

 {{-- ============================================================
 VIEW 2: MANAJEMEN PENGGUNA (USERS CRUD)
 ============================================================ --}}
 <div x-show="view === 'users'" class="gd-analytics gd-enter" style="display: none;">
 <div class="gd-metric-grid">
 <article class="gd-metric" data-tone="teal">
 <div class="gd-metric-head">
 <span>Total Pengguna</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-users"></i></span>
 </div>
 <strong class="gd-metric-value">{{ $totalUsers }}</strong>
 <div class="gd-metric-caption"><span>Akun operator terdaftar</span></div>
 </article>

 <article class="gd-metric">
 <div class="gd-metric-head">
 <span>Total Admin</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-user-shield"></i></span>
 </div>
 <strong class="gd-metric-value">{{ $totalAdmins }}</strong>
 <div class="gd-metric-caption"><span>Hak akses penuh</span></div>
 </article>

 <article class="gd-metric">
 <div class="gd-metric-head">
 <span>Total Perangkat</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-microchip"></i></span>
 </div>
 <strong class="gd-metric-value">{{ $totalDevices }}</strong>
 <div class="gd-metric-caption"><span>Sensor terhubung sistem</span></div>
 </article>

 <article class="gd-metric">
 <div class="gd-metric-head">
 <span>Punya Perangkat</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-link"></i></span>
 </div>
 <strong class="gd-metric-value">{{ $usersWithDevices }}</strong>
 <div class="gd-metric-caption"><span>Pengguna aktif memantau</span></div>
 </article>
 </div>

 <section class="gd-panel">
 <header class="gd-panel-head">
 <div>
 <h2>Daftar Pengguna</h2>
 <p x-text="'Menampilkan ' + filteredUsers().length + ' dari {{ $totalUsers }} akun pengguna'"></p>
 </div>
 <div class="gd-table-tools">
 <label class="gd-search">
 <i class="fa-solid fa-magnifying-glass"></i>
 <input type="search" placeholder="Cari nama, email, telepon..." x-model="userQuery">
 </label>
 <label class="gd-filter">
 <i class="fa-solid fa-filter"></i>
 <select x-model="userFilter">
 <option value="all">Semua Pengguna</option>
 <option value="with_devices">Punya Perangkat</option>
 <option value="no_devices">Belum Ada Perangkat</option>
 </select>
 </label>
 </div>
 </header>

 <div class="gd-table-scroll">
 <table>
 <thead>
 <tr>
 <th>Pengguna</th>
 <th>Email</th>
 <th>Telepon</th>
 <th>Perangkat</th>
 <th>Bergabung</th>
 <th style="text-align:right;">Aksi</th>
 </tr>
 </thead>
 <tbody>
 <template x-for="u in filteredUsers()" :key="u.id">
 <tr>
 <td>
 <div style="display:flex; align-items:center; gap:9px;">
 <span class="gd-avatar" x-text="u.initials"></span>
 <strong x-text="u.name"></strong>
 </div>
 </td>
 <td x-text="u.email"></td>
 <td x-text="u.phone"></td>
 <td>
 <span class="gd-status" :data-state="u.devices_count > 0 ? 'teal' : 'ink'">
 <i class="gd-sdot"></i>
 <span x-text="u.devices_count + ' unit'"></span>
 </span>
 </td>
 <td x-text="u.joined"></td>
 <td style="text-align:right;">
 <div style="display:inline-flex; gap:6px; align-items:center;">
 <a :href="u.edit_url" class="gd-secondary" style="min-block-size:32px; padding:4px 11px; font-size:11px;">
 <i class="fa-regular fa-pen-to-square"></i>
 <span>Edit</span>
 </a>
 <button type="button"
 class="gd-danger-btn"
 style="min-block-size:32px; padding:4px 11px; font-size:11px;"
 @click="openDeleteModal(u)">
 <i class="fa-regular fa-trash-can"></i>
 <span>Hapus</span>
 </button>
 </div>
 </td>
 </tr>
 </template>
 </tbody>
 </table>
 </div>

 <div class="gd-empty" x-show="filteredUsers().length === 0" style="text-align:center; padding:28px 12px;">
 <p style="margin-bottom:10px;">Belum ada akun pengguna yang sesuai dengan pencarian.</p>
 <a href="{{ route('users.create') }}" class="gd-primary">
 <i class="fa-solid fa-plus"></i>
 <span>Tambah Pengguna Baru</span>
 </a>
 </div>
 </section>
 </div>

 {{-- ============================================================
 VIEW 3: TREN & KESEHATAN PERANGKAT (ANALYTICS)
 ============================================================ --}}
 <div x-show="view === 'trends'" class="gd-analytics gd-enter" style="display: none;">
 <div class="gd-metric-grid">
 <article class="gd-metric" data-tone="teal">
 <div class="gd-metric-head">
 <span>Rata-rata WQI</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-shield-heart"></i></span>
 </div>
 <strong class="gd-metric-value" x-text="currentStats().avg_wqi + '/100'"></strong>
 <div class="gd-metric-caption"><span x-text="'Periode ' + periodLabel()"></span></div>
 </article>

 <article class="gd-metric">
 <div class="gd-metric-head">
 <span>Rata-rata Suhu</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-temperature-half"></i></span>
 </div>
 <strong class="gd-metric-value" x-text="currentStats().avg_temp + '°C'"></strong>
 <div class="gd-metric-caption"><span>Ideal 20 – 30°C</span></div>
 </article>

 <article class="gd-metric">
 <div class="gd-metric-head">
 <span>Rata-rata pH</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-droplet"></i></span>
 </div>
 <strong class="gd-metric-value" x-text="currentStats().avg_ph"></strong>
 <div class="gd-metric-caption"><span>Ideal 6,5 – 8,5</span></div>
 </article>

 <article class="gd-metric">
 <div class="gd-metric-head">
 <span>Rata-rata DO</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-wind"></i></span>
 </div>
 <strong class="gd-metric-value" x-text="currentStats().avg_do + ' mg/L'"></strong>
 <div class="gd-metric-caption"><span>Batas aman ≥ 5 mg/L</span></div>
 </article>
 </div>

 <div class="gd-analytics-grid">
 {{-- Smooth Line Chart --}}
 <section class="gd-panel">
 <header class="gd-panel-head">
 <div>
 <h2>Tren Data Normal vs Peringatan</h2>
 <p>Perbandingan volume pembacaan sensor selama periode terpilih</p>
 </div>
 <div class="gd-legend">
 <span><i data-tone="coral"></i>Normal</span>
 <span><i data-tone="ink"></i>Peringatan</span>
 </div>
 </header>

 <div class="gd-revenue-main">
 <div class="gd-chart-y" aria-hidden="true">
 <template x-for="tick in lineTicks()" :key="'t-' + tick">
 <span x-text="tick"></span>
 </template>
 </div>

 <div class="gd-line-plot" @mouseleave="activeLine = null">
 <svg viewBox="0 0 600 204" preserveAspectRatio="none" aria-hidden="true">
 <defs>
 <linearGradient id="gdTrendFill" x1="0" x2="0" y1="0" y2="1" gradientUnits="objectBoundingBox">
 <stop offset="0" stop-color="var(--gd-coral)" stop-opacity=".30" />
 <stop offset="1" stop-color="var(--gd-coral)" stop-opacity=".025" />
 </linearGradient>
 </defs>
 <line class="gd-grid-line" x1="0" x2="600" y1="0" y2="0" />
 <line class="gd-grid-line" x1="0" x2="600" y1="51" y2="51" />
 <line class="gd-grid-line" x1="0" x2="600" y1="102" y2="102" />
 <line class="gd-grid-line" x1="0" x2="600" y1="153" y2="153" />
 <line class="gd-grid-line" x1="0" x2="600" y1="204" y2="204" />

 <path :d="lineAreaPath()" fill="url(#gdTrendFill)" />
 <path class="gd-chart-path" data-tone="coral" :d="lineCurvePath('normal')" />
 <path class="gd-chart-path" data-tone="ink" :d="lineCurvePath('alert')" />

 <g x-show="activeLine !== null">
 <line class="gd-line-cursor" :x1="activeLineX()" :x2="activeLineX()" y1="0" y2="204" />
 <circle :cx="activeLineX()" :cy="activeLineY('normal')" r="4.5" fill="var(--gd-coral)" />
 <circle :cx="activeLineX()" :cy="activeLineY('alert')" r="4.5" fill="var(--gd-graph-ink)" />
 </g>
 </svg>

 <div class="gd-chart-zones">
 <template x-for="(lbl, i) in currentStats().axis" :key="'z-' + i">
 <button type="button"
 :aria-label="lbl"
 @mouseenter="activeLine = i"
 @click="activeLine = i"></button>
 </template>
 </div>

 <div class="gd-line-tooltip"
 x-show="activeLine !== null"
 :style="'--gd-tooltip-x:' + (activeLine !== null ? (activeLine / Math.max(1, currentStats().axis.length - 1) * 100) : 0) + '%'">
 <strong x-text="activeLine !== null ? currentStats().axis[activeLine] : ''"></strong>
 <span>Normal <b x-text="activeLine !== null ? currentStats().normal_series[activeLine] : 0"></b></span>
 <span>Peringatan <b x-text="activeLine !== null ? currentStats().alert_series[activeLine] : 0"></b></span>
 </div>
 </div>
 </div>

 <div class="gd-chart-axis">
 <template x-for="(lbl, i) in currentStats().axis" :key="'ax-' + i">
 <span x-text="lbl"></span>
 </template>
 </div>
 </section>

 {{-- Donut Ring: Device Health Distribution --}}
 <section class="gd-panel">
 <header class="gd-panel-head">
 <div>
 <h2>Distribusi Perangkat</h2>
 <p>Kondisi kesehatan seluruh unit</p>
 </div>
 </header>

 <div class="gd-device">
 <div class="gd-device-ring">
 <svg viewBox="0 0 124 124" aria-hidden="true">
 <circle cx="62" cy="62" r="47" fill="none" stroke="var(--gd-track)" stroke-width="14" />
 <g transform="rotate(-90 62 62)">
 <template x-for="(seg, idx) in healthDist" :key="seg.label">
 <circle cx="62" cy="62" r="47" pathLength="100"
 fill="none" stroke-width="14"
 class="gd-device-segment"
 :data-tone="seg.tone"
 :data-muted="activeSlice !== null && activeSlice !== idx"
 :stroke-dasharray="Math.max(0, seg.pct - 1.2) + ' 100'"
 :stroke-dashoffset="-sliceOffset(idx)" />
 </template>
 </g>
 </svg>
 <div class="gd-device-total">
 <strong x-text="activeSlice === null ? totalDevices : healthDist[activeSlice].count"></strong>
 <span x-text="activeSlice === null ? 'Perangkat' : healthDist[activeSlice].label"></span>
 </div>
 </div>

 <div class="gd-device-list">
 <template x-for="(seg, idx) in healthDist" :key="'leg-' + seg.label">
 <button type="button"
 :aria-pressed="activeSlice === idx"
 @click="activeSlice = activeSlice === idx ? null : idx">
 <span><i :data-tone="seg.tone"></i><span x-text="seg.label"></span></span>
 <span class="gd-mix-track"><i class="gd-fill" :data-tone="seg.tone" :style="'width:' + seg.pct + '%'"></i></span>
 <strong x-text="seg.pct + '%'"></strong>
 </button>
 </template>
 </div>
 </div>
 </section>
 </div>

 {{-- Reporting Snapshot Bar --}}
 <section class="gd-panel gd-statement">
 <div class="gd-approval-content">
 <span class="gd-list-icon"><i class="fa-regular fa-clock"></i></span>
 <div>
 <strong>Ringkasan Laporan Sistem</strong>
 <small x-text="periodLabel() + ' · ' + fmtNum(currentStats().readings) + ' pembacaan tercatat · ' + currentStats().alerts + ' peringatan'"></small>
 </div>
 <button type="button" class="gd-icon-button" aria-label="Unduh CSV Tren" @click="exportTrendsCsv()">
 <i class="fa-solid fa-download"></i>
 </button>
 </div>
 </section>
 </div>

 {{-- ============================================================
 VIEW 4: PAPAN OPERASIONAL (4 LANES KANBAN)
 ============================================================ --}}
 <div x-show="view === 'operations'" class="gd-analytics gd-enter" style="display: none;">
 <div class="gd-metric-grid">
 <article class="gd-metric" data-tone="teal">
 <div class="gd-metric-head">
 <span>Total Perangkat</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-server"></i></span>
 </div>
 <strong class="gd-metric-value">{{ $totalDevices }}</strong>
 <div class="gd-metric-caption"><span>Terdaftar di seluruh akun</span></div>
 </article>

 <article class="gd-metric">
 <div class="gd-metric-head">
 <span>Kondisi Optimal</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-circle-check"></i></span>
 </div>
 <strong class="gd-metric-value">{{ $healthCounts['optimal'] }}</strong>
 <div class="gd-metric-caption"><span>Parameter dalam batas aman</span></div>
 </article>

 <article class="gd-metric" data-tone="coral">
 <div class="gd-metric-head">
 <span>Perlu Tindakan</span>
 <span class="gd-metric-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
 </div>
 <strong class="gd-metric-value">{{ $healthCounts['critical'] + $healthCounts['attention'] }}</strong>
 <div class="gd-metric-caption"><span>{{ $healthCounts['critical'] }} kritis · {{ $healthCounts['attention'] }} waspada</span></div>
 </article>

 <article class="gd-metric">
 <div class="gd-metric-head">
 <span>Belum Ada Data</span>
 <span class="gd-metric-icon"><i class="fa-regular fa-clock"></i></span>
 </div>
 <strong class="gd-metric-value">{{ $healthCounts['empty'] }}</strong>
 <div class="gd-metric-caption"><span>Menunggu kiriman sensor</span></div>
 </article>
 </div>

 <section class="gd-panel">
 <header class="gd-panel-head">
 <div>
 <h2>Papan Status Perangkat & Kolam</h2>
 <p>Klik kartu perangkat untuk melihat detail pemilik, lokasi, serta nilai parameter terbaru.</p>
 </div>
 <label class="gd-filter">
 <i class="fa-solid fa-filter"></i>
 <select x-model="laneFilter">
 <option value="Semua">Semua Kategori</option>
 <option value="Kritis">Kritis</option>
 <option value="Perlu Perhatian">Perlu Perhatian</option>
 <option value="Optimal">Optimal</option>
 <option value="Belum Ada Data">Belum Ada Data</option>
 </select>
 </label>
 </header>

 <div class="gd-lanes" :data-filtered="laneFilter !== 'Semua'">
 <template x-for="lane in visibleLanes()" :key="lane.name">
 <section class="gd-lane">
 <header>
 <i class="gd-lane-ico fa-solid" :class="lane.icon" :data-tone="lane.tone"></i>
 <h3 x-text="lane.name"></h3>
 <span x-text="itemsInLane(lane.name).length"></span>
 </header>

 <template x-for="item in itemsInLane(lane.name)" :key="item.id">
 <button type="button" class="gd-work-item" @click="inspectItem = item">
 <span class="gd-work-titlerow">
 <strong x-text="item.name"></strong>
 <i class="fa-solid fa-ellipsis" style="color:var(--gd-muted); font-size:12px;"></i>
 </span>
 <span class="gd-work-detail" x-text="item.description"></span>
 <span class="gd-work-meta">
 <span x-text="item.owner"></span>
 <span x-text="item.timestamp"></span>
 </span>
 </button>
 </template>

 <p class="gd-empty" x-show="itemsInLane(lane.name).length === 0">Tidak ada perangkat di kategori ini.</p>
 </section>
 </template>
 </div>
 </section>
 </div>

 {{-- ============================================================
 MODAL: INSPEKSI PERANGKAT (OPERATIONS)
 ============================================================ --}}
 <template x-teleport="#gdAdminApp">
 <div x-show="inspectItem !== null"
 x-transition.opacity
 style="display: none;"
 class="gd-modal-overlay"
 @click.self="inspectItem = null">
 <div class="gd-dialog-card">
 <header>
 <h2 x-text="inspectItem?.name"></h2>
 <button type="button" class="gd-icon-button" @click="inspectItem = null" aria-label="Tutup">
 <i class="fa-solid fa-xmark"></i>
 </button>
 </header>

 <span class="gd-status"
 :data-state="inspectItem?.lane === 'Optimal' ? 'teal' : (inspectItem?.lane === 'Kritis' ? 'coral' : (inspectItem?.lane === 'Perlu Perhatian' ? 'ochre' : 'ink'))">
 <i class="gd-sdot"></i>
 <span x-text="inspectItem?.lane"></span>
 </span>

 <p style="margin: 12px 0; color: var(--gd-muted); line-height: 1.5;" x-text="inspectItem?.description"></p>

 <dl class="gd-work-facts">
 <div>
 <dt>Kode Perangkat</dt>
 <dd x-text="inspectItem?.code"></dd>
 </div>
 <div>
 <dt>Pemilik</dt>
 <dd x-text="inspectItem?.owner"></dd>
 </div>
 <div>
 <dt>Lokasi</dt>
 <dd x-text="inspectItem?.location"></dd>
 </div>
 </dl>

 <div style="display:flex; justify-content:flex-end; gap:8px;">
 <button type="button" class="gd-secondary" @click="inspectItem = null">Tutup</button>
 <a :href="inspectItem?.detail_url" class="gd-primary">
 <span>Buka Telemetri</span>
 <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:11px;"></i>
 </a>
 </div>
 </div>
 </div>
 </template>

 {{-- ============================================================
 MODAL: KONFIRMASI HAPUS PENGGUNA
 ============================================================ --}}
 <template x-teleport="#gdAdminApp">
 <div x-show="deleteModal"
 x-transition.opacity
 style="display: none;"
 class="gd-modal-overlay"
 @click.self="deleteModal = false">
 <div class="gd-dialog-card">
 <header>
 <h2>Hapus Akun Pengguna?</h2>
 <button type="button" class="gd-icon-button" @click="deleteModal = false" aria-label="Tutup">
 <i class="fa-solid fa-xmark"></i>
 </button>
 </header>

 <p style="color:var(--gd-muted); line-height:1.55; margin-bottom:14px;">
 Anda akan menghapus akun <strong style="color:var(--gd-ink);" x-text="deleteTarget?.name"></strong>
 (<span x-text="deleteTarget?.email"></span>). Tindakan ini bersifat permanen dan tidak dapat dibatalkan.
 </p>

 <form :action="deleteTarget?.delete_url" method="POST" style="display:flex; justify-content:flex-end; gap:8px;">
 @csrf
 @method('DELETE')
 <button type="button" class="gd-secondary" @click="deleteModal = false">Batal</button>
 <button type="submit" class="gd-danger-btn" style="background:var(--gd-coral); color:#fff;">
 <i class="fa-regular fa-trash-can"></i>
 <span>Ya, Hapus Pengguna</span>
 </button>
 </form>
 </div>
 </div>
 </template>
 </div>

 <script>
 function gdAdminWorkspace() {
 const periodAnalytics = @json($periodAnalytics);
 const usersData = @json($usersPayload);
 const recentActivityData = @json($recentReadings);
 const operationItemsData = @json($operationItems);
 const healthDistributionData = @json($healthDistribution);
 const initialServerView = @json($initialView);

 const validViews = ['command', 'users', 'trends', 'operations'];

 return {
 view: initialServerView,
 period: '30d',
 totalReadings: {{ (int) $totalReadings }},
 totalDevices: {{ (int) $totalDevices }},
 healthDist: healthDistributionData,
 activeStack: null,
 activeLine: null,
 activeSlice: null,
 activityQuery: '',
 activityStatus: 'Semua',
 userQuery: '',
 userFilter: 'all',
 laneFilter: 'Semua',
 inspectItem: null,
 deleteModal: false,
 deleteTarget: null,
 viewMeta: {
 command: {
 title: 'Pusat Kendali',
 desc: 'Ringkasan telemetri real-time, status perangkat, dan aktivitas terbaru lintas seluruh kolam.',
 prompt: 'Tampilkan ringkasan sistem dan perangkat aktif...'
 },
 users: {
 title: 'Manajemen Pengguna',
 desc: 'Kelola akun operator, informasi kontak, serta akses pemantauan perangkat AquaSmart.',
 prompt: 'Cari pengguna berdasarkan nama, email, atau nomor telepon...'
 },
 trends: {
 title: 'Tren & Perangkat',
 desc: 'Bandingkan tren pembacaan normal, peringatan kualitas air, dan distribusi kesehatan unit.',
 prompt: 'Bagaimana tren kualitas air bulan ini?'
 },
 operations: {
 title: 'Operasional',
 desc: 'Pantau perangkat yang membutuhkan tindakan cepat, kondisi optimal, hingga perangkat siaga.',
 prompt: 'Perangkat mana saja yang perlu perhatian segera?'
 }
 },
 lanesMeta: [
 { name: 'Kritis', tone: 'coral', icon: 'fa-triangle-exclamation' },
 { name: 'Perlu Perhatian', tone: 'ochre', icon: 'fa-clock' },
 { name: 'Optimal', tone: 'teal', icon: 'fa-bolt' },
 { name: 'Belum Ada Data', tone: 'ink', icon: 'fa-hourglass-half' }
 ],

 init() {
 const hash = (window.location.hash || '').replace('#', '');
 if (validViews.includes(hash)) {
 this.view = hash;
 }
 this.syncHeaderAndDock();

 window.gdSwitchView = (next) => this.switchView(next);
 window.addEventListener('hashchange', () => {
 const h = (window.location.hash || '').replace('#', '');
 if (validViews.includes(h) && h !== this.view) {
 this.view = h;
 this.syncHeaderAndDock();
 }
 });
 },

 switchView(next) {
 if (!validViews.includes(next)) return;
 this.view = next;
 if (window.location.hash !== '#' + next) {
 history.pushState(null, '', '#' + next);
 }
 this.syncHeaderAndDock();
 const scroller = document.getElementById('gdStageScroll');
 if (scroller) scroller.scrollTo({ top: 0, behavior: 'smooth' });
 },

 syncHeaderAndDock() {
 const promptEl = document.getElementById('gdPromptLabel');
 if (promptEl && this.viewMeta[this.view]) {
 promptEl.textContent = this.viewMeta[this.view].prompt;
 }
 this.$nextTick(() => {
 if (window.gdSyncDocks) window.gdSyncDocks(this.view);
 if (window.AquaMotion?.animateAdminView) window.AquaMotion.animateAdminView();
 });
 },

 periodLabel() {
 return this.period === '7d' ? '7 Hari Terakhir' : (this.period === '30d' ? '30 Hari Terakhir' : '90 Hari Terakhir');
 },

 currentStats() {
 return periodAnalytics[this.period] || periodAnalytics['30d'];
 },

 fmtNum(n) {
 return new Intl.NumberFormat('id-ID').format(Math.round(n || 0));
 },

 stackHeightPct(idx) {
 const s = this.currentStats();
 const totals = s.axis.map((_, i) => (s.normal_series[i] || 0) + (s.alert_series[i] || 0));
 const max = Math.max(1, ...totals) * 1.12;
 const val = totals[idx] || 0;
 return Math.max(val > 0 ? 8 : 3, Math.round(val / max * 100));
 },

 lineMax() {
 const s = this.currentStats();
 const raw = Math.max(4, ...s.normal_series, ...s.alert_series);
 return Math.ceil(raw * 1.18 / 4) * 4;
 },

 lineTicks() {
 const m = this.lineMax();
 return [m, Math.round(m * 0.75), Math.round(m * 0.5), Math.round(m * 0.25), 0];
 },

 linePoints(kind) {
 const s = this.currentStats();
 const arr = kind === 'normal' ? s.normal_series : s.alert_series;
 const max = this.lineMax();
 const count = Math.max(1, arr.length - 1);
 return arr.map((v, i) => [i * 600 / count, 204 - (v / max * 204)]);
 },

 buildBezier(pts) {
 return pts.reduce((path, [x, y], i) => {
 if (i === 0) return `M ${x} ${y}`;
 const [px, py] = pts[i - 1];
 const mid = (x + px) / 2;
 return `${path} C ${mid} ${py}, ${mid} ${y}, ${x} ${y}`;
 }, '');
 },

 lineCurvePath(kind) {
 return this.buildBezier(this.linePoints(kind));
 },

 lineAreaPath() {
 const pts = this.linePoints('normal');
 if (!pts.length) return '';
 const lastX = pts[pts.length - 1][0];
 return `${this.buildBezier(pts)} L ${lastX} 204 H 0 Z`;
 },

 activeLineX() {
 if (this.activeLine === null) return 0;
 const pts = this.linePoints('normal');
 return pts[this.activeLine] ? pts[this.activeLine][0] : 0;
 },

 activeLineY(kind) {
 if (this.activeLine === null) return 204;
 const pts = this.linePoints(kind);
 return pts[this.activeLine] ? pts[this.activeLine][1] : 204;
 },

 sliceOffset(idx) {
 let sum = 0;
 for (let i = 0; i < idx; i++) sum += (this.healthDist[i]?.pct || 0);
 return sum;
 },

 filteredActivity() {
 const q = this.activityQuery.trim().toLowerCase();
 return recentActivityData.filter((row) => {
 const matchStatus = this.activityStatus === 'Semua' || row.status === this.activityStatus;
 const matchQuery = !q || (row.device_name + ' ' + row.device_code + ' ' + row.summary + ' ' + row.status).toLowerCase().includes(q);
 return matchStatus && matchQuery;
 });
 },

 filteredUsers() {
 const q = this.userQuery.trim().toLowerCase();
 return usersData.filter((u) => {
 const matchFilter = this.userFilter === 'all'
 || (this.userFilter === 'with_devices' && u.devices_count > 0)
 || (this.userFilter === 'no_devices' && u.devices_count === 0);
 const matchQuery = !q || (u.name + ' ' + u.email + ' ' + u.phone).toLowerCase().includes(q);
 return matchFilter && matchQuery;
 });
 },

 visibleLanes() {
 if (this.laneFilter === 'Semua') return this.lanesMeta;
 return this.lanesMeta.filter((l) => l.name === this.laneFilter);
 },

 itemsInLane(laneName) {
 return operationItemsData.filter((i) => i.lane === laneName);
 },

 openDeleteModal(user) {
 this.deleteTarget = user;
 this.deleteModal = true;
 },

 downloadCsv(filename, rows) {
 const csv = rows.map(r => r.map(c => `"${String(c ?? '').replaceAll('"', '""')}"`).join(',')).join('\r\n');
 const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
 const a = document.createElement('a');
 a.href = url;
 a.download = filename;
 a.click();
 setTimeout(() => URL.revokeObjectURL(url), 100);
 },

 exportUsersCsv() {
 this.downloadCsv('aquasmart-pengguna.csv', [
 ['Nama', 'Email', 'Telepon', 'Jumlah Perangkat', 'Tanggal Bergabung'],
 ...this.filteredUsers().map(u => [u.name, u.email, u.phone, u.devices_count, u.joined])
 ]);
 },

 exportTrendsCsv() {
 const s = this.currentStats();
 this.downloadCsv(`aquasmart-tren-${this.period}.csv`, [
 ['Periode', 'Pembacaan Normal', 'Pembacaan Peringatan'],
 ...s.axis.map((lbl, i) => [lbl, s.normal_series[i], s.alert_series[i]])
 ]);
 },

 exportOperationsCsv() {
 this.downloadCsv('aquasmart-operasional-perangkat.csv', [
 ['Kode', 'Nama Perangkat', 'Pemilik', 'Lokasi', 'Kategori', 'Ringkasan', 'Pembaruan'],
 ...operationItemsData.map(i => [i.code, i.name, i.owner, i.location, i.lane, i.description, i.timestamp])
 ]);
 }
 };
 }
 </script>
</x-admin-glassy-layout>
