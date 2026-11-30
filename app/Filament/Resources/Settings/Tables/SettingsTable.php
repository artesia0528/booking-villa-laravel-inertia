<?php

namespace App\Filament\Resources\Settings\Tables;

use App\Models\Setting;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')->label(__('admin.fields.key'))->searchable(),
                TextColumn::make('value')
                    ->label(__('admin.fields.value'))
                    ->formatStateUsing(fn (?Setting $record): string => is_array($value = $record?->getAttribute('value'))
                        ? (string) ($value['id'] ?? '')
                        : (string) ($value ?? ''))
                    ->limit(60),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
