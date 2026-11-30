<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\UserRole;
use App\Models\Unit;
use App\Models\User;
use App\Support\DashboardPeriod;
use App\Support\RevenueReport;
use Filament\Facades\Filament;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class RevenueByUnit extends ChartWidget
{
    use InteractsWithPageFilters;

    public static function canView(): bool
    {
        $user = Filament::auth()->user();

        return $user instanceof User && $user->role === UserRole::Admin;
    }

    public function getHeading(): string
    {
        return __('admin.dashboard.revenue_by_unit');
    }

    public function getDescription(): ?string
    {
        return DashboardPeriod::fromFilters($this->pageFilters ?? [])->timezoneLabel();
    }

    protected function getData(): array
    {
        $totals = RevenueReport::byUnit(DashboardPeriod::fromFilters($this->pageFilters ?? []));
        $names = Unit::query()
            ->whereIn('id', array_keys($totals))
            ->pluck('name', 'id');

        return [
            'datasets' => [[
                'label' => __('admin.dashboard.revenue'),
                'data' => array_values($totals),
                'backgroundColor' => '#0f766e',
            ]],
            'labels' => array_map(
                fn (int $unitId): string => (string) ($names[$unitId] ?? __('admin.fields.unit')),
                array_keys($totals),
            ),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
