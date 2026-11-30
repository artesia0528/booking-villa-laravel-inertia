<?php

namespace App\Filament\Resources\PageSections\Tables;

use App\Models\PageSection;
use App\Support\SectionRegistry;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PageSectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('page')->label(__('admin.fields.page'))->searchable()->sortable(),
                TextColumn::make('key')->label(__('admin.fields.key'))->searchable(),
                TextColumn::make('type')->label(__('admin.fields.type'))->badge(),
                TextColumn::make('sort_order')->label(__('admin.fields.sort_order'))->sortable(),
                IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
            ])
            ->filters([
                SelectFilter::make('page')->label(__('admin.fields.page'))->options(array_combine(
                    SectionRegistry::pages(),
                    SectionRegistry::pages(),
                )),
                SelectFilter::make('type')->label(__('admin.fields.type')),
            ])
            ->recordActions([
                Action::make('view_site')
                    ->label(__('admin.actions.view_site'))
                    ->url(fn (PageSection $record): string => route('home', ['locale' => config('app.locale')]).'#'.$record->key)
                    ->openUrlInNewTab(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
