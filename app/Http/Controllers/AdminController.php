<?php

namespace App\Http\Controllers;

use App\Models\Collection3D;
use App\Models\Microorganism;
use App\Models\User;
use App\Models\UserCollection;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        $collections = Collection3D::withCount('microorganisms')->latest()->get();
        $microorganisms = Microorganism::with('collection3D')
            ->withCount('userCollections')
            ->latest()
            ->get();
        $users = User::withCount('userCollections')->latest()->get();

        $totalMicroorganisms = max($microorganisms->count(), 1);
        $unlockedCardsTotal = (int) UserCollection::sum('scan_count');
        $activeUsers7d = UserCollection::where('last_scanned_at', '>=', now()->subDays(7))
            ->distinct('user_id')
            ->count('user_id');
        $scans7d = (int) UserCollection::where('last_scanned_at', '>=', now()->subDays(7))
            ->sum('scan_count');

        // Aktivitas 30 hari terakhir
        $labels30d = [];
        $scanSeries30d = [];
        $userSeries30d = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels30d[] = $date->translatedFormat('j M');
            $scanSeries30d[] = (int) UserCollection::whereDate('last_scanned_at', $date)->sum('scan_count');
            $userSeries30d[] = (int) User::whereDate('created_at', $date)->count();
        }

        // Sebaran kelengkapan koleksi per pengguna
        $completionBuckets = [
            'belum_mulai' => 0,
            'low_1_25' => 0,
            'mid_26_50' => 0,
            'high_51_99' => 0,
            'lengkap' => 0,
        ];

        foreach ($users as $u) {
            $discoveredCount = UserCollection::where('user_id', $u->id)
                ->where('is_completed', true)
                ->distinct('microorganism_id')
                ->count('microorganism_id');

            $pct = $microorganisms->count() > 0
                ? ($discoveredCount / $microorganisms->count()) * 100
                : 0;

            if ($discoveredCount === 0) {
                $completionBuckets['belum_mulai']++;
            } elseif ($pct <= 25) {
                $completionBuckets['low_1_25']++;
            } elseif ($pct <= 50) {
                $completionBuckets['mid_26_50']++;
            } elseif ($pct < 100) {
                $completionBuckets['high_51_99']++;
            } else {
                $completionBuckets['lengkap']++;
            }
        }

        $topMicroorganisms = $microorganisms
            ->sortByDesc('user_collections_count')
            ->take(5)
            ->values();

        $recentActivities = UserCollection::with(['user', 'microorganism.collection3D'])
            ->latest('last_scanned_at')
            ->take(6)
            ->get();

        $todayLabel = Carbon::now()->locale('id')->translatedFormat('l, j F Y');

        return view('admin.dashboard', compact(
            'collections',
            'microorganisms',
            'users',
            'totalMicroorganisms',
            'unlockedCardsTotal',
            'activeUsers7d',
            'scans7d',
            'labels30d',
            'scanSeries30d',
            'userSeries30d',
            'completionBuckets',
            'topMicroorganisms',
            'recentActivities',
            'todayLabel'
        ));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function destroyUser(User $user)
    {
        $user->delete();

        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }

    public function storeCollection(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:120'],
            'slug'        => ['nullable', 'string', 'max:140', 'unique:collections_3d,slug'],
            'description' => ['nullable', 'string'],
        ]);

        $slug = $data['slug'] ?: Str::slug($data['title']);
        if (Collection3D::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        Collection3D::create([
            'title'       => $data['title'],
            'slug'        => $slug,
            'description' => $data['description'] ?? null,
        ]);

        return back()->with('success', 'Collection 3D berhasil ditambahkan.');
    }

    public function storeMicroorganism(Request $request)
    {
        $data = $request->validate([
            'collection_3d_id' => ['required', 'exists:collections_3d,id'],
            'code'             => ['nullable', 'string', 'max:50'],
            'name'             => ['required', 'string', 'max:150'],
            'category'         => ['required', 'string', 'max:100'],
            'marker_key'       => ['required', 'string', 'max:150', 'unique:microorganisms,marker_key'],
            'summary'          => ['nullable', 'string'],
            'morphology'       => ['nullable', 'string'],
            'classification'   => ['nullable', 'string', 'max:150'],
            'role_or_impact'   => ['nullable', 'string'],
            'exp_reward'       => ['nullable', 'integer', 'min:0', 'max:10000'],
            'photo_3d'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo_3d')) {
            $photoPath = $request->file('photo_3d')->store('microorganisms', 'public');
        }

        Microorganism::create([
            'collection_3d_id' => $data['collection_3d_id'],
            'code'             => $data['code'] ?? null,
            'name'             => $data['name'],
            'category'         => $data['category'],
            'marker_key'       => $data['marker_key'],
            'summary'          => $data['summary'] ?? null,
            'morphology'       => $data['morphology'] ?? null,
            'classification'   => $data['classification'] ?? null,
            'role_or_impact'   => $data['role_or_impact'] ?? null,
            'photo_3d_path'    => $photoPath,
            'exp_reward'       => $data['exp_reward'] ?? 25,
        ]);

        return back()->with('success', 'Item mikroorganisme dan foto 3D berhasil disimpan.');
    }

    public function destroyMicroorganism(Microorganism $microorganism)
    {
        if ($microorganism->photo_3d_path) {
            Storage::disk('public')->delete($microorganism->photo_3d_path);
        }

        $microorganism->delete();

        return back()->with('success', 'Item mikroorganisme berhasil dihapus.');
    }
}