<?php

declare(strict_types=1);

namespace App\Enums;

enum AddonPricingBasis: string
{
    case PerBooking = 'per_booking';
    case PerNight = 'per_night';
    case PerGuest = 'per_guest';
}
