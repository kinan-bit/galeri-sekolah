<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Category;
use App\Models\Photo;
use App\Models\PhotoLike;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AlbumController extends Controller
{
    public function index(Request $request): Response
    {
        $category = $request->string('category')->trim()->value();
        $search = $request->string('q')->trim()->value();

        $albums = Album::query()
            ->with(['category', 'coverPhoto'])
            ->withCount('photos')
            ->when($category !== '', function (Builder $query) use ($category): void {
                $query->whereHas('category', function (Builder $categoryQuery) use ($category): void {
                    $categoryQuery->where('slug', $category);
                });
            })
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where('title', 'like', '%'.$search.'%');
            })
            ->orderByDesc('event_date')
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('albums/Index', [
            'albums' => $albums,
            'categories' => Category::query()->withCount('albums')->orderBy('name')->get(),
            'filters' => ['category' => $category, 'q' => $search],
        ]);
    }

    public function show(Request $request, Album $album): Response
    {
        $album->load(['category', 'coverPhoto'])->loadCount('photos');

        $photos = $album->photos()
            ->withCount(['likes', 'comments'])
            ->with(['comments' => fn ($query) => $query->oldest()])
            ->paginate(60)
            ->withQueryString();

        // Tandai foto yang sudah dilike pengunjung ini agar tombol like tampil aktif.
        $likedPhotoIds = PhotoLike::query()
            ->whereIn('photo_id', $photos->pluck('id'))
            ->where('ip_address', (string) $request->ip())
            ->pluck('photo_id')
            ->all();

        $photos->through(fn (Photo $photo) => $photo->setAttribute(
            'liked',
            in_array($photo->id, $likedPhotoIds, true),
        ));

        return Inertia::render('albums/Show', [
            'album' => $album,
            'photos' => $photos,
            'relatedAlbums' => Album::query()
                ->with(['category', 'coverPhoto'])
                ->withCount('photos')
                ->whereKeyNot($album->id)
                ->when($album->category_id, fn (Builder $query) => $query->where('category_id', $album->category_id))
                ->orderByDesc('event_date')
                ->take(3)
                ->get(),
        ]);
    }
}
