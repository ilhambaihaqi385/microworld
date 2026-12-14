<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MicroWorld — Ringkasan &amp; Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --sidebar-bg: #0f172a;
            --sidebar-card: #1e293b;
            --bg-main: #f8fafc;
            --surface: #ffffff;
            --surface-muted: #f1f5f9;
            --border: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --blue-600: #2563eb;
            --blue-700: #1d4ed8;
            --blue-50: #eff6ff;
            --blue-100: #dbeafe;
            --blue-900: #1e3a8a;
            --success-bg: #f0fdf4;
            --success-border: #bbf7d0;
            --success-text: #15803d;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --danger-text: #b91c1c;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-main);
            color: var(--text-main);
        }

        .layout-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Left Sidebar */
        .sidebar {
            width: 245px;
            flex-shrink: 0;
            background: var(--sidebar-bg);
            color: #e2e8f0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 14px;
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 8px 18px;
            border-bottom: 1px solid rgba(148, 163, 184, 0.16);
            margin-bottom: 14px;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--blue-600);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
        }

        .brand-name {
            font-weight: 700;
            font-size: 15px;
            color: #ffffff;
        }

        .brand-role {
            font-size: 11px;
            background: var(--sidebar-card);
            color: #93c5fd;
            padding: 2px 7px;
            border-radius: 999px;
            margin-left: auto;
        }

        .nav-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-btn {
            width: 100%;
            text-align: left;
            background: transparent;
            border: none;
            color: #cbd5e1;
            padding: 10px 12px;
            border-radius: 9px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-btn:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }

        .nav-btn.active {
            background: var(--blue-600);
            color: #ffffff;
            font-weight: 600;
        }

        .nav-link-ext {
            text-decoration: none;
            color: #94a3b8;
            padding: 9px 12px;
            border-radius: 9px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 8px;
        }

        .nav-link-ext:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar-footer {
            background: var(--sidebar-card);
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 12px;
            padding: 12px;
            font-size: 12px;
        }

        .sidebar-footer-label {
            font-size: 10px;
            letter-spacing: 0.6px;
            color: #94a3b8;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        /* Main Area */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 24px 28px 56px;
        }

        .top-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 20px;
        }

        .page-title {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: var(--text-main);
        }

        .page-date {
            margin: 3px 0 0;
            font-size: 13px;
            color: var(--text-muted);
        }

        .top-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-outline-blue {
            background: var(--surface);
            color: var(--blue-700);
            border: 1px solid #bfdbfe;
            border-radius: 9px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-outline-blue:hover {
            background: var(--blue-50);
        }

        .btn-solid-blue {
            background: var(--blue-600);
            color: #ffffff;
            border: none;
            border-radius: 9px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-solid-blue:hover {
            background: var(--blue-700);
        }

        .btn-danger-soft {
            background: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid var(--danger-border);
            border-radius: 8px;
            padding: 6px 11px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        /* KPI Row */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .kpi-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px 18px;
        }

        .kpi-card.featured {
            background: var(--blue-600);
            border-color: var(--blue-600);
            color: #ffffff;
        }

        .kpi-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 10px;
        }

        .kpi-card.featured .kpi-head {
            color: var(--blue-100);
        }

        .kpi-value {
            font-size: 28px;
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 8px;
        }

        .kpi-sub {
            font-size: 12px;
            color: var(--text-muted);
        }

        .kpi-card.featured .kpi-sub {
            color: #eff6ff;
        }

        .pill-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            background: var(--blue-50);
            color: var(--blue-700);
            margin-right: 4px;
        }

        .kpi-card.featured .pill-badge {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }

        /* Charts & Panels */
        .analytics-grid {
            display: grid;
            grid-template-columns: 1.65fr 1fr;
            gap: 16px;
            margin-bottom: 18px;
        }

        .bottom-grid {
            display: grid;
            grid-template-columns: 1.25fr 1fr;
            gap: 16px;
            margin-bottom: 18px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }

        .panel-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 16px;
        }

        .panel-title {
            margin: 0 0 4px;
            font-size: 15px;
            font-weight: 700;
            color: var(--text-main);
        }

        .panel-desc {
            margin: 0 0 14px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .tab-section {
            display: none;
        }

        .tab-section.active {
            display: block;
        }

        /* Donut + Legend */
        .donut-wrap {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .donut-box {
            position: relative;
            width: 132px;
            height: 132px;
            flex-shrink: 0;
        }

        .donut-center {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .donut-num {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-main);
        }

        .donut-lbl {
            font-size: 10px;
            color: var(--text-muted);
        }

        .legend-list {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 7px;
            font-size: 12px;
        }

        .legend-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 7px;
        }

        /* Rank & Activity Lists */
        .rank-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 0;
            border-bottom: 1px solid var(--border);
        }

        .rank-item:last-child {
            border-bottom: none;
        }

        .rank-num {
            width: 18px;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
        }

        .rank-thumb {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
            font-size: 11px;
            font-weight: 700;
            color: var(--blue-700);
        }

        .rank-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .progress-track {
            height: 6px;
            background: var(--surface-muted);
            border-radius: 999px;
            overflow: hidden;
            margin-top: 5px;
        }

        .progress-fill {
            height: 100%;
            background: var(--blue-600);
            border-radius: 999px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 0;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .avatar-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--blue-100);
            color: var(--blue-900);
            font-weight: 700;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Forms & Cards */
        .form-group {
            margin-bottom: 12px;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--text-main);
        }

        .form-control,
        .form-select,
        .form-textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 11px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            color: var(--text-main);
            background: var(--surface);
        }

        .form-control:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--blue-600);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .form-row-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .form-row-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(215px, 1fr));
            gap: 14px;
        }

        .micro-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px;
            background: var(--surface);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
        }

        .micro-img-box {
            height: 115px;
            border-radius: 8px;
            background: var(--surface-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid var(--border);
            font-size: 12px;
            color: var(--text-muted);
        }

        .micro-img-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .alert-box {
            border-radius: 10px;
            padding: 11px 15px;
            margin-bottom: 16px;
            font-size: 13px;
            font-weight: 500;
        }

        .alert-success {
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
        }

        .alert-danger {
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        table.data-table th,
        table.data-table td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        table.data-table th {
            background: var(--surface-muted);
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
        }

        @media (max-width: 980px) {
            .layout-shell {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .kpi-grid,
            .analytics-grid,
            .bottom-grid,
            .grid-2,
            .form-row-3,
            .form-row-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="layout-shell">
    {{-- Sidebar --}}
    <aside class="sidebar">
        <div>
            <div class="brand-box">
                <div class="brand-mark">MW</div>
                <span class="brand-name">MicroWorld</span>
                <span class="brand-role">Admin</span>
            </div>

            <div class="nav-list">
                <button type="button" class="nav-btn active" data-target="sec-ringkasan">
                    <span>Ringkasan</span>
                </button>
                <button type="button" class="nav-btn" data-target="sec-mikroorganisme">
                    <span>Mikroorganisme &amp; 3D</span>
                    <span class="pill-badge">{{ $microorganisms->count() }}</span>
                </button>
                <button type="button" class="nav-btn" data-target="sec-koleksi">
                    <span>Collection 3D</span>
                    <span class="pill-badge">{{ $collections->count() }}</span>
                </button>
                <button type="button" class="nav-btn" data-target="sec-akun">
                    <span>Akun Pengguna</span>
                    <span class="pill-badge">{{ $users->count() }}</span>
                </button>
            </div>

            <a href="{{ url('/api/v1/microorganisms') }}" target="_blank" class="nav-link-ext">
                <span>Dokumentasi / Endpoint API</span>
                <span>↗</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-footer-label">Masuk Sebagai</div>
            <div style="font-weight: 700; color: #ffffff;">Admin MicroWorld</div>
            <div style="color: #94a3b8; font-size: 11px;">microworld.local</div>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="main-content">
        @if (session('success'))
            <div class="alert-box alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-box alert-danger">
                @foreach ($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        {{-- Section 1: Ringkasan (Mirip struktur referensi) --}}
        <section id="sec-ringkasan" class="tab-section active">
            <div class="top-bar">
                <div>
                    <h1 class="page-title">Ringkasan</h1>
                    <p class="page-date">Kondisi MicroWorld AR-Book per {{ $todayLabel }}</p>
                </div>
                <div class="top-actions">
                    <button type="button" class="btn-outline-blue" onclick="switchTab('sec-koleksi')">+ Collection 3D</button>
                    <button type="button" class="btn-solid-blue" onclick="switchTab('sec-mikroorganisme')">+ Mikroorganisme baru</button>
                </div>
            </div>

            <div class="kpi-grid">
                <div class="kpi-card featured">
                    <div class="kpi-head">
                        <span>Total akun</span>
                        <span>👤</span>
                    </div>
                    <div class="kpi-value">{{ $users->count() }}</div>
                    <div class="kpi-sub">
                        <span class="pill-badge">{{ $collections->count() }} koleksi</span>
                        <span>terhubung ke AR</span>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-head">
                        <span>Pengguna aktif · 7 hari</span>
                        <span>📈</span>
                    </div>
                    <div class="kpi-value">{{ $activeUsers7d }}</div>
                    <div class="kpi-sub">Memindai marker dalam 7 hari terakhir</div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-head">
                        <span>Scan tercatat · 7 hari</span>
                        <span>📷</span>
                    </div>
                    <div class="kpi-value">{{ $scans7d }}</div>
                    <div class="kpi-sub">Akumulasi pemindaian target AR</div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-head">
                        <span>Item &amp; foto 3D</span>
                        <span>🧬</span>
                    </div>
                    <div class="kpi-value">{{ $unlockedCardsTotal }}</div>
                    <div class="kpi-sub">{{ $microorganisms->count() }} item aktif di katalog</div>
                </div>
            </div>

            <div class="analytics-grid">
                <div class="panel-card">
                    <h2 class="panel-title">Aktivitas 30 hari</h2>
                    <p class="panel-desc">Scan mikroorganisme &amp; akun baru per hari</p>
                    <div style="height: 225px;">
                        <canvas id="activityChart"></canvas>
                    </div>
                </div>

                <div class="panel-card">
                    <h2 class="panel-title">Kelengkapan koleksi</h2>
                    <p class="panel-desc">Sebaran akun berdasarkan % item ditemukan</p>
                    <div class="donut-wrap">
                        <div class="donut-box">
                            <canvas id="completionChart"></canvas>
                            <div class="donut-center">
                                <span class="donut-num">{{ $completionBuckets['lengkap'] }}</span>
                                <span class="donut-lbl">koleksi lengkap</span>
                            </div>
                        </div>
                        <div class="legend-list">
                            <div class="legend-row">
                                <span><i class="legend-dot" style="background:#cbd5e1;"></i>Belum mulai</span>
                                <strong>{{ $completionBuckets['belum_mulai'] }}</strong>
                            </div>
                            <div class="legend-row">
                                <span><i class="legend-dot" style="background:#93c5fd;"></i>1–25%</span>
                                <strong>{{ $completionBuckets['low_1_25'] }}</strong>
                            </div>
                            <div class="legend-row">
                                <span><i class="legend-dot" style="background:#60a5fa;"></i>26–50%</span>
                                <strong>{{ $completionBuckets['mid_26_50'] }}</strong>
                            </div>
                            <div class="legend-row">
                                <span><i class="legend-dot" style="background:#3b82f6;"></i>51–99%</span>
                                <strong>{{ $completionBuckets['high_51_99'] }}</strong>
                            </div>
                            <div class="legend-row">
                                <span><i class="legend-dot" style="background:#1d4ed8;"></i>Lengkap</span>
                                <strong>{{ $completionBuckets['lengkap'] }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bottom-grid">
                <div class="panel-card">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                        <h2 class="panel-title" style="margin:0;">Mikroorganisme paling sering ditemukan</h2>
                        <button type="button" class="btn-outline-blue" style="padding:4px 10px; font-size:11px;" onclick="switchTab('sec-mikroorganisme')">Semua ›</button>
                    </div>
                    <p class="panel-desc">% akun yang sudah memindai item</p>

                    @forelse ($topMicroorganisms as $idx => $topItem)
                        @php
                            $pct = $users->count() > 0
                                ? min(100, round(($topItem->user_collections_count / $users->count()) * 100))
                                : 0;
                        @endphp
                        <div class="rank-item">
                            <span class="rank-num">{{ $idx + 1 }}</span>
                            <div class="rank-thumb">
                                @if ($topItem->photo_3d_url)
                                    <img src="{{ $topItem->photo_3d_url }}" alt="{{ $topItem->name }}">
                                @else
                                    {{ strtoupper(substr($topItem->name, 0, 2)) }}
                                @endif
                            </div>
                            <div style="flex:1; min-width:0;">
                                <div style="display:flex; justify-content:space-between; font-size:13px; font-weight:600;">
                                    <span>{{ $topItem->name }}</span>
                                    <span style="color:var(--blue-700);">{{ $pct }}% · {{ $topItem->user_collections_count }}</span>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-fill" style="width: {{ $pct }}%;"></div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="panel-desc">Belum ada data item mikroorganisme.</p>
                    @endforelse
                </div>

                <div class="panel-card">
                    <h2 class="panel-title">Aktivitas terbaru</h2>
                    <p class="panel-desc">Pemindaian target AR terakhir dari aplikasi</p>

                    @forelse ($recentActivities as $act)
                        <div class="activity-item">
                            <div style="display:flex; align-items:center; gap:10px; min-width:0;">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($act->user->name ?? 'US', 0, 2)) }}
                                </div>
                                <div style="min-width:0;">
                                    <div style="font-weight:600; color:var(--text-main); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                        {{ $act->user->name ?? 'Pengguna' }} memindai {{ $act->microorganism->name ?? '-' }}
                                    </div>
                                    <div style="color:var(--text-muted); font-size:11px;">
                                        {{ $act->microorganism->collection3D->title ?? 'Koleksi 3D' }}
                                    </div>
                                </div>
                            </div>
                            <div style="text-align:right; flex-shrink:0;">
                                <span class="pill-badge">{{ $act->microorganism->marker_key ?? 'AR' }}</span>
                                <div style="color:var(--text-muted); font-size:11px; margin-top:2px;">
                                    {{ optional($act->last_scanned_at)->diffForHumans() ?? 'baru saja' }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="panel-desc">Belum ada aktivitas pemindaian dari Unity.</p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Section 2: Mikroorganisme & Upload Foto 3D --}}
        <section id="sec-mikroorganisme" class="tab-section">
            <div class="top-bar">
                <div>
                    <h1 class="page-title">Mikroorganisme &amp; Foto 3D</h1>
                    <p class="page-date">Tambah item, cocokkan marker target, dan unggah foto 3D</p>
                </div>
            </div>

            <div class="panel-card">
                <h2 class="panel-title">Tambah Mikroorganisme &amp; Upload Foto 3D</h2>
                <p class="panel-desc">Isi marker key sesuai nama target AR serta unggah gambar/render 3D.</p>

                <form action="{{ route('admin.microorganisms.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row-3">
                        <div class="form-group">
                            <label class="form-label">Collection 3D</label>
                            <select name="collection_3d_id" class="form-select" required>
                                <option value="">-- Pilih Collection 3D --</option>
                                @foreach ($collections as $col)
                                    <option value="{{ $col->id }}">{{ $col->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Marker Key (Target Name)</label>
                            <input type="text" name="marker_key" class="form-control" placeholder="Contoh: Staphylococcus" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kategori</label>
                            <input type="text" name="category" class="form-control" placeholder="Bakteri / Virus / Jamur" required>
                        </div>
                    </div>

                    <div class="form-row-3">
                        <div class="form-group">
                            <label class="form-label">Nama Mikroorganisme</label>
                            <input type="text" name="name" class="form-control" placeholder="Staphylococcus aureus" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kode Item (Opsional)</label>
                            <input type="text" name="code" class="form-control" placeholder="MW-01">
                        </div>
                        <div class="form-group">
                            <label class="form-label">EXP Reward</label>
                            <input type="number" name="exp_reward" class="form-control" value="25" min="0">
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label">Ringkasan</label>
                            <textarea name="summary" rows="2" class="form-textarea" placeholder="Deskripsi singkat mikroorganisme..."></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Upload Foto 3D (JPG, PNG, WEBP — maks 5MB)</label>
                            <input type="file" name="photo_3d" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                    </div>

                    <div class="form-row-3">
                        <div class="form-group">
                            <label class="form-label">Klasifikasi</label>
                            <input type="text" name="classification" class="form-control" placeholder="Klasifikasi...">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Morfologi</label>
                            <input type="text" name="morphology" class="form-control" placeholder="Morfologi...">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Peran / Dampak</label>
                            <input type="text" name="role_or_impact" class="form-control" placeholder="Peran atau dampak...">
                        </div>
                    </div>

                    <button type="submit" class="btn-solid-blue">Simpan Item Mikroorganisme</button>
                </form>
            </div>

            <div class="panel-card">
                <h2 class="panel-title">Katalog Mikroorganisme ({{ $microorganisms->count() }})</h2>
                <p class="panel-desc">Daftar item aktif beserta foto 3D dan marker key</p>

                @if ($microorganisms->isEmpty())
                    <p class="panel-desc">Belum ada item mikroorganisme.</p>
                @else
                    <div class="items-grid">
                        @foreach ($microorganisms as $item)
                            <div class="micro-card">
                                <div>
                                    <div class="micro-img-box">
                                        @if ($item->photo_3d_url)
                                            <img src="{{ $item->photo_3d_url }}" alt="{{ $item->name }}">
                                        @else
                                            <span>Belum ada foto 3D</span>
                                        @endif
                                    </div>
                                    <div style="margin-top:8px;">
                                        <span class="pill-badge">{{ $item->collection3D->title ?? $item->category }}</span>
                                    </div>
                                    <div style="font-weight:700; font-size:14px; margin-top:6px;">{{ $item->name }}</div>
                                    <div style="color:var(--text-muted); font-size:12px; margin-top:3px;">
                                        {{ $item->summary ?: 'Tidak ada ringkasan.' }}
                                    </div>
                                    <div style="color:var(--text-muted); font-size:11px; margin-top:6px;">
                                        Marker: <strong>{{ $item->marker_key }}</strong> · +{{ $item->exp_reward }} EXP
                                    </div>
                                </div>
                                <form action="{{ route('admin.microorganisms.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus item {{ $item->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger-soft" style="width:100%;">Hapus Item</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Section 3: Collection 3D --}}
        <section id="sec-koleksi" class="tab-section">
            <div class="top-bar">
                <div>
                    <h1 class="page-title">Collection 3D</h1>
                    <p class="page-date">Kelompok koleksi 3D untuk katalog dan pemindaian AR</p>
                </div>
            </div>

            <div class="grid-2">
                <div class="panel-card">
                    <h2 class="panel-title">Tambah Collection 3D</h2>
                    <p class="panel-desc">Buat kategori/koleksi baru untuk mengelompokkan mikroorganisme</p>
                    <form action="{{ route('admin.collections.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Judul Collection</label>
                            <input type="text" name="title" class="form-control" placeholder="Contoh: Bakteriologi" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Slug (Opsional)</label>
                            <input type="text" name="slug" class="form-control" placeholder="bakteriologi">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" rows="2" class="form-textarea" placeholder="Deskripsi koleksi..."></textarea>
                        </div>
                        <button type="submit" class="btn-solid-blue">Simpan Collection</button>
                    </form>
                </div>

                <div class="panel-card">
                    <h2 class="panel-title">Daftar Collection 3D</h2>
                    <p class="panel-desc">Total {{ $collections->count() }} koleksi tersedia</p>
                    <table class="data-table">
                        <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Slug</th>
                            <th>Jumlah Item</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($collections as $col)
                            <tr>
                                <td><strong>{{ $col->title }}</strong></td>
                                <td><code>{{ $col->slug }}</code></td>
                                <td><span class="pill-badge">{{ $col->microorganisms_count }} item</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="color:var(--text-muted);">Belum ada collection 3D.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- Section 4: Akun Pengguna --}}
        <section id="sec-akun" class="tab-section">
            <div class="top-bar">
                <div>
                    <h1 class="page-title">Akun Pengguna</h1>
                    <p class="page-date">Tambah atau hapus akun pengguna aplikasi MicroWorld</p>
                </div>
            </div>

            <div class="grid-2">
                <div class="panel-card">
                    <h2 class="panel-title">Tambah Akun</h2>
                    <p class="panel-desc">Buat akun baru untuk akses aplikasi</p>
                    <form action="{{ route('admin.users.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" placeholder="Nama pengguna" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="user@example.com" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn-solid-blue">Tambah Akun</button>
                    </form>
                </div>

                <div class="panel-card">
                    <h2 class="panel-title">Daftar Akun ({{ $users->count() }})</h2>
                    <p class="panel-desc">Kelola akun terdaftar dan jumlah item yang sudah dipindai</p>
                    <table class="data-table">
                        <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Koleksi</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($users as $u)
                            <tr>
                                <td>
                                    <strong>{{ $u->name }}</strong>
                                    <div style="font-size:11px; color:var(--text-muted);">{{ $u->email }}</div>
                                </td>
                                <td><span class="pill-badge">{{ $u->user_collections_count }}</span></td>
                                <td>
                                    <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger-soft">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="color:var(--text-muted);">Belum ada akun pengguna.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</div>

