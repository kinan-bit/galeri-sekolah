<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PhotoUploadRequest;
use App\Models\Album;
use App\Models\Photo;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Inertia\Inertia;

class AlbumPhotoController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    /**
     * Unggah banyak foto sekaligus, lengkap dengan kompresi dan thumbnail.
     */
    public function store(PhotoUploadRequest $request, Album $album): RedirectResponse
    {
        /** @var array<int, UploadedFile> $files */
        $files = $request->file('photos', []);
        $uploaded = 0;

        foreach ($files as $file) {
            $data = $this->images->store($file);

            $photo = $album->photos()->create([
                ...$data,
                'alt_text' => $album->title.' - dokumentasi kegiatan',
            ]);

            // Foto pertama otomatis menjadi cover jika album belum punya cover.
            if ($album->cover_photo_id === null) {
                $album->update(['cover_photo_id' => $photo->id]);
            }

            $uploaded++;
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "{$uploaded} foto berhasil diunggah dan dikompres.",
        ]);

        return back();
    }

    /**
     * Jadikan salah satu foto sebagai cover album.
     */
    public function cover(Request $request, Album $album): RedirectResponse
    {
        $validated = $request->validate([
            'photo_id' => ['required', 'integer'],
        ]);

        /** @var Photo $photo */
        $photo = $album->photos()->whereKey($validated['photo_id'])->firstOrFail();
        $album->update(['cover_photo_id' => $photo->id]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Cover album diperbarui.']);

        return back();
    }
}
