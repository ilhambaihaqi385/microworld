<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Galeri — MicroWorld</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen p-6">
  <div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Kelola Galeri</h1>
      <div class="space-x-4 text-sm">
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">Ringkasan</a>
        <a href="{{ route('admin.web.edit') }}" class="text-blue-600 hover:underline">Edit Web</a>
        <a href="{{ route('web.home') }}" class="text-slate-600 hover:underline">Lihat Web</a>
      </div>
    </div>

    @if(session('status'))
      <div class="p-3 rounded bg-emerald-100 text-emerald-800 text-sm">{{ session('status') }}</div>
    @endif

    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-5 rounded-xl shadow space-y-3">
      @csrf
      <h2 class="font-semibold">Tambah Item Galeri</h2>
      <div class="grid md:grid-cols-3 gap-3">
        <input type="text" name="title" placeholder="Judul / Nama" class="border rounded px-3 py-2" required />
        <input type="text" name="category" placeholder="Kategori (mis. Bakteri, Virus)" class="border rounded px-3 py-2" />
        <input type="number" name="sort_order" placeholder="Urutan (0)" value="0" class="border rounded px-3 py-2" />
      </div>
      <textarea name="description" rows="2" placeholder="Deskripsi" class="w-full border rounded px-3 py-2"></textarea>
      <div class="grid md:grid-cols-2 gap-3 text-sm">
        <div><label class="block mb-1">Gambar</label><input type="file" name="image" accept="image/*" /></div>
        <div><label class="block mb-1">Model 3D (.glb)</label><input type="file" name="model_3d" /></div>
      </div>
      <button class="bg-blue-600 text-white px-4 py-2 rounded font-semibold">Simpan Galeri</button>
    </form>

    <div class="bg-white rounded-xl shadow overflow-hidden">
      <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b">
          <tr>
            <th class="p-3">Judul</th>
            <th class="p-3">Kategori</th>
            <th class="p-3">Deskripsi</th>
            <th class="p-3">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($galleries as $item)
            <tr class="border-b">
              <td class="p-3 font-medium">{{ $item->title }}</td>
              <td class="p-3">{{ $item->category }}</td>
              <td class="p-3 text-slate-600">{{ $item->description }}</td>
              <td class="p-3">
                <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
                  @csrf @method('DELETE')
                  <button class="text-red-600 hover:underline">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="p-4 text-slate-500">Belum ada item galeri.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
