<?php

declare(strict_types=1);

use App\Actions\CancelBooking;
use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\BookingNight;
use App\Models\Unit;

test('cancelling a pending booking removes its reserved nights', function () {
    $unit = Unit::factory()->create();
    $booking = Booking::factory()->create([
        'unit_id' => $unit->id,
        'status' => BookingStatus::Pending,
    ]);
    BookingNight::factory()->create([
        'booking_id' => $booking->id,
        'unit_id' => $unit->id,
        'night' => $booking->check_in->toDateString(),
    ]);

    $cancelled = app(CancelBooking::class)->handle($booking);

    expect($cancelled->status)->toBe(BookingStatus::Cancelled)
        ->and($cancelled->cancelled_at)->not->toBeNull()
        ->and($cancelled->bookingNights()->count())->toBe(0);
});

test('cancelling an already cancelled booking is idempotent', function () {
    $booking = Booking::factory()->create([
        'status' => BookingStatus::Cancelled,
        'cancelled_at' => now()->subHour(),
    ]);
    $originalTimestamp = $booking->cancelled_at;

    $result = app(CancelBooking::class)->handle($booking);

    expect($result->id)->toBe($booking->id)
        ->and($result->status)->toBe(BookingStatus::Cancelled)
        ->and($result->cancelled_at->equalTo($originalTimestamp))->toBeTrue();
});

test('cancelling an expired booking does not change it', function () {
    $booking = Booking::factory()->create(['status' => BookingStatus::Expired]);

    $result = app(CancelBooking::class)->handle($booking);

    expect($result->status)->toBe(BookingStatus::Expired)
        ->and($result->cancelled_at)->toBeNull();
});

test('a paid booking can be cancelled without changing payment records', function () {
    $booking = Booking::factory()->create([
        'status' => BookingStatus::Paid,
        'paid_at' => now()->subDay(),
    ]);
    $paidAt = $booking->paid_at;

    $result = app(CancelBooking::class)->handle($booking);

    expect($result->status)->toBe(BookingStatus::Cancelled)
        ->and($result->paid_at->equalTo($paidAt))->toBeTrue();
});
