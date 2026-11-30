<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\ExpireBookings;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('bookings:expire')]
#[Description('Expire pending bookings whose hold has elapsed.')]
final class ExpireBookingsCommand extends Command
{
    public function __construct(private ExpireBookings $expireBookings)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $expired = $this->expireBookings->handle();

        $this->info("Expired bookings: {$expired}");

        return self::SUCCESS;
    }
}
