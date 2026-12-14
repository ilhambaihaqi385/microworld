<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MicroWorld — Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-page: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --blue-600: #2563eb;
            --blue-700: #1d4ed8;
            --blue-50: #eff6ff;
            --blue-100: #dbeafe;
            --sidebar-bg: #0f172a;
            --sidebar-text: #cbd5e1;
            --sidebar-hover: #1e293b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-page);
            color: var(--text-main);
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 248px;
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
            padding: 20px 14px;
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 8px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 16px;
        }

        .brand-badge {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--blue-600);
            color: #ffffff;
            font-weight: 700;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-name {
            color: #ffffff;
            font-weight: 700;
            font-size: 15px;
        }

        .admin-tag {
            background: rgba(37, 99, 235, 0.25);
            color: #93c5fd;
            font-size: 10px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 999px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            border-radius: 9px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 4px;
            background: transparent;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }

        .nav-item:hover {
            background: var(--sidebar-hover);
            color: #ffffff;
        }

        .nav-item.active {
            background: var(--blue-600);
            color: #ffffff;
            font-weight: 600;
        }

        .nav-count {
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 999px;
        }

        .sidebar-footer {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 11px;
            padding: 12px;
            font-size: 12px;
        }

        .sidebar-footer-label {
            font-size: 10px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 4px;
        }

        .main-content {
            flex: 1;
            padding: 26px 28px;
            min-width: 0;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .page-title {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: var(--text-main);
        }

        .page-date {
            margin: 4px 0 0;
            font-size: 13px;
            color: var(--text-muted);
        }

        .tab-section {
            display: none;
        }

        .tab-section.active {
            display: block;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            align-items: start;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 960px) {
            .app-shell {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
            .grid-2,
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        .panel-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
        }

        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-main);
            margin-top: 4px;
        }

        .stat-sub {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .panel-title {
            margin: 0 0 4px;
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
        }

        .panel-desc {
            margin: 0 0 16px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .form-group {
            margin-bottom: 13px;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .form-control,
        .form-textarea,
        .form-select {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 9px 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            color: var(--text-main);
            background: var(--surface);
        }

        .form-control:focus,
        .form-textarea:focus,
        .form-select:focus {
            outline: none;
            border-color: var(--blue-600);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .btn-solid-blue {
            background: var(--blue-600);
            color: #ffffff;
            border: none;
            border-radius: 9px;
            padding: 9px 16px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-solid-blue:hover {
            background: var(--blue-700);
        }

        .btn-outline-blue {
            background: var(--blue-50);
            color: var(--blue-700);
            border: 1px solid var(--blue-100);
            border-radius: 8px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-danger-soft {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 8px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            cursor: pointer;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .data-table th,
        .data-table td {
            padding: 10px 8px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: middle;
        }

        .data-table th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-muted);
            background: #f8fafc;
        }

        .pill-badge {
            display: inline-block;
            background: var(--blue-50);
            color: var(--blue-700);
            font-size: 11px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 999px;
        }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div>
            <div class="brand-box">
                <div class="brand-badge">MW</div>
                <span class="brand-name">MicroWorld</span>
                <span class="admin-tag">Admin</span>
            </div>

            <button type="button" class="nav-item active" data-tab="ringkasan">
                <span>Ringkasan</span>
            </button>

            <button type="button" class="nav-item" data-tab="koleksi">
                <span>Collection 3D</span>
                <span class="nav-count">{{ $collections->count() }}</span>
            </button>

            <button type="button" class="nav-item" data-tab="mikro">
                <span>Item Mikroorganisme</span>
                <span class="nav-count">{{ $microorganisms->count() }}</span>
            </button>

            <button type="button" class="nav-item" data-tab="akun">
                <span>Akun Pengguna</span>
                <span class="nav-count">{{ $users->count() }}</span>
            </button>

            <a href="{{ url('/api/v1/collections') }}" target="_blank" class="nav-item">
                <span>Endpoint API Collections</span>
                <span>↗</span>
            </a>
            <a href="{{ url('/api/v1/microorganisms') }}" target="_blank" class="nav-item">
                <span>Endpoint API Microorganisms</span>
                <span>↗</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-footer-label">Masuk Sebagai</div>
            <div style="font-weight: 700; color: #ffffff;">{{ session('admin_username', 'kelompok 14') }}</div>
            <div style="color: #94a3b8; font-size: 11px; margin-bottom: 8px;">MicroWorld Admin</div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" style="width:100%; background:#334155; color:#f8fafc; border:none; border-radius:7px; padding:6px 10px; font-size:11px; font-weight:600; cursor:pointer;">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        @if (session('success'))
            <div style="background:#eff6ff; border:1px solid #bfdbfe; color:#1d4ed8; padding:10px 14px; border-radius:10px; margin-bottom:16px; font-size:13px; font-weight:500;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; padding:10px 14px; border-radius:10px; margin-bottom:16px; font-size:13px;">
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Section 1: Ringkasan --}}
        <section id="sec-ringkasan" class="tab-section active">
            <div class="top-bar">
                <div>
                    <h1 class="page-title">Ringkasan</h1>
                    <p class="page-date">Gambaran umum data Collection 3D, mikroorganisme, dan akun pengguna</p>
                </div>
            </div>

            <div class="stats-grid">
                <div class="panel-card">
                    <div class="stat-label">Total Collection 3D</div>
                    <div class="stat-value">{{ $collections->count() }}</div>
                    <div class="stat-sub">Kelompok koleksi AR</div>
                </div>
                <div class="panel-card">
                    <div class="stat-label">Total Mikroorganisme</div>
                    <div class="stat-value">{{ $microorganisms->count() }}</div>
                    <div class="stat-sub">Target & item koleksi</div>
                </div>
                <div class="panel-card">
                    <div class="stat-label">Akun Pengguna</div>
                    <div class="stat-value">{{ $users->count() }}</div>
                    <div class="stat-sub">Pengguna terdaftar</div>
                </div>
                <div class="panel-card">
                    <div class="stat-label">Koleksi Selesai</div>
                    <div class="stat-value">{{ $completedScans ?? 0 }}</div>
                    <div class="stat-sub">Dari {{ $totalScans ?? 0 }} total scan</div>
                </div>
            </div>

            <div class="panel-card">
                <h2 class="panel-title">Ringkasan Collection 3D</h2>
                <p class="panel-desc">Klik gambar collection untuk menampilkan deskripsi mikroorganisme yang terhubung</p>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Judul Collection</th>
                            <th>Slug</th>
                            <th>Jumlah Item</th>
                            <th>Deskripsi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($collections as $col)
                            @php
                                $previewMicro = $col->microorganisms->first();
                                $previewImg = $previewMicro?->photo_3d_url;
                                $microPayload = $col->microorganisms->map(function ($m) {
                                    return [
                                        'id'             => $m->id,
                                        'name'           => $m->name,
                                        'code'           => $m->code,
                                        'category'       => $m->category,
                                        'marker_key'     => $m->marker_key,
                                        'classification' => $m->classification,
                                        'summary'        => $m->summary,
                                        'morphology'     => $m->morphology,
                                        'role_or_impact' => $m->role_or_impact,
                                        'photo_url'      => $m->photo_3d_url,
                                    ];
                                })->values();
                            @endphp
                            <tr>
                                <td>
                                    <button
                                        type="button"
                                        title="Klik untuk melihat deskripsi mikroorganisme"
                                        onclick='openCollectionMicroModal(@json($col->title), @json($microPayload))'
                                        style="width:44px; height:44px; border-radius:10px; border:1px solid #cbd5e1; background:#f1f5f9; padding:0; overflow:hidden; cursor:pointer; display:flex; align-items:center; justify-content:center;">
                                        @if ($previewImg)
                                            <img src="{{ $previewImg }}" alt="{{ $previewMicro->name }}" style="width:100%; height:100%; object-fit:cover;">
                                        @else
                                            <span style="font-size:10px; font-weight:600; color:#475569; text-align:center; line-height:1.2; padding:2px;">Lihat<br>Info</span>
                                        @endif
                                    </button>
                                </td>
                                <td><strong>{{ $col->title }}</strong></td>
                                <td><code>{{ $col->slug }}</code></td>
                                <td><span class="pill-badge">{{ $col->microorganisms_count }} item</span></td>
                                <td style="color:var(--text-muted);">{{ $col->description ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="color:var(--text-muted);">Belum ada collection 3D.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- Section 2: Collection 3D (CRUD khusus Collection saja, tanpa upload 3D) --}}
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
                            <input type="text" name="title" class="form-control" placeholder="Contoh: Virus" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Slug (Opsional)</label>
                            <input type="text" name="slug" class="form-control" placeholder="virus">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" rows="3" class="form-textarea" placeholder="Deskripsi koleksi..."></textarea>
                        </div>
                        <button type="submit" class="btn-solid-blue">Simpan Collection</button>
                    </form>
                </div>

                <div class="panel-card">
                    <h2 class="panel-title">Daftar Collection 3D</h2>
                    <p class="panel-desc">Total {{ $collections->count() }} koleksi tersedia — klik gambar untuk melihat deskripsi mikroorganisme</p>
                    <div style="overflow-x:auto;">
                        <table class="data-table">
                            <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Judul</th>
                                <th>Slug</th>
                                <th>Jumlah Item</th>
                                <th>Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($collections as $col)
                                @php
                                    $previewMicro = $col->microorganisms->first();
                                    $previewImg = $previewMicro?->photo_3d_url;
                                    $microPayload = $col->microorganisms->map(function ($m) {
                                        return [
                                            'id'             => $m->id,
                                            'name'           => $m->name,
                                            'code'           => $m->code,
                                            'category'       => $m->category,
                                            'marker_key'     => $m->marker_key,
                                            'classification' => $m->classification,
                                            'summary'        => $m->summary,
                                            'morphology'     => $m->morphology,
                                            'role_or_impact' => $m->role_or_impact,
                                            'photo_url'      => $m->photo_3d_url,
                                        ];
                                    })->values();
                                @endphp
                                <tr>
                                    <td>
                                        <button
                                            type="button"
                                            title="Klik untuk melihat deskripsi mikroorganisme"
                                            onclick='openCollectionMicroModal(@json($col->title), @json($microPayload))'
                                            style="width:46px; height:46px; border-radius:10px; border:1px solid #cbd5e1; background:#f1f5f9; padding:0; overflow:hidden; cursor:pointer; display:flex; align-items:center; justify-content:center;">
                                            @if ($previewImg)
                                                <img src="{{ $previewImg }}" alt="{{ $previewMicro->name }}" style="width:100%; height:100%; object-fit:cover;">
                                            @else
                                                <span style="font-size:10px; font-weight:600; color:#475569; text-align:center; line-height:1.2; padding:2px;">Lihat<br>Info</span>
                                            @endif
                                        </button>
                                    </td>
                                    <td>
                                        <strong>{{ $col->title }}</strong>
                                        @if ($col->description)
                                            <div style="font-size:11px; color:#64748b; margin-top:2px;">{{ \Illuminate\Support\Str::limit($col->description, 60) }}</div>
                                        @endif
                                    </td>
                                    <td><code>{{ $col->slug }}</code></td>
                                    <td><span class="pill-badge">{{ $col->microorganisms_count }} item</span></td>
                                    <td>
                                        <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                            <button
                                                type="button"
                                                class="btn-outline-blue"
                                                style="padding:5px 10px; font-size:11px;"
                                                onclick='openEditCollectionModal(@json($col->id), @json($col->title), @json($col->slug), @json($col->description ?? ""))'>
                                                Edit
                                            </button>
                                            <button
                                                type="button"
                                                class="btn-danger-soft"
                                                style="padding:5px 10px; font-size:11px;"
                                                onclick='openDeleteModal(@json(route("admin.collections.destroy", $col)), "Yakin ingin menghapus collection <strong>" + @json($col->title) + "</strong>?")'>
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="color:var(--text-muted);">Belum ada collection 3D.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 3: Item Mikroorganisme (Input & Edit Gambar, Nama, dan Deskripsi dari Web) --}}
        <section id="sec-mikro" class="tab-section">
            <div class="top-bar">
                <div>
                    <h1 class="page-title">Item Mikroorganisme</h1>
                    <p class="page-date">Kelola gambar, nama, dan deskripsi mikroorganisme untuk halaman Collection & pop-up</p>
                </div>
            </div>

            <div class="grid-2">
                <div class="panel-card">
                    <h2 class="panel-title">Tambah Item Mikroorganisme</h2>
                    <p class="panel-desc">Data yang diinput di sini tampil di daftar collection dan pop-up saat diklik</p>
                    <form action="{{ route('admin.microorganisms.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Collection</label>
                            <select name="collection_3d_id" class="form-select" required>
                                <option value="">-- Pilih Collection --</option>
                                @foreach ($collections as $col)
                                    <option value="{{ $col->id }}">{{ $col->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nama Mikroorganisme</label>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: Adenovirus" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Marker Key (Unik untuk AR)</label>
                            <input type="text" name="marker_key" class="form-control" placeholder="Contoh: adenovirus" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Gambar Mikroorganisme</label>
                            <input type="file" name="photo_3d" class="form-control" accept=".png,.jpg,.jpeg,.webp">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Deskripsi / Ringkasan</label>
                            <textarea name="summary" rows="3" class="form-textarea" placeholder="Tulis deskripsi mikroorganisme..."></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Morfologi (Opsional)</label>
                            <textarea name="morphology" rows="2" class="form-textarea" placeholder="Bentuk atau struktur mikroorganisme..."></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Peran / Dampak (Opsional)</label>
                            <textarea name="role_or_impact" rows="2" class="form-textarea" placeholder="Peran atau dampak biologis..."></textarea>
                        </div>
                        <button type="submit" class="btn-solid-blue">Simpan Item</button>
                    </form>
                </div>

                <div class="panel-card">
                    <h2 class="panel-title">Daftar Mikroorganisme</h2>
                    <p class="panel-desc">Total {{ $microorganisms->count() }} item terdaftar</p>
                    <div style="overflow-x:auto;">
                        <table class="data-table">
                            <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Nama & Deskripsi</th>
                                <th>Collection</th>
                                <th>Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($microorganisms as $micro)
                                @php
                                    $singlePayload = [[
                                        'id'             => $micro->id,
                                        'name'           => $micro->name,
                                        'code'           => $micro->code,
                                        'category'       => $micro->category,
                                        'marker_key'     => $micro->marker_key,
                                        'classification' => $micro->classification,
                                        'summary'        => $micro->summary,
                                        'morphology'     => $micro->morphology,
                                        'role_or_impact' => $micro->role_or_impact,
                                        'photo_url'      => $micro->photo_3d_url,
                                    ]];
                                @endphp
                                <tr>
                                    <td>
                                        <button
                                            type="button"
                                            title="Klik untuk melihat deskripsi lengkap"
                                            onclick='openCollectionMicroModal(@json($micro->collection3D->title ?? "Mikroorganisme"), @json($singlePayload))'
                                            style="width:44px; height:44px; border-radius:10px; border:1px solid #cbd5e1; background:#f1f5f9; padding:0; overflow:hidden; cursor:pointer; display:flex; align-items:center; justify-content:center;">
                                            @if ($micro->photo_3d_url)
                                                <img src="{{ $micro->photo_3d_url }}" alt="{{ $micro->name }}" style="width:100%; height:100%; object-fit:cover;">
                                            @else
                                                <span style="font-size:10px; font-weight:600; color:#475569;">Info</span>
                                            @endif
                                        </button>
                                    </td>
                                    <td>
                                        <strong>{{ $micro->name }}</strong>
                                        <div style="font-size:11px; color:#64748b; margin-top:2px;">{{ \Illuminate\Support\Str::limit($micro->summary ?? 'Belum ada deskripsi', 70) }}</div>
                                    </td>
                                    <td><span class="pill-badge">{{ $micro->collection3D->title ?? '-' }}</span></td>
                                    <td>
                                        <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                            <button
                                                type="button"
                                                class="btn-outline-blue"
                                                style="padding:5px 10px; font-size:11px;"
                                                onclick='openEditMicroModal(@json($micro->id), @json($micro->collection_3d_id), @json($micro->name), @json($micro->marker_key), @json($micro->summary ?? ""), @json($micro->morphology ?? ""), @json($micro->role_or_impact ?? ""))'>
                                                Edit
                                            </button>
                                            <button
                                                type="button"
                                                class="btn-danger-soft"
                                                style="padding:5px 10px; font-size:11px;"
                                                onclick='openDeleteModal(@json(route("admin.microorganisms.destroy", $micro)), "Yakin ingin menghapus item <strong>" + @json($micro->name) + "</strong>?")'>
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="color:var(--text-muted);">Belum ada item mikroorganisme.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 4: Akun Pengguna --}}
        <section id="sec-akun" class="tab-section">
            <div class="top-bar">
                <div>
                    <h1 class="page-title">Akun Pengguna</h1>
                    <p class="page-date">Kelola akun pengguna aplikasi MicroWorld AR-Book</p>
                </div>
            </div>

            <div class="grid-2">
                <div class="panel-card">
                    <h2 class="panel-title">Tambah Akun Pengguna</h2>
                    <p class="panel-desc">Daftarkan akun pengguna baru untuk riwayat pemindaian AR</p>
                    <form action="{{ route('admin.users.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" placeholder="Nama pengguna" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="user@example.com" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                        </div>
                        <button type="submit" class="btn-solid-blue">Simpan Pengguna</button>
                    </form>
                </div>

                <div class="panel-card">
                    <h2 class="panel-title">Daftar Akun Pengguna</h2>
                    <p class="panel-desc">Total {{ $users->count() }} akun terdaftar</p>
                    <div style="overflow-x:auto;">
                        <table class="data-table">
                            <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Koleksi</th>
                                <th>Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($users as $usr)
                                <tr>
                                    <td><strong>{{ $usr->name }}</strong></td>
                                    <td>{{ $usr->email }}</td>
                                    <td><span class="pill-badge">{{ $usr->user_collections_count ?? 0 }} scan</span></td>
                                    <td>
                                        <button
                                            type="button"
                                            class="btn-danger-soft"
                                            style="padding:5px 10px; font-size:11px;"
                                            onclick='openDeleteModal(@json(route("admin.users.destroy", $usr)), "Yakin ingin menghapus akun pengguna <strong>" + @json($usr->name) + "</strong>?")'>
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="color:var(--text-muted);">Belum ada akun pengguna.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>

{{-- Modal Deskripsi Mikroorganisme --}}
<div id="microDetailModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.55); z-index:999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:16px; max-width:560px; width:100%; padding:22px; box-shadow:0 20px 40px rgba(15,23,42,0.18);">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; margin-bottom:14px;">
            <div>
                <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:#2563eb; letter-spacing:0.04em;">Deskripsi Mikroorganisme</div>
                <h3 id="microModalCollectionTitle" style="margin:2px 0 0; font-size:18px; font-weight:700; color:#0f172a;"></h3>
            </div>
            <button type="button" onclick="closeMicroDetailModal()" style="border:1px solid #e2e8f0; background:#f8fafc; color:#334155; border-radius:8px; padding:5px 10px; font-size:12px; font-weight:600; cursor:pointer;">Tutup</button>
        </div>

        <div id="microSelectorWrap" style="display:none; margin-bottom:14px;">
            <label for="microSelector" style="display:block; font-size:12px; font-weight:600; color:#334155; margin-bottom:5px;">Pilih Mikroorganisme dalam Collection</label>
            <select id="microSelector" onchange="renderSelectedMicro()" style="width:100%; border:1px solid #cbd5e1; border-radius:8px; padding:8px 10px; font-size:13px;"></select>
        </div>

        <div id="microDetailBody" style="font-size:13px; color:#334155; line-height:1.6;"></div>
    </div>
</div>

{{-- Modal Edit Collection 3D --}}
<div id="editCollectionModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.55); z-index:999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:16px; max-width:440px; width:100%; padding:22px;">
        <h3 style="margin:0 0 12px; font-size:16px; font-weight:700; color:#0f172a;">Edit Collection 3D</h3>
        <form id="editCollectionForm" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Judul Collection</label>
                <input type="text" id="editColTitle" name="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Slug</label>
                <input type="text" id="editColSlug" name="slug" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea id="editColDesc" name="description" rows="3" class="form-textarea"></textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:14px;">
                <button type="button" class="btn-outline-blue" onclick="closeEditCollectionModal()">Batal</button>
                <button type="submit" class="btn-solid-blue">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Mikroorganisme --}}
