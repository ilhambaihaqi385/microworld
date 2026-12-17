<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\MicroWorldApiController;
use Illuminate\Support\Facades\Route;

Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::middleware('admin.auth')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

    // CRUD khusus Collection 3D
    Route::post('/admin/collections', [AdminController::class, 'storeCollection'])->name('admin.collections.store');
    Route::put('/admin/collections/{collection}', [AdminController::class, 'updateCollection'])->name('admin.collections.update');
    Route::delete('/admin/collections/{collection}', [AdminController::class, 'destroyCollection'])->name('admin.collections.destroy');

    Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::post('/admin/microorganisms', [AdminController::class, 'storeMicroorganism'])->name('admin.microorganisms.store');
    Route::put('/admin/microorganisms/{microorganism}', [AdminController::class, 'updateMicroorganism'])->name('admin.microorganisms.update');
    Route::delete('/admin/microorganisms/{microorganism}', [AdminController::class, 'destroyMicroorganism'])->name('admin.microorganisms.destroy');
});

Route::prefix('api/v1')->group(function () {
    Route::post('/auth/login', [MicroWorldApiController::class, 'login']);
    Route::get('/collections', [MicroWorldApiController::class, 'collections']);
    Route::get('/microorganisms', [MicroWorldApiController::class, 'microorganisms']);
    Route::post('/scans', [MicroWorldApiController::class, 'recordScan']);
});
use App\Http\Controllers\AppPortalController;

Route::get('/aplikasi-microworld', [AppPortalController::class, 'showUserPage'])->name('aplikasi-microworld.index');
Route::get('/aplikasi-microworld/download/{filename}', [AppPortalController::class, 'downloadFile'])->name('aplikasi-microworld.download');