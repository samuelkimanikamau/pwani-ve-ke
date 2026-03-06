<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait HasImageUrl
{
    public function getImageUrlAttribute(): string
    {
        return self::resolveImageUrl($this->image);
    }

    public function getGalleryUrlsAttribute(): array
    {
        $gallery = $this->gallery ?? [];

        return array_map(fn ($path) => self::resolveImageUrl($path), $gallery);
    }

    public static function resolveImageUrl(?string $path): string
    {
        if (! $path) {
            return asset('images/placeholder.svg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return Storage::url($path);
    }
}
