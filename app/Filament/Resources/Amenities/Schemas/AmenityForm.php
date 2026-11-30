<?php

namespace App\Filament\Resources\Amenities\Schemas;

use App\Support\TranslatableFields;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AmenityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')
                    ->label(__('admin.fields.key'))
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('icon')
                    ->label(__('admin.fields.icon')),
                ...TranslatableFields::textInputs('name', true),
            ]);
    }
}
