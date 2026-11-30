<?php

namespace App\Filament\Resources\RateRules\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RateRulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('unit.name')->label(__('admin.fields.unit'))->searchable(),
                TextColumn::make('start_date')->label(__('admin.fields.start_date'))->date()->sortable(),
                TextColumn::make('end_date')->label(__('admin.fields.end_date'))->date()->sortable(),
                TextColumn::make('day_type')->label(__('admin.fields.day_type'))->badge(),
                TextColumn::make('price')->label(__('admin.fields.price'))->money('IDR', locale: 'id_ID', decimalPlaces: 0)->sortable(),
                TextColumn::make('priority')->label(__('admin.fields.priority'))->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
