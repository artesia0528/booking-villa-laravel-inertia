<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\BookingNight;
use App\Models\Unit;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

final class BookingOperationsReport
{
    /**
     * @return array{
     *     bookings: int,
     *     paid: int,
     *     confirmed: int,
     *     pending: int,
     *     cancelled: int,
     *     expired: int,
     *     guests: int,
     *     check_ins: int,
     *     check_outs: int,
     *     average_booking_value: int,
     *     average_nights: float,
     *     occupancy: float,
     *     cancellation_rate: float
     * }
     */
    public static function stats(DashboardPeriod $period): array
    {
        $counts = self::counts($period);
        $averages = self::averages($period);
        $upcoming = self::upcoming();
        $checkIns = count(array_filter($upcoming, fn (array $row): bool => $row['kind'] === 'check_in'));
        $checkOuts = count(array_filter($upcoming, fn (array $row): bool => $row['kind'] === 'check_out'));
        $closure = $counts['paid'] + $counts['confirmed'] + $counts['cancelled'];

        return [
            'bookings' => $counts['total'],
            'paid' => $counts['paid'],
            'confirmed' => $counts['confirmed'],
            'pending' => $counts['pending'],
            'cancelled' => $counts['cancelled'],
            'expired' => $counts['expired'],
            'guests' => $counts['guests'],
            'check_ins' => $checkIns,
            'check_outs' => $checkOuts,
            'average_booking_value' => $averages['average_total'],
            'average_nights' => $averages['average_nights'],
            'occupancy' => self::occupancy($period),
            'cancellation_rate' => $closure > 0
                ? round($counts['cancelled'] * 100 / $closure, 1)
                : 0.0,
        ];
    }

    /**
     * @return list<array{guest_name: string, unit: string, date: string, kind: string}>
     */
    public static function upcoming(): array
    {
        $today = CarbonImmutable::today(config('booking.timezone'));
        $start = $today->toDateString();
        $end = $today->addDays(7)->toDateString();
        $now = now();

        $bookings = Booking::query()
            ->with('unit:id,name')
            ->whereIn('status', [BookingStatus::Paid, BookingStatus::Confirmed, BookingStatus::Pending])
            ->where(function (Builder $query) use ($now): void {
                $query->whereIn('status', [BookingStatus::Paid, BookingStatus::Confirmed])
                    ->orWhere('expires_at', '>', $now);
            })
            ->where(function (Builder $query) use ($start, $end): void {
                $query->whereBetween('check_in', [$start, $end])
                    ->orWhereBetween('check_out', [$start, $end]);
            })
            ->orderBy('check_in')
            ->orderBy('check_out')
            ->get(['id', 'unit_id', 'guest_name', 'check_in', 'check_out', 'status', 'expires_at']);

        $rows = [];
        foreach ($bookings as $booking) {
            $unitName = (string) $booking->unit?->getTranslation('name', app()->getLocale());
            $checkIn = $booking->check_in->toDateString();
            $checkOut = $booking->check_out->toDateString();

            if ($checkIn >= $start && $checkIn <= $end) {
                $rows[] = [
                    'guest_name' => (string) $booking->guest_name,
                    'unit' => $unitName,
                    'date' => $checkIn,
                    'kind' => 'check_in',
                ];
            }

            if ($checkOut >= $start && $checkOut <= $end) {
                $rows[] = [
                    'guest_name' => (string) $booking->guest_name,
                    'unit' => $unitName,
                    'date' => $checkOut,
                    'kind' => 'check_out',
                ];
            }
        }

        usort($rows, fn (array $left, array $right): int => $left['date'] <=> $right['date']);

        return $rows;
    }

    /**
     * @return array{total: int, paid: int, confirmed: int, pending: int, cancelled: int, expired: int, guests: int}
     */
    private static function counts(DashboardPeriod $period): array
    {
        $row = Booking::query()
            ->toBase()
            ->whereBetween('created_at', [$period->startUtc(), $period->endUtc()])
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS paid', [BookingStatus::Paid->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS confirmed', [BookingStatus::Confirmed->value])
            ->selectRaw('SUM(CASE WHEN status = ? AND expires_at > ? THEN 1 ELSE 0 END) AS pending', [
                BookingStatus::Pending->value,
                now()->toDateTimeString(),
            ])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS cancelled', [BookingStatus::Cancelled->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS expired', [BookingStatus::Expired->value])
            ->selectRaw('SUM(CASE WHEN status NOT IN (?, ?) THEN guests ELSE 0 END) AS guests', [
                BookingStatus::Cancelled->value,
                BookingStatus::Expired->value,
            ])
            ->first();

        return [
            'total' => (int) $row->total,
            'paid' => (int) $row->paid,
            'confirmed' => (int) $row->confirmed,
            'pending' => (int) $row->pending,
            'cancelled' => (int) $row->cancelled,
            'expired' => (int) $row->expired,
            'guests' => (int) $row->guests,
        ];
    }

    /**
     * @return array{average_total: int, average_nights: float}
     */
    private static function averages(DashboardPeriod $period): array
    {
        $row = Booking::query()
            ->toBase()
            ->whereIn('status', [BookingStatus::Paid, BookingStatus::Confirmed])
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$period->startUtc(), $period->endUtc()])
            ->selectRaw('COALESCE(AVG(total), 0) AS average_total')
            ->selectRaw('COALESCE(AVG(nights), 0) AS average_nights')
            ->first();

        return [
            'average_total' => (int) round((float) $row->average_total),
            'average_nights' => round((float) $row->average_nights, 1),
        ];
    }

    private static function occupancy(DashboardPeriod $period): float
    {
        $startDate = $period->start->toDateString();
        $endDate = $period->end->toDateString();

        $occupied = BookingNight::query()
            ->join('bookings', 'booking_nights.booking_id', '=', 'bookings.id')
            ->whereIn('bookings.status', [BookingStatus::Paid, BookingStatus::Confirmed])
            ->whereBetween('booking_nights.night', [$startDate, $endDate])
            ->count('booking_nights.id');

        $capacity = (int) Unit::query()->where('is_active', true)->sum('quantity');
        $periodStart = $period->start->copy()->startOfDay();
        $periodEnd = $period->end->copy()->addDay()->startOfDay();

        $blocks = DB::table('blocked_dates')
            ->join('units', 'blocked_dates.unit_id', '=', 'units.id')
            ->where('units.is_active', true)
            ->where('blocked_dates.start_date', '<=', $endDate)
            ->where('blocked_dates.end_date', '>', $startDate)
            ->get(['blocked_dates.start_date', 'blocked_dates.end_date', 'units.quantity']);

        $blockedNights = 0;
        foreach ($blocks as $block) {
            $blockStart = CarbonImmutable::parse((string) $block->start_date, config('booking.timezone'))->startOfDay();
            $blockEnd = CarbonImmutable::parse((string) $block->end_date, config('booking.timezone'))->startOfDay();

            if ($blockStart->lt($periodStart)) {
                $blockStart = $periodStart;
            }

            if ($blockEnd->gt($periodEnd)) {
                $blockEnd = $periodEnd;
            }

            if ($blockEnd->lte($blockStart)) {
                continue;
            }

            $blockedNights += $blockStart->diffInDays($blockEnd) * (int) $block->quantity;
        }

        $denominator = max(0, $capacity * $period->nights() - $blockedNights);

        return $denominator > 0 ? round($occupied * 100 / $denominator, 1) : 0.0;
    }
}
