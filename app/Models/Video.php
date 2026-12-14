<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property string $youtube_url
 * @property string $youtube_id
 * @property string|null $description
 * @property Carbon|null $published_at
 * @property bool $is_featured
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string $embed_url
 * @property-read string $thumbnail_url
 * @property-read string $watch_url
 */
#[Fillable(['title', 'youtube_url', 'youtube_id', 'description', 'published_at', 'is_featured'])]
class Video extends Model
{
    /** @var list<string> */
    protected $appends = ['embed_url', 'thumbnail_url', 'watch_url'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    public function getEmbedUrlAttribute(): string
    {
        return "https://www.youtube-nocookie.com/embed/{$this->youtube_id}";
    }

    public function getThumbnailUrlAttribute(): string
    {
        return "https://i.ytimg.com/vi/{$this->youtube_id}/hqdefault.jpg";
    }

    public function getWatchUrlAttribute(): string
    {
        return "https://www.youtube.com/watch?v={$this->youtube_id}";
    }

    /**
     * Ambil ID video dari berbagai format URL YouTube.
     */
    public static function youtubeId(string $url): ?string
    {
        $pattern = '~^(?:https?://)?(?:www\.|m\.)?(?:youtube\.com/(?:watch\?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~i';

        if (preg_match($pattern, trim($url), $matches) !== 1) {
            return null;
        }

        return $matches[1];
    }
}
