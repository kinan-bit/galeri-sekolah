<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Category;
use App\Models\Photo;
use App\Models\Video;
use App\Services\ImageUploadService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

/**
 * Mengimpor dokumentasi resmi SMK TI Dwiguna dari situs sekolah.
 *
 * Jalankan manual agar instalasi baru tidak bergantung pada koneksi internet:
 * php artisan db:seed --class=DwigunaContentSeeder
 */
class DwigunaContentSeeder extends Seeder
{
    /** @var list<string> */
    private const DEMO_ALBUMS = [
        'Upacara Bendera Peringatan HUT RI',
        'Class Meeting Akhir Semester',
        'Perkemahan Pramuka Penggalang',
        'Juara Umum Lomba Sains Kota',
        'Wisuda Angkatan Terakhir',
    ];

    /** @var list<string> */
    private const DEMO_VIDEOS = ['aqz-KE-bpKQ', 'ScMzIvxBSi4', 'jNQXAC9IVRw'];

    public function run(): void
    {
        $images = app(ImageUploadService::class);

        $this->removeDemoContent();

        $categories = collect([
            'Upacara' => 'Dokumentasi upacara bendera dan hari besar nasional.',
            'Ekstrakurikuler' => 'Kegiatan pramuka, basket, seni, dan klub siswa lainnya.',
            'Lomba & Prestasi' => 'Momen kompetisi dan penghargaan siswa.',
            'Kegiatan Sekolah' => 'Kegiatan belajar, pertemuan, dan kebersamaan warga sekolah.',
            'Keagamaan' => 'Peringatan hari besar Islam dan kegiatan keagamaan sekolah.',
            'Praktik Jurusan' => 'Dokumentasi praktik siswa di setiap kompetensi keahlian.',
        ])->mapWithKeys(fn (string $description, string $name) => [
            $name => Category::query()->firstOrCreate(
                ['name' => $name],
                ['description' => $description],
            ),
        ]);

        $manifestPath = database_path('seeders/data/dwiguna-gallery.json');
        $albums = json_decode((string) file_get_contents($manifestPath), true);

        if (! is_array($albums)) {
            throw new RuntimeException('Manifes konten Dwiguna tidak dapat dibaca.');
        }

        foreach ($albums as $data) {
            $category = $categories[$data['category']] ?? null;

            if (! $category) {
                $this->warn("Kategori {$data['category']} tidak ditemukan, album dilewati.");

                continue;
            }

            $album = Album::query()->firstOrCreate(
                ['title' => $data['title']],
                [
                    'category_id' => $category->id,
                    'description' => $data['description'],
                    'event_date' => $data['event_date'],
                    'is_featured' => (bool) $data['is_featured'],
                ],
            );

            if ($album->photos()->exists()) {
                $this->info("{$album->title}: sudah ada, dilewati.");

                continue;
            }

            $photos = [];
            $attempt = 0;
            $total = count($data['photo_urls']);

            foreach ($data['photo_urls'] as $url) {
                $attempt++;

                try {
                    $stored = $this->downloadAndStore($images, $url);
                } catch (Throwable $exception) {
                    $this->warn("{$album->title}: foto {$attempt}/{$total} gagal ({$exception->getMessage()}).");

                    continue;
                }

                $number = count($photos) + 1;
                $title = "{$data['photo_prefix']} — foto {$number}";

                $photo = Photo::query()->create([
                    'album_id' => $album->id,
                    ...$stored,
                    'title' => $title,
                    'caption' => $data['description'],
                    'alt_text' => "{$data['photo_prefix']} di SMK TI Dwiguna (foto {$number})",
                    'is_featured' => $number === 1 && (bool) $data['is_featured'],
                ]);

                $photos[] = $photo;
            }

            if ($album->cover_photo_id === null && $photos !== []) {
                $album->update(['cover_photo_id' => $photos[0]->id]);
            }

            $this->info("{$album->title}: ".count($photos).' foto diimpor.');
        }

        $this->seedVideos();
    }

