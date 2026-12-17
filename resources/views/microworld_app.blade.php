<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $portal['app_name'] ?? 'MicroWorld AR' }} — Penjelasan &amp; Unduh Aplikasi</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #0f0a1f;
      --surface: #1b1336;
      --card: #24194a;
      --primary: #7c3aed;
      --accent: #38bdf8;
      --text: #f8fafc;
      --muted: #cbd5e1;
      --border: rgba(255, 255, 255, 0.1);
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      background: radial-gradient(circle at top right, #2e1065 0%, var(--bg) 45%);
      color: var(--text);
      line-height: 1.6;
      min-height: 100vh;
    }
    a { color: inherit; text-decoration: none; }
    .container { max-width: 1120px; margin: 0 auto; padding: 0 24px; }
    header {
      padding: 20px 0;
      border-bottom: 1px solid var(--border);
      background: rgba(15, 10, 31, 0.75);
      backdrop-filter: blur(12px);
      position: sticky;
      top: 0;
      z-index: 50;
    }
    nav { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
    .brand { font-size: 1.35rem; font-weight: 800; letter-spacing: -0.02em; }
    .brand span { color: var(--accent); }
    .nav-links { display: flex; gap: 22px; font-size: 0.94rem; color: var(--muted); align-items: center; flex-wrap: wrap; }
    .nav-links a:hover { color: var(--text); }
    .hero { padding: 76px 0 48px; text-align: center; }
    .badge {
      display: inline-block;
      padding: 6px 14px;
      border-radius: 999px;
      background: rgba(56, 189, 248, 0.15);
      color: var(--accent);
      font-size: 0.85rem;
      font-weight: 600;
      margin-bottom: 18px;
      border: 1px solid rgba(56, 189, 248, 0.3);
    }
    h1 {
      font-size: clamp(2.1rem, 5vw, 3.3rem);
      font-weight: 800;
      line-height: 1.15;
      margin-bottom: 18px;
    }
    .hero p {
      max-width: 720px;
      margin: 0 auto 30px;
      color: var(--muted);
      font-size: 1.06rem;
    }
    .btn-group { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
    .btn {
      padding: 12px 24px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 0.95rem;
      transition: transform 0.15s ease, opacity 0.15s ease;
      display: inline-block;
      cursor: pointer;
      border: none;
    }
    .btn:hover { transform: translateY(-2px); opacity: 0.95; }
    .btn-primary {
      background: linear-gradient(135deg, var(--primary), #4f46e5);
      color: #fff;
    }
    .btn-secondary {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid var(--border);
      color: var(--text);
    }
    section { padding: 50px 0; }
    .section-title {
      text-align: center;
      font-size: 1.85rem;
      font-weight: 800;
      margin-bottom: 12px;
    }
    .section-sub {
      text-align: center;
      color: var(--muted);
      margin-bottom: 32px;
      max-width: 700px;
      margin-left: auto;
      margin-right: auto;
    }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
    }
    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 24px;
    }
    .card h3 { font-size: 1.12rem; margin-bottom: 10px; color: var(--accent); }
    .card p { color: var(--muted); font-size: 0.95rem; }
    .step-list {
      display: flex;
      flex-direction: column;
      gap: 12px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 18px;
      padding: 24px;
    }
    .step-item {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 14px 18px;
      color: var(--text);
      font-size: 0.96rem;
    }
    .download-box {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 28px;
      display: flex;
      flex-direction: column;
      gap: 14px;
    }
    .download-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 16px 20px;
      flex-wrap: wrap;
    }
    .download-meta { font-size: 0.85rem; color: var(--muted); }
    .empty-state { text-align: center; color: var(--muted); padding: 18px; }
    footer {
      border-top: 1px solid var(--border);
      padding: 26px 0;
      text-align: center;
      color: var(--muted);
      font-size: 0.9rem;
      margin-top: 32px;
    }
  </style>
