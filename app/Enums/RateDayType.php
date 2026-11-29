<?php

declare(strict_types=1);

namespace App\Enums;

enum RateDayType: string
{
    case All = 'all';
    case Weekday = 'weekday';
    case Weekend = 'weekend';
}
