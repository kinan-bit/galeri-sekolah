<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Inertia\Inertia;
use Inertia\Response;

class VideoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('videos/Index', [
            'videos' => Video::query()
                ->orderByDesc('is_featured')
                ->orderByDesc('published_at')
                ->paginate(9),
        ]);
    }
}
