<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Unit;
use Carbon\CarbonImmutable;
use Database\Seeders\DemoBookingSeeder;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\artisan;
use function Pest\Laravel\seed;

test('demo seeder is a no-op outside the local environment', function () {
    seed(DemoBookingSeeder::class);

    expect(Booking::query()->where('idempotency_key', 'like', 'demo-%')->count())->toBe(0);
});

test('demo seeder is idempotent and writes UTC paid_at values', function () {
    app()->detectEnvironment(fn (): string => 'local');
    Unit::factory()->create();

    seed(DemoBookingSeeder::class);
    seed(DemoBookingSeeder::class);

    expect(Booking::query()->where('idempotency_key', 'like', 'demo-%')->count())->toBe(7)
        ->and(Payment::query()->count())->toBe(3)
        ->and(BlockedDate::query()->where('note', 'demo')->count())->toBe(1);

    $expectedPaidAt = CarbonImmutable::parse(
        today(config('booking.timezone'))->subDay()->toDateString().' 23:30:00',
        config('booking.timezone'),
    )->utc()->format('Y-m-d H:i:s');

    expect(DB::table('bookings')->where('idempotency_key', 'demo-paid-web')->value('paid_at'))->toBe($expectedPaidAt);
});

test('cleanup command removes only demo data', function () {
    app()->detectEnvironment(fn (): string => 'local');
    Unit::factory()->create();
    seed(DemoBookingSeeder::class);

    $realBooking = Booking::factory()->create(['idempotency_key' => 'real-booking']);

    artisan('app:clear-demo-booking-data')->assertSuccessful();

    expect(Booking::withTrashed()->where('idempotency_key', 'like', 'demo-%')->count())->toBe(0)
        ->and(Payment::query()->count())->toBe(0)
        ->and(BlockedDate::query()->where('note', 'demo')->count())->toBe(0)
        ->and(Booking::withTrashed()->find($realBooking->id))->not->toBeNull();
});
