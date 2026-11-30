<?php

use App\Enums\BookingStatus;
use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\BookingNight;
use App\Models\Unit;
use App\Support\BookingOperationsReport;
use App\Support\DashboardPeriod;

test('summarizes counts, averages, cancellation rate and active pending bookings', function () {
    $this->travelTo('2026-11-15 12:00:00');

    Booking::factory()->create([
        'status' => BookingStatus::Paid,
        'paid_at' => now(),
        'total' => 1_000_000,
        'nights' => 2,
        'guests' => 2,
    ]);
    Booking::factory()->create([
        'status' => BookingStatus::Confirmed,
        'paid_at' => now(),
        'total' => 2_000_000,
        'nights' => 4,
        'guests' => 3,
    ]);
    Booking::factory()->create(['status' => BookingStatus::Cancelled, 'guests' => 9]);
    Booking::factory()->create(['status' => BookingStatus::Expired, 'guests' => 9]);
    Booking::factory()->create([
        'status' => BookingStatus::Pending,
        'expires_at' => now()->addMinutes(10),
        'guests' => 2,
    ]);
    Booking::factory()->create([
        'status' => BookingStatus::Pending,
        'expires_at' => now()->subMinutes(10),
        'guests' => 2,
    ]);

    $stats = BookingOperationsReport::stats(DashboardPeriod::fromFilters(['preset' => 'today']));

    expect($stats)->toBe([
        'bookings' => 6,
        'paid' => 1,
        'confirmed' => 1,
        'pending' => 1,
        'cancelled' => 1,
        'expired' => 1,
        'guests' => 9,
        'check_ins' => 3,
        'check_outs' => 3,
        'average_booking_value' => 1_500_000,
        'average_nights' => 3.0,
        'occupancy' => 0.0,
        'cancellation_rate' => 33.3,
    ]);
});

test('reduces the occupancy denominator by blocked nights', function () {
    $this->travelTo('2026-11-15 12:00:00');

    $unit = Unit::factory()->create(['quantity' => 2]);
    $booking = Booking::factory()->for($unit)->create([
        'status' => BookingStatus::Paid,
        'paid_at' => now(),
        'check_in' => '2026-11-10',
        'check_out' => '2026-11-12',
    ]);

    foreach (['2026-11-10', '2026-11-11'] as $night) {
        BookingNight::factory()->for($booking)->create([
            'unit_id' => $unit->id,
            'night' => $night,
            'slot' => 1,
        ]);
    }

    BlockedDate::factory()->for($unit)->create([
        'start_date' => '2026-11-12',
        'end_date' => '2026-11-14',
    ]);

    $stats = BookingOperationsReport::stats(DashboardPeriod::fromFilters(['preset' => '7d']));

    expect($stats['occupancy'])->toBe(20.0);
});

test('returns check-in and check-out rows for today and the next seven days', function () {
    $this->travelTo('2026-11-15 12:00:00');

    $unit = Unit::factory()->create(['name' => ['id' => 'Villa Uji', 'en' => 'Test Villa']]);

    Booking::factory()->for($unit)->create([
        'status' => BookingStatus::Confirmed,
        'guest_name' => 'Tamu Datang',
        'check_in' => '2026-11-15',
        'check_out' => '2026-11-18',
    ]);
    Booking::factory()->for($unit)->create([
        'status' => BookingStatus::Paid,
        'paid_at' => now(),
        'guest_name' => 'Tamu Pulang',
        'check_in' => '2026-11-17',
        'check_out' => '2026-11-18',
    ]);
    Booking::factory()->for($unit)->create([
        'status' => BookingStatus::Cancelled,
        'guest_name' => 'Tamu Batal',
        'check_in' => '2026-11-16',
        'check_out' => '2026-11-19',
    ]);

    $rows = BookingOperationsReport::upcoming();

    expect($rows)->toContain([
        'guest_name' => 'Tamu Datang',
        'unit' => 'Villa Uji',
        'date' => '2026-11-15',
        'kind' => 'check_in',
    ]);
    expect($rows)->toContain([
        'guest_name' => 'Tamu Pulang',
        'unit' => 'Villa Uji',
        'date' => '2026-11-18',
        'kind' => 'check_out',
    ]);
    expect($rows)->not->toContain([
        'guest_name' => 'Tamu Batal',
        'unit' => 'Villa Uji',
        'date' => '2026-11-16',
        'kind' => 'check_in',
    ]);
});

test('counts only active check ins and check outs in the next seven days', function () {
    $this->travelTo('2026-11-15 12:00:00');

    $unit = Unit::factory()->create();

    Booking::factory()->for($unit)->create([
        'status' => BookingStatus::Paid,
        'paid_at' => now(),
        'check_in' => '2026-11-15',
        'check_out' => '2026-11-17',
    ]);
    Booking::factory()->for($unit)->create([
        'status' => BookingStatus::Pending,
        'expires_at' => now()->addMinutes(10),
        'check_in' => '2026-11-18',
        'check_out' => '2026-11-20',
    ]);
    Booking::factory()->for($unit)->create([
        'status' => BookingStatus::Cancelled,
        'check_in' => '2026-11-16',
        'check_out' => '2026-11-19',
    ]);
    Booking::factory()->for($unit)->create([
        'status' => BookingStatus::Pending,
        'expires_at' => now()->subMinutes(10),
        'check_in' => '2026-11-16',
        'check_out' => '2026-11-19',
    ]);

    $stats = BookingOperationsReport::stats(DashboardPeriod::fromFilters(['preset' => 'today']));

    expect($stats['check_ins'])->toBe(2)
        ->and($stats['check_outs'])->toBe(2);
});
