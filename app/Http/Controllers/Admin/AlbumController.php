<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AlbumRequest;
use App\Models\Album;
use App\Models\Category;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AlbumController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    public function index(Request $request): Response
    {
        $search = $request->string('q')->trim()->value();

        return Inertia::render('admin/albums/Index', [
            'albums' => Album::query()
                ->with('category')
                ->withCount('photos')
                ->when($search !== '', fn ($query) => $query->where('title', 'like', '%'.$search.'%'))
                ->latest('event_date')
                ->paginate(10)
                ->withQueryString(),
            'filters' => ['q' => $search],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/albums/Create', [
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(AlbumRequest $request): RedirectResponse
    {
        $album = Album::query()->create([
            ...$request->validated(),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Album berhasil dibuat. Silakan unggah foto.']);

        return to_route('admin.albums.edit', $album);
    }

    public function edit(Album $album): Response
    {
        $album->load(['category', 'coverPhoto'])->loadCount('photos');

        return Inertia::render('admin/albums/Edit', [
            'album' => $album,
            'photos' => $album->photos()->latest()->get(),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(AlbumRequest $request, Album $album): RedirectResponse
    {
        $album->update([
            ...$request->validated(),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Album berhasil diperbarui.']);

        return back();
    }

    public function destroy(Album $album): RedirectResponse
    {
        foreach ($album->photos as $photo) {
            $this->images->delete($photo->file_path, $photo->thumb_path);
        }

        $album->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Album beserta fotonya berhasil dihapus.']);

        return to_route('admin.albums.index');
    }
}
