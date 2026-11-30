<?php

namespace App\Filament\Resources\RateRules;

use App\Filament\Resources\RateRules\Pages\CreateRateRule;
use App\Filament\Resources\RateRules\Pages\EditRateRule;
use App\Filament\Resources\RateRules\Pages\ListRateRules;
use App\Filament\Resources\RateRules\Schemas\RateRuleForm;
use App\Filament\Resources\RateRules\Tables\RateRulesTable;
use App\Models\RateRule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RateRuleResource extends Resource
{
    protected static ?string $model = RateRule::class;

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('admin.groups.villa');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function getModelLabel(): string
    {
        return __('admin.resources.rate_rules');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.rate_rules');
    }

    public static function form(Schema $schema): Schema
    {
        return RateRuleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RateRulesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRateRules::route('/'),
            'create' => CreateRateRule::route('/create'),
            'edit' => EditRateRule::route('/{record}/edit'),
        ];
    }
}
