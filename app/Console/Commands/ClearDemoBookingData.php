<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('app:clear-demo-booking-data')]
#[Description('Remove demo bookings, payments, and blocked dates created by DemoBookingSeeder.')]
final class ClearDemoBookingData extends Command
{
    public function handle(): int
    {
        if (! app()->environment('local')) {
            $this->warn('This command only runs in the local environment.');

            return self::FAILURE;
        }

        $deleted = DB::transaction(fn (): array => [
            'payments' => Payment::query()->where('reference', 'like', 'demo-%')->delete(),
            'blocked_dates' => BlockedDate::query()->where('note', 'demo')->delete(),
            'bookings' => Booking::withTrashed()
                ->where('idempotency_key', 'like', 'demo-%')
                ->forceDelete(),
        ]);

        $this->info("Deleted demo data: {$deleted['bookings']} bookings, {$deleted['payments']} payments, {$deleted['blocked_dates']} blocked dates.");

        return self::SUCCESS;
    }
}
