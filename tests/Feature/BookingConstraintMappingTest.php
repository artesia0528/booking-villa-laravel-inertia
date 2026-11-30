<?php

declare(strict_types=1);

use App\Actions\CreateBooking;
use App\Enums\BookingStatus;
use App\Exceptions\UnitNotAvailableException;
use App\Models\Booking;
use App\Models\BookingNight;
use App\Models\Unit;

test('maps a booking_nights unique violation to a bilingual validation exception', function () {
    $unit = Unit::factory()->create(['quantity' => 1]);
    $data = bookingData($unit);
    $staleBooking = Booking::factory()->create([
        'unit_id' => $unit->id,
        'status' => BookingStatus::Cancelled,
        'check_in' => $data['check_in'],
        'check_out' => $data['check_out'],
        'quantity' => 1,
    ]);
    BookingNight::factory()->create([
        'booking_id' => $staleBooking->id,
        'unit_id' => $unit->id,
        'night' => $data['check_in'],
        'slot' => 1,
    ]);

    expect(fn () => app(CreateBooking::class)->handle($data))
        ->toThrow(UnitNotAvailableException::class, __('booking.errors.not_available'));
});
