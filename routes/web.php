<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\MicroWorldApiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    Route::post('/collections', [AdminController::class, 'storeCollection'])->name('collections.store');

    Route::post('/microorganisms', [AdminController::class, 'storeMicroorganism'])->name('microorganisms.store');
    Route::delete('/microorganisms/{microorganism}', [AdminController::class, 'destroyMicroorganism'])->name('microorganisms.destroy');
});

Route::prefix('api/v1')->group(function () {
    Route::get('/collections', [MicroWorldApiController::class, 'collections']);
    Route::get('/microorganisms', [MicroWorldApiController::class, 'microorganisms']);
    Route::post('/scans', [MicroWorldApiController::class, 'recordScan']);
});