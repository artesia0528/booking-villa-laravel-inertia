<?php

declare(strict_types=1);

namespace App\Filament\Resources\GalleryItems\Schemas;

use App\Support\MediaAltFields;
use App\Support\TranslatableFields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GalleryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('unit_id')
                    ->label(__('admin.fields.unit'))
                    ->relationship('unit', 'slug')
                    ->searchable()
                    ->preload(),
                TextInput::make('category')
                    ->label(__('admin.fields.category'))
                    ->required(),
                ...TranslatableFields::textareas('caption'),
                TextInput::make('sort_order')
                    ->label(__('admin.fields.sort_order'))
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label(__('admin.fields.is_active'))
                    ->default(true),
                MediaAltFields::upload('gallery', __('admin.fields.gallery'), true),
                ...MediaAltFields::make('gallery', __('admin.fields.gallery')),
            ]);
    }
}
