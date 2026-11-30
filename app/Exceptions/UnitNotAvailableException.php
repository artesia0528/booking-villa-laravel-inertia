<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Validation\ValidationException;

final class UnitNotAvailableException extends ValidationException
{
    public static function unavailable(): self
    {
        return self::withMessages([
            'check_in' => [__('booking.errors.not_available')],
        ]);
    }

    public static function hybrid(): self
    {
        return self::withMessages([
            'check_in' => [__('booking.errors.hybrid_unit_not_supported')],
        ]);
    }
}