    /**
     * @return array{file_path: string, thumb_path: string, width: int, height: int, file_size: int}
     */
    private function downloadAndStore(ImageUploadService $images, string $url): array
    {
        $response = Http::timeout(45)
            ->retry(3, 1500, throw: false)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; DwigunaGalleryImporter/1.0)',
                'Referer' => 'https://smkdwiguna.sch.id/',
            ])
            ->get($url);

        if (! $response->successful()) {
            throw new RuntimeException("HTTP {$response->status()}");
        }

        $contents = $response->body();
        $size = @getimagesizefromstring($contents);

        if ($size === false) {
            throw new RuntimeException('Berkas bukan gambar yang valid');
        }

        $path = tempnam(sys_get_temp_dir(), 'dwiguna-photo-');

        if ($path === false || file_put_contents($path, $contents) === false) {
            throw new RuntimeException('Gagal menyimpan berkas sementara');
        }

        try {
            $file = new UploadedFile(
                $path,
                basename((string) parse_url($url, PHP_URL_PATH)) ?: 'foto.jpg',
                $size['mime'],
                null,
                true,
            );

            return $images->store($file);
        } finally {
            @unlink($path);
        }
    }

    /**
     * Hapus hanya album/video contoh bawaan, tanpa menyentuh konten buatan admin.
     */
    private function removeDemoContent(): void
    {
        foreach (Album::query()->whereIn('title', self::DEMO_ALBUMS)->get() as $album) {
            $photos = $album->photos()->get();

            if ($photos->isEmpty()) {
                continue;
            }

            $isGeneratedDemo = $photos->every(
                fn (Photo $photo) => str_starts_with($photo->file_path, 'gallery/photos/seed-'),
            );

            if (! $isGeneratedDemo) {
                continue;
            }

            foreach ($photos as $photo) {
                Storage::disk('public')->delete([$photo->file_path, $photo->thumb_path]);
            }

            $album->photos()->delete();
            $album->delete();
        }

        Video::query()->whereIn('youtube_id', self::DEMO_VIDEOS)->delete();
    }

    private function seedVideos(): void
    {
        $videos = [
            [
                'youtube_id' => 'l4iePsCOYtg',
                'title' => 'Peringatan Hari Guru Nasional 2026',
                'description' => 'Dokumentasi peringatan Hari Guru Nasional 2026 di Aula SMK TI Dwiguna.',
                'published_at' => '2026-11-25',
                'is_featured' => true,
            ],
            [
                'youtube_id' => 'SNgdMskdGZM',
                'title' => 'Dwiguna Festival Competition 2026 — Mobile Legends (Day 4)',
                'description' => 'Hari keempat Dwiguna Festival Competition 2026 dengan lomba Mobile Legends.',
                'published_at' => '2026-11-19',
                'is_featured' => false,
            ],
            [
                'youtube_id' => 'WU9cFGj791M',
                'title' => 'Dwiguna Festival Competition 2026 — Mobile Legends (Day 3)',
                'description' => 'Hari ketiga Dwiguna Festival Competition 2026 dengan lomba Mobile Legends.',
                'published_at' => '2026-11-18',
                'is_featured' => false,
            ],
            [
                'youtube_id' => 'Nc9GJmNLQhI',
                'title' => 'Dwiguna Festival Competition 2026 — Tari Kreasi Daerah',
                'description' => 'Lomba Tari Kreasi Daerah pada hari kedua Dwiguna Festival Competition 2026.',
                'published_at' => '2026-11-17',
                'is_featured' => false,
            ],
            [
                'youtube_id' => 'J3oY4gW9xBs',
                'title' => 'Dwiguna Festival Competition 2026 — Festival Hadroh',
                'description' => 'Lomba Festival Hadroh pada hari pertama Dwiguna Festival Competition 2026.',
                'published_at' => '2026-11-16',
                'is_featured' => false,
            ],
            [
                'youtube_id' => 'kzY--vBqwD8',
                'title' => 'Debat Calon Ketua OSIS 2027/2028',
                'description' => 'Debat calon ketua OSIS SMK TI Dwiguna untuk masa bakti 2027/2028.',
                'published_at' => '2026-11-02',
                'is_featured' => false,
            ],
            [
                'youtube_id' => 'CSvtQAc8lpY',
                'title' => 'Dokumentasi LDKS 2026',
                'description' => 'Rangkuman Latihan Dasar Kepemimpinan Siswa (LDKS) 2026 SMK TI Dwiguna.',
                'published_at' => '2026-10-23',
                'is_featured' => true,
            ],
            [
                'youtube_id' => 'W2YO_a_C9yc',
                'title' => 'Lagu Diklat LDKS SMK TI Dwiguna',
                'description' => 'Lagu dan suasana diklat LDKS SMK TI Dwiguna.',
                'published_at' => '2026-10-12',
                'is_featured' => false,
            ],
            [
                'youtube_id' => 'qI6CAlkLU6g',
                'title' => 'Peringatan Maulid Nabi Muhammad SAW 2026',
                'description' => 'Dokumentasi peringatan Maulid Nabi Muhammad SAW di SMK TI Dwiguna.',
                'published_at' => '2026-09-11',
                'is_featured' => false,
            ],
            [
                'youtube_id' => 'AccUI218AlA',
                'title' => 'MPLS 2026 — Day 4',
                'description' => 'Hari keempat Masa Pengenalan Lingkungan Sekolah (MPLS) 2026.',
                'published_at' => '2026-07-11',
                'is_featured' => false,
            ],
            [
                'youtube_id' => '7sIaXv_-Z6w',
                'title' => 'MPLS 2026 — Day 3',
                'description' => 'Hari ketiga Masa Pengenalan Lingkungan Sekolah (MPLS) 2026.',
                'published_at' => '2026-07-10',
                'is_featured' => false,
            ],
            [
                'youtube_id' => 'K8RhDXAt32o',
                'title' => 'Uji Kompetensi Keahlian 2026',
                'description' => 'Uji Kompetensi Keahlian tahap 3 bersama Lembaga Sertifikasi Profesi.',
                'published_at' => '2026-07-10',
                'is_featured' => false,
            ],
        ];

        foreach ($videos as $video) {
            Video::query()->firstOrCreate(
                ['youtube_id' => $video['youtube_id']],
                [
                    ...$video,
                    'youtube_url' => "https://www.youtube.com/watch?v={$video['youtube_id']}",
                ],
            );
        }

        $this->info('Video resmi: '.Video::query()->count().' tersedia.');
    }

    private function info(string $message): void
    {
        $this->command?->info($message);
    }

    private function warn(string $message): void
    {
        $this->command?->warn($message);
    }
}