<script>
    function switchTab(targetId) {
        document.querySelectorAll('.nav-btn').forEach((btn) => {
            btn.classList.toggle('active', btn.dataset.target === targetId);
        });
        document.querySelectorAll('.tab-section').forEach((sec) => {
            sec.classList.toggle('active', sec.id === targetId);
        });
    }

    document.querySelectorAll('.nav-btn').forEach((btn) => {
        btn.addEventListener('click', () => switchTab(btn.dataset.target));
    });

    const actCtx = document.getElementById('activityChart');
    if (actCtx) {
        new Chart(actCtx, {
            type: 'line',
            data: {
                labels: @json($labels30d),
                datasets: [
                    {
                        label: 'Scan mikroorganisme',
                        data: @json($scanSeries30d),
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.12)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 2
                    },
                    {
                        label: 'Akun baru',
                        data: @json($userSeries30d),
                        borderColor: '#94a3b8',
                        borderDash: [4, 4],
                        fill: false,
                        tension: 0.35,
                        pointRadius: 0
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', align: 'end' }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    const compCtx = document.getElementById('completionChart');
    if (compCtx) {
        new Chart(compCtx, {
            type: 'doughnut',
            data: {
                labels: ['Belum mulai', '1–25%', '26–50%', '51–99%', 'Lengkap'],
                datasets: [{
                    data: [
                        {{ $completionBuckets['belum_mulai'] }},
                        {{ $completionBuckets['low_1_25'] }},
                        {{ $completionBuckets['mid_26_50'] }},
                        {{ $completionBuckets['high_51_99'] }},
                        {{ $completionBuckets['lengkap'] }}
                    ],
                    backgroundColor: ['#cbd5e1', '#93c5fd', '#60a5fa', '#3b82f6', '#1d4ed8'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: { legend: { display: false } }
            }
        });
    }
</script>
</body>
</html>