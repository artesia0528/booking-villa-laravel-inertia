<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\BookingOperationsReport;
use Filament\Facades\Filament;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class UpcomingBookings extends TableWidget
{
    public static function canView(): bool
    {
        $user = Filament::auth()->user();

        return $user instanceof User
            && in_array($user->role, [UserRole::Admin, UserRole::Staff], true);
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('admin.dashboard.upcoming_bookings'))
            ->records(fn (): array => BookingOperationsReport::upcoming())
            ->columns([
                TextColumn::make('guest_name')
                    ->label(__('admin.fields.guest_name')),
                TextColumn::make('unit')
                    ->label(__('admin.fields.unit')),
                TextColumn::make('date')
                    ->label(__('admin.dashboard.date'))
                    ->date('d M Y'),
                TextColumn::make('kind')
                    ->label(__('admin.dashboard.type'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => __('admin.dashboard.'.$state)),
            ])
            ->emptyStateHeading(__('admin.dashboard.no_upcoming_bookings'));
    }
}
