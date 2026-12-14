<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Category;
use App\Models\Photo;
use App\Models\Video;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $featuredPhotos = Photo::query()
            ->with('album.category')
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();

        // Jika belum ada foto yang ditandai unggulan, tampilkan foto terbaru.
        if ($featuredPhotos->isEmpty()) {
            $featuredPhotos = Photo::query()
                ->with('album.category')
                ->latest()
                ->take(6)
                ->get();
        }

        return Inertia::render('Home', [
            'featuredPhotos' => $featuredPhotos,
            'latestAlbums' => Album::query()
                ->with(['category', 'coverPhoto'])
                ->withCount('photos')
                ->orderByDesc('event_date')
                ->take(6)
                ->get(),
            'latestVideos' => Video::query()
                ->orderByDesc('published_at')
                ->take(3)
                ->get(),
            'stats' => [
                'photos' => Photo::count(),
                'albums' => Album::count(),
                'videos' => Video::count(),
                'categories' => Category::count(),
            ],
        ]);
    }
}
