<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Photo;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function about(): Response
    {
        return Inertia::render('About', [
            'stats' => [
                'albums' => Album::count(),
                'photos' => Photo::count(),
            ],
        ]);
    }

    public function contact(): Response
    {
        return Inertia::render('Contact');
    }
}
