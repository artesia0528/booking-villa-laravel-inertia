<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\BookingSource;
use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Models\Payment;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class RevenueReport
{
    private const PGSQL_LOCAL_DATE = "DATE((payments.paid_at AT TIME ZONE 'UTC') AT TIME ZONE (?::text))";

    private const SQLITE_LOCAL_DATE = 'date(payments.paid_at, ?)';

    private const MYSQL_LOCAL_DATE = "DATE(CONVERT_TZ(payments.paid_at, '+00:00', ?))";

    /** @return Builder<Payment> */
    public static function query(DashboardPeriod $period): Builder
    {
        return Payment::query()
            ->where('payments.status', PaymentStatus::Succeeded)
            ->whereNotNull('payments.paid_at')
            ->whereBetween('payments.paid_at', [$period->startUtc(), $period->endUtc()]);
    }

    /**
     * @return array{literal-string, list<string>}
     */
    public static function localDateExpression(): array
    {
        $timezone = (string) config('booking.timezone');
        $offset = CarbonImmutable::now($timezone)->format('P');

        return match (DB::connection()->getDriverName()) {
            'pgsql' => [self::PGSQL_LOCAL_DATE, [$timezone]],
            'sqlite' => [self::SQLITE_LOCAL_DATE, [$offset]],
            'mysql' => [self::MYSQL_LOCAL_DATE, [$offset]],
            default => throw new RuntimeException('Unsupported database driver for revenue reporting.'),
        };
    }

    public static function total(DashboardPeriod $period): int
    {
        return (int) self::query($period)
            ->selectRaw('SUM(CASE WHEN payments.type = ? THEN payments.amount ELSE -payments.amount END) AS total', [PaymentType::Payment->value])
            ->value('total');
    }

    /**
     * @return array{labels: list<string>, values: list<int>}
     */
    public static function byDay(DashboardPeriod $period): array
    {
        $totals = [];
        for ($day = $period->start->copy()->startOfDay(); $day->lte($period->end); $day = $day->addDay()) {
            $totals[$day->toDateString()] = 0;
        }

        [$localDateExpression, $bindings] = self::localDateExpression();

        $rows = self::query($period)
            ->selectRaw($localDateExpression.' AS day', $bindings)
            ->selectRaw('SUM(CASE WHEN payments.type = ? THEN payments.amount ELSE -payments.amount END) AS total', [PaymentType::Payment->value])
            ->groupBy('day')
            ->pluck('total', 'day');

        foreach ($rows as $day => $total) {
            $totals[(string) $day] = (int) $total;
        }

        return [
            'labels' => array_keys($totals),
            'values' => array_values($totals),
        ];
    }

    /**
     * @return array<string, int>
     */
    public static function bySource(DashboardPeriod $period): array
    {
        $rows = self::query($period)
            ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
            ->select('bookings.source')
            ->selectRaw('SUM(CASE WHEN payments.type = ? THEN payments.amount ELSE -payments.amount END) AS total', [PaymentType::Payment->value])
            ->groupBy('bookings.source')
            ->orderBy('bookings.source')
            ->pluck('total', 'source');

        $totals = [];
        foreach ($rows as $source => $total) {
            $rawSource = (string) $source;
            $sourceEnum = BookingSource::tryFrom($rawSource);
            $totals[$sourceEnum instanceof BookingSource ? $sourceEnum->value : $rawSource] = (int) $total;
        }

        return $totals;
    }

    /**
     * @return array<int, int>
     */
    public static function byUnit(DashboardPeriod $period): array
    {
        $rows = self::query($period)
            ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
            ->select('bookings.unit_id')
            ->selectRaw('SUM(CASE WHEN payments.type = ? THEN payments.amount ELSE -payments.amount END) AS total', [PaymentType::Payment->value])
            ->groupBy('bookings.unit_id')
            ->orderBy('bookings.unit_id')
            ->pluck('total', 'unit_id');

        $totals = [];
        foreach ($rows as $unitId => $total) {
            $totals[(int) $unitId] = (int) $total;
        }

        return $totals;
    }
}
