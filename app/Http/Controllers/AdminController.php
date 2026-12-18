<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\User;
use App\Models\WebSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $setting = WebSetting::first();
        $galleryCount = GalleryItem::count();
        $userCount = User::count();
        $galleries = GalleryItem::orderBy('sort_order')->orderByDesc('id')->get();
        $users = User::orderByDesc('id')->get();

        return view('admin.dashboard', compact('setting', 'galleryCount', 'userCount', 'galleries', 'users'));
    }

    public function gallery()
    {
        $galleries = GalleryItem::orderBy('sort_order')->orderByDesc('id')->get();
        return view('admin.gallery', compact('galleries'));
    }

    public function storeGallery(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:5120',
            'model_3d' => 'nullable|file|max:51200',
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('gallery', 'public');
        }
        if ($request->hasFile('model_3d')) {
            $data['model_3d_path'] = $request->file('model_3d')->store('gallery/models', 'public');
        }

        GalleryItem::create($data);

        return back()->with('status', 'Item galeri ditambahkan.');
    }

    public function updateGallery(Request $request, GalleryItem $gallery)
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:5120',
            'model_3d' => 'nullable|file|max:51200',
        ]);

        if ($request->hasFile('image')) {
            if ($gallery->image_path) {
                Storage::disk('public')->delete($gallery->image_path);
            }
            $data['image_path'] = $request->file('image')->store('gallery', 'public');
        }
        if ($request->hasFile('model_3d')) {
            if ($gallery->model_3d_path) {
                Storage::disk('public')->delete($gallery->model_3d_path);
            }
            $data['model_3d_path'] = $request->file('model_3d')->store('gallery/models', 'public');
        }

        $gallery->update($data);

        return back()->with('status', 'Item galeri diperbarui.');
    }

    public function destroyGallery(GalleryItem $gallery)
    {
        if ($gallery->image_path) {
            Storage::disk('public')->delete($gallery->image_path);
        }
        if ($gallery->model_3d_path) {
            Storage::disk('public')->delete($gallery->model_3d_path);
        }
        $gallery->delete();

        return back()->with('status', 'Item galeri dihapus.');
    }

    public function editWeb()
    {
        $setting = WebSetting::firstOrCreate([]);
        return view('admin.web', compact('setting'));
    }

    public function updateWeb(Request $request)
    {
        $data = $request->validate([
            'hero_badge' => 'required|string|max:150',
            'hero_title' => 'required|string|max:200',
            'hero_subtitle' => 'nullable|string',
            'download_url' => 'nullable|url|max:255',
            'about_text' => 'nullable|string',
            'install_guide' => 'nullable|string',
            'usage_guide' => 'nullable|string',
        ]);

        $setting = WebSetting::firstOrCreate([]);
        $setting->update($data);

        return back()->with('status', 'Konten web disimpan.');
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('status', 'Akun pengguna ditambahkan.');
    }

    public function destroyUser(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->withErrors(['user' => 'Tidak bisa menghapus akun yang sedang login.']);
        }
        $user->delete();

        return back()->with('status', 'Akun pengguna dihapus.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}