<?php

namespace App\Filament\Resources\BlockedDates\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BlockedDateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('unit_id')
                    ->label(__('admin.resources.units'))
                    ->relationship('unit', 'name')
                    ->required(),
                DatePicker::make('start_date')
                    ->label(__('admin.fields.start_date'))
                    ->required(),
                DatePicker::make('end_date')
                    ->label(__('admin.fields.end_date'))
                    ->afterOrEqual('start_date')
                    ->required(),
                TextInput::make('source')
                    ->label(__('admin.fields.source'))
                    ->default('manual')
                    ->required(),
                TextInput::make('note')
                    ->label(__('admin.fields.note')),
            ]);
    }
}