</head>
<body>
  <header>
    <div class="container">
      <nav>
        <div class="brand"><a href="{{ url('/aplikasi-microworld') }}">{{ $portal['app_name'] ?? 'MicroWorld' }}<span>AR</span></a></div>
        <div class="nav-links">
          <a href="{{ url('/aplikasi-microworld') }}#penjelasan">Penjelasan</a>
          <a href="{{ url('/aplikasi-microworld') }}#cara-install">Cara Install</a>
          <a href="{{ url('/aplikasi-microworld') }}#cara-menggunakan">Cara Menggunakan</a>
          <a href="{{ url('/aplikasi-microworld') }}#download-aplikasi">Download Aplikasi</a>
        </div>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero container">
      <div class="badge">{{ $portal['badge_text'] ?? 'Aplikasi AR Edukasi Mikroorganisme' }}</div>
      <h1>{{ $portal['headline'] ?? 'MicroWorld AR — Aplikasi 3D Interaktif Mikroorganisme' }}</h1>
      <p>{{ $portal['description'] ?? 'Aplikasi mobile berbasis Unity & Vuforia yang dipadukan dengan buku interaktif 48 halaman dan 24 marker QR Code untuk memudahkan mempelajari morfologi bakteri, virus, jamur, dan parasit dalam tampilan 3D.' }}</p>
      <div class="btn-group">
        @if ($primaryFile)
          <a href="{{ route('aplikasi-microworld.download', ['filename' => $primaryFile]) }}" class="btn btn-primary">Download Aplikasi</a>
        @else
          <a href="{{ url('/aplikasi-microworld') }}#download-aplikasi" class="btn btn-primary">Download Aplikasi</a>
        @endif
        <a href="{{ url('/aplikasi-microworld') }}#penjelasan" class="btn btn-secondary">Penjelasan Aplikasi</a>
      </div>
    </section>

    <section id="penjelasan" class="container">
      <h2 class="section-title">Penjelasan Aplikasi</h2>
      <p class="section-sub">{{ $portal['explanation'] ?? 'MicroWorld AR dirancang agar proses belajar struktur mikroorganisme menjadi lebih mudah dan visual. Pengguna dapat memindai marker QR Code pada buku untuk memunculkan model 3D secara langsung dan mempelajari detailnya.' }}</p>
      <div class="grid">
        <div class="card">
          <h3>Scan Marker QR Code AR</h3>
          <p>Arahkan kamera aplikasi ke marker QR Code pada buku 48 halaman untuk melihat objek 3D mikroorganisme secara langsung.</p>
        </div>
        <div class="card">
          <h3>Model 3D Interaktif</h3>
          <p>Pelajari bentuk dan struktur mikroorganisme (bakteri, virus, jamur, dan parasit) secara visual dalam tampilan 3D.</p>
        </div>
        <div class="card">
          <h3>Pembelajaran Lebih Mudah</h3>
          <p>Membantu memahami struktur mikroorganisme secara lebih jelas dan interaktif.</p>
        </div>
      </div>
    </section>

    <section id="cara-install" class="container">
      <h2 class="section-title">Cara Install Aplikasi</h2>
      <p class="section-sub">Langkah-langkah mengunduh dan memasang aplikasi MicroWorld AR di perangkat.</p>
      <div class="step-list">
        @foreach ($portal['install_steps'] as $step)
          <div class="step-item">{{ $step }}</div>
        @endforeach
      </div>
    </section>

    <section id="cara-menggunakan" class="container">
      <h2 class="section-title">Cara Menggunakan Aplikasi</h2>
      <p class="section-sub">Panduan masuk ke aplikasi, melakukan scan marker QR Code, hingga mempelajari model 3D.</p>
      <div class="step-list">
        @foreach ($portal['usage_steps'] as $step)
          <div class="step-item">{{ $step }}</div>
        @endforeach
      </div>
    </section>

    <section id="download-aplikasi" class="container">
      <h2 class="section-title">Download Aplikasi</h2>
      <p class="section-sub">Klik tombol Download Aplikasi untuk langsung mengunduh file aplikasi dari <code>public/aplikasi</code>.</p>
      <div class="download-box">
        @if (count($files) > 0)
          @foreach ($files as $file)
            <div class="download-item">
              <div>
                <strong>{{ $file['name'] }}</strong>
                <div class="download-meta">Ukuran: {{ $file['size'] }}</div>
              </div>
              <a href="{{ route('aplikasi-microworld.download', ['filename' => $file['name']]) }}" class="btn btn-primary">Download Aplikasi</a>
            </div>
          @endforeach
        @else
          <div class="empty-state">
            File aplikasi belum tersedia di folder <code>public/aplikasi</code>.
          </div>
        @endif
      </div>
    </section>
  </main>

  <footer>
    <div class="container">
      &copy; 2026 {{ $portal['app_name'] ?? 'MicroWorld AR' }} — Kelompok 14, Teknologi Rekayasa Multimedia, Telkom University.
    </div>
  </footer>
</body>
</html>