<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\BookingOperationsReport;
use App\Support\DashboardPeriod;
use App\Support\RevenueReport;
use Filament\Facades\Filament;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class RevenueOverview extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    public static function canView(): bool
    {
        $user = Filament::auth()->user();

        return $user instanceof User && $user->role === UserRole::Admin;
    }

    protected function getDescription(): ?string
    {
        return DashboardPeriod::fromFilters($this->pageFilters ?? [])->timezoneLabel();
    }

    protected function getStats(): array
    {
        $period = DashboardPeriod::fromFilters($this->pageFilters ?? []);
        $stats = BookingOperationsReport::stats($period);

        return [
            Stat::make(__('admin.dashboard.revenue'), Number::currency(RevenueReport::total($period), 'IDR', locale: 'id', precision: 0)),
            Stat::make(__('admin.dashboard.bookings'), number_format($stats['bookings'])),
            Stat::make(__('admin.dashboard.occupancy'), Number::percentage($stats['occupancy'], precision: 1)),
            Stat::make(__('admin.dashboard.average_booking_value'), Number::currency($stats['average_booking_value'], 'IDR', locale: 'id', precision: 0)),
            Stat::make(__('admin.dashboard.average_nights'), number_format($stats['average_nights'], 1)),
        ];
    }
}
