<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Unit;
use App\Support\ContentCache;
use Illuminate\Support\Facades\Cache;

final class UnitStartingPrice
{
    public function __construct(private PriceCalculator $priceCalculator) {}

    public function handle(Unit $unit): int
    {
        if (! $unit->rateRules()->exists()) {
            return $unit->base_price;
        }

        $key = ContentCache::key('starting_price:'.$unit->id, 'none');

        /** @var int|null $cached */
        $cached = Cache::get($key);

        if (is_int($cached)) {
            return $cached;
        }

        $price = $this->lowest($unit);

        Cache::put($key, $price, 3600);

        return $price;
    }

    private function lowest(Unit $unit): int
    {
        $today = today((string) config('booking.timezone'));

        $quote = $this->priceCalculator->calculate($unit, $today, $today->copy()->addDays(366), 1, 1);

        $lowest = $unit->base_price;

        foreach ($quote->nightly as $night) {
            $lowest = min($lowest, $night['rate']);
        }

        return $lowest;
    }
}
