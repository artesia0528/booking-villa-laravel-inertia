<?php

namespace App\Filament\Resources\Testimonials\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestimonialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('guest_name')->label(__('admin.fields.guest_name'))->searchable(),
                TextColumn::make('guest_origin')->label(__('admin.fields.guest_origin')),
                TextColumn::make('quote')->label(__('admin.fields.quote'))->limit(50),
                TextColumn::make('rating')->label(__('admin.fields.rating'))->sortable(),
                IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
                IconColumn::make('is_featured')->label(__('admin.fields.is_featured'))->boolean(),
                TextColumn::make('sort_order')->label(__('admin.fields.sort_order'))->sortable(),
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
