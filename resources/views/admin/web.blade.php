<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Web — MicroWorld</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen p-6">
  <div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Edit Konten Web</h1>
      <div class="space-x-4 text-sm">
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">Ringkasan</a>
        <a href="{{ route('admin.gallery.index') }}" class="text-blue-600 hover:underline">Galeri</a>
        <a href="{{ route('web.home') }}" class="text-slate-600 hover:underline">Lihat Web</a>
      </div>
    </div>

    @if(session('status'))
      <div class="p-3 rounded bg-emerald-100 text-emerald-800 text-sm">{{ session('status') }}</div>
    @endif

    <form action="{{ route('admin.web.update') }}" method="POST" class="bg-white p-6 rounded-xl shadow space-y-4">
      @csrf @method('PUT')
      <div>
        <label class="block text-sm font-medium mb-1">Hero Badge</label>
        <input type="text" name="hero_badge" value="{{ old('hero_badge', $setting->hero_badge) }}" class="w-full border rounded px-3 py-2" required />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Hero Title</label>
        <input type="text" name="hero_title" value="{{ old('hero_title', $setting->hero_title) }}" class="w-full border rounded px-3 py-2" required />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Hero Subtitle</label>
        <textarea name="hero_subtitle" rows="2" class="w-full border rounded px-3 py-2">{{ old('hero_subtitle', $setting->hero_subtitle) }}</textarea>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">URL Download APK</label>
        <input type="url" name="download_url" value="{{ old('download_url', $setting->download_url) }}" class="w-full border rounded px-3 py-2" />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Penjelasan Aplikasi</label>
        <textarea name="about_text" rows="4" class="w-full border rounded px-3 py-2">{{ old('about_text', $setting->about_text) }}</textarea>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Cara Install</label>
        <textarea name="install_guide" rows="3" class="w-full border rounded px-3 py-2">{{ old('install_guide', $setting->install_guide) }}</textarea>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Cara Menggunakan</label>
        <textarea name="usage_guide" rows="3" class="w-full border rounded px-3 py-2">{{ old('usage_guide', $setting->usage_guide) }}</textarea>
      </div>
      <button class="bg-blue-600 text-white px-5 py-2 rounded font-semibold">Simpan Perubahan Web</button>
    </form>
  </div>
</body>
</html>
