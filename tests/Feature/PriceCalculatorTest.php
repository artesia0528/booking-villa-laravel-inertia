<?php

declare(strict_types=1);

use App\Actions\PriceCalculator;
use App\Enums\AddonPricingBasis;
use App\Enums\RateDayType;
use App\Models\Addon;
use App\Models\RateRule;
use App\Models\Unit;
use Carbon\CarbonImmutable;
use InvalidArgumentException;

function makePriceCalculatorUnit(): Unit
{
    return Unit::factory()->create([
        'base_price' => 1000000,
        'extra_guest_fee' => 100000,
        'cleaning_fee' => 50000,
        'base_guests' => 2,
        'quantity' => 1,
    ]);
}

test('weekday nights use the base price', function () {
    $quote = (new PriceCalculator)->calculate(
        makePriceCalculatorUnit(),
        CarbonImmutable::parse('2026-11-30'),
        CarbonImmutable::parse('2026-12-01'),
        2,
    );

    expect($quote->subtotal)->toBe(1000000)
        ->and($quote->extraGuestTotal)->toBe(0)
        ->and($quote->cleaningFee)->toBe(50000)
        ->and($quote->addonsTotal)->toBe(0)
        ->and($quote->discount)->toBe(0)
        ->and($quote->total)->toBe(1050000)
        ->and($quote->nights())->toBe(1)
        ->and($quote->nightly[0]['day_type'])->toBe('weekday')
        ->and($quote->nightly[0]['rate'])->toBe(1000000);
});

test('weekend nights are Friday and Saturday and exclude check-out night', function () {
    $unit = makePriceCalculatorUnit();

    RateRule::factory()->create([
        'unit_id' => $unit->id,
        'start_date' => '2026-12-01',
        'end_date' => '2026-12-31',
        'day_type' => RateDayType::Weekend,
        'price' => 1200000,
        'priority' => 5,
    ]);

    $quote = (new PriceCalculator)->calculate(
        $unit,
        CarbonImmutable::parse('2026-12-04'),
        CarbonImmutable::parse('2026-12-06'),
        2,
    );

    expect($quote->subtotal)->toBe(2400000)
        ->and($quote->total)->toBe(2450000)
        ->and($quote->nights())->toBe(2)
        ->and(array_column($quote->nightly, 'day_type'))->toBe(['weekend', 'weekend']);
});

test('higher priority seasonal rule wins over weekend rule', function () {
    $unit = makePriceCalculatorUnit();

    RateRule::factory()->create([
        'unit_id' => $unit->id,
        'start_date' => '2026-01-01',
        'end_date' => '2026-12-31',
        'day_type' => RateDayType::Weekend,
        'price' => 1200000,
        'priority' => 5,
    ]);

    RateRule::factory()->create([
        'unit_id' => $unit->id,
        'start_date' => '2026-12-01',
        'end_date' => '2026-12-31',
        'day_type' => RateDayType::All,
        'price' => 1500000,
        'priority' => 10,
    ]);

    $quote = (new PriceCalculator)->calculate(
        $unit,
        CarbonImmutable::parse('2026-12-04'),
        CarbonImmutable::parse('2026-12-05'),
        2,
    );

    expect($quote->subtotal)->toBe(1500000)
        ->and($quote->nightly[0]['rate'])->toBe(1500000)
        ->and($quote->total)->toBe(1550000);
});

test('quantity and extra guests scale the stay components', function () {
    $quote = (new PriceCalculator)->calculate(
        makePriceCalculatorUnit(),
        CarbonImmutable::parse('2026-11-30'),
        CarbonImmutable::parse('2026-12-01'),
        5,
        2,
    );

    expect($quote->subtotal)->toBe(2000000)
        ->and($quote->extraGuestTotal)->toBe(100000)
        ->and($quote->cleaningFee)->toBe(100000)
        ->and($quote->total)->toBe(2200000);
});

test('addon pricing basis uses addon item quantity and never unit quantity', function () {
    $cases = [
        [AddonPricingBasis::PerBooking, 3, 30000, 4130000],
        [AddonPricingBasis::PerNight, 3, 60000, 4160000],
        [AddonPricingBasis::PerGuest, 3, 10000, 4110000],
    ];

    foreach ($cases as [$basis, $itemQuantity, $expectedAddonsTotal, $expectedTotal]) {
        $addon = Addon::factory()->create([
            'price' => 10000,
            'pricing_basis' => $basis,
            'is_active' => true,
        ]);

        $quote = (new PriceCalculator)->calculate(
            makePriceCalculatorUnit(),
            CarbonImmutable::parse('2026-11-30'),
            CarbonImmutable::parse('2026-12-02'),
            4,
            2,
            [['addon' => $addon, 'quantity' => $itemQuantity]],
        );

        expect($quote->addonsTotal)->toBe($expectedAddonsTotal, $basis->value)
            ->and($quote->total)->toBe($expectedTotal, $basis->value);
    }
});

test('inactive addons are ignored', function () {
    $addon = Addon::factory()->create([
        'price' => 10000,
        'pricing_basis' => AddonPricingBasis::PerBooking,
        'is_active' => false,
    ]);

    $quote = (new PriceCalculator)->calculate(
        makePriceCalculatorUnit(),
        CarbonImmutable::parse('2026-11-30'),
        CarbonImmutable::parse('2026-12-01'),
        2,
        1,
        [['addon' => $addon]],
    );

    expect($quote->addonsTotal)->toBe(0);
});

test('calculator rejects invalid stays and counts', function () {
    $calculator = new PriceCalculator;
    $unit = makePriceCalculatorUnit();

    expect(fn () => $calculator->calculate(
        $unit,
        CarbonImmutable::parse('2026-11-30'),
        CarbonImmutable::parse('2026-11-30'),
        2,
    ))->toThrow(InvalidArgumentException::class, 'Stay must include at least one night.');

    expect(fn () => $calculator->calculate(
        $unit,
        CarbonImmutable::parse('2026-11-30'),
        CarbonImmutable::parse('2026-12-01'),
        2,
        0,
    ))->toThrow(InvalidArgumentException::class, 'Quantity must be at least 1.');

    expect(fn () => $calculator->calculate(
        $unit,
        CarbonImmutable::parse('2026-11-30'),
        CarbonImmutable::parse('2026-12-01'),
        0,
    ))->toThrow(InvalidArgumentException::class, 'Guests must be at least 1.');
});
