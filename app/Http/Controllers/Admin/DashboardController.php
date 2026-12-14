<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Category;
use App\Models\Photo;
use App\Models\Video;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('admin/Dashboard', [
            'stats' => [
                'albums' => Album::count(),
                'photos' => Photo::count(),
                'categories' => Category::count(),
                'videos' => Video::count(),
                'featured' => Photo::where('is_featured', true)->count(),
                'storage' => (int) Photo::sum('file_size'),
            ],
            'recentPhotos' => Photo::query()
                ->with('album')
                ->latest()
                ->take(8)
                ->get(),
            'recentAlbums' => Album::query()
                ->with('category')
                ->withCount('photos')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
