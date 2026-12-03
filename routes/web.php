<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ComicCommentController;
use App\Http\Controllers\ComicDetailController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocalMediaController;
use App\Http\Controllers\Member\BookmarkController;
use App\Http\Controllers\Member\PreferenceController;
use App\Http\Controllers\Member\ReadingHistoryController;
use App\Http\Controllers\Member\ReadingListController;
use App\Http\Controllers\ReaderController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/local-media/{path}', [LocalMediaController::class, 'show'])
    ->where('path', '[A-Za-z0-9_./-]+')
    ->name('local.media');

Route::get('/catalog', [CatalogController::class, 'index'])
    ->middleware('throttle:comic-search')
    ->name('catalog');

Route::get('/comics/{provider}/{externalId}', [ComicDetailController::class, 'show'])
    ->where([
        'provider' => '[a-z0-9_-]+',
        'externalId' => '[A-Za-z0-9_-]+',
    ])
    ->name('comics.show');

Route::get('/read/{provider}/{externalId}/{chapterId}', [ReaderController::class, 'show'])
    ->middleware('throttle:comic-reader')
    ->where([
        'provider' => '[a-z0-9_-]+',
        'externalId' => '[A-Za-z0-9_-]+',
        'chapterId' => '[A-Za-z0-9_-]+',
    ])
    ->name('reader.show');

Route::post('/read/progress', [ReaderController::class, 'updateProgress'])
    ->middleware(['auth', 'active', 'throttle:comic-reader'])
    ->name('reader.progress');

Route::middleware(['auth', 'active', 'role:member,admin'])
    ->prefix('member')
    ->name('member.')
    ->group(function () {
        Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
        Route::post('/bookmarks/toggle', [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');
        Route::delete('/bookmarks/{bookmark}', [BookmarkController::class, 'destroy'])->name('bookmarks.destroy');

        Route::get('/history', [ReadingHistoryController::class, 'index'])->name('history.index');
        Route::delete('/history/clear', [ReadingHistoryController::class, 'clear'])->name('history.clear');
        Route::delete('/history/{history}', [ReadingHistoryController::class, 'destroy'])->name('history.destroy');

        Route::get('/lists', [ReadingListController::class, 'index'])->name('lists.index');
        Route::post('/lists', [ReadingListController::class, 'store'])->name('lists.store');
        Route::get('/lists/{readingList}', [ReadingListController::class, 'show'])->name('lists.show');
        Route::put('/lists/{readingList}', [ReadingListController::class, 'update'])->name('lists.update');
        Route::delete('/lists/{readingList}', [ReadingListController::class, 'destroy'])->name('lists.destroy');
        Route::post('/lists/items', [ReadingListController::class, 'addItem'])->name('lists.items.store');
        Route::delete('/lists/{readingList}/items/{item}', [ReadingListController::class, 'removeItem'])->name('lists.items.destroy');

        Route::get('/preferences', [PreferenceController::class, 'edit'])->name('preferences.edit');
        Route::put('/preferences', [PreferenceController::class, 'update'])->name('preferences.update');
    });

Route::middleware(['auth', 'active', 'role:member,admin'])->group(function () {
    Route::post('/comments', [ComicCommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [ComicCommentController::class, 'destroy'])->name('comments.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
