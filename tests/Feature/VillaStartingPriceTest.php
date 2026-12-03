<?php

use App\Actions\PriceCalculator;
use App\Actions\UnitStartingPrice;
use App\Models\RateRule;
use App\Models\Unit;
use App\Support\ContentCache;
use Illuminate\Support\Facades\Cache;

test('the starting price equals the lowest nightly rate PriceCalculator produces over the next 366 nights', function () {
    $unit = Unit::factory()->create([
        'base_price' => 1_000_000,
        'extra_guest_fee' => 0,
        'cleaning_fee' => 0,
    ]);

    $today = today((string) config('booking.timezone'));
    $calculator = app(PriceCalculator::class);

    $expected = $unit->base_price;
    $cheapestDate = $today;

    for ($offset = 0; $offset < 366; $offset++) {
        $night = $today->copy()->addDays($offset);
        $quote = $calculator->calculate($unit, $night, $night->copy()->addDay(), 1, 1);
        $rate = $quote->nightly[0]['rate'];

        if ($rate < $expected) {
            $expected = $rate;
            $cheapestDate = $night;
        }
    }

    $starting = app(UnitStartingPrice::class)->handle($unit);

    $cheapestQuote = $calculator->calculate($unit, $cheapestDate, $cheapestDate->copy()->addDay(), 1, 1);

    expect($starting)->toBe($expected)
        ->toBe($cheapestQuote->nightly[0]['rate']);
});

test('a unit without rate rules falls back to its base price without scanning nights', function () {
    $unit = Unit::factory()->create(['base_price' => 750_000]);

    expect(app(UnitStartingPrice::class)->handle($unit))->toBe(750_000)
        ->and(Cache::get(ContentCache::key('starting_price:'.$unit->id, 'none')))->toBeNull();
});

test('a stored rule that lowers the effective rate lowers the starting price', function () {
    $unit = Unit::factory()->create(['base_price' => 1_000_000]);
    $starting = app(UnitStartingPrice::class)->handle($unit);

    expect($starting)->toBe(1_000_000);

    RateRule::factory()->create([
        'unit_id' => $unit->id,
        'start_date' => today((string) config('booking.timezone'))->subDay(),
        'end_date' => today((string) config('booking.timezone'))->addDays(10),
        'day_type' => 'all',
        'price' => 800_000,
        'priority' => 10,
    ]);

    expect(app(UnitStartingPrice::class)->handle($unit))->toBe(800_000);
});

test('editing a rate rule invalidates the cached starting price', function () {
    $unit = Unit::factory()->create(['base_price' => 1_000_000]);

    RateRule::factory()->create([
        'unit_id' => $unit->id,
        'start_date' => today((string) config('booking.timezone'))->subDay(),
        'end_date' => today((string) config('booking.timezone'))->addDays(10),
        'day_type' => 'all',
        'price' => 800_000,
        'priority' => 10,
    ]);

    expect(app(UnitStartingPrice::class)->handle($unit))->toBe(800_000);

    $rule = RateRule::query()->firstOrFail();
    $oldKey = ContentCache::key('starting_price:'.$unit->id, 'none');

    expect(Cache::get($oldKey))->toBe(800_000);

    $rule->update(['price' => 700_000]);

    $newKey = ContentCache::key('starting_price:'.$unit->id, 'none');

    expect($newKey)->not->toBe($oldKey)
        ->and(app(UnitStartingPrice::class)->handle($unit))->toBe(700_000);
});
