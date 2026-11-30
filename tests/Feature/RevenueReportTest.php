<?php

use App\Enums\BookingSource;
use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Models\Booking;
use App\Models\Payment;
use App\Support\DashboardPeriod;
use App\Support\RevenueReport;
use Carbon\CarbonImmutable;

test('nets succeeded refunds out of revenue inside the selected period', function () {
    $this->travelTo('2026-11-15 12:00:00');

    $booking = Booking::factory()->create();

    Payment::factory()->for($booking)->create(['amount' => 100_000, 'paid_at' => now()]);
    Payment::factory()->for($booking)->create([
        'type' => PaymentType::Refund,
        'amount' => 20_000,
        'paid_at' => now(),
    ]);
    Payment::factory()->for($booking)->create([
        'status' => PaymentStatus::Failed,
        'amount' => 900_000,
        'paid_at' => now(),
    ]);
    Payment::factory()->for($booking)->create(['amount' => 500_000, 'paid_at' => now()->subDays(60)]);

    $revenue = RevenueReport::total(DashboardPeriod::fromFilters(['preset' => '7d']));

    expect($revenue)->toBe(80_000);
});

test('groups net revenue by paid_at date', function () {
    $this->travelTo('2026-11-15 12:00:00');

    $booking = Booking::factory()->create();

    Payment::factory()->for($booking)->create(['amount' => 100_000, 'paid_at' => now()]);
    Payment::factory()->for($booking)->create([
        'type' => PaymentType::Refund,
        'amount' => 20_000,
        'paid_at' => now(),
    ]);

    $report = RevenueReport::byDay(DashboardPeriod::fromFilters(['preset' => 'today']));

    expect($report['labels'])->toBe(['2026-11-15']);
    expect($report['values'])->toBe([80_000]);
});

test('groups net revenue by booking source across all booking sources', function () {
    $this->travelTo('2026-11-15 12:00:00');

    $webBooking = Booking::factory()->create(['source' => BookingSource::Web]);
    $manualBooking = Booking::factory()->create(['source' => BookingSource::Manual]);

    Payment::factory()->for($webBooking)->create(['amount' => 100_000]);
    Payment::factory()->for($manualBooking)->create([
        'type' => PaymentType::Refund,
        'amount' => 30_000,
    ]);

    $report = RevenueReport::bySource(DashboardPeriod::fromFilters(['preset' => 'today']));

    expect($report)->toBe(['manual' => -30_000, 'web' => 100_000]);
});

test('keeps a late WIB payment inside its local reporting day', function () {
    $this->travelTo('2026-12-01 12:00:00');

    $booking = Booking::factory()->create();

    Payment::factory()->for($booking)->create([
        'amount' => 100_000,
        'paid_at' => CarbonImmutable::parse('2026-12-01 23:30:00', config('booking.timezone')),
    ]);
    Payment::factory()->for($booking)->create([
        'amount' => 900_000,
        'paid_at' => CarbonImmutable::parse('2026-12-02 00:30:00', config('booking.timezone')),
    ]);

    $period = DashboardPeriod::fromFilters(['preset' => 'today']);

    expect($period->startUtc()->toIso8601String())->toBe('2026-11-30T17:00:00+00:00');
    expect($period->endUtc()->toIso8601String())->toBe('2026-12-01T16:59:59+00:00');
    expect(RevenueReport::total($period))->toBe(100_000);
    expect(RevenueReport::byDay($period))->toBe([
        'labels' => ['2026-12-01'],
        'values' => [100_000],
    ]);
});

test('fills days without revenue with zero', function () {
    $this->travelTo('2026-11-15 12:00:00');

    $booking = Booking::factory()->create();

    Payment::factory()->for($booking)->create(['amount' => 100_000, 'paid_at' => now()]);

    $report = RevenueReport::byDay(DashboardPeriod::fromFilters(['preset' => '7d']));

    expect($report['labels'])->toHaveCount(7);
    expect($report['values'])->toBe([0, 0, 0, 0, 0, 0, 100_000]);
});

test('groups net revenue by unit', function () {
    $this->travelTo('2026-11-15 12:00:00');

    $firstBooking = Booking::factory()->create();
    $secondBooking = Booking::factory()->create();

    Payment::factory()->for($firstBooking)->create(['amount' => 100_000]);
    Payment::factory()->for($firstBooking)->create([
        'type' => PaymentType::Refund,
        'amount' => 20_000,
    ]);
    Payment::factory()->for($secondBooking)->create(['amount' => 250_000]);

    $report = RevenueReport::byUnit(DashboardPeriod::fromFilters(['preset' => 'today']));

    expect($report)->toBe([
        $firstBooking->unit_id => 80_000,
        $secondBooking->unit_id => 250_000,
    ]);
});
