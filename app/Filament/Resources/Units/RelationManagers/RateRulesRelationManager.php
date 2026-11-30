<?php

declare(strict_types=1);

namespace App\Filament\Resources\Units\RelationManagers;

use App\Filament\Resources\RateRules\Schemas\RateRuleForm;
use App\Filament\Resources\RateRules\Tables\RateRulesTable;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

final class RateRulesRelationManager extends RelationManager
{
    protected static string $relationship = 'rateRules';

    protected static ?string $recordTitleAttribute = 'price';

    public function form(Schema $schema): Schema
    {
        return RateRuleForm::configure($schema, false);
    }

    public function table(Table $table): Table
    {
        return RateRulesTable::configure($table)
            ->headerActions([
                CreateAction::make()->label(__('admin.actions.create')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
