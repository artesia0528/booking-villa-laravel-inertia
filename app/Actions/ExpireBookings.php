<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Unit;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

final class ExpireBookings
{
    public function handle(int $chunkSize = 100): int
    {
        $expired = 0;

        Booking::query()
            ->where('status', BookingStatus::Pending)
            ->where('expires_at', '<=', now())
            ->chunkById($chunkSize, function ($bookings) use (&$expired): void {
                $expired += DB::transaction(fn (): int => $this->expire($bookings->modelKeys()));
            });

        return $expired;
    }

    public function expirePendingBetween(Unit $unit, CarbonInterface $checkIn, CarbonInterface $checkOut): int
    {
        $bookingIds = Booking::query()
            ->where('unit_id', $unit->id)
            ->where('status', BookingStatus::Pending)
            ->where('expires_at', '<=', now())
            ->where('check_in', '<', $checkOut->toDateString())
            ->where('check_out', '>', $checkIn->toDateString())
            ->pluck('id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();

        return $this->expire($bookingIds);
    }

    /**
     * @param  array<int, int|string>  $bookingIds
     */
    private function expire(array $bookingIds): int
    {
        if ($bookingIds === []) {
            return 0;
        }

        $bookings = Booking::query()
            ->whereIn('id', $bookingIds)
            ->lockForUpdate()
            ->get();

        $expired = 0;

        foreach ($bookings as $booking) {
            if ($booking->status !== BookingStatus::Pending
                || $booking->expires_at === null
                || $booking->expires_at->greaterThan(now())) {
                continue;
            }

            $booking->markAsExpired();
            $booking->bookingNights()->delete();
            $expired++;
        }

        return $expired;
    }
}
