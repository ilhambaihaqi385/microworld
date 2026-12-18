<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebController::class, 'index'])->name('web.home');

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    Route::middleware(['auth'])->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

        Route::get('/gallery', [AdminController::class, 'gallery'])->name('admin.gallery.index');
        Route::post('/gallery', [AdminController::class, 'storeGallery'])->name('admin.gallery.store');
        Route::put('/gallery/{gallery}', [AdminController::class, 'updateGallery'])->name('admin.gallery.update');
        Route::delete('/gallery/{gallery}', [AdminController::class, 'destroyGallery'])->name('admin.gallery.destroy');

        Route::get('/web', [AdminController::class, 'editWeb'])->name('admin.web.edit');
        Route::put('/web', [AdminController::class, 'updateWeb'])->name('admin.web.update');

        Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    });
});
