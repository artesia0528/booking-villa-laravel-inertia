<?php

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Unit;
use App\Support\DashboardPeriod;
use App\Support\RevenueReport;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

/**
 * Wraps the test body in an outer transaction so factory rows are rolled
 * back instead of leaking into the shared PostgreSQL test database.
 * The wrapping transaction also holds afterCommit callbacks (media file
 * moves, mail, etc.) until rollback — irrelevant here, as this test does
 * not depend on them firing.
 *
 * @return array{string, array{properties: int, units: int}}
 */
function usePostgresPaidAtDatabase(): array
{
    if (getenv('RUN_PGSQL_TESTS') !== '1') {
        test()->markTestSkipped('PostgreSQL timezone tests are opt-in.');
    }

    $originalConnection = (string) config('database.default');

    requireConcurrencyDatabase();

    config()->set('database.default', 'pgsql');

    $initial = [
        'properties' => Property::count(),
        'units' => Unit::count(),
    ];

    DB::beginTransaction();

    return [$originalConnection, $initial];
}

test('stores WIB instants in UTC and keeps all 2 December boundaries in the local day', function () {
    [$originalConnection, $initial] = usePostgresPaidAtDatabase();

    $this->travelTo('2026-12-02 12:00:00');

    $booking = Booking::factory()->create();
    $localTimes = [
        'before_start' => '2026-12-01 23:59:00',
        'start' => '2026-12-02 00:00:00',
        'early' => '2026-12-02 00:30:00',
        '06_59' => '2026-12-02 06:59:00',
        '07_00' => '2026-12-02 07:00:00',
        'midday' => '2026-12-02 12:00:00',
        'end' => '2026-12-02 23:59:00',
        'after_end' => '2026-12-03 00:00:00',
    ];
    $amounts = [
        'before_start' => 90_000,
        'start' => 10_000,
        'early' => 20_000,
        '06_59' => 30_000,
        '07_00' => 40_000,
        'midday' => 50_000,
        'end' => 60_000,
        'after_end' => 95_000,
    ];

    $payments = [];

    try {
        foreach ($localTimes as $key => $localTime) {
            $payments[$key] = Payment::factory()->for($booking)->create([
                'amount' => $amounts[$key],
                'paid_at' => CarbonImmutable::parse($localTime, config('booking.timezone')),
            ]);
        }

        $paymentIds = collect($payments)->pluck('id')->all();
        $rawById = DB::connection('pgsql')->table('payments')
            ->whereIn('id', $paymentIds)
            ->pluck('paid_at', 'id')
            ->all();
        $rawValues = collect($payments)
            ->mapWithKeys(fn (Payment $payment, string $key): array => [$key => (string) $rawById[$payment->id]])
            ->all();

        fwrite(STDERR, sprintf("RAW_PAID_ATS=%s\n", json_encode($rawValues, JSON_THROW_ON_ERROR)));

        expect($rawValues)->toBe([
            'before_start' => '2026-12-01 16:59:00',
            'start' => '2026-12-01 17:00:00',
            'early' => '2026-12-01 17:30:00',
            '06_59' => '2026-12-01 23:59:00',
            '07_00' => '2026-12-02 00:00:00',
            'midday' => '2026-12-02 05:00:00',
            'end' => '2026-12-02 16:59:00',
            'after_end' => '2026-12-02 17:00:00',
        ]);

        $onlyDecemberSecond = RevenueReport::byDay(DashboardPeriod::fromFilters([
            'preset' => 'custom',
            'startDate' => '2026-12-02',
            'endDate' => '2026-12-02',
        ]));

        expect($onlyDecemberSecond)->toBe([
            'labels' => ['2026-12-02'],
            'values' => [210_000],
        ]);

        $threeDayReport = RevenueReport::byDay(DashboardPeriod::fromFilters([
            'preset' => 'custom',
            'startDate' => '2026-12-01',
            'endDate' => '2026-12-03',
        ]));

        expect($threeDayReport)->toBe([
            'labels' => ['2026-12-01', '2026-12-02', '2026-12-03'],
            'values' => [90_000, 210_000, 95_000],
        ]);
    } finally {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        config()->set('database.default', $originalConnection);

        expect(DB::connection('pgsql')->table('properties')->count())->toBe($initial['properties'])
            ->and(DB::connection('pgsql')->table('units')->count())->toBe($initial['units']);
    }
})->group('pgsql');

test('stores the factory now() value in UTC using real application config', function () {
    [$originalConnection, $initial] = usePostgresPaidAtDatabase();

    expect(config('app.timezone'))->toBe('UTC')
        ->and(config('booking.timezone'))->toBe('Asia/Jakarta');

    $this->travelTo(CarbonImmutable::parse('2026-12-02 00:30:00', 'UTC'));

    expect(now()->getTimezone()->getName())->toBe('UTC');

    $booking = Booking::factory()->create();

    try {
        $payment = Payment::factory()->for($booking)->create([
            'amount' => 125_000,
        ]);

        $raw = DB::connection('pgsql')->table('payments')
            ->where('id', $payment->id)
            ->value('paid_at');

        fwrite(STDERR, sprintf("RAW_NOW_PAID_AT=%s\n", $raw));

        expect($raw)->toBe('2026-12-02 00:30:00');
    } finally {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        config()->set('database.default', $originalConnection);

        expect(DB::connection('pgsql')->table('properties')->count())->toBe($initial['properties'])
            ->and(DB::connection('pgsql')->table('units')->count())->toBe($initial['units']);
    }
})->group('pgsql');
