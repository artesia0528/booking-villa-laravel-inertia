<?php

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Assert;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

pest()->extend(TestCase::class)
    ->group('concurrency')
    ->in('Concurrency');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function bookingData(Unit $unit, array $overrides = []): array
{
    $checkIn = today(config('booking.timezone'))->addDays(3);

    return array_merge([
        'unit' => $unit,
        'guest_name' => 'Guest Booking',
        'guest_email' => 'guest@example.com',
        'guest_phone' => '081234567890',
        'locale' => 'id',
        'check_in' => $checkIn->toDateString(),
        'check_out' => $checkIn->addDays(2)->toDateString(),
        'guests' => 2,
        'quantity' => 1,
        'source' => BookingSource::Web,
        'status' => BookingStatus::Pending,
    ], $overrides);
}

function concurrencyDatabaseAvailable(): bool
{
    try {
        DB::connection('pgsql')->getPdo();

        return true;
    } catch (Throwable) {
        return false;
    }
}

function refreshConcurrencyDatabase(): void
{
    Artisan::call('migrate:fresh', [
        '--database' => 'pgsql',
        '--force' => true,
    ]);
}

function requireConcurrencyDatabase(): void
{
    if (concurrencyDatabaseAvailable()) {
        refreshConcurrencyDatabase();

        return;
    }

    if (getenv('REQUIRE_CONCURRENCY_TESTS') === '1') {
        throw new RuntimeException('PostgreSQL concurrency database is unavailable.');
    }

    Assert::markTestSkipped('PostgreSQL concurrency database is unavailable.');
}
