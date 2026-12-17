<?php

namespace App\Http\Controllers;

class AppPortalController extends Controller
{
    private string $configPath;
    private string $appFolder;

    public function __construct()
    {
        $this->configPath = storage_path('app/microworld_portal.json');
        $this->appFolder = public_path('aplikasi');

        if (!is_dir($this->appFolder)) {
            mkdir($this->appFolder, 0755, true);
        }
    }

    private function defaultConfig(): array
    {
        return [
            'app_name'    => 'MicroWorld',
            'badge_text'  => 'Aplikasi AR Edukasi Mikroorganisme',
            'headline'    => 'MicroWorld AR — Aplikasi 3D Interaktif Mikroorganisme',
            'description' => 'Aplikasi mobile berbasis Unity & Vuforia yang dipadukan dengan buku interaktif 48 halaman dan 24 marker QR Code untuk memudahkan mempelajari morfologi bakteri, virus, jamur, dan parasit dalam tampilan 3D.',
            'explanation' => 'MicroWorld AR dirancang agar proses belajar struktur mikroorganisme menjadi lebih mudah dan visual. Pengguna dapat memindai marker QR Code pada buku untuk memunculkan model 3D secara langsung dan mempelajari detailnya.',
            'install_steps' => [
                '1. Unduh File Aplikasi: Klik tombol Download Aplikasi untuk mengunduh file installer/paket aplikasi dari folder public/aplikasi.',
                '2. Izinkan Instalasi Perangkat: Jika memasang file APK/installer di perangkat, izinkan instalasi dari sumber browser/file manager sesuai pengaturan perangkat.',
                '3. Instal & Buka Aplikasi: Selesaikan proses instalasi, lalu buka aplikasi MicroWorld AR dan berikan izin akses kamera.',
            ],
            'usage_steps' => [
                '1. Masuk ke Aplikasi: Buka aplikasi MicroWorld AR dan masuk ke menu utama.',
                '2. Scan Marker QR Code (AR): Arahkan kamera ke marker QR Code pada buku 48 halaman untuk memunculkan model 3D mikroorganisme.',
                '3. Pelajari Detail Model 3D: Amati struktur dan informasi mikroorganisme yang tampil setelah pemindaian.',
            ],
        ];
    }

    private function loadConfig(): array
    {
        $defaults = $this->defaultConfig();
        if (!file_exists($this->configPath)) {
            return $defaults;
        }

        $decoded = json_decode(file_get_contents($this->configPath), true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        $merged = array_merge($defaults, $decoded);
        if (!is_array($merged['install_steps']) || count($merged['install_steps']) === 0) {
            $merged['install_steps'] = $defaults['install_steps'];
        }
        if (!is_array($merged['usage_steps']) || count($merged['usage_steps']) === 0) {
            $merged['usage_steps'] = $defaults['usage_steps'];
        }

        return $merged;
    }

    private function formatBytes(int $bytes): string
    {
        return $bytes >= 1048576
            ? number_format($bytes / 1048576, 2) . ' MB'
            : number_format($bytes / 1024, 1) . ' KB';
    }

    private function listFiles(): array
    {
        if (!is_dir($this->appFolder)) {
            return [];
        }

        $items = [];
        foreach (scandir($this->appFolder) as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $full = $this->appFolder . DIRECTORY_SEPARATOR . $entry;
            if (!is_file($full)) {
                continue;
            }
            $items[] = [
                'name' => $entry,
                'size' => $this->formatBytes((int) filesize($full)),
            ];
        }

        return $items;
    }

    public function showUserPage()
    {
        $files = $this->listFiles();
        $primaryFile = $files[0]['name'] ?? null;

        return view('microworld_app', [
            'portal'      => $this->loadConfig(),
            'files'       => $files,
            'primaryFile' => $primaryFile,
        ]);
    }

    public function downloadFile(string $filename)
    {
        $baseName = basename($filename);
        $folderReal = realpath($this->appFolder);
        $target = realpath($this->appFolder . DIRECTORY_SEPARATOR . $baseName);

        if (! $target || ! $folderReal || ! str_starts_with($target, $folderReal) || ! is_file($target)) {
            abort(404, 'File aplikasi tidak ditemukan.');
        }

        return response()->download($target, $baseName);
    }
}