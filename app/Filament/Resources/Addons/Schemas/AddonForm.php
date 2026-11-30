<?php

namespace App\Filament\Resources\Addons\Schemas;

use App\Enums\AddonPricingBasis;
use App\Support\TranslatableFields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AddonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ...TranslatableFields::textInputs('name', true),
                ...TranslatableFields::textareas('description'),
                TextInput::make('price')
                    ->label(__('admin.fields.price'))
                    ->numeric()
                    ->minValue(0)
                    ->required(),
                Select::make('pricing_basis')
                    ->label(__('admin.fields.pricing_basis'))
                    ->options(AddonPricingBasis::class)
                    ->required(),
                Toggle::make('is_active')
                    ->label(__('admin.fields.is_active'))
                    ->default(true),
            ]);
    }
}
