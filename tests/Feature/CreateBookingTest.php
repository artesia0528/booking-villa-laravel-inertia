<?php

declare(strict_types=1);

use App\Actions\CreateBooking;
use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Exceptions\UnitNotAvailableException;
use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\BookingNight;
use App\Models\Unit;
use InvalidArgumentException;

test('creates a pending booking with a priced snapshot and reserved nights', function () {
    $unit = Unit::factory()->create([
        'quantity' => 1,
        'base_price' => 1_000_000,
        'extra_guest_fee' => 0,
        'cleaning_fee' => 0,
    ]);
    $data = bookingData($unit);

    $booking = app(CreateBooking::class)->handle($data);

    expect($booking->status)->toBe(BookingStatus::Pending)
        ->and($booking->nights)->toBe(2)
        ->and($booking->total)->toBe(2_000_000)
        ->and($booking->total)->toBe(
            $booking->subtotal + $booking->extra_guest_total + $booking->cleaning_fee + $booking->addons_total - $booking->discount
        )
        ->and($booking->code)->toStartWith('VB-')
        ->and($booking->expires_at)->not->toBeNull();

    expect($booking->bookingNights()->count())->toBe(2);
    $this->assertDatabaseCount('bookings', 1);
});

test('rejects an overlapping booking and leaves no partial booking', function () {
    $unit = Unit::factory()->create(['quantity' => 1]);
    $data = bookingData($unit);

    app(CreateBooking::class)->handle($data);

    expect(fn () => app(CreateBooking::class)->handle(bookingData($unit)))
        ->toThrow(UnitNotAvailableException::class);

    $this->assertDatabaseCount('bookings', 1);
});

test('allows a check-in on the previous booking checkout date', function () {
    $unit = Unit::factory()->create(['quantity' => 1]);
    $first = bookingData($unit);
    $second = bookingData($unit, [
        'check_in' => $first['check_out'],
        'check_out' => today(config('booking.timezone'))->addDays(7)->toDateString(),
    ]);

    app(CreateBooking::class)->handle($first);
    $booking = app(CreateBooking::class)->handle($second);

    expect($booking->check_in->toDateString())->toBe($first['check_out']);
    $this->assertDatabaseCount('bookings', 2);
});

test('allows two bookings on a two-unit villa but rejects the third', function () {
    $unit = Unit::factory()->create(['quantity' => 2]);

    $first = app(CreateBooking::class)->handle(bookingData($unit));
    $second = app(CreateBooking::class)->handle(bookingData($unit));

    expect($first->id)->not->toBe($second->id);
    expect(BookingNight::query()->where('unit_id', $unit->id)->pluck('slot')->sort()->values()->all())->toBe([1, 1, 2, 2]);

    expect(fn () => app(CreateBooking::class)->handle(bookingData($unit)))
        ->toThrow(UnitNotAvailableException::class);
});

test('sweeps expired pending bookings in range before checking availability', function () {
    $unit = Unit::factory()->create(['quantity' => 1]);
    $data = bookingData($unit);
    $expired = Booking::factory()->create([
        'unit_id' => $unit->id,
        'status' => BookingStatus::Pending,
        'expires_at' => now()->subMinute(),
        'check_in' => $data['check_in'],
        'check_out' => $data['check_out'],
        'quantity' => 1,
    ]);
    BookingNight::factory()->create([
        'booking_id' => $expired->id,
        'unit_id' => $unit->id,
        'night' => $data['check_in'],
        'slot' => 1,
    ]);

    $booking = app(CreateBooking::class)->handle($data);

    expect($booking->id)->not->toBe($expired->id)
        ->and($expired->fresh()->status)->toBe(BookingStatus::Expired)
        ->and($expired->bookingNights()->count())->toBe(0);
});

test('honors blocked dates inside the booking window', function () {
    $unit = Unit::factory()->create(['quantity' => 1]);
    $data = bookingData($unit);

    BlockedDate::factory()->create([
        'unit_id' => $unit->id,
        'start_date' => $data['check_in'],
        'end_date' => $data['check_out'],
    ]);

    expect(fn () => app(CreateBooking::class)->handle($data))
        ->toThrow(UnitNotAvailableException::class);
});

test('returns the same booking for an existing idempotency key', function () {
    $unit = Unit::factory()->create(['quantity' => 1]);
    $key = 'idem-'.fake()->uuid();

    $first = app(CreateBooking::class)->handle(bookingData($unit, ['idempotency_key' => $key]));
    $second = app(CreateBooking::class)->handle(bookingData($unit, ['idempotency_key' => $key]));

    expect($second->id)->toBe($first->id);
    $this->assertDatabaseCount('bookings', 1);
});

test('rejects hybrid units with a clear validation exception', function () {
    $parent = Unit::factory()->create();
    $child = Unit::factory()->create(['parent_id' => $parent->id]);

    expect(fn () => app(CreateBooking::class)->handle(bookingData($child)))
        ->toThrow(UnitNotAvailableException::class, __('booking.errors.hybrid_unit_not_supported'));
});

test('enforces unit rules inside the action itself', function (array $overrides) {
    $unit = Unit::factory()->create([
        'quantity' => 2,
        'max_guests' => 4,
        'min_stay' => 2,
        'max_stay' => 5,
    ]);

    expect(fn () => app(CreateBooking::class)->handle(bookingData($unit, $overrides)))
        ->toThrow(InvalidArgumentException::class);
})->with([
    'quantity above capacity' => fn (): array => ['quantity' => 3],
    'guests above capacity' => fn (): array => ['guests' => 9],
    'stay below minimum' => fn (): array => [
        'check_out' => today(config('booking.timezone'))->addDays(4)->toDateString(),
    ],
    'stay above maximum' => fn (): array => [
        'check_out' => today(config('booking.timezone'))->addDays(10)->toDateString(),
    ],
    'past check-in' => fn (): array => [
        'check_in' => today(config('booking.timezone'))->subDay()->toDateString(),
    ],
]);

test('allows past check-in only for explicit manual bookings', function () {
    $unit = Unit::factory()->create();
    $past = today(config('booking.timezone'))->subDay()->toDateString();

    $booking = app(CreateBooking::class)->handle(bookingData($unit, [
        'check_in' => $past,
        'check_out' => today(config('booking.timezone'))->addDays(2)->toDateString(),
        'source' => BookingSource::Manual,
        'allow_past_check_in' => true,
    ]));

    expect($booking->source)->toBe(BookingSource::Manual)
        ->and($booking->check_in->toDateString())->toBe($past);
});

test('does not allow past check-in for web bookings even when requested', function () {
    $unit = Unit::factory()->create();

    expect(fn () => app(CreateBooking::class)->handle(bookingData($unit, [
        'check_in' => today(config('booking.timezone'))->subDay()->toDateString(),
        'allow_past_check_in' => true,
    ])))->toThrow(InvalidArgumentException::class);
});
