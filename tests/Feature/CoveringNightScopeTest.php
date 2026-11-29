<?php

declare(strict_types=1);

use App\Enums\RateDayType;
use App\Models\BlockedDate;
use App\Models\RateRule;
use App\Models\Unit;
use Carbon\CarbonImmutable;

function makeScopeTestUnit(): Unit
{
    return Unit::factory()->create();
}

test('rate rule covering night scope includes both boundary dates', function () {
    $unit = makeScopeTestUnit();

    RateRule::factory()->create([
        'unit_id' => $unit->id,
        'start_date' => '2026-12-01',
        'end_date' => '2026-12-05',
        'day_type' => RateDayType::All,
    ]);

    expect(RateRule::coveringNight(CarbonImmutable::parse('2026-12-01'))->count())->toBe(1)
        ->and(RateRule::coveringNight(CarbonImmutable::parse('2026-12-05'))->count())->toBe(1)
        ->and(RateRule::coveringNight(CarbonImmutable::parse('2026-11-30'))->count())->toBe(0)
        ->and(RateRule::coveringNight(CarbonImmutable::parse('2026-12-06'))->count())->toBe(0);
});

test('blocked date covering night scope treats end date as exclusive', function () {
    $unit = makeScopeTestUnit();

    BlockedDate::factory()->create([
        'unit_id' => $unit->id,
        'start_date' => '2026-12-01',
        'end_date' => '2026-12-05',
    ]);

    expect(BlockedDate::coveringNight(CarbonImmutable::parse('2026-12-01'))->count())->toBe(1)
        ->and(BlockedDate::coveringNight(CarbonImmutable::parse('2026-12-04'))->count())->toBe(1)
        ->and(BlockedDate::coveringNight(CarbonImmutable::parse('2026-11-30'))->count())->toBe(0)
        ->and(BlockedDate::coveringNight(CarbonImmutable::parse('2026-12-05'))->count())->toBe(0);
});
