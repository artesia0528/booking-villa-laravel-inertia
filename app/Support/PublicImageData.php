<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

final class PublicImageData
{
    /**
     * @return array{original: string, sources: array<int, string>, width: int, height: int, alt: array{id: string, en: string}}
     */
    public static function make(?HasMedia $model, string $collection, string $fallbackAlt, bool $hero = false): array
    {
        $media = $model?->getFirstMedia($collection);

        if (! $media instanceof Media) {
            return [
                'original' => '',
                'sources' => [],
                'width' => 0,
                'height' => 0,
                'alt' => ['id' => $fallbackAlt, 'en' => $fallbackAlt],
            ];
        }

        $widths = $hero ? [640, 1024, 1600, 2400] : [640, 1024, 1600];
        $sources = [];

        foreach ($widths as $width) {
            $conversion = 'w'.$width;

            if (Storage::disk($media->disk)->exists($media->getPathRelativeToRoot($conversion))) {
                $sources[(string) $width] = $media->getUrl($conversion);
            }
        }

        return [
            'original' => $media->getUrl(),
            'sources' => $sources,
            'width' => (int) ($media->getCustomProperty('width') ?: 0),
            'height' => (int) ($media->getCustomProperty('height') ?: 0),
            'alt' => [
                'id' => self::alt($media, 'id', $fallbackAlt),
                'en' => self::alt($media, 'en', $fallbackAlt),
            ],
        ];
    }

    public static function og(?HasMedia $model, string $collection): string
    {
        $media = $model?->getFirstMedia($collection);

        if (! $media instanceof Media) {
            return '';
        }

        if (! Storage::disk($media->disk)->exists($media->getPathRelativeToRoot('og'))) {
            return '';
        }

        return self::url($media->getUrl('og'));
    }

    public static function url(string $path): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return rtrim((string) config('app.url'), '/').'/'.$path;
    }

    private static function alt(Media $media, string $locale, string $fallback): string
    {
        $value = $media->getCustomProperty("alt.{$locale}");

        return is_string($value) && $value !== '' ? $value : $fallback;
    }
}
