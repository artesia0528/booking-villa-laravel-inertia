<?php

declare(strict_types=1);

use App\Actions\CreateBooking;
use App\Exceptions\UnitNotAvailableException;
use App\Models\Booking;
use App\Models\BookingNight;
use App\Models\Unit;
use Closure;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

function attemptBooking(int $unitId, array $payload, float $startAt): bool
{
    while (microtime(true) < $startAt) {
        usleep(20000);
    }

    DB::purge();
    DB::reconnect();

    if (DB::connection()->getDriverName() !== 'pgsql') {
        throw new RuntimeException('Concurrency tests must run on PostgreSQL.');
    }

    try {
        app(CreateBooking::class)->handle(array_merge($payload, [
            'unit' => Unit::query()->findOrFail($unitId),
        ]));

        return true;
    } catch (UnitNotAvailableException) {
        return false;
    }
}

function concurrencyPayload(Unit $unit): array
{
    $payload = bookingData($unit);
    $payload['unit_id'] = $unit->id;
    unset($payload['unit']);

    return $payload;
}

function runConcurrently(int $workers, Closure $worker): array
{
    $children = [];

    for ($index = 0; $index < $workers; $index++) {
        $sockets = stream_socket_pair(STREAM_PF_UNIX, STREAM_SOCK_STREAM, 0);

        if ($sockets === false) {
            throw new RuntimeException('Unable to create concurrency socket.');
        }

        [$parentSocket, $childSocket] = $sockets;
        $pid = pcntl_fork();

        if ($pid === -1) {
            throw new RuntimeException('Unable to fork concurrency worker.');
        }

        if ($pid === 0) {
            fclose($parentSocket);

            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            $result = ['success' => false, 'error' => null];

            try {
                $result['success'] = (bool) $worker($index);
            } catch (Throwable $exception) {
                $result['error'] = $exception::class.': '.$exception->getMessage();
            }

            fwrite($childSocket, (string) json_encode($result));
            fclose($childSocket);
            exit(0);
        }

        fclose($childSocket);
        $children[] = [$pid, $parentSocket];
    }

    $results = [];

    foreach ($children as [$pid, $socket]) {
        $payload = stream_get_contents($socket);
        fclose($socket);
        pcntl_waitpid($pid, $status);
        $decoded = json_decode($payload, true);

        if (! is_array($decoded) || ! array_key_exists('success', $decoded)) {
            throw new RuntimeException('Concurrency worker returned an invalid result.');
        }

        if ($decoded['error'] !== null) {
            throw new RuntimeException((string) $decoded['error']);
        }

        $results[] = (bool) $decoded['success'];
    }

    return $results;
}

test('eight simultaneous bookings for one slot produce exactly one booking', function () {
    requireConcurrencyDatabase();

    $unit = Unit::factory()->create(['quantity' => 1]);
    $payload = concurrencyPayload($unit);
    $startAt = microtime(true) + 2.0;

    $results = runConcurrently(8, fn (): bool => attemptBooking($unit->id, $payload, $startAt));

    expect(array_filter($results))->toHaveCount(1)
        ->and(Booking::query()->count())->toBe(1)
        ->and(BookingNight::query()->count())->toBe(2);
});

test('two simultaneous bookings on a two-unit villa both succeed', function () {
    requireConcurrencyDatabase();

    $unit = Unit::factory()->create(['quantity' => 2]);
    $payload = concurrencyPayload($unit);
    $startAt = microtime(true) + 2.0;

    $results = runConcurrently(2, fn (): bool => attemptBooking($unit->id, $payload, $startAt));

    expect(array_filter($results))->toHaveCount(2)
        ->and(Booking::query()->count())->toBe(2)
        ->and(BookingNight::query()->pluck('slot')->sort()->values()->all())->toBe([1, 1, 2, 2]);
});

test('three simultaneous bookings on a two-unit villa produce exactly two bookings', function () {
    requireConcurrencyDatabase();

    $unit = Unit::factory()->create(['quantity' => 2]);
    $payload = concurrencyPayload($unit);
    $startAt = microtime(true) + 2.0;

    $results = runConcurrently(3, fn (): bool => attemptBooking($unit->id, $payload, $startAt));

    expect(array_filter($results))->toHaveCount(2)
        ->and(Booking::query()->count())->toBe(2)
        ->and(BookingNight::query()->pluck('slot')->sort()->values()->all())->toBe([1, 1, 2, 2]);
});
