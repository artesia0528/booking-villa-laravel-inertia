<?php

namespace App\Filament\Resources\Settings\Schemas;

use App\Enums\SettingKey;
use App\Models\Setting;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('key')
                    ->label(__('admin.fields.key'))
                    ->options(SettingKey::class)
                    ->unique(ignoreRecord: true)
                    ->live()
                    ->required(),
                TextInput::make('single_value')
                    ->label(__('admin.fields.value'))
                    ->formatStateUsing(fn (?Setting $record): mixed => is_string($value = $record?->getAttribute('value')) ? $value : null)
                    ->url(fn (Get $get): bool => SettingKey::tryFrom((string) $get('key'))?->isUrl() === true)
                    ->visible(fn (Get $get): bool => ! self::isTranslated($get('key'))),
                TextInput::make('value.id')
                    ->label(__('admin.fields.value').' · '.config('locales.id'))
                    ->formatStateUsing(fn (?Setting $record): mixed => is_array($value = $record?->getAttribute('value')) ? ($value['id'] ?? null) : null)
                    ->visible(fn (Get $get): bool => self::isTranslated($get('key'))),
                TextInput::make('value.en')
                    ->label(__('admin.fields.value').' · '.config('locales.en'))
                    ->formatStateUsing(fn (?Setting $record): mixed => is_array($value = $record?->getAttribute('value')) ? ($value['en'] ?? null) : null)
                    ->visible(fn (Get $get): bool => self::isTranslated($get('key'))),
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function normalize(array $data): array
    {
        if (self::isTranslated($data['key'] ?? null)) {
            $data['value'] = [
                'id' => (string) ($data['value']['id'] ?? ''),
                'en' => (string) ($data['value']['en'] ?? ''),
            ];
        } else {
            $data['value'] = (string) ($data['single_value'] ?? '');
        }

        unset($data['single_value']);

        return $data;
    }

    private static function isTranslated(mixed $key): bool
    {
        return SettingKey::tryFrom((string) $key)?->isTranslatedText() === true;
    }
}
