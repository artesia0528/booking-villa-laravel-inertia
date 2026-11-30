<?php

declare(strict_types=1);

namespace App\Support;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

final class MediaAltFields
{
    /**
     * @return array<int, TextInput>
     */
    public static function make(string $collection, string $label): array
    {
        $fields = [];

        foreach (array_keys(config('locales')) as $locale) {
            $fields[] = TextInput::make("{$collection}_alt.{$locale}")
                ->label($label." · {$locale}")
                ->dehydrated(false)
                ->live(onBlur: true)
                ->formatStateUsing(fn (?Model $record): ?string => self::readAlt($record, $collection, (string) $locale))
                ->afterStateUpdated(function (?Model $record, ?string $state) use ($collection, $locale): void {
                    self::writeAlt($record, $collection, (string) $locale, $state);
                });
        }

        return $fields;
    }

    public static function upload(string $collection, string $label, bool $multiple = false): SpatieMediaLibraryFileUpload
    {
        $upload = SpatieMediaLibraryFileUpload::make($collection)
            ->label($label)
            ->collection($collection)
            ->image()
            ->customProperties(fn (Get $get): array => [
                'alt' => [
                    'id' => $get("{$collection}_alt.id"),
                    'en' => $get("{$collection}_alt.en"),
                ],
            ]);

        return $multiple ? $upload->multiple()->reorderable() : $upload;
    }

    /**
     * @return array{id: string, en: string}
     */
    public static function alt(?HasMedia $record, string $collection, string $fallback): array
    {
        $media = $record?->getFirstMedia($collection);

        return [
            'id' => is_string($media?->getCustomProperty('alt.id')) && $media->getCustomProperty('alt.id') !== ''
                ? (string) $media->getCustomProperty('alt.id')
                : $fallback,
            'en' => is_string($media?->getCustomProperty('alt.en')) && $media->getCustomProperty('alt.en') !== ''
                ? (string) $media->getCustomProperty('alt.en')
                : $fallback,
        ];
    }

    private static function readAlt(?Model $record, string $collection, string $locale): ?string
    {
        if (! $record instanceof HasMedia) {
            return null;
        }

        $value = $record->getFirstMedia($collection)?->getCustomProperty("alt.{$locale}");

        return is_string($value) ? $value : null;
    }

    private static function writeAlt(?Model $record, string $collection, string $locale, ?string $state): void
    {
        if (! $record instanceof HasMedia) {
            return;
        }

        foreach ($record->getMedia($collection) as $media) {
            self::saveMediaAlt($media, $locale, $state);
        }
    }

    private static function saveMediaAlt(Media $media, string $locale, ?string $state): void
    {
        $media->setCustomProperty("alt.{$locale}", $state ?? '')->save();
    }
}
