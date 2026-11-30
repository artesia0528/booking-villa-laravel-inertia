<?php

namespace App\Filament\Pages;

use App\Support\DashboardPeriod;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    public function filtersForm(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('admin.dashboard.period'))
                ->columns(3)
                ->schema([
                    Select::make('preset')
                        ->label(__('admin.dashboard.preset'))
                        ->options(DashboardPeriod::options())
                        ->default('30d')
                        ->live(),
                    DatePicker::make('startDate')
                        ->label(__('admin.dashboard.start_date'))
                        ->visible(fn (Get $get): bool => $get('preset') === 'custom'),
                    DatePicker::make('endDate')
                        ->label(__('admin.dashboard.end_date'))
                        ->visible(fn (Get $get): bool => $get('preset') === 'custom'),
                ]),
        ]);
    }

    public function getTitle(): string
    {
        return __('admin.resources.dashboard');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.resources.dashboard');
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('admin.groups.dashboard');
    }
}
