<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\AvailabilityQuery;
use App\Actions\PriceCalculator;
use App\Http\Requests\StayQueryRequest;
use App\Models\Addon;
use App\Models\Unit;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;

final class VillaBookingController extends Controller
{
    public function __construct(private PriceCalculator $priceCalculator) {}

    public function quote(string $locale, Unit $unit, StayQueryRequest $request): JsonResponse
    {
        [$checkIn, $checkOut] = $this->dates($request);
        $quantity = (int) ($request->input('quantity') ?? 1);
        $quote = $this->priceCalculator->calculate(
            unit: $unit,
            checkIn: $checkIn,
            checkOut: $checkOut,
            guests: (int) $request->input('guests'),
            quantity: $quantity,
            addons: $this->addons($request),
        );

        return response()->json([
            'quote' => $quote,
            'nights' => $quote->nights(),
        ]);
    }

    public function availability(string $locale, Unit $unit, StayQueryRequest $request): JsonResponse
    {
        [$checkIn, $checkOut] = $this->dates($request);
        $query = new AvailabilityQuery($unit);
        $result = $query->execute($checkIn, $checkOut, (int) ($request->input('quantity') ?? 1));
        $result['unavailable_nights'] = $query->unavailableNights($checkIn, $checkOut);

        return response()->json($result);
    }

    /**
     * @return array{CarbonImmutable, CarbonImmutable}
     */
    private function dates(StayQueryRequest $request): array
    {
        $timezone = (string) config('booking.timezone');

        return [
            CarbonImmutable::parse((string) $request->input('check_in'), $timezone)->startOfDay(),
            CarbonImmutable::parse((string) $request->input('check_out'), $timezone)->startOfDay(),
        ];
    }

    /**
     * @return list<array{addon: Addon, quantity: int}>
     */
    private function addons(StayQueryRequest $request): array
    {
        $selections = $request->input('addons', []);

        if (! is_array($selections) || $selections === []) {
            return [];
        }

        $ids = collect($selections)
            ->map(fn (mixed $selection): int => (int) (is_array($selection) ? ($selection['id'] ?? 0) : 0))
            ->filter(fn (int $id): bool => $id > 0)
            ->unique()
            ->values()
            ->all();

        $addons = Addon::query()
            ->whereIn('id', $ids)
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        return array_values(collect($selections)
            ->map(function (mixed $selection) use ($addons): ?array {
                if (! is_array($selection)) {
                    return null;
                }

                $addon = $addons->get((int) ($selection['id'] ?? 0));
                $itemQuantity = (int) ($selection['quantity'] ?? 1);

                if ($addon === null || $itemQuantity < 1) {
                    return null;
                }

                return ['addon' => $addon, 'quantity' => $itemQuantity];
            })
            ->filter()
            ->values()
            ->all());
    }
}
