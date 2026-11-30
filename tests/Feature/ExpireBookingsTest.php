<?php

declare(strict_types=1);

use App\Actions\ExpireBookings;
use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\BookingNight;
use App\Models\Unit;

test('expires elapsed pending bookings and removes their reserved nights', function () {
    $unit = Unit::factory()->create();
    $booking = Booking::factory()->create([
        'unit_id' => $unit->id,
        'status' => BookingStatus::Pending,
        'expires_at' => now()->subMinute(),
    ]);
    BookingNight::factory()->create([
        'booking_id' => $booking->id,
        'unit_id' => $unit->id,
        'night' => $booking->check_in->toDateString(),
    ]);

    $expired = app(ExpireBookings::class)->handle();

    expect($expired)->toBe(1)
        ->and($booking->fresh()->status)->toBe(BookingStatus::Expired)
        ->and($booking->bookingNights()->count())->toBe(0);
});

test('keeps pending bookings whose hold has not elapsed', function () {
    $booking = Booking::factory()->create([
        'status' => BookingStatus::Pending,
        'expires_at' => now()->addMinutes(10),
    ]);

    $expired = app(ExpireBookings::class)->handle();

    expect($expired)->toBe(0)
        ->and($booking->fresh()->status)->toBe(BookingStatus::Pending);
});

test('the expire command reports the number of expired bookings', function () {
    Booking::factory()->create([
        'status' => BookingStatus::Pending,
        'expires_at' => now()->subMinute(),
    ]);

    $this->artisan('bookings:expire')
        ->expectsOutputToContain('Expired bookings: 1')
        ->assertSuccessful();
});
