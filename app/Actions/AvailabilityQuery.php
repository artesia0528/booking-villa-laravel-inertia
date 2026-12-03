<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\BookingStatus;
use App\Models\Unit;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

final readonly class AvailabilityQuery
{
    private const MAX_WINDOW_DAYS = 366;

    public function __construct(private Unit $unit) {}

    public function isHybrid(): bool
    {
        return $this->unit->parent_id !== null || $this->unit->children()->exists();
    }

    /**
     * @return array<int, array{night: string, reason: string}>
     */
    public function unavailableNights(CarbonInterface $from, CarbonInterface $to): array
    {
        $this->validateWindow($from, $to);

        if ($this->isHybrid()) {
            return $this->nightsInWindow($from, $to, 'hybrid_unsupported');
        }

        $blocked = DB::table('blocked_dates')
            ->select(['start_date', 'end_date', DB::raw("'blocked_date' as reason")])
            ->where('unit_id', $this->unit->id)
            ->whereDate('start_date', '<', $to->toDateString())
            ->whereDate('end_date', '>', $from->toDateString());

        $full = DB::table('booking_nights')
            ->join('bookings', 'bookings.id', '=', 'booking_nights.booking_id')
            ->select([
                'booking_nights.night as start_date',
                DB::raw('NULL as end_date'),
                DB::raw("'fully_booked' as reason"),
            ])
            ->where('booking_nights.unit_id', $this->unit->id)
            ->whereBetween('booking_nights.night', [$from->toDateString(), $to->copy()->subDay()->toDateString()])
            ->where(function (Builder $query): void {
                $query->whereIn('bookings.status', [BookingStatus::Paid->value, BookingStatus::Confirmed->value])
                    ->orWhere(function (Builder $query): void {
                        $query->where('bookings.status', BookingStatus::Pending->value)
                            ->where('bookings.expires_at', '>', CarbonImmutable::now());
                    });
            })
            ->groupBy('booking_nights.night')
            ->having(DB::raw('COUNT(*)'), '>=', $this->unit->quantity);

        $rows = $blocked->unionAll($full)->get();
        $nights = [];

        foreach ($rows as $row) {
            $reason = (string) $row->reason;

            if ($reason === 'blocked_date') {
                $start = CarbonImmutable::parse((string) $row->start_date, config('booking.timezone'))->startOfDay();
                $end = CarbonImmutable::parse((string) $row->end_date, config('booking.timezone'))->startOfDay();

                if ($start->lessThan($from)) {
                    $start = $from;
                }

                if ($end->greaterThan($to)) {
                    $end = $to;
                }

                for ($night = $start->copy(); $night->lessThan($end); $night = $night->addDay()) {
                    $nights[$night->toDateString()] ??= $reason;
                }

                continue;
            }

            $night = CarbonImmutable::parse((string) $row->start_date, config('booking.timezone'))->toDateString();
            $nights[$night] ??= $reason;
        }

        ksort($nights);

        return collect($nights)
            ->map(fn (string $reason, string $night): array => ['night' => $night, 'reason' => $reason])
            ->values()
            ->all();
    }

    /**
     * @return array{available: bool, unavailable_reason: string|null, nights: list<array{night: string, booked_slots: int, available_slots: int, blocked: bool}>, unavailable_nights: list<array{night: string, reason: string}>}
     */
    public function execute(CarbonInterface $checkIn, CarbonInterface $checkOut, int $quantity = 1): array
    {
        $this->validateWindow($checkIn, $checkOut);

        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be at least 1.');
        }

        if ($quantity > $this->unit->quantity) {
            return $this->result([], 'quantity_exceeds_unit');
        }

        if ($this->isHybrid()) {
            return $this->result([], 'hybrid_unsupported');
        }

        $unavailableNights = array_values($this->unavailableNights($checkIn, $checkOut));
        $unavailable = collect($unavailableNights)->keyBy('night');
        $bookings = $this->activeBookingsOverlapping($checkIn, $checkOut);
        $nights = [];
        $hasBlocked = false;
        $isFull = false;

        for ($night = $checkIn->copy(); $night->lessThan($checkOut); $night = $night->addDay()) {
            $date = $night->toDateString();
            $blocked = ($unavailable->get($date)['reason'] ?? null) === 'blocked_date';
            $bookedSlots = $this->bookedSlotsForNight($bookings, $date);
            $availableSlots = $blocked ? 0 : max(0, $this->unit->quantity - $bookedSlots);

            $nights[] = [
                'night' => $date,
                'booked_slots' => $bookedSlots,
                'available_slots' => $availableSlots,
                'blocked' => $blocked,
            ];

            $hasBlocked = $hasBlocked || $blocked;
            $isFull = $isFull || $availableSlots < $quantity;
        }

        $reason = match (true) {
            $hasBlocked => 'blocked_date',
            $isFull => 'fully_booked',
            default => null,
        };

        $result = $this->result($nights, $reason);
        $result['unavailable_nights'] = $unavailableNights;

        return $result;
    }

    /**
     * @param  list<array{night: string, booked_slots: int, available_slots: int, blocked: bool}>  $nights
     * @return array{available: bool, unavailable_reason: string|null, nights: list<array{night: string, booked_slots: int, available_slots: int, blocked: bool}>, unavailable_nights: list<array{night: string, reason: string}>}
     */
    private function result(array $nights, ?string $reason): array
    {
        return [
            'available' => $reason === null,
            'unavailable_reason' => $reason,
            'nights' => $nights,
            'unavailable_nights' => [],
        ];
    }

    private function validateWindow(CarbonInterface $from, CarbonInterface $to): int
    {
        if ($to->lessThanOrEqualTo($from)) {
            throw new InvalidArgumentException('Stay must include at least one night.');
        }

        $nights = (int) $from->diffInDays($to);

        if ($nights > self::MAX_WINDOW_DAYS) {
            throw new InvalidArgumentException('Stay window cannot exceed 366 nights.');
        }

        return $nights;
    }

    /**
     * @return list<array{night: string, reason: string}>
     */
    private function nightsInWindow(CarbonInterface $from, CarbonInterface $to, string $reason): array
    {
        $nights = [];

        for ($night = $from->copy(); $night->lessThan($to); $night = $night->addDay()) {
            $nights[] = ['night' => $night->toDateString(), 'reason' => $reason];
        }

        return $nights;
    }

    private function activeBookingsOverlapping(CarbonInterface $checkIn, CarbonInterface $checkOut): mixed
    {
        return $this->unit->bookings()
            ->select(['id', 'quantity', 'check_in', 'check_out'])
            ->where('check_in', '<', $checkOut->toDateString())
            ->where('check_out', '>', $checkIn->toDateString())
            ->where(function (EloquentBuilder $query): void {
                $query->whereIn('status', [BookingStatus::Paid, BookingStatus::Confirmed])
                    ->orWhere(fn (EloquentBuilder $query): EloquentBuilder => $query
                        ->where('status', BookingStatus::Pending)
                        ->where('expires_at', '>', CarbonImmutable::now()));
            })
            ->get();
    }

    private function bookedSlotsForNight(mixed $bookings, string $night): int
    {
        $slots = 0;

        foreach ($bookings as $booking) {
            $checkIn = $booking->check_in->toDateString();
            $checkOut = $booking->check_out->toDateString();

            if ($checkIn <= $night && $checkOut > $night) {
                $slots += $booking->quantity;
            }
        }

        return $slots;
    }
}
