<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int $album_id
 * @property string|null $title
 * @property string|null $caption
 * @property string|null $alt_text
 * @property string $file_path
 * @property string $thumb_path
 * @property int $width
 * @property int $height
 * @property int $file_size
 * @property bool $is_featured
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Album $album
 * @property-read string $url
 * @property-read string $thumb_url
 * @property-read string $download_url
 * @property-read int|null $likes_count
 * @property-read int|null $comments_count
 */
#[Fillable(['album_id', 'title', 'caption', 'alt_text', 'file_path', 'thumb_path', 'width', 'height', 'file_size', 'is_featured'])]
class Photo extends Model
{
    /** @var list<string> */
    protected $appends = ['url', 'thumb_url', 'download_url'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'width' => 'integer',
            'height' => 'integer',
            'file_size' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Album, $this>
     */
    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    /**
     * Like dari pengunjung (boleh tanpa login).
     *
     * @return HasMany<PhotoLike, $this>
     */
    public function likes(): HasMany
    {
        return $this->hasMany(PhotoLike::class);
    }

    /**
     * Komentar pengunjung (boleh tanpa login).
     *
     * @return HasMany<PhotoComment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(PhotoComment::class);
    }

    /**
     * URL gambar ukuran penuh (sudah dikompres).
     */
    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }

    /**
     * URL thumbnail untuk grid dan lazy loading.
     */
    public function getThumbUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->thumb_path);
    }

    /**
     * URL unduhan. Ditambahkan ?download agar nama file lebih rapi.
     */
    public function getDownloadUrlAttribute(): string
    {
        return $this->url.'?download='.urlencode($this->filename());
    }

    public function filename(): string
    {
        $title = $this->title ?: 'foto-'.$this->id;
        $extension = pathinfo($this->file_path, PATHINFO_EXTENSION) ?: 'webp';

        return str($title)->slug()->append('.'.$extension)->value();
    }

    /**
     * Teks alternatif yang selalu terisi untuk aksesibilitas/SEO.
     */
    public function alt(): string
    {
        return $this->alt_text ?: ($this->title ?: 'Dokumentasi kegiatan '.$this->album->title);
    }
}
