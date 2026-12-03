<?php

use App\Actions\AvailabilityQuery;
use App\Enums\BookingStatus;
use App\Http\Controllers\VillasController;
use App\Http\Middleware\HandleInertiaRequests;
use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\GalleryItem;
use App\Models\Unit;
use App\Support\MediaConversions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;

function attachUnitMedia(Unit $unit): void
{
    $unit->addMediaFromString(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='))
        ->usingFileName('cover.png')
        ->toMediaCollection('cover');
}

beforeEach(function () {
    config(['booking.web_checkout_enabled' => false]);
});

test('villas index lists active units with server computed starting prices in both locales', function (string $locale, string $name) {
    $unit = Unit::factory()->create([
        'name' => ['id' => 'Vila Pantai', 'en' => 'Beach Villa'],
        'base_price' => 1_500_000,
    ]);

    $this->get(route('villas.index', ['locale' => $locale]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Villas/Index')
            ->has('villas', 1)
            ->where('villas.0.name', $name)
            ->where('villas.0.starting_price', 1_500_000)
            ->where('villas.0.starting_price_is_base', true)
            ->where('filters', [])
            ->has('villas.0.cover')
        );
})->with([
    ['id', 'Vila Pantai'],
    ['en', 'Beach Villa'],
]);

test('villas index excludes inactive and soft deleted units', function () {
    Unit::factory()->create(['is_active' => false]);
    Unit::factory()->create()->delete();
    Unit::factory()->create();

    $this->get(route('villas.index', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('villas', 1));
});

test('villas index applies type, guests and price filters and ignores invalid values', function (string $query, int $expected) {
    Unit::factory()->create(['type' => 'villa', 'base_price' => 1_500_000, 'max_guests' => 6]);
    Unit::factory()->create(['type' => 'room', 'base_price' => 500_000, 'max_guests' => 2]);

    $this->get(route('villas.index', ['locale' => 'id']).$query)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('villas', $expected));
})->with([
    ['?type=villa', 1],
    ['?type=igloo', 2],
    ['?guests=5', 1],
    ['?guests=nope', 2],
    ['?price_max=600000', 1],
    ['?price_min=1000000', 1],
    ['?price_max=way-too-much', 2],
]);

test('filtered villas index canonical points to the unfiltered version', function () {
    $response = $this->get(route('villas.index', ['locale' => 'id']).'?type=villa');

    $canonical = collect(explode("\n", $response->getContent()))
        ->first(fn (string $line): bool => str_contains($line, 'rel="canonical"'));

    expect($canonical)->toContain(route('villas.index', ['locale' => 'id']))
        ->not->toContain('type=');
});

test('villas show serves the main content in the initial payload and defers only unavailable nights', function (string $locale, string $name) {
    $unit = Unit::factory()->create([
        'name' => ['id' => 'Vila Pantai', 'en' => 'Beach Villa'],
        'description' => ['id' => 'Villa dua kamar. **Santai.**', 'en' => 'A two bedroom villa. **Relax.**'],
        'min_stay' => 2,
        'max_stay' => 10,
        'cleaning_fee' => 100_000,
        'allow_whatsapp' => true,
    ]);
    attachUnitMedia($unit);

    $this->get(route('villas.show', ['locale' => $locale, 'unit' => $unit->slug]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Villas/Show')
            ->where('villa.name', $name)
            ->where('villa.description_html', fn (string $html): bool => str_contains($html, '<strong>'))
            ->where('villa.min_stay', 2)
            ->where('villa.max_stay', 10)
            ->where('starting_price', 1_500_000)
            ->where('today', today((string) config('booking.timezone'))->toDateString())
            ->has('villa.cover')
            ->where('jsonld', fn (string $jsonld): bool => str_contains($jsonld, '"@type":"Accommodation"') && str_contains($jsonld, '"accommodationCategory":"villa"') && ! str_contains($jsonld, 'priceRange') && ! str_contains($jsonld, 'priceSpecification'))
        );
})->with([
    ['id', 'Vila Pantai'],
    ['en', 'Beach Villa'],
]);

test('the show payload defers only unavailableNights', function (string $locale) {
    $unit = Unit::factory()->create();

    $html = $this->get(route('villas.show', ['locale' => $locale, 'unit' => $unit->slug]))
        ->assertOk()
        ->getContent();

    expect($html)->toContain('"deferredProps":{"default":["unavailableNights"]}')
        ->toContain('"villa":{');
})->with(['id', 'en']);

test('the deferred unavailable nights match the availability endpoint', function () {
    $unit = Unit::factory()->create();
    attachUnitMedia($unit);

    BlockedDate::factory()->create([
        'unit_id' => $unit->id,
        'start_date' => today((string) config('booking.timezone'))->addDay(),
        'end_date' => today((string) config('booking.timezone'))->addDays(2),
    ]);

    $timezone = (string) config('booking.timezone');
    $from = today($timezone);
    $to = $from->copy()->addDays(366);

    $this->get(route('villas.show', ['locale' => 'id', 'unit' => $unit->slug]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->etc());

    $version = (new HandleInertiaRequests(app()))->version(Request::create('/'));

    $partial = $this->get(route('villas.show', ['locale' => 'id', 'unit' => $unit->slug]), [
        'X-Inertia' => 'true',
        'X-Inertia-Partial-Component' => 'Villas/Show',
        'X-Inertia-Partial-Data' => 'unavailableNights',
        'X-Inertia-Version' => $version,
    ]);

    $partial->assertOk();

    $deferred = $partial->json('props.unavailableNights');
    $endpoint = (new AvailabilityQuery($unit))->execute($from, $to, 1)['unavailable_nights'];

    expect($deferred)->toBe($endpoint);
});

test('inactive units are not shown and their detail page is a 404', function () {
    $unit = Unit::factory()->create(['is_active' => false]);

    $this->get(route('villas.index', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('villas', 0));

    $this->get(route('villas.show', ['locale' => 'id', 'unit' => $unit->slug]))->assertNotFound();
});

test('external booking links are only ever https', function () {
    Unit::factory()->create([
        'external_platform' => 'Booking.com',
        'external_url' => 'http://booking.example/listing',
    ]);
    $https = Unit::factory()->create([
        'external_platform' => 'Airbnb',
        'external_url' => 'https://airbnb.example/rooms/1',
    ]);

    $this->get(route('villas.index', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('villas.0.slug', fn (string $slug): bool => ! str_contains($slug, 'http://booking'))
            ->etc()
        );

    $detail = Unit::query()->where('external_url', 'http://booking.example/listing')->firstOrFail();
    $this->get(route('villas.show', ['locale' => 'id', 'unit' => $detail->slug]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('villa.external', null));

    $this->get(route('villas.show', ['locale' => 'id', 'unit' => $https->slug]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('villa.external.platform', 'Airbnb')
            ->where('villa.external.url', 'https://airbnb.example/rooms/1')
        );
});

test('web checkout and unit flags gate the direct booking path', function () {
    $unit = Unit::factory()->create(['allow_web_booking' => true]);

    $this->get(route('villas.show', ['locale' => 'id', 'unit' => $unit->slug]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('villa.allow_web_booking', true)
            ->where('booking.web_checkout_enabled', false)
        );

    config(['booking.web_checkout_enabled' => true]);

    $this->get(route('villas.show', ['locale' => 'id', 'unit' => $unit->slug]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('villa.allow_web_booking', true)
            ->where('booking.web_checkout_enabled', true)
        );

    $unit->update(['allow_web_booking' => false]);

    $this->get(route('villas.show', ['locale' => 'id', 'unit' => $unit->slug]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('villa.allow_web_booking', false));
});

test('the villa gallery is limited to images with media and stays within six frames', function () {
    $unit = Unit::factory()->create();
    attachUnitMedia($unit);

    $items = [];
    foreach ([1, 2] as $index) {
        $item = GalleryItem::factory()->create(['unit_id' => $unit->id, 'sort_order' => $index]);
        MediaConversions::withoutQueue(function () use ($item): void {
            $item->addMediaFromString(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='))
                ->usingFileName('pixel.png')
                ->toMediaCollection('gallery');
        });
        $items[] = $item;
    }
    GalleryItem::factory()->create(['unit_id' => $unit->id, 'sort_order' => 3, 'is_active' => false]);

    $this->get(route('villas.show', ['locale' => 'id', 'unit' => $unit->slug]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('gallery', 2)->etc());

    foreach ($items as $item) {
        $item->clearMediaCollection('gallery');
    }
});

test('the villas page keeps the numeric keyed srcset intact', function () {
    $unit = Unit::factory()->create();
    MediaConversions::withoutQueue(function () use ($unit): void {
        $unit->addMediaFromString(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='))
            ->usingFileName('cover.png')
            ->toMediaCollection('cover');
    });

    $this->get(route('villas.index', ['locale' => 'id']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('villas.0.cover.sources', fn ($sources): bool => array_keys(
                $sources instanceof Traversable ? iterator_to_array($sources) : $sources,
            ) === [640, 1024, 1600, 2400])
        );
});

test('cover srcset is never sequential', function () {
    $unit = Unit::factory()->create();
    MediaConversions::withoutQueue(function () use ($unit): void {
        $unit->addMediaFromString(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='))
            ->usingFileName('cover.png')
            ->toMediaCollection('cover');
    });

    $this->get(route('villas.show', ['locale' => 'id', 'unit' => $unit->slug]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('villa.cover.sources', fn ($sources): bool => array_keys(
                $sources instanceof Traversable ? iterator_to_array($sources) : $sources,
            ) === [640, 1024, 1600, 2400])
            ->etc()
        );
});

test('filters never leave the bounds', function (array $input, array $expected) {
    $filters = VillasController::filters(Request::create('/', 'GET', $input));

    expect($filters)->toBe($expected);
})->with([
    'valid' => [['type' => 'villa', 'guests' => '4', 'price_max' => '2000000'], ['type' => 'villa', 'guests' => 4, 'price_max' => 2_000_000]],
    'guests above cap' => [['guests' => '999'], []],
    'price above cap' => [['price_max' => '999999999'], []],
    'negative price' => [['price_min' => '-5'], []],
    'unknown type' => [['type' => 'castle'], []],
    'garbage guests' => [['guests' => 'lots'], []],
]);

test('jsonld type follows the unit type and stays free of price properties', function () {
    $units = collect([
        Unit::factory()->create(['type' => 'villa', 'bedrooms' => 2, 'bathrooms' => 1, 'max_guests' => 6]),
        Unit::factory()->create(['type' => 'room']),
        Unit::factory()->create(['type' => 'bungalow']),
    ]);

    $expected = ['Accommodation', 'HotelRoom', 'House'];

    $units->each(function (Unit $unit, int $index) use ($expected): void {
        $this->get(route('villas.show', ['locale' => 'id', 'unit' => $unit->slug]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('jsonld', fn (string $jsonld): bool => str_contains($jsonld, '"@type":"'.$expected[$index].'"')
                    && ! str_contains($jsonld, 'priceRange')
                    && ! str_contains($jsonld, 'priceSpecification'))
            );

        if ($index === 0) {
            $this->get(route('villas.show', ['locale' => 'id', 'unit' => $unit->slug]))
                ->assertInertia(fn (Assert $page) => $page
                    ->where('jsonld', fn (string $jsonld): bool => str_contains($jsonld, '"accommodationCategory":"villa"')
                        && str_contains($jsonld, '"numberOfBedrooms":2')
                        && str_contains($jsonld, '"maxValue":6')
                    )
                );
        }
    });
});

test('the direct booking target stays null while no checkout route is registered', function () {
    config(['booking.web_checkout_enabled' => true]);
    $unit = Unit::factory()->create(['allow_web_booking' => true]);

    $this->get(route('villas.show', ['locale' => 'id', 'unit' => $unit->slug]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('checkout_href', null));
});

test('the direct booking target fills in once the checkout route is registered', function () {
    config(['booking.web_checkout_enabled' => true]);
    Route::get('/{locale}/checkout-test', fn () => response('checkout'))->name('booking.checkout');
    Route::getRoutes()->refreshNameLookups();

    $unit = Unit::factory()->create(['allow_web_booking' => true]);

    $this->get(route('villas.show', ['locale' => 'id', 'unit' => $unit->slug]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('checkout_href', url('/id/checkout-test'))
        );
});

test('a quantity 2 unit marks a night unavailable only when every slot is taken', function () {
    $unit = Unit::factory()->create(['quantity' => 2]);
    attachUnitMedia($unit);

    $timezone = (string) config('booking.timezone');
    $checkIn = today($timezone)->addDay();
    $checkOut = $checkIn->copy()->addDays(2);

    // One booking occupies a single slot of two (nights as the engine writes them).
    $first = Booking::factory()->create([
        'unit_id' => $unit->id,
        'check_in' => $checkIn->toDateString(),
        'check_out' => $checkOut->toDateString(),
        'status' => BookingStatus::Confirmed,
        'paid_at' => now(),
    ]);
    DB::table('booking_nights')->insert([
        ['booking_id' => $first->id, 'unit_id' => $unit->id, 'night' => $checkIn->toDateString(), 'slot' => 1],
        ['booking_id' => $first->id, 'unit_id' => $unit->id, 'night' => $checkIn->copy()->addDay()->toDateString(), 'slot' => 1],
    ]);

    $version = (new HandleInertiaRequests(app()))->version(Request::create('/'));

    $partial = $this->get(route('villas.show', ['locale' => 'id', 'unit' => $unit->slug]), [
        'X-Inertia' => 'true',
        'X-Inertia-Partial-Component' => 'Villas/Show',
        'X-Inertia-Partial-Data' => 'unavailableNights',
        'X-Inertia-Version' => $version,
    ])->assertOk();

    expect($partial->json('props.unavailableNights'))->toBe([]);

    // A second overlapping booking fills the remaining slot.
    $second = Booking::factory()->create([
        'unit_id' => $unit->id,
        'check_in' => $checkIn->toDateString(),
        'check_out' => $checkOut->toDateString(),
        'status' => BookingStatus::Confirmed,
        'paid_at' => now(),
    ]);
    DB::table('booking_nights')->insert([
        ['booking_id' => $second->id, 'unit_id' => $unit->id, 'night' => $checkIn->toDateString(), 'slot' => 2],
        ['booking_id' => $second->id, 'unit_id' => $unit->id, 'night' => $checkIn->copy()->addDay()->toDateString(), 'slot' => 2],
    ]);

    $partial = $this->get(route('villas.show', ['locale' => 'id', 'unit' => $unit->slug]), [
        'X-Inertia' => 'true',
        'X-Inertia-Partial-Component' => 'Villas/Show',
        'X-Inertia-Partial-Data' => 'unavailableNights',
        'X-Inertia-Version' => $version,
    ])->assertOk();

    $nights = collect($partial->json('props.unavailableNights'))->pluck('night')->all();

    expect($nights)->toBe([$checkIn->toDateString(), $checkIn->copy()->addDay()->toDateString()]);
});
