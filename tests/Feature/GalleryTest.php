<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Category;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_gallery_pages_are_accessible(): void
    {
        $category = Category::query()->create(['name' => 'Upacara']);
        $album = Album::query()->create([
            'category_id' => $category->id,
            'title' => 'Upacara Bendera',
            'description' => 'Dokumentasi upacara.',
            'event_date' => '2026-08-17',
            'is_featured' => true,
        ]);

        foreach (['/', '/galeri', '/album', '/video', '/tentang', '/kontak'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get("/album/{$album->slug}")->assertOk();

        $this->get('/')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Home')
                ->where('stats.albums', 1)
                ->where('stats.categories', 1));
    }

    public function test_admin_area_requires_authentication_and_admin_role(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get('/admin')
            ->assertOk();
    }

    public function test_admin_can_upload_multiple_photos_with_thumbnail(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['is_admin' => true]);
        $album = Album::query()->create([
            'title' => 'Class Meeting',
            'event_date' => '2026-06-10',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.albums.photos.store', $album), [
                'photos' => [
                    UploadedFile::fake()->image('lomba.jpg', 1200, 800),
                    UploadedFile::fake()->image('panggung.png', 900, 600),
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('photos', 2);

        $photo = Photo::query()->firstOrFail();

        Storage::disk('public')->assertExists($photo->file_path);
        Storage::disk('public')->assertExists($photo->thumb_path);
        $this->assertSame($photo->id, $album->fresh()->cover_photo_id);
    }

    public function test_photo_upload_rejects_invalid_file_type(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['is_admin' => true]);
        $album = Album::query()->create([
            'title' => 'Lomba',
            'event_date' => '2026-07-01',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.albums.photos.store', $album), [
                'photos' => [UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf')],
            ])
            ->assertSessionHasErrors('photos.0');

        $this->assertDatabaseCount('photos', 0);
    }
}
