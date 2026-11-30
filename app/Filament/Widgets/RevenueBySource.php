<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\DashboardPeriod;
use App\Support\RevenueReport;
use Filament\Facades\Filament;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class RevenueBySource extends ChartWidget
{
    use InteractsWithPageFilters;

    public static function canView(): bool
    {
        $user = Filament::auth()->user();

        return $user instanceof User && $user->role === UserRole::Admin;
    }

    public function getHeading(): string
    {
        return __('admin.dashboard.revenue_by_source');
    }

    public function getDescription(): ?string
    {
        return DashboardPeriod::fromFilters($this->pageFilters ?? [])->timezoneLabel();
    }

    protected function getData(): array
    {
        $totals = RevenueReport::bySource(DashboardPeriod::fromFilters($this->pageFilters ?? []));
        $colors = ['#0f766e', '#f59e0b', '#6366f1', '#dc2626'];

        return [
            'datasets' => [
                [
                    'label' => __('admin.dashboard.revenue'),
                    'data' => array_values($totals),
                    'backgroundColor' => array_slice($colors, 0, max(1, count($totals))),
                ],
            ],
            'labels' => array_map(
                fn (string $source): string => __('admin.source.'.$source),
                array_keys($totals),
            ),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
