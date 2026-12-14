<?php

namespace App\Http\Controllers;

use App\Models\Collection3D;
use App\Models\Microorganism;
use App\Models\User;
use App\Models\UserCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        $collections = Collection3D::withCount('microorganisms')
            ->with(['microorganisms' => function ($query) {
                $query->orderBy('name');
            }])
            ->orderBy('title')
            ->get();

        $microorganisms = Microorganism::with('collection3D')
            ->orderBy('name')
            ->get();

        $users = User::withCount('userCollections')
            ->orderByDesc('id')
            ->get();

        $totalScans = UserCollection::sum('scan_count');
        $completedScans = UserCollection::where('is_completed', true)->count();
        $recentLogs = UserCollection::with(['user', 'microorganism.collection3D'])
            ->orderByDesc('last_scanned_at')
            ->limit(15)
            ->get();

        return view('admin.dashboard', compact(
            'collections',
            'microorganisms',
            'users',
            'totalScans',
            'completedScans',
            'recentLogs'
        ));
    }

    public function storeCollection(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:120'],
            'slug'        => ['nullable', 'string', 'max:140', 'unique:collections_3d,slug'],
            'description' => ['nullable', 'string'],
        ]);

        $slug = $data['slug'] ? Str::slug($data['slug']) : Str::slug($data['title']);
        if ($slug === '') {
            $slug = 'collection-' . Str::lower(Str::random(6));
        }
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

    public function updateCollection(Request $request, Collection3D $collection)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:120'],
            'slug'        => ['nullable', 'string', 'max:140', 'unique:collections_3d,slug,' . $collection->id],
            'description' => ['nullable', 'string'],
        ]);

        $slug = $data['slug'] ? Str::slug($data['slug']) : Str::slug($data['title']);
        if ($slug === '') {
            $slug = $collection->slug;
        }
        if (Collection3D::where('slug', $slug)->where('id', '!=', $collection->id)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        $collection->update([
            'title'       => $data['title'],
            'slug'        => $slug,
            'description' => $data['description'] ?? null,
        ]);

        return back()->with('success', 'Collection 3D "' . $collection->title . '" berhasil diperbarui.');
    }

    public function destroyCollection(Collection3D $collection)
    {
        $title = $collection->title;
        $collection->delete();

        return back()->with('success', 'Collection 3D "' . $title . '" berhasil dihapus.');
    }

    public function storeMicroorganism(Request $request)
    {
        $data = $request->validate([
            'collection_3d_id' => ['required', 'exists:collections_3d,id'],
            'name'             => ['required', 'string', 'max:150'],
            'category'         => ['nullable', 'string', 'max:100'],
            'marker_key'       => ['required', 'string', 'max:150', 'unique:microorganisms,marker_key'],
            'summary'          => ['nullable', 'string'],
            'morphology'       => ['nullable', 'string'],
            'classification'   => ['nullable', 'string', 'max:150'],
            'role_or_impact'   => ['nullable', 'string'],
            'photo_3d'         => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo_3d')) {
            $photoPath = $request->file('photo_3d')->store('microorganisms', 'public');
        }

        $colTitle = Collection3D::find($data['collection_3d_id'])?->title ?? 'Umum';

        Microorganism::create([
            'collection_3d_id' => $data['collection_3d_id'],
            'name'             => $data['name'],
            'category'         => $data['category'] ?? $colTitle,
            'marker_key'       => $data['marker_key'],
            'summary'          => $data['summary'] ?? null,
            'morphology'       => $data['morphology'] ?? null,
            'classification'   => $data['classification'] ?? null,
            'role_or_impact'   => $data['role_or_impact'] ?? null,
            'photo_3d_path'    => $photoPath,
        ]);

        return back()->with('success', 'Item mikroorganisme "' . $data['name'] . '" berhasil disimpan.');
    }

    public function updateMicroorganism(Request $request, Microorganism $microorganism)
    {
        $data = $request->validate([
            'collection_3d_id' => ['required', 'exists:collections_3d,id'],
            'name'             => ['required', 'string', 'max:150'],
            'category'         => ['nullable', 'string', 'max:100'],
            'marker_key'       => ['required', 'string', 'max:150', 'unique:microorganisms,marker_key,' . $microorganism->id],
            'summary'          => ['nullable', 'string'],
            'morphology'       => ['nullable', 'string'],
            'classification'   => ['nullable', 'string', 'max:150'],
            'role_or_impact'   => ['nullable', 'string'],
            'photo_3d'         => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
        ]);

        $photoPath = $microorganism->photo_3d_path;
        if ($request->hasFile('photo_3d')) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo_3d')->store('microorganisms', 'public');
        }

        $colTitle = Collection3D::find($data['collection_3d_id'])?->title ?? 'Umum';

        $microorganism->update([
            'collection_3d_id' => $data['collection_3d_id'],
            'name'             => $data['name'],
            'category'         => $data['category'] ?? $colTitle,
            'marker_key'       => $data['marker_key'],
            'summary'          => $data['summary'] ?? null,
            'morphology'       => $data['morphology'] ?? null,
            'classification'   => $data['classification'] ?? null,
            'role_or_impact'   => $data['role_or_impact'] ?? null,
            'photo_3d_path'    => $photoPath,
        ]);

        return back()->with('success', 'Data & deskripsi mikroorganisme "' . $microorganism->name . '" berhasil diperbarui.');
    }

    public function destroyMicroorganism(Microorganism $microorganism)
    {
        if ($microorganism->photo_3d_path) {
            Storage::disk('public')->delete($microorganism->photo_3d_path);
        }

        $name = $microorganism->name;
        $microorganism->delete();

        return back()->with('success', 'Item mikroorganisme "' . $name . '" berhasil dihapus.');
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
            'password' => bcrypt($data['password']),
        ]);

        return back()->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function destroyUser(User $user)
    {
        $name = $user->name;
        $user->delete();

        return back()->with('success', 'Akun pengguna "' . $name . '" berhasil dihapus.');
    }
}