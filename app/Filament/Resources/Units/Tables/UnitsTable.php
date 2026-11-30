<?php

namespace App\Filament\Resources\Units\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UnitsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label(__('admin.fields.name'))->searchable(),
                TextColumn::make('property.name')->label(__('admin.fields.property'))->searchable(),
                TextColumn::make('type')->label(__('admin.fields.type'))->badge(),
                TextColumn::make('base_price')->label(__('admin.fields.base_price'))->money('IDR', locale: 'id_ID', decimalPlaces: 0)->sortable(),
                TextColumn::make('quantity')->label(__('admin.fields.quantity'))->sortable(),
                TextColumn::make('max_guests')->label(__('admin.fields.max_guests'))->sortable(),
                IconColumn::make('allow_web_booking')->label(__('admin.fields.allow_web_booking'))->boolean(),
                IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
            ])
            ->filters([
                SelectFilter::make('property_id')->label(__('admin.fields.property'))->relationship('property', 'name')->searchable(),
                SelectFilter::make('type')->label(__('admin.fields.type')),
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
