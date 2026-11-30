<?php

declare(strict_types=1);

namespace App\Filament\Resources\Testimonials\Schemas;

use App\Support\MediaAltFields;
use App\Support\TranslatableFields;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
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
                TextInput::make('guest_name')
                    ->label(__('admin.fields.guest_name'))
                    ->required(),
                TextInput::make('guest_origin')
                    ->label(__('admin.fields.guest_origin')),
                DatePicker::make('stayed_at')
                    ->label(__('admin.fields.stayed_at')),
                ...TranslatableFields::textInputs('role'),
                ...TranslatableFields::textareas('quote', true),
                TextInput::make('rating')
                    ->label(__('admin.fields.rating'))
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(5),
                TextInput::make('sort_order')
                    ->label(__('admin.fields.sort_order'))
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label(__('admin.fields.is_active'))
                    ->default(true),
                Toggle::make('is_featured')
                    ->label(__('admin.fields.is_featured'))
                    ->default(false),
                MediaAltFields::upload('photo', __('admin.fields.photo')),
                ...MediaAltFields::make('photo', __('admin.fields.photo')),
            ]);
    }
}
