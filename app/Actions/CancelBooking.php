<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Booking;
use Illuminate\Support\Facades\DB;

final class CancelBooking
{
    public function handle(Booking $booking): Booking
    {
        return DB::transaction(function () use ($booking): Booking {
            $locked = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $locked->isCancellable()) {
                return $locked;
            }

            $locked->cancel();
            $locked->bookingNights()->delete();

            return $locked;
        });
    }
}
