<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Category;
use App\Models\Photo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = [
            'category' => $request->string('category')->trim()->value(),
            'year' => $request->string('year')->trim()->value(),
            'q' => $request->string('q')->trim()->value(),
        ];

        $photos = Photo::query()
            ->with('album.category')
            ->when($filters['category'] !== '', function (Builder $query) use ($filters): void {
                $query->whereHas('album.category', function (Builder $categoryQuery) use ($filters): void {
                    $categoryQuery->where('slug', $filters['category']);
                });
            })
            ->when($filters['year'] !== '', function (Builder $query) use ($filters): void {
                $query->whereHas('album', function (Builder $albumQuery) use ($filters): void {
                    $albumQuery->whereYear('event_date', (int) $filters['year']);
                });
            })
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $term = '%'.$filters['q'].'%';

                $query->where(function (Builder $searchQuery) use ($term): void {
                    $searchQuery
                        ->where('title', 'like', $term)
                        ->orWhere('caption', 'like', $term)
                        ->orWhere('alt_text', 'like', $term)
                        ->orWhereHas('album', function (Builder $albumQuery) use ($term): void {
                            $albumQuery->where('title', 'like', $term);
                        });
                });
            })
            ->latest()
            ->paginate(24)
            ->withQueryString();

        // Daftar tahun diambil dari tanggal kegiatan album.
        $years = Album::query()
            ->orderByDesc('event_date')
            ->get(['event_date'])
            ->map(fn (Album $album): int => $album->event_date->year)
            ->unique()
            ->values();

        return Inertia::render('gallery/Index', [
            'photos' => $photos,
            'categories' => Category::query()->withCount('albums')->orderBy('name')->get(),
            'years' => $years,
            'filters' => $filters,
        ]);
    }
}
