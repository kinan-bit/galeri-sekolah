<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PhotoUpdateRequest;
use App\Models\Album;
use App\Models\Photo;
use App\Services\ImageUploadService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PhotoController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    public function index(Request $request): Response
    {
        $search = $request->string('q')->trim()->value();
        $albumId = $request->integer('album');

        return Inertia::render('admin/photos/Index', [
            'photos' => Photo::query()
                ->with('album.category')
                ->when($search !== '', function (Builder $query) use ($search): void {
                    $term = '%'.$search.'%';
                    $query->where(function (Builder $searchQuery) use ($term): void {
                        $searchQuery->where('title', 'like', $term)
                            ->orWhere('caption', 'like', $term)
                            ->orWhereHas('album', fn (Builder $albumQuery) => $albumQuery->where('title', 'like', $term));
                    });
                })
                ->when($albumId > 0, fn (Builder $query) => $query->where('album_id', $albumId))
                ->latest()
                ->paginate(24)
                ->withQueryString(),
            'albums' => Album::query()->orderBy('title')->get(['id', 'title']),
            'filters' => ['q' => $search, 'album' => $albumId],
        ]);
    }

    public function edit(Photo $photo): Response
    {
        $photo->load('album.category');

        return Inertia::render('admin/photos/Edit', [
            'photo' => $photo,
        ]);
    }

    public function update(PhotoUpdateRequest $request, Photo $photo): RedirectResponse
    {
        $photo->update([
            ...$request->validated(),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Detail foto berhasil diperbarui.']);

        return back();
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        $album = $photo->album;

        if ($album->cover_photo_id === $photo->id) {
            $album->update(['cover_photo_id' => null]);
        }

        $this->images->delete($photo->file_path, $photo->thumb_path);
        $photo->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Foto berhasil dihapus.']);

        return to_route('admin.photos.index');
    }
}
