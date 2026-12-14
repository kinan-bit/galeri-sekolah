<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Menyimpan foto galeri: resize, kompresi, dan pembuatan thumbnail.
 *
 * Semua foto dinormalisasi ke WebP (fallback JPEG bila ekstensi GD
 * tidak mendukung WebP) agar hemat bandwidth tanpa menurunkan kualitas
 * secara berlebihan.
 */
class ImageUploadService
{
    private const MAX_WIDTH = 2000;

    private const THUMB_WIDTH = 640;

    private const QUALITY = 82;

    /**
     * Simpan satu file unggahan ke disk publik.
     *
     * @return array{file_path: string, thumb_path: string, width: int, height: int, file_size: int}
     */
    public function store(UploadedFile $file): array
    {
        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw ValidationException::withMessages([
                'photos' => __('Berkas gambar tidak dapat dibaca.'),
            ]);
        }

        $source = @imagecreatefromstring($contents);

        if (! $source instanceof GdImage) {
            throw ValidationException::withMessages([
                'photos' => __('Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.'),
            ]);
        }

        $width = imagesx($source);
        $height = imagesy($source);

        $format = function_exists('imagewebp') ? 'webp' : 'jpg';
        $key = (string) Str::uuid();

        $fullPath = "gallery/photos/{$key}.{$format}";
        $thumbPath = "gallery/thumbs/{$key}.{$format}";

        $fullImage = $this->resize($source, self::MAX_WIDTH);
        $thumbImage = $this->resize($source, self::THUMB_WIDTH);

        Storage::disk('public')->put($fullPath, $this->encode($fullImage, $format));
        Storage::disk('public')->put($thumbPath, $this->encode($thumbImage, $format));

        return [
            'file_path' => $fullPath,
            'thumb_path' => $thumbPath,
            'width' => imagesx($fullImage),
            'height' => imagesy($fullImage),
            'file_size' => (int) Storage::disk('public')->size($fullPath),
        ];
    }

    /**
     * Hapus file asli + thumbnail saat foto dihapus.
     */
    public function delete(?string ...$paths): void
    {
        $paths = array_values(array_filter($paths));

        if ($paths !== []) {
            Storage::disk('public')->delete($paths);
        }
    }

    /**
     * Perkecil gambar tanpa memperbesar gambar yang sudah kecil.
     */
    private function resize(GdImage $source, int $maxWidth): GdImage
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $targetWidth = max(1, min($width, $maxWidth));
        $targetHeight = max(1, (int) round($height * ($targetWidth / $width)));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);

        if ($canvas === false) {
            throw ValidationException::withMessages([
                'photos' => __('Gagal menyiapkan kanvas gambar.'),
            ]);
        }

        // Latar putih agar PNG transparan tidak menjadi hitam saat dikompres.
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $white === false ? 0 : $white);

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $width,
            $height,
        );

        return $canvas;
    }

    /**
     * Encode gambar ke WebP/JPEG dan kembalikan isi biner.
     */
    private function encode(GdImage $image, string $format): string
    {
        ob_start();

        if ($format === 'webp') {
            imagewebp($image, null, self::QUALITY);
        } else {
            imagejpeg($image, null, self::QUALITY);
        }

        $output = ob_get_clean();

        if ($output === false) {
            throw ValidationException::withMessages([
                'photos' => __('Gagal memproses gambar.'),
            ]);
        }

        return $output;
    }
}
