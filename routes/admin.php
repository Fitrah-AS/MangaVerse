<?php

use App\Http\Controllers\Admin\ApiProviderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GenreSettingController;
use App\Http\Controllers\Admin\LocalComicController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/local-comics', [LocalComicController::class, 'index'])->name('local-comics.index');
        Route::get('/local-comics/create', [LocalComicController::class, 'create'])->name('local-comics.create');
        Route::post('/local-comics', [LocalComicController::class, 'store'])->name('local-comics.store');
        Route::get('/local-comics/{localComic}', [LocalComicController::class, 'show'])->name('local-comics.show');
        Route::put('/local-comics/{localComic}', [LocalComicController::class, 'update'])->name('local-comics.update');
        Route::delete('/local-comics/{localComic}', [LocalComicController::class, 'destroy'])->name('local-comics.destroy');
        Route::post('/local-comics/{localComic}/chapters', [LocalComicController::class, 'storeChapter'])->name('local-comics.chapters.store');
        Route::delete('/local-comics/{localComic}/chapters/{chapter}', [LocalComicController::class, 'destroyChapter'])->name('local-comics.chapters.destroy');

        Route::get('/providers', [ApiProviderController::class, 'index'])->name('providers.index');
        Route::put('/providers/{provider}', [ApiProviderController::class, 'update'])->name('providers.update');
        Route::post('/providers/{provider}/health', [ApiProviderController::class, 'checkHealth'])->name('providers.health');
        Route::post('/providers/cache/clear', [ApiProviderController::class, 'clearCache'])->name('providers.cache.clear');

        Route::get('/logs', [ApiProviderController::class, 'logs'])->name('logs.index');

        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/toggle-active', [UserManagementController::class, 'toggleActive'])->name('users.toggle-active');
        Route::patch('/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('users.update-role');

        Route::get('/genres', [GenreSettingController::class, 'index'])->name('genres.index');
        Route::post('/genres', [GenreSettingController::class, 'store'])->name('genres.store');
        Route::patch('/genres/{genre}/toggle', [GenreSettingController::class, 'toggle'])->name('genres.toggle');
        Route::delete('/genres/{genre}', [GenreSettingController::class, 'destroy'])->name('genres.destroy');

        Route::get('/settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SiteSettingController::class, 'update'])->name('settings.update');
    });
