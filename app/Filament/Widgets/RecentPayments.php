<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\PaymentType;
use App\Enums\UserRole;
use App\Models\User;
use App\Support\DashboardPeriod;
use App\Support\RevenueReport;
use Filament\Facades\Filament;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentPayments extends TableWidget
{
    use InteractsWithPageFilters;

    public static function canView(): bool
    {
        $user = Filament::auth()->user();

        return $user instanceof User && $user->role === UserRole::Admin;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('admin.dashboard.recent_payments'))
            ->query(fn (): Builder => RevenueReport::query(DashboardPeriod::fromFilters($this->pageFilters ?? []))
                ->with('booking')
                ->latest('payments.paid_at')
                ->limit(10))
            ->columns([
                TextColumn::make('booking.code')
                    ->label(__('admin.fields.booking')),
                TextColumn::make('type')
                    ->label(__('admin.fields.type'))
                    ->badge()
                    ->formatStateUsing(fn (PaymentType $state): string => __('admin.payment_type.'.$state->value))
                    ->color(fn (PaymentType $state): string => $state === PaymentType::Refund ? 'danger' : 'success'),
                TextColumn::make('amount')
                    ->label(__('admin.fields.amount'))
                    ->money('IDR')
                    ->color(fn ($record): string => $record->type === PaymentType::Refund ? 'danger' : 'success'),
                TextColumn::make('paid_at')
                    ->label(__('admin.fields.paid_at'))
                    ->dateTime(),
            ])
            ->defaultSort('payments.paid_at', 'desc');
    }
}
