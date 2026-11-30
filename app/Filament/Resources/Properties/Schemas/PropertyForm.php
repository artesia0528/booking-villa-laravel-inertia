<?php

namespace App\Filament\Resources\Properties\Schemas;

use App\Support\MediaAltFields;
use App\Support\TranslatableFields;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PropertyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ...TranslatableFields::textInputs('name', true),
                ...TranslatableFields::textareas('tagline'),
                TextInput::make('slug')
                    ->label(__('admin.fields.slug'))
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('address')
                    ->label(__('admin.fields.address'))
                    ->required(),
                TextInput::make('city')
                    ->label(__('admin.fields.city'))
                    ->required(),
                TextInput::make('lat')
                    ->label(__('admin.fields.lat'))
                    ->numeric(),
                TextInput::make('lng')
                    ->label(__('admin.fields.lng'))
                    ->numeric(),
                TextInput::make('phone')
                    ->label(__('admin.fields.phone'))
                    ->tel(),
                TextInput::make('whatsapp_number')
                    ->label(__('admin.fields.whatsapp_number'))
                    ->required(),
                TextInput::make('email')
                    ->label(__('admin.fields.email'))
                    ->email(),
                TextInput::make('sort_order')
                    ->label(__('admin.fields.sort_order'))
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label(__('admin.fields.is_active'))
                    ->default(true),
                MediaAltFields::upload('cover', __('admin.fields.cover')),
                ...MediaAltFields::make('cover', __('admin.fields.cover')),
            ]);
    }
}
