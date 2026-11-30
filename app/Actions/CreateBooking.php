<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\AddonPricingBasis;
use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Exceptions\UnitNotAvailableException;
use App\Models\Addon;
use App\Models\Booking;
use App\Models\BookingNight;
use App\Models\Unit;
use App\ValueObjects\PriceQuote;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * @phpstan-type BookingData array{
 *     unit?: Unit,
 *     source?: BookingSource|string,
 *     status?: BookingStatus|string,
 *     idempotency_key?: mixed,
 *     check_in?: mixed,
 *     check_out?: mixed,
 *     quantity?: mixed,
 *     guests?: mixed,
 *     addon_ids?: mixed,
 *     allow_past_check_in?: mixed,
 *     user_id?: mixed,
 *     guest_name?: mixed,
 *     guest_email?: mixed,
 *     guest_phone?: mixed,
 *     locale?: mixed,
 *     notes?: mixed,
 * }
 * @phpstan-type AddonSelection array{addon: Addon, quantity?: int}
 */
final class CreateBooking
{
    public function __construct(
        private ExpireBookings $expireBookings,
        private PriceCalculator $priceCalculator,
    ) {}

    /**
     * @param  BookingData  $data
     */
    public function handle(array $data): Booking
    {
        $unit = $data['unit'] ?? throw new InvalidArgumentException('Unit is required.');
        $source = $this->source($data['source'] ?? BookingSource::Web);
        $status = $this->status($data['status'] ?? BookingStatus::Pending);
        $idempotencyKey = $this->nullableString($data['idempotency_key'] ?? null);

        if ($idempotencyKey !== null) {
            $existing = Booking::withTrashed()
                ->where('idempotency_key', $idempotencyKey)
                ->first();

            if ($existing !== null) {
                return $existing;
            }
        }

        $checkIn = CarbonImmutable::parse((string) ($data['check_in'] ?? ''), config('booking.timezone'))->startOfDay();
        $checkOut = CarbonImmutable::parse((string) ($data['check_out'] ?? ''), config('booking.timezone'))->startOfDay();

        try {
            return DB::transaction(fn (): Booking => $this->create(
                unit: $unit,
                source: $source,
                status: $status,
                idempotencyKey: $idempotencyKey,
                checkIn: $checkIn,
                checkOut: $checkOut,
                data: $data,
            ));
        } catch (UniqueConstraintViolationException $exception) {
            if (! str_contains(strtolower($exception->getMessage()), 'booking_nights')) {
                throw $exception;
            }

            throw UnitNotAvailableException::unavailable();
        }
    }

