<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentProvider: string
{
    case Xendit = 'xendit';
    case Manual = 'manual';
}
