<?php

declare(strict_types=1);

namespace App\Support;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Model;

final class TranslatableFields
{
    /**
     * @return array<int, TextInput>
     */
    public static function textInputs(string $attribute, bool $required = false): array
    {
        $fields = [];
        foreach ((array) config('locales') as $locale => $localeName) {
            $fields[] = TextInput::make("{$attribute}.{$locale}")
                ->label(self::label($attribute, (string) $localeName))
                ->required($required)
                ->formatStateUsing(fn (?Model $record): mixed => self::translation($record, $attribute, (string) $locale));
        }

        return $fields;
    }

    /**
     * @return array<int, Textarea>
     */
    public static function textareas(string $attribute, bool $required = false): array
    {
        $fields = [];
        foreach ((array) config('locales') as $locale => $localeName) {
            $fields[] = Textarea::make("{$attribute}.{$locale}")
                ->label(self::label($attribute, (string) $localeName))
                ->required($required)
                ->columnSpanFull()
                ->formatStateUsing(fn (?Model $record): mixed => self::translation($record, $attribute, (string) $locale));
        }

        return $fields;
    }

    private static function label(string $attribute, string $localeName): string
    {
        return __("admin.fields.{$attribute}")." · {$localeName}";
    }

    private static function translation(?Model $record, string $attribute, string $locale): mixed
    {
        if ($record === null || ! method_exists($record, 'getTranslations')) {
            return null;
        }

        return $record->getTranslations($attribute)[$locale] ?? null;
    }
}
