<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuestCommentRequest;
use App\Models\Photo;
use App\Models\PhotoLike;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PhotoInteractionController extends Controller
{
    /**
     * Toggle like foto berdasarkan IP pengunjung, tanpa perlu login.
     */
    public function like(Request $request, Photo $photo): RedirectResponse
    {
        $ipAddress = (string) $request->ip();

        $like = PhotoLike::query()
            ->where('photo_id', $photo->id)
            ->where('ip_address', $ipAddress)
            ->first();

        if ($like) {
            $like->delete();

            Inertia::flash('toast', ['type' => 'success', 'message' => 'Like dibatalkan.']);
        } else {
            PhotoLike::query()->create([
                'photo_id' => $photo->id,
                'ip_address' => $ipAddress,
            ]);

            Inertia::flash('toast', ['type' => 'success', 'message' => 'Terima kasih atas like-nya!']);
        }

        return back();
    }

    /**
     * Simpan komentar tamu pada sebuah foto.
     */
    public function comment(GuestCommentRequest $request, Photo $photo): RedirectResponse
    {
        $photo->comments()->create([
            ...$request->validated(),
            'ip_address' => $request->ip(),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Komentar berhasil dikirim.']);

        return back();
    }
}
