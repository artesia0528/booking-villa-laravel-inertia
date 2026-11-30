<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\AddonPricingBasis;
use App\Enums\RateDayType;
use App\Models\Addon;
use App\Models\RateRule;
use App\Models\Unit;
use App\ValueObjects\PriceQuote;
use Carbon\CarbonInterface;
use InvalidArgumentException;

final class PriceCalculator
{
    /**
     * @param  list<array{addon: Addon, quantity?: int}>  $addons
     */
    public function calculate(
        Unit $unit,
        CarbonInterface $checkIn,
        CarbonInterface $checkOut,
        int $guests,
        int $quantity = 1,
        array $addons = [],
    ): PriceQuote {
        $nights = (int) $checkIn->diffInDays($checkOut);

        if ($checkOut->lessThanOrEqualTo($checkIn) || $nights < 1) {
            throw new InvalidArgumentException('Stay must include at least one night.');
        }

        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be at least 1.');
        }

        if ($guests < 1) {
            throw new InvalidArgumentException('Guests must be at least 1.');
        }

        $weekendNights = array_map('intval', (array) config('booking.weekend_nights', []));

        $rules = $unit->rateRules()
            ->whereDate('start_date', '<=', $checkOut->copy()->subDay()->toDateString())
            ->whereDate('end_date', '>=', $checkIn->toDateString())
            ->get();

        $nightly = [];
        $subtotal = 0;

        for ($night = $checkIn->copy(); $night->lessThan($checkOut); $night = $night->addDay()) {
            $nightDate = $night->toDateString();
            $dayType = in_array($night->dayOfWeek, $weekendNights, true)
                ? RateDayType::Weekend
                : RateDayType::Weekday;

            $matchedRule = $rules
                ->filter(fn (RateRule $rule): bool => $rule->start_date->toDateString() <= $nightDate
                    && $rule->end_date->toDateString() >= $nightDate
                    && ($rule->day_type === RateDayType::All || $rule->day_type === $dayType))
                ->sortByDesc(fn (RateRule $rule): int => $rule->priority)
                ->sortByDesc(fn (RateRule $rule): int => $rule->id)
                ->first();

            $rate = $matchedRule === null ? $unit->base_price : $matchedRule->price;
            $nightTotal = $rate * $quantity;
            $subtotal += $nightTotal;

            $nightly[] = [
                'night' => $nightDate,
                'day_type' => $dayType->value,
                'rate' => $rate,
                'total' => $nightTotal,
            ];
        }

        $extraGuests = max(0, $guests - ($unit->base_guests * $quantity));
        $extraGuestTotal = $extraGuests * $unit->extra_guest_fee * $nights;
        $cleaningFee = $unit->cleaning_fee * $quantity;
        $addonsTotal = 0;

        foreach ($addons as $selection) {
            $addon = $selection['addon'];

            if (! $addon->is_active) {
                continue;
            }

            $itemQuantity = (int) ($selection['quantity'] ?? 1);

            if ($itemQuantity < 1) {
                throw new InvalidArgumentException('Addon quantity must be at least 1.');
            }

            $multiplier = match ($addon->pricing_basis) {
                AddonPricingBasis::PerBooking => $itemQuantity,
                AddonPricingBasis::PerNight => $itemQuantity * $nights,
                AddonPricingBasis::PerGuest => 1,
            };

            $addonsTotal += $addon->price * $multiplier;
        }

        $discount = 0;
        $total = $subtotal + $extraGuestTotal + $cleaningFee + $addonsTotal - $discount;

        return new PriceQuote(
            subtotal: $subtotal,
            extraGuestTotal: $extraGuestTotal,
            cleaningFee: $cleaningFee,
            addonsTotal: $addonsTotal,
            discount: $discount,
            total: $total,
            nightly: $nightly,
        );
    }
}
