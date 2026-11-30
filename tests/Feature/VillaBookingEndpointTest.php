<?php

declare(strict_types=1);

use App\Actions\AvailabilityQuery;
use App\Models\BlockedDate;
use App\Models\Unit;
use Carbon\CarbonImmutable;

test('quote returns a server-calculated price snapshot', function () {
    $unit = Unit::factory()->create([
        'base_price' => 1_000_000,
        'extra_guest_fee' => 0,
        'cleaning_fee' => 0,
    ]);
    $checkIn = today(config('booking.timezone'))->addDays(3)->toDateString();
    $checkOut = today(config('booking.timezone'))->addDays(5)->toDateString();

    $response = $this->postJson(route('villas.quote', [
        'locale' => 'id',
        'unit' => $unit->slug,
    ]), [
        'check_in' => $checkIn,
        'check_out' => $checkOut,
        'guests' => 2,
        'quantity' => 1,
    ]);

    $response->assertOk()
        ->assertJsonPath('quote.total', 2_000_000)
        ->assertJsonPath('quote.subtotal', 2_000_000)
        ->assertJsonPath('nights', 2);
});

test('availability returns nightly slots and blocked dates for the calendar', function () {
    $unit = Unit::factory()->create(['quantity' => 1]);
    $checkIn = today(config('booking.timezone'))->addDays(3)->toDateString();
    $checkOut = today(config('booking.timezone'))->addDays(5)->toDateString();

    BlockedDate::factory()->create([
        'unit_id' => $unit->id,
        'start_date' => $checkIn,
        'end_date' => today(config('booking.timezone'))->addDays(4)->toDateString(),
    ]);

    $response = $this->getJson(route('villas.availability', [
        'locale' => 'en',
        'unit' => $unit->slug,
    ]).'?'.http_build_query([
        'check_in' => $checkIn,
        'check_out' => $checkOut,
        'guests' => 2,
        'quantity' => 1,
    ]));

    $response->assertOk()
        ->assertJsonPath('available', false)
        ->assertJsonPath('unavailable_reason', 'blocked_date')
        ->assertJsonCount(2, 'nights')
        ->assertJsonCount(1, 'unavailable_nights')
        ->assertJsonPath('unavailable_nights.0.night', $checkIn)
        ->assertJsonPath('unavailable_nights.0.reason', 'blocked_date');
});

test('stay validation messages follow the active locale', function (string $locale, string $expected) {
    $unit = Unit::factory()->create();

    $response = $this->getJson(route('villas.availability', [
        'locale' => $locale,
        'unit' => $unit->slug,
    ]).'?'.http_build_query([
        'check_in' => today(config('booking.timezone'))->subDay()->toDateString(),
        'check_out' => today(config('booking.timezone'))->addDays(2)->toDateString(),
        'guests' => 2,
    ]));

    $response->assertUnprocessable()
        ->assertJsonPath('errors.check_in.0', fn (string $message): bool => str_contains($message, $expected));
})->with([
    ['id', 'pada atau setelah'],
    ['en', 'on or after'],
]);

test('availability reports hybrid units as unsupported', function () {
    $parent = Unit::factory()->create();
    $child = Unit::factory()->create(['parent_id' => $parent->id]);
    $timezone = (string) config('booking.timezone');
    $checkIn = CarbonImmutable::parse(today($timezone)->addDays(3)->toDateString(), $timezone);
    $checkOut = $checkIn->addDays(2);

    $result = (new AvailabilityQuery($child))->execute($checkIn, $checkOut, 1);

    expect($result['available'])->toBeFalse()
        ->and($result['unavailable_reason'])->toBe('hybrid_unsupported')
        ->and((new AvailabilityQuery($child))->unavailableNights($checkIn, $checkOut))
        ->toHaveCount(2);
});

test('availability endpoints are rate limited', function () {
    $unit = Unit::factory()->create();
    $url = route('villas.availability', [
        'locale' => 'id',
        'unit' => $unit->slug,
    ]).'?'.http_build_query([
        'check_in' => today(config('booking.timezone'))->addDays(3)->toDateString(),
        'check_out' => today(config('booking.timezone'))->addDays(5)->toDateString(),
        'guests' => 2,
    ]);

    for ($request = 0; $request < 60; $request++) {
        $this->getJson($url)->assertOk();
    }

    $this->getJson($url)
        ->assertStatus(429)
        ->assertJsonPath('message', __('booking.errors.too_many_requests'));
});
