<?php

namespace App\Filament\Resources\Faqs\Schemas;

use App\Support\TranslatableFields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FaqForm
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
                    ->label(__('admin.fields.category')),
                ...TranslatableFields::textInputs('question', true),
                ...TranslatableFields::textareas('answer', true),
                TextInput::make('sort_order')
                    ->label(__('admin.fields.sort_order'))
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label(__('admin.fields.is_active'))
                    ->default(true),
            ]);
    }
}
