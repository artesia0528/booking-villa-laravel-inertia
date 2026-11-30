<?php

namespace App\Filament\Resources\Units\Schemas;

use App\Enums\UnitType;
use App\Support\MediaAltFields;
use App\Support\TranslatableFields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class UnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('property_id')
                    ->label(__('admin.resources.properties'))
                    ->relationship('property', 'name')
                    ->required(),
                Select::make('type')
                    ->label(__('admin.fields.type'))
                    ->options(UnitType::class)
                    ->required(),
                TextInput::make('slug')
                    ->label(__('admin.fields.slug'))
                    ->required()
                    ->unique(ignoreRecord: true),
                ...TranslatableFields::textInputs('name', true),
                ...TranslatableFields::textareas('summary'),
                ...TranslatableFields::textareas('description'),
                TextInput::make('quantity')
                    ->label(__('admin.fields.quantity'))
                    ->numeric()
                    ->minValue(1)
                    ->default(1)
                    ->required(),
                TextInput::make('bedrooms')
                    ->label(__('admin.fields.bedrooms'))
                    ->numeric(),
                TextInput::make('bathrooms')
                    ->label(__('admin.fields.bathrooms'))
                    ->numeric(),
                TextInput::make('max_guests')
                    ->label(__('admin.fields.max_guests'))
                    ->numeric()
                    ->minValue(1)
                    ->default(2)
                    ->required(),
                TextInput::make('base_guests')
                    ->label(__('admin.fields.base_guests'))
                    ->numeric()
                    ->minValue(1)
                    ->default(2)
                    ->required(),
                TextInput::make('base_price')
                    ->label(__('admin.fields.base_price'))
                    ->numeric()
                    ->minValue(0)
                    ->required(),
                TextInput::make('extra_guest_fee')
                    ->label(__('admin.fields.extra_guest_fee'))
                    ->numeric()
                    ->minValue(0)
                    ->default(0),
                TextInput::make('cleaning_fee')
                    ->label(__('admin.fields.cleaning_fee'))
                    ->numeric()
                    ->minValue(0)
                    ->default(0),
                TextInput::make('min_stay')
                    ->label(__('admin.fields.min_stay'))
                    ->numeric()
                    ->minValue(1)
                    ->default(1)
                    ->required(),
                TextInput::make('max_stay')
                    ->label(__('admin.fields.max_stay'))
                    ->numeric()
                    ->minValue(1),
                TimePicker::make('check_in_time')
                    ->label(__('admin.fields.check_in_time')),
                TimePicker::make('check_out_time')
                    ->label(__('admin.fields.check_out_time')),
                Toggle::make('allow_web_booking')
                    ->label(__('admin.fields.allow_web_booking'))
                    ->default(true),
                Toggle::make('allow_whatsapp')
                    ->label(__('admin.fields.allow_whatsapp'))
                    ->default(true),
                Toggle::make('is_active')
                    ->label(__('admin.fields.is_active'))
                    ->default(true),
                Toggle::make('is_featured')
                    ->label(__('admin.fields.is_featured'))
                    ->default(false),
                TextInput::make('sort_order')
                    ->label(__('admin.fields.sort_order'))
                    ->numeric()
                    ->default(0),
                MediaAltFields::upload('cover', __('admin.fields.cover')),
                ...MediaAltFields::make('cover', __('admin.fields.cover')),
                MediaAltFields::upload('gallery', __('admin.fields.gallery'), true),
                ...MediaAltFields::make('gallery', __('admin.fields.gallery')),
                Section::make(__('admin.fields.advanced'))
                    ->collapsed()
                    ->schema([
                        TextInput::make('external_platform')
                            ->label(__('admin.fields.external_platform')),
                        TextInput::make('external_url')
                            ->label(__('admin.fields.external_url'))
                            ->url(),
                        TextInput::make('ical_import_url')
                            ->label(__('admin.fields.ical_import_url'))
                            ->url(),
                        TextInput::make('ical_export_token')
                            ->label(__('admin.fields.ical_export_token'))
                            ->default(fn (): string => Str::uuid()->toString())
                            ->required()
                            ->unique(ignoreRecord: true),
                    ]),
            ]);
    }
}
