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

class RevenueChart extends ChartWidget
{
    use InteractsWithPageFilters;

    public static function canView(): bool
    {
        $user = Filament::auth()->user();

        return $user instanceof User && $user->role === UserRole::Admin;
    }

    public function getHeading(): string
    {
        return __('admin.dashboard.revenue_by_date');
    }

    public function getDescription(): ?string
    {
        return DashboardPeriod::fromFilters($this->pageFilters ?? [])->timezoneLabel();
    }

    protected function getData(): array
    {
        $report = RevenueReport::byDay(DashboardPeriod::fromFilters($this->pageFilters ?? []));

        return [
            'datasets' => [
                [
                    'label' => __('admin.dashboard.revenue'),
                    'data' => $report['values'],
                    'borderColor' => '#0f766e',
                    'backgroundColor' => 'rgba(15, 118, 110, 0.15)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $report['labels'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
