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

function concurrencyDatabaseName(): string
{
    return getenv('DB_PGSQL_DATABASE') ?: '';
}

/**
 * Reads DB_DATABASE from the .env file (not the process environment), because
 * phpunit.xml overrides the process value with an in-memory sqlite database.
 *
 * @return array<string, string|null>
 */
function workEnvironmentFromDotenv(): array
{
    return Dotenv\Dotenv::createArrayBacked(base_path())->safeLoad();
}

function workDatabaseNameFromDotenv(): string
{
    return (string) (workEnvironmentFromDotenv()['DB_DATABASE'] ?? '');
}

/**
 * Throws when the database name is unsafe for destructive test migrations
 * (migrate:fresh). Never touches the database.
 */
function guardConcurrencyDatabaseName(string $name, string $workDatabase): void
{
    if ($name === '') {
        throw new RuntimeException(
            'DB_PGSQL_DATABASE is not set. Set it to a dedicated PostgreSQL test database, e.g. villa_test.',
        );
    }

    if (preg_match('/(^|_)(test|concurrency)($|_)/i', $name) !== 1) {
        throw new RuntimeException(sprintf(
            'Refusing to run destructive tests against database [%s]: its name must contain "test" or "concurrency" as a whole segment.',
            $name,
        ));
    }

    if ($name === $workDatabase) {
        throw new RuntimeException(sprintf(
            'Refusing to run destructive tests against database [%s]: it matches the application\'s working database from .env.',
            $name,
        ));
    }
}

function guardConcurrencyDatabaseHost(): void
{
    $host = (string) config('database.connections.pgsql.host');

    if (! in_array($host, ['127.0.0.1', '::1', 'localhost'], true)) {
        throw new RuntimeException(sprintf(
            'Refusing to run destructive tests against PostgreSQL host [%s]: only local hosts are allowed.',
            $host,
        ));
    }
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
    $name = concurrencyDatabaseName();
    $isRequired = getenv('REQUIRE_CONCURRENCY_TESTS') === '1';

    if ($name === '') {
        if ($isRequired) {
            throw new RuntimeException('DB_PGSQL_DATABASE must be set to run the PostgreSQL destructive tests.');
        }

        Assert::markTestSkipped('DB_PGSQL_DATABASE is not set; skipping destructive PostgreSQL tests.');
    }

    guardConcurrencyDatabaseName($name, workDatabaseNameFromDotenv());

    config()->set('database.connections.pgsql.database', $name);
    DB::purge('pgsql');

    guardConcurrencyDatabaseHost();

    if (! concurrencyDatabaseAvailable()) {
        if ($isRequired) {
            throw new RuntimeException(sprintf('PostgreSQL test database [%s] is unavailable.', $name));
        }

        Assert::markTestSkipped(sprintf('PostgreSQL test database [%s] is unavailable.', $name));
    }

    guardConcurrencyDatabaseName((string) DB::connection('pgsql')->getDatabaseName(), workDatabaseNameFromDotenv());

    refreshConcurrencyDatabase();
}
