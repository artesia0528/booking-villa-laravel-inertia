<?php

namespace App\Filament\Resources\Faqs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FaqsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('unit.slug')->label(__('admin.fields.unit'))->searchable(),
                TextColumn::make('category')->label(__('admin.fields.category'))->searchable(),
                TextColumn::make('question')->label(__('admin.fields.question'))->searchable(),
                TextColumn::make('answer')->label(__('admin.fields.answer'))->limit(50),
                TextColumn::make('sort_order')->label(__('admin.fields.sort_order'))->sortable(),
                IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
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