<div id="editMicroModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.55); z-index:999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:16px; max-width:480px; width:100%; padding:22px; max-height:90vh; overflow-y:auto;">
        <h3 style="margin:0 0 12px; font-size:16px; font-weight:700; color:#0f172a;">Edit Item Mikroorganisme</h3>
        <form id="editMicroForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Collection</label>
                <select id="editMicroColId" name="collection_3d_id" class="form-select" required>
                    @foreach ($collections as $col)
                        <option value="{{ $col->id }}">{{ $col->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Nama Mikroorganisme</label>
                <input type="text" id="editMicroName" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Marker Key</label>
                <input type="text" id="editMicroMarker" name="marker_key" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Ganti Gambar (Opsional)</label>
                <input type="file" name="photo_3d" class="form-control" accept=".png,.jpg,.jpeg,.webp">
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi / Ringkasan</label>
                <textarea id="editMicroSummary" name="summary" rows="3" class="form-textarea"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Morfologi</label>
                <textarea id="editMicroMorphology" name="morphology" rows="2" class="form-textarea"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Peran / Dampak</label>
                <textarea id="editMicroRole" name="role_or_impact" rows="2" class="form-textarea"></textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:14px;">
                <button type="button" class="btn-outline-blue" onclick="closeEditMicroModal()">Batal</button>
                <button type="submit" class="btn-solid-blue">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Konfirmasi Hapus --}}
