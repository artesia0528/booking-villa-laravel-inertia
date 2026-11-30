<?php

namespace App\Filament\Resources\BlockedDates\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BlockedDatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('unit.name')->label(__('admin.fields.unit'))->searchable(),
                TextColumn::make('start_date')->label(__('admin.fields.start_date'))->date()->sortable(),
                TextColumn::make('end_date')->label(__('admin.fields.end_date'))->date()->sortable(),
                TextColumn::make('source')->label(__('admin.fields.source'))->badge(),
                TextColumn::make('note')->label(__('admin.fields.note'))->searchable(),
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
