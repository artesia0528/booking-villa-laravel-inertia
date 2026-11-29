<?php

declare(strict_types=1);

namespace App\Enums;

enum BookingSource: string
{
    case Web = 'web';
    case Whatsapp = 'whatsapp';
    case External = 'external';
    case Manual = 'manual';
}