<div id="deleteConfirmModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.55); z-index:999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:16px; max-width:400px; width:100%; padding:22px;">
        <h3 style="margin:0 0 8px; font-size:16px; font-weight:700; color:#0f172a;">Konfirmasi Hapus</h3>
        <p id="deleteConfirmText" style="margin:0 0 18px; font-size:13px; color:#64748b;"></p>
        <form id="deleteConfirmForm" method="POST" style="display:flex; justify-content:flex-end; gap:8px;">
            @csrf
            @method('DELETE')
            <button type="button" class="btn-outline-blue" onclick="closeDeleteModal()">Batal</button>
            <button type="submit" class="btn-danger-soft">Ya, Hapus</button>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('.nav-item[data-tab]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetTab = btn.getAttribute('data-tab');

            document.querySelectorAll('.nav-item[data-tab]').forEach((el) => el.classList.remove('active'));
            btn.classList.add('active');

            document.querySelectorAll('.tab-section').forEach((sec) => sec.classList.remove('active'));
            const activeSection = document.getElementById(`sec-${targetTab}`);
            if (activeSection) {
                activeSection.classList.add('active');
            }
        });
    });

    let currentMicroList = [];

    function openCollectionMicroModal(collectionTitle, microList) {
        currentMicroList = Array.isArray(microList) ? microList : [];
        document.getElementById('microModalCollectionTitle').textContent = collectionTitle;

        const selectorWrap = document.getElementById('microSelectorWrap');
        const selector = document.getElementById('microSelector');

        if (currentMicroList.length > 1) {
            selector.innerHTML = '';
            currentMicroList.forEach((item, idx) => {
                const opt = document.createElement('option');
                opt.value = idx;
                opt.textContent = `${item.name}${item.category ? ' (' + item.category + ')' : ''}`;
                selector.appendChild(opt);
            });
            selector.value = '0';
            selectorWrap.style.display = 'block';
        } else {
            selectorWrap.style.display = 'none';
        }

        renderSelectedMicro();
        document.getElementById('microDetailModal').style.display = 'flex';
    }

    function renderSelectedMicro() {
        const body = document.getElementById('microDetailBody');
        const selector = document.getElementById('microSelector');
        const idx = selector && selector.value !== '' ? parseInt(selector.value, 10) : 0;
        const micro = currentMicroList[idx];

        if (!micro) {
            body.innerHTML = `<div style="padding:14px; background:#f8fafc; border:1px dashed #cbd5e1; border-radius:10px; color:#64748b;">Belum ada data mikroorganisme yang terhubung pada collection ini.</div>`;
            return;
        }

        const imgHtml = micro.photo_url
            ? `<img src="${micro.photo_url}" alt="${micro.name}" style="width:96px; height:96px; object-fit:cover; border-radius:12px; border:1px solid #e2e8f0; flex-shrink:0;">`
            : `<div style="width:96px; height:96px; border-radius:12px; background:#eff6ff; color:#1d4ed8; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:12px; flex-shrink:0;">AR Item</div>`;

        body.innerHTML = `
            <div style="display:flex; gap:14px; align-items:flex-start; margin-bottom:14px;">
                ${imgHtml}
                <div>
                    <h4 style="margin:0 0 4px; font-size:16px; font-weight:700; color:#0f172a;">${micro.name}</h4>
                    <div style="font-size:12px; color:#64748b;">
                        ${micro.category ? `<span>Kategori: <strong>${micro.category}</strong></span>` : ''}
                        ${micro.marker_key ? ` • <span>Marker: <code>${micro.marker_key}</code></span>` : ''}
                    </div>
                </div>
            </div>

            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:12px 14px; margin-bottom:10px;">
                <div style="font-size:11px; font-weight:700; color:#0f172a; text-transform:uppercase; margin-bottom:4px;">Deskripsi / Ringkasan</div>
                <div>${micro.summary || 'Belum ada deskripsi ringkas.'}</div>
            </div>

            ${micro.morphology ? `
            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:12px 14px; margin-bottom:10px;">
                <div style="font-size:11px; font-weight:700; color:#0f172a; text-transform:uppercase; margin-bottom:4px;">Morfologi</div>
                <div>${micro.morphology}</div>
            </div>` : ''}

            ${micro.role_or_impact ? `
            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:12px 14px;">
                <div style="font-size:11px; font-weight:700; color:#0f172a; text-transform:uppercase; margin-bottom:4px;">Peran / Dampak</div>
                <div>${micro.role_or_impact}</div>
            </div>` : ''}
        `;
    }

    function closeMicroDetailModal() {
        document.getElementById('microDetailModal').style.display = 'none';
    }

    function openEditCollectionModal(id, title, slug, description) {
        document.getElementById('editCollectionForm').action = `/admin/collections/${id}`;
        document.getElementById('editColTitle').value = title || '';
        document.getElementById('editColSlug').value = slug || '';
        document.getElementById('editColDesc').value = description || '';
        document.getElementById('editCollectionModal').style.display = 'flex';
    }

    function closeEditCollectionModal() {
        document.getElementById('editCollectionModal').style.display = 'none';
    }

    function openEditMicroModal(id, colId, name, markerKey, summary, morphology, roleOrImpact) {
        document.getElementById('editMicroForm').action = `/admin/microorganisms/${id}`;
        document.getElementById('editMicroColId').value = colId || '';
        document.getElementById('editMicroName').value = name || '';
        document.getElementById('editMicroMarker').value = markerKey || '';
        document.getElementById('editMicroSummary').value = summary || '';
        document.getElementById('editMicroMorphology').value = morphology || '';
        document.getElementById('editMicroRole').value = roleOrImpact || '';
        document.getElementById('editMicroModal').style.display = 'flex';
    }

    function closeEditMicroModal() {
        document.getElementById('editMicroModal').style.display = 'none';
    }

    function openDeleteModal(actionUrl, messageHtml) {
        document.getElementById('deleteConfirmForm').action = actionUrl;
        document.getElementById('deleteConfirmText').innerHTML = messageHtml;
        document.getElementById('deleteConfirmModal').style.display = 'flex';
    }

    function closeDeleteModal() {
        document.getElementById('deleteConfirmModal').style.display = 'none';
    }
</script>
</body>
</html>