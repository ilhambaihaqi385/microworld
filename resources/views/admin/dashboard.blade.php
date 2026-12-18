<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard — MicroWorld</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex">
  <!-- Sidebar -->
  <aside class="w-64 bg-slate-900 text-slate-100 flex flex-col min-h-screen">
    <div class="p-5 border-b border-slate-800 flex items-center gap-3">
      <div class="w-9 h-9 rounded-lg bg-blue-600 flex items-center justify-center font-bold">MW</div>
      <div>
        <div class="font-bold leading-tight">MicroWorld</div>
        <div class="text-xs text-slate-400">Admin Panel</div>
      </div>
    </div>

    <nav class="flex-1 p-4 space-y-2 text-sm">
      <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg bg-blue-600 text-white font-medium">
        <span>Ringkasan</span>
      </a>
      <a href="{{ route('admin.gallery.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-200">
        <span>Kelola Galeri (Unity)</span>
        <span class="text-xs bg-slate-800 px-2 py-0.5 rounded-full">{{ $galleryCount }}</span>
      </a>
      <a href="{{ route('admin.web.edit') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-200">
        <span>Kelola Web MicroWorld</span>
        <span class="text-xs bg-slate-800 px-2 py-0.5 rounded-full">{{ $setting ? 1 : 0 }}</span>
      </a>
      <a href="#akun-unity" class="flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-200">
        <span>Kelola Login Unity</span>
        <span class="text-xs bg-slate-800 px-2 py-0.5 rounded-full">{{ $userCount }}</span>
      </a>
      <div class="pt-4 border-t border-slate-800">
        <a href="{{ route('web.home') }}" target="_blank" class="block px-3 py-2 rounded-lg hover:bg-slate-800 text-slate-400">
          Lihat Web Publik ↗
        </a>
      </div>
    </nav>

    <div class="p-4 border-t border-slate-800 text-sm">
      <div class="text-xs text-slate-400">MASUK SEBAGAI</div>
      <div class="font-semibold mb-3">{{ auth()->user()->name ?? 'Admin' }}</div>
      <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button class="w-full py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200">Keluar</button>
      </form>
    </div>
  </aside>

  <!-- Main -->
  <main class="flex-1 p-8 space-y-6">
    @if(session('status'))
      <div class="p-3 rounded-lg bg-blue-50 border border-blue-200 text-blue-700 text-sm">{{ session('status') }}</div>
    @endif
    @if($errors->any())
      <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
        @foreach($errors->all() as $err) <div>• {{ $err }}</div> @endforeach
      </div>
    @endif

    <div>
      <h1 class="text-2xl font-bold">Ringkasan Admin</h1>
      <p class="text-sm text-slate-500">Kelola Galeri Unity, Web MicroWorld, dan Akun Login Unity</p>
    </div>

    <!-- 3 Kartu Utama -->
    <div class="grid md:grid-cols-3 gap-4">
      <a href="{{ route('admin.gallery.index') }}" class="bg-white p-5 rounded-xl border border-slate-200 hover:border-blue-400 transition">
        <div class="text-xs text-slate-500">Galeri Unity</div>
        <div class="text-3xl font-bold mt-1">{{ $galleryCount }}</div>
        <div class="text-xs text-blue-600 mt-2">Kelola item & model 3D →</div>
      </a>
      <a href="{{ route('admin.web.edit') }}" class="bg-white p-5 rounded-xl border border-slate-200 hover:border-blue-400 transition">
        <div class="text-xs text-slate-500">Web MicroWorld</div>
        <div class="text-3xl font-bold mt-1">{{ $setting ? 'Aktif' : 'Kosong' }}</div>
        <div class="text-xs text-blue-600 mt-2">Edit halaman pengenalan →</div>
      </a>
      <a href="#akun-unity" class="bg-white p-5 rounded-xl border border-slate-200 hover:border-blue-400 transition">
        <div class="text-xs text-slate-500">Akun Login Unity</div>
        <div class="text-3xl font-bold mt-1">{{ $userCount }}</div>
        <div class="text-xs text-blue-600 mt-2">Kelola user & register →</div>
      </a>
    </div>

    <!-- Bagian 3: Kelola Login Unity -->
    <section id="akun-unity" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
      <h2 class="text-lg font-bold">Kelola Login Unity (Akun Pengguna)</h2>

      <form action="{{ route('admin.users.store') }}" method="POST" class="grid md:grid-cols-4 gap-3">
        @csrf
        <input type="text" name="name" placeholder="Nama / Username" class="border rounded-lg px-3 py-2 text-sm" required />
        <input type="email" name="email" placeholder="Email" class="border rounded-lg px-3 py-2 text-sm" required />
        <input type="password" name="password" placeholder="Password (min 6)" class="border rounded-lg px-3 py-2 text-sm" required />
        <button class="bg-blue-600 hover:bg-blue-500 text-white rounded-lg px-4 py-2 text-sm font-semibold">Tambah Akun</button>
      </form>

      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="bg-slate-50 border-y text-slate-500 text-xs uppercase">
            <tr>
              <th class="p-3">Nama</th>
              <th class="p-3">Email</th>
              <th class="p-3">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($users as $user)
              <tr class="border-b">
                <td class="p-3 font-medium">{{ $user->name }}</td>
                <td class="p-3 text-slate-600">{{ $user->email }}</td>
                <td class="p-3">
                  @if(auth()->id() !== $user->id)
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus akun ini?')">
                      @csrf @method('DELETE')
                      <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                  @else
                    <span class="text-xs text-slate-400">Sedang login</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="3" class="p-4 text-slate-500">Belum ada akun pengguna.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>