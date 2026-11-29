<?php

declare(strict_types=1);

namespace App\ValueObjects;

use InvalidArgumentException;

final readonly class PriceQuote
{
    /**
     * @param  list<array{night: string, day_type: string, rate: int, total: int}>  $nightly
     */
    public function __construct(
        public int $subtotal,
        public int $extraGuestTotal,
        public int $cleaningFee,
        public int $addonsTotal,
        public int $discount,
        public int $total,
        public array $nightly,
    ) {
        $expectedTotal = $subtotal + $extraGuestTotal + $cleaningFee + $addonsTotal - $discount;

        if ($total !== $expectedTotal) {
            throw new InvalidArgumentException('Price total must equal the sum of its components.');
        }
    }

    public function nights(): int
    {
        return count($this->nightly);
    }
}