    /**
     * @param  BookingData  $data
     */
    private function create(
        Unit $unit,
        BookingSource $source,
        BookingStatus $status,
        ?string $idempotencyKey,
        CarbonInterface $checkIn,
        CarbonInterface $checkOut,
        array $data,
    ): Booking {
        $unitIds = $this->unitsToLock($unit);
        $lockedUnits = Unit::query()
            ->whereIn('id', $unitIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($lockedUnits->count() !== count($unitIds)) {
            throw new InvalidArgumentException('Selected unit is not available.');
        }

        $unit = $lockedUnits->firstWhere('id', $unit->id);
        $this->expireBookings->expirePendingBetween($unit, $checkIn, $checkOut);
        $this->validateStay(
            unit: $unit,
            source: $source,
            checkIn: $checkIn,
            checkOut: $checkOut,
            quantity: (int) ($data['quantity'] ?? 1),
            guests: (int) ($data['guests'] ?? 0),
            data: $data,
        );

        $quantity = (int) ($data['quantity'] ?? 1);
        $guests = (int) ($data['guests'] ?? 0);
        $availability = (new AvailabilityQuery($unit))->execute($checkIn, $checkOut, $quantity);

        if (! $availability['available']) {
            throw $availability['unavailable_reason'] === 'hybrid_unsupported'
                ? UnitNotAvailableException::hybrid()
                : UnitNotAvailableException::unavailable();
        }

        $addons = $this->resolveAddons($data['addon_ids'] ?? []);
        $quote = $this->priceCalculator->calculate($unit, $checkIn, $checkOut, $guests, $quantity, $addons);
        $booking = $this->createBooking(
            unit: $unit,
            source: $source,
            status: $status,
            idempotencyKey: $idempotencyKey,
            checkIn: $checkIn,
            checkOut: $checkOut,
            quantity: $quantity,
            guests: $guests,
            quote: $quote,
            data: $data,
        );

        $this->reserveNights($booking, $unit, $checkIn, $checkOut, $quantity);
        $this->snapshotAddons($booking, $addons, $quote->nights());

        return $booking;
    }

    /**
     * @return list<int>
     */
    private function unitsToLock(Unit $unit): array
    {
        if ($unit->parent_id !== null || $unit->children()->exists()) {
            throw UnitNotAvailableException::hybrid();
        }

        return [$unit->id];
    }

    /**
     * @param  BookingData  $data
     */
    private function validateStay(
        Unit $unit,
        BookingSource $source,
        CarbonInterface $checkIn,
        CarbonInterface $checkOut,
        int $quantity,
        int $guests,
        array $data,
    ): void {
        $allowPastCheckIn = (bool) ($data['allow_past_check_in'] ?? false);

        if ($allowPastCheckIn && $source !== BookingSource::Manual) {
            throw new InvalidArgumentException('Past check-in is only allowed for manual bookings.');
        }

        if (! $allowPastCheckIn
            && $checkIn->toDateString() < today(config('booking.timezone'))->toDateString()) {
            throw new InvalidArgumentException('Check-in cannot be in the past.');
        }

        if ($checkOut->lessThanOrEqualTo($checkIn)) {
            throw new InvalidArgumentException('Stay must include at least one night.');
        }

        $nights = (int) $checkIn->diffInDays($checkOut);

        if ($nights < $unit->min_stay) {
            throw new InvalidArgumentException('Stay is shorter than the minimum stay.');
        }

        if ($unit->max_stay !== null && $nights > $unit->max_stay) {
            throw new InvalidArgumentException('Stay is longer than the maximum stay.');
        }

        if ($quantity < 1 || $quantity > $unit->quantity) {
            throw new InvalidArgumentException('Quantity exceeds the unit capacity.');
        }

        if ($guests < 1 || $guests > $unit->max_guests * $quantity) {
            throw new InvalidArgumentException('Guests exceed the unit capacity.');
        }

        if (! $unit->is_active || ($source === BookingSource::Web && ! $unit->allow_web_booking)) {
            throw new InvalidArgumentException('Unit is not bookable.');
        }
    }

    /**
     * @param  BookingData  $data
     */
    private function createBooking(
        Unit $unit,
        BookingSource $source,
        BookingStatus $status,
        ?string $idempotencyKey,
        CarbonInterface $checkIn,
        CarbonInterface $checkOut,
        int $quantity,
        int $guests,
        PriceQuote $quote,
        array $data,
    ): Booking {
        $guestName = trim((string) ($data['guest_name'] ?? ''));
        $guestEmail = trim((string) ($data['guest_email'] ?? ''));

        if ($guestName === '' || $guestEmail === '') {
            throw new InvalidArgumentException('Guest name and email are required.');
        }

        $locale = (string) ($data['locale'] ?? config('app.locale'));

        if (! array_key_exists($locale, config('locales'))) {
            throw new InvalidArgumentException('Unsupported locale.');
        }

        return Booking::query()->create([
            'code' => $this->generateCode($checkIn),
            'unit_id' => $unit->id,
            'user_id' => $data['user_id'] ?? null,
            'guest_name' => $guestName,
            'guest_email' => $guestEmail,
            'guest_phone' => $this->nullableString($data['guest_phone'] ?? null),
            'locale' => $locale,
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkOut->toDateString(),
            'nights' => $quote->nights(),
            'guests' => $guests,
            'quantity' => $quantity,
            'source' => $source,
            'status' => $status,
            'subtotal' => $quote->subtotal,
            'extra_guest_total' => $quote->extraGuestTotal,
            'cleaning_fee' => $quote->cleaningFee,
            'addons_total' => $quote->addonsTotal,
            'discount' => $quote->discount,
            'total' => $quote->total,
            'expires_at' => $status === BookingStatus::Pending
                ? now()->addMinutes((int) config('booking.hold_minutes'))
                : null,
            'cancelled_at' => null,
            'idempotency_key' => $idempotencyKey,
            'notes' => $this->nullableString($data['notes'] ?? null),
        ]);
    }

    private function generateCode(CarbonInterface $checkIn): string
    {
        do {
            $code = 'VB-'.$checkIn->format('Ymd').'-'.Str::upper(Str::random(10));
        } while (Booking::withTrashed()->where('code', $code)->exists());

        return $code;
    }

    private function reserveNights(
        Booking $booking,
        Unit $unit,
        CarbonInterface $checkIn,
        CarbonInterface $checkOut,
        int $quantity,
    ): void {
        $usedByNight = BookingNight::query()
            ->where('unit_id', $unit->id)
            ->whereBetween('night', [$checkIn->toDateString(), $checkOut->copy()->subDay()->toDateString()])
            ->get(['night', 'slot'])
            ->groupBy(fn (BookingNight $reservedNight): string => $reservedNight->night->toDateString())
            ->map(fn ($reservedNights): array => $reservedNights->pluck('slot')->all());

        $rows = [];

        for ($night = $checkIn->copy(); $night->lessThan($checkOut); $night = $night->addDay()) {
            $date = $night->toDateString();
            $used = $usedByNight->get($date, []);
            $freeSlots = collect(range(1, $unit->quantity))
                ->reject(fn (int $slot): bool => in_array($slot, $used, true))
                ->take($quantity)
                ->values();

            if ($freeSlots->count() < $quantity) {
                throw UnitNotAvailableException::unavailable();
            }

            foreach ($freeSlots as $slot) {
                $used[] = $slot;
                $rows[] = [
                    'booking_id' => $booking->id,
                    'unit_id' => $unit->id,
                    'night' => $date,
                    'slot' => $slot,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        BookingNight::query()->insert($rows);
    }

    /**
     * @param  array<array-key, mixed>  $addonIds
     * @return list<AddonSelection>
     */
    private function resolveAddons(array $addonIds): array
    {
        $ids = collect($addonIds)
            ->map(fn (mixed $id): int => (int) $id)
            ->filter(fn (int $id): bool => $id > 0)
            ->unique()
            ->values()
            ->all();

        if ($ids === []) {
            return [];
        }

        $addons = Addon::query()
            ->whereIn('id', $ids)
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        if ($addons->count() !== count($ids)) {
            throw new InvalidArgumentException('Selected addon is not available.');
        }

        return array_values(array_map(
            fn (int $id) => [
                'addon' => $addons->get($id) ?? throw new InvalidArgumentException('Selected addon is not available.'),
                'quantity' => 1,
            ],
            $ids,
        ));
    }

    /**
     * @param  list<AddonSelection>  $addons
     */
    private function snapshotAddons(Booking $booking, array $addons, int $nights): void
    {
        foreach ($addons as $selection) {
            $addon = $selection['addon'];
            $itemQuantity = (int) ($selection['quantity'] ?? 1);
            $multiplier = match ($addon->pricing_basis) {
                AddonPricingBasis::PerBooking => $itemQuantity,
                AddonPricingBasis::PerNight => $itemQuantity * $nights,
                AddonPricingBasis::PerGuest => 1,
            };

            $booking->bookingAddons()->create([
                'addon_id' => $addon->id,
                'name' => $addon->name,
                'pricing_basis' => $addon->pricing_basis->value,
                'unit_price' => $addon->price,
                'quantity' => $itemQuantity,
                'total' => $addon->price * $multiplier,
            ]);
        }
    }

    private function source(BookingSource|string $source): BookingSource
    {
        return $source instanceof BookingSource ? $source : BookingSource::from($source);
    }

    private function status(BookingStatus|string $status): BookingStatus
    {
        return $status instanceof BookingStatus ? $status : BookingStatus::from($status);
    }

    private function nullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
