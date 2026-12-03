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
        $lowest = $unit->base_price;

        for ($offset = 0; $offset < 366; $offset++) {
            $night = $today->copy()->addDays($offset);
            $quote = $this->priceCalculator->calculate($unit, $night, $night->copy()->addDay(), 1, 1);
            $lowest = min($lowest, $quote->nightly[0]['rate']);
        }

        return $lowest;
    }
}
