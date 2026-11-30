<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Actions\CancelBooking;
use App\Actions\CreateBooking;
use App\Enums\AddonPricingBasis;
use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Exceptions\UnitNotAvailableException;
use App\Models\Addon;
use App\Models\Booking;
use App\Models\Unit;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label(__('admin.fields.code'))->searchable(),
                TextColumn::make('unit.name')->label(__('admin.fields.unit'))->searchable(),
                TextColumn::make('guest_name')->label(__('admin.fields.guest_name'))->searchable(),
                TextColumn::make('guest_email')->label(__('admin.fields.guest_email'))->searchable(),
                TextColumn::make('check_in')->label(__('admin.fields.check_in'))->date()->sortable(),
                TextColumn::make('check_out')->label(__('admin.fields.check_out'))->date()->sortable(),
                TextColumn::make('nights')->label(__('admin.fields.nights'))->sortable(),
                TextColumn::make('guests')->label(__('admin.fields.guests'))->sortable(),
                TextColumn::make('source')->label(__('admin.fields.source'))->badge()->sortable(),
                TextColumn::make('status')->label(__('admin.fields.status'))->badge()->sortable(),
                TextColumn::make('total')->label(__('admin.fields.total'))->money('IDR', locale: 'id_ID', decimalPlaces: 0)->sortable()->visible(fn (): bool => self::isAdmin()),
                TextColumn::make('paid_at')->label(__('admin.fields.paid_at'))->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true)->visible(fn (): bool => self::isAdmin()),
                TextColumn::make('cancelled_at')->label(__('admin.fields.cancelled_at'))->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->label(__('admin.fields.created_at'))->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('admin.fields.status'))->options(BookingStatus::class),
                SelectFilter::make('source')->label(__('admin.fields.source'))->options(BookingSource::class),
                SelectFilter::make('unit_id')->label(__('admin.fields.unit'))->relationship('unit', 'name')->searchable(),
                Filter::make('check_in_range')
                    ->label(__('admin.fields.check_in'))
                    ->form([
                        DatePicker::make('from')->label(__('admin.dashboard.start_date')),
                        DatePicker::make('to')->label(__('admin.dashboard.end_date')),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('check_in', '>=', $date))
                            ->when($data['to'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('check_in', '<=', $date));
                    }),
            ])
            ->headerActions([
                Action::make('create_manual_booking')
                    ->label(__('admin.actions.create_manual_booking'))
                    ->form([
                        Select::make('unit_id')
                            ->label(__('admin.fields.unit'))
                            ->options(Unit::query()->where('is_active', true)->pluck('name', 'id'))
                            ->required()
                            ->searchable(),
                        TextInput::make('guest_name')->label(__('admin.fields.guest_name'))->required(),
                        TextInput::make('guest_email')->label(__('admin.fields.guest_email'))->email()->required(),
                        TextInput::make('guest_phone')->label(__('admin.fields.guest_phone'))->tel(),
                        Select::make('locale')->label(__('admin.fields.locale'))->options(config('locales'))->default(config('app.locale'))->required(),
                        DatePicker::make('check_in')->label(__('admin.fields.check_in'))->default(today(config('booking.timezone'))->addDay())->required(),
                        DatePicker::make('check_out')->label(__('admin.fields.check_out'))->after('check_in')->required(),
                        TextInput::make('guests')->label(__('admin.fields.guests'))->numeric()->minValue(1)->default(2)->required(),
                        TextInput::make('quantity')->label(__('admin.fields.quantity'))->numeric()->minValue(1)->default(1)->required(),
                        CheckboxList::make('addon_ids')
                            ->label(__('admin.fields.addons'))
                            ->options(Addon::query()->where('is_active', true)->pluck('name', 'id'))
                            ->descriptions(Addon::query()->where('is_active', true)->pluck('pricing_basis', 'id')->map(fn (AddonPricingBasis $basis): string => $basis->value)->all()),
                        Textarea::make('notes')->label(__('admin.fields.notes'))->columnSpanFull(),
                    ])
                    ->action(function (array $data, CreateBooking $createBooking): void {
                        try {
                            $createBooking->handle([
                                ...$data,
                                'unit' => Unit::query()->findOrFail($data['unit_id']),
                                'user_id' => Auth::id(),
                                'source' => BookingSource::Manual,
                                'status' => BookingStatus::Confirmed,
                            ]);

                            Notification::make()->success()->title(__('admin.notification.booking_created'))->send();
                        } catch (UnitNotAvailableException) {
                            Notification::make()->danger()->title(__('admin.notification.booking_unavailable'))->send();
                        } catch (InvalidArgumentException) {
                            Notification::make()->danger()->title(__('admin.notification.booking_invalid'))->send();
                        }
                    }),
            ])
            ->recordActions([
                Action::make('cancel_booking')
                    ->label(__('admin.actions.cancel_booking'))
                    ->requiresConfirmation()
                    ->visible(fn (Booking $record): bool => $record->isCancellable())
                    ->action(function (Booking $record, CancelBooking $cancelBooking): void {
                        $cancelBooking->handle($record);

                        Notification::make()->success()->title(__('admin.notification.booking_cancelled'))->send();
                    }),
            ]);
    }

    private static function isAdmin(): bool
    {
        $user = Auth::user();

        return $user instanceof User && $user->role === UserRole::Admin;
    }
}
