<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $setting->hero_title ?? 'MicroWorld AR' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">
  <header class="border-b border-slate-800 px-6 py-4 flex justify-between items-center max-w-6xl mx-auto">
    <span class="font-bold text-lg text-violet-400">MicroWorldAR</span>
    <nav class="space-x-6 text-sm text-slate-300">
      <a href="#tentang" class="hover:text-white">Penjelasan</a>
      <a href="#galeri" class="hover:text-white">Galeri</a>
      <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Admin</a>
    </nav>
  </header>

  <main class="max-w-6xl mx-auto px-6 py-16">
    <p class="text-xs uppercase tracking-widest text-violet-400 mb-3">
      {{ $setting->hero_badge ?? 'Aplikasi AR Edukasi Mikroorganisme' }}
    </p>
    <h1 class="text-4xl font-extrabold mb-4">
      {{ $setting->hero_title ?? 'MicroWorld AR — Aplikasi 3D Interaktif Mikroorganisme' }}
    </h1>
    <p class="text-slate-400 max-w-2xl mb-8">
      {{ $setting->hero_subtitle ?? 'Eksplorasi morfologi mikroorganisme secara interaktif.' }}
    </p>

    @if(!empty($setting->download_url))
      <a href="{{ $setting->download_url }}" target="_blank" rel="noopener" class="inline-block bg-violet-600 hover:bg-violet-500 px-6 py-3 rounded-lg font-semibold">
        Download Aplikasi
      </a>
    @endif

    <section id="tentang" class="mt-16 border-t border-slate-800 pt-10 grid md:grid-cols-3 gap-8">
      <div>
        <h2 class="text-xl font-bold mb-2">Penjelasan Aplikasi</h2>
        <p class="text-slate-400 text-sm whitespace-pre-line">{{ $setting->about_text ?? 'Belum diisi.' }}</p>
      </div>
      <div>
        <h2 class="text-xl font-bold mb-2">Cara Install</h2>
        <p class="text-slate-400 text-sm whitespace-pre-line">{{ $setting->install_guide ?? 'Belum diisi.' }}</p>
      </div>
      <div>
        <h2 class="text-xl font-bold mb-2">Cara Menggunakan</h2>
        <p class="text-slate-400 text-sm whitespace-pre-line">{{ $setting->usage_guide ?? 'Belum diisi.' }}</p>
      </div>
    </section>

    <section id="galeri" class="mt-16 border-t border-slate-800 pt-10">
      <h2 class="text-2xl font-bold mb-6">Galeri</h2>
      <div class="grid md:grid-cols-3 gap-6">
        @forelse($galleries as $item)
          <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">
            @if($item->image_path)
              <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="w-full h-44 object-cover rounded-lg mb-3" />
            @endif
            <div class="text-xs text-violet-400">{{ $item->category }}</div>
            <h3 class="font-bold text-lg">{{ $item->title }}</h3>
            <p class="text-sm text-slate-400 mt-1">{{ $item->description }}</p>
          </div>
        @empty
          <p class="text-slate-500">Belum ada item galeri.</p>
        @endforelse
      </div>
    </section>
  </main>
</body>
</html>