<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

// 1. Tampilan Web / Pengenalan MicroWorld-Aplikasi
Route::get('/', [WebController::class, 'index'])->name('web.home');

// 2. Tampilan Admin (Login, Galeri, Pengaturan Web, Akun/Register Unity)
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::middleware(['auth'])->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

        // Isi Galeri
        Route::get('/gallery', [AdminController::class, 'gallery'])->name('admin.gallery.index');
        Route::post('/gallery', [AdminController::class, 'storeGallery'])->name('admin.gallery.store');
        Route::put('/gallery/{gallery}', [AdminController::class, 'updateGallery'])->name('admin.gallery.update');
        Route::delete('/gallery/{gallery}', [AdminController::class, 'destroyGallery'])->name('admin.gallery.destroy');

        // Pengaturan Web / MicroWorld-Aplikasi
        Route::get('/web', [AdminController::class, 'editWeb'])->name('admin.web.edit');
        Route::put('/web', [AdminController::class, 'updateWeb'])->name('admin.web.update');

        // Register & Kelola Akun User (Unity)
        Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    });
});