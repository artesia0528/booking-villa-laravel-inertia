<?php

namespace App\Filament\Resources\RateRules\Schemas;

use App\Enums\RateDayType;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RateRuleForm
{
    public static function configure(Schema $schema, bool $withUnit = true): Schema
    {
        $components = [];

        if ($withUnit) {
            $components[] = Select::make('unit_id')
                ->label(__('admin.resources.units'))
                ->relationship('unit', 'name')
                ->required();
        }

        return $schema
            ->components([
                ...$components,
                DatePicker::make('start_date')
                    ->label(__('admin.fields.start_date'))
                    ->required(),
                DatePicker::make('end_date')
                    ->label(__('admin.fields.end_date'))
                    ->afterOrEqual('start_date')
                    ->required(),
                Select::make('day_type')
                    ->label(__('admin.fields.day_type'))
                    ->options(RateDayType::class)
                    ->required(),
                TextInput::make('price')
                    ->label(__('admin.fields.price'))
                    ->numeric()
                    ->minValue(0)
                    ->required(),
                TextInput::make('priority')
                    ->label(__('admin.fields.priority'))
                    ->numeric()
                    ->default(0),
            ]);
    }
}
