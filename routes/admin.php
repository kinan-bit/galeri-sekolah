<?php

use App\Http\Controllers\Admin\AlbumController;
use App\Http\Controllers\Admin\AlbumPhotoController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\VideoController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('albums', AlbumController::class)->except('show');
        Route::post('albums/{album}/photos', [AlbumPhotoController::class, 'store'])->name('albums.photos.store');
        Route::patch('albums/{album}/cover', [AlbumPhotoController::class, 'cover'])->name('albums.cover');

        Route::resource('photos', PhotoController::class)->only(['index', 'edit', 'update', 'destroy']);
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('videos', VideoController::class)->except('show');
    });
