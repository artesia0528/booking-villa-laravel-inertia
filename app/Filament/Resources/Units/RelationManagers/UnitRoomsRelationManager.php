<?php

declare(strict_types=1);

namespace App\Filament\Resources\Units\RelationManagers;

use App\Support\MediaAltFields;
use App\Support\TranslatableFields;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

final class UnitRoomsRelationManager extends RelationManager
{
    protected static string $relationship = 'unitRooms';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                ...TranslatableFields::textInputs('name', true),
                TextInput::make('bed_type')
                    ->label(__('admin.fields.bed_type')),
                TextInput::make('sort_order')
                    ->label(__('admin.fields.sort_order'))
                    ->numeric()
                    ->default(0),
                MediaAltFields::upload('gallery', __('admin.fields.gallery'), true),
                ...MediaAltFields::make('gallery', __('admin.fields.gallery')),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name')->label(__('admin.fields.name'))->searchable(),
                TextColumn::make('bed_type')->label(__('admin.fields.bed_type')),
                TextColumn::make('sort_order')->label(__('admin.fields.sort_order'))->sortable(),
            ])
            ->headerActions([
                CreateAction::make()->label(__('admin.actions.create')),
            ])
            ->recordActions([
                EditAction::make()->label(__('admin.actions.edit')),
                DeleteAction::make()->label(__('admin.actions.delete')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
