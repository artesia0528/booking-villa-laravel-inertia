<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\BookingOperationsReport;
use App\Support\DashboardPeriod;
use Filament\Facades\Filament;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class BookingOperations extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    public static function canView(): bool
    {
        $user = Filament::auth()->user();

        return $user instanceof User
            && in_array($user->role, [UserRole::Admin, UserRole::Staff], true);
    }

    protected function getHeading(): ?string
    {
        return __('admin.dashboard.booking_operations');
    }

    protected function getDescription(): ?string
    {
        return DashboardPeriod::fromFilters($this->pageFilters ?? [])->timezoneLabel();
    }

    protected function getStats(): array
    {
        $stats = BookingOperationsReport::stats(DashboardPeriod::fromFilters($this->pageFilters ?? []));

        return [
            Stat::make(__('admin.dashboard.bookings'), number_format($stats['bookings'])),
            Stat::make(__('admin.dashboard.pending'), number_format($stats['pending'])),
            Stat::make(__('admin.dashboard.guests'), number_format($stats['guests'])),
            Stat::make(__('admin.dashboard.check_ins'), number_format($stats['check_ins'])),
            Stat::make(__('admin.dashboard.check_outs'), number_format($stats['check_outs'])),
            Stat::make(__('admin.dashboard.average_nights'), number_format($stats['average_nights'], 1)),
            Stat::make(__('admin.dashboard.cancellation_rate'), Number::percentage($stats['cancellation_rate'], precision: 1)),
            Stat::make(__('admin.dashboard.expired'), number_format($stats['expired'])),
        ];
    }
}
