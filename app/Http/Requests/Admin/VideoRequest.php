<?php

namespace App\Http\Requests\Admin;

use App\Models\Video;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class VideoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'youtube_url' => [
                'required',
                'string',
                'max:500',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! is_string($value) || Video::youtubeId($value) === null) {
                        $fail('Tautan YouTube tidak valid. Contoh: https://www.youtube.com/watch?v=xxxxxxxxxxx');
                    }
                },
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['boolean'],
        ];
    }
}
