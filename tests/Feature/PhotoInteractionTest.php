<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Photo;
use App\Models\PhotoComment;
use App\Models\PhotoLike;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PhotoInteractionTest extends TestCase
{
    use RefreshDatabase;

    private function makePhoto(): Photo
    {
        $album = Album::query()->create([
            'title' => 'Pekan Olahraga',
            'event_date' => '2026-09-01',
        ]);

        return $album->photos()->create([
            'file_path' => 'photos/contoh.webp',
            'thumb_path' => 'photos/contoh-thumb.webp',
            'width' => 1200,
            'height' => 800,
            'file_size' => 200_000,
        ]);
    }

    public function test_guest_can_like_and_unlike_photo_without_login(): void
    {
        $photo = $this->makePhoto();

        $this->post(route('photos.like', $photo))->assertRedirect();

        $this->assertDatabaseCount('photo_likes', 1);

        $photo->refresh();
        $this->assertSame(1, $photo->likes()->count());

        // Like kedua dari pengunjung yang sama membatalkan like.
        $this->post(route('photos.like', $photo))->assertRedirect();

        $this->assertDatabaseCount('photo_likes', 0);
    }

    public function test_guest_can_comment_photo_without_login(): void
    {
        $photo = $this->makePhoto();

        $this->post(route('photos.comments.store', $photo), [
            'name' => 'Rina',
            'body' => 'Fotonya bagus sekali!',
        ])->assertRedirect();

        $this->assertDatabaseHas('photo_comments', [
            'photo_id' => $photo->id,
            'name' => 'Rina',
            'body' => 'Fotonya bagus sekali!',
        ]);

        $this->get(route('albums.show', $photo->album))
            ->assertInertia(fn (Assert $page) => $page
                ->component('albums/Show')
                ->where('photos.data.0.comments_count', 1)
                ->where('photos.data.0.comments.0.name', 'Rina')
                ->where('photos.data.0.likes_count', 0));
    }

    public function test_comment_requires_name_and_body(): void
    {
        $photo = $this->makePhoto();

        $this->post(route('photos.comments.store', $photo), [
            'name' => '',
            'body' => '',
        ])->assertSessionHasErrors(['name', 'body']);

        $this->assertSame(0, PhotoComment::query()->count());
        $this->assertSame(0, PhotoLike::query()->count());
    }
}
