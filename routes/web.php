<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PhotoInteractionController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('album', [AlbumController::class, 'index'])->name('albums.index');
Route::get('album/{album}', [AlbumController::class, 'show'])->name('albums.show');
Route::get('video', [VideoController::class, 'index'])->name('videos.index');

// Interaksi pengunjung tanpa login: like dan komentar foto.
Route::post('foto/{photo}/like', [PhotoInteractionController::class, 'like'])
    ->middleware('throttle:60,1')
    ->name('photos.like');
Route::post('foto/{photo}/komentar', [PhotoInteractionController::class, 'comment'])
    ->middleware('throttle:10,1')
    ->name('photos.comments.store');
Route::get('tentang', [PageController::class, 'about'])->name('about');
Route::get('kontak', [PageController::class, 'contact'])->name('contact');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/admin.php';
