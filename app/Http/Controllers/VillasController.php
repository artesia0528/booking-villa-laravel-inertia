<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\AvailabilityQuery;
use App\Actions\PublicHomeData;
use App\Actions\UnitStartingPrice;
use App\Enums\UnitType;
use App\Http\Resources\Public\PublicUnitCardResource;
use App\Http\Resources\Public\PublicUnitDetailResource;
use App\Models\Unit;
use App\Support\PublicImageData;
use App\Support\PublicTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

final class VillasController extends Controller
{
    /**
     * @return array{type?: string, guests?: int, price_min?: int, price_max?: int}
     */
    public static function filters(Request $request): array
    {
        $rules = [
            'type' => ['string', Rule::in(array_column(UnitType::cases(), 'value'))],
            'guests' => ['integer', 'between:1,50'],
            'price_min' => ['integer', 'between:0,100000000'],
            'price_max' => ['integer', 'between:0,100000000'],
        ];

        $filters = [];

        foreach ($rules as $key => $rule) {
            $validated = Validator::make($request->query(), [$key => ['sometimes', ...$rule]]);

            if ($validated->passes() && array_key_exists($key, $request->query())) {
                $filters[$key] = $key === 'type'
                    ? (string) $request->query($key)
                    : (int) $request->query($key);
            }
        }

        return $filters;
    }

    public function index(Request $request, UnitStartingPrice $startingPrice): Response
    {
        $filters = self::filters($request);
        $locale = (string) app()->getLocale();

        $query = Unit::query()
            ->where('is_active', true)
            ->with('media')
            ->orderBy('sort_order')
            ->orderBy('id');

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['guests'])) {
            $query->where('max_guests', '>=', $filters['guests']);
        }

        $units = $query->get()->filter(function (Unit $unit) use ($filters, $startingPrice): bool {
            $price = $startingPrice->handle($unit);

            return (isset($filters['price_min']) ? $price >= $filters['price_min'] : true)
                && (isset($filters['price_max']) ? $price <= $filters['price_max'] : true);
        });

        return Inertia::render('Villas/Index', [
            'villas' => PublicUnitCardResource::collection($units)->resolve(),
            'filters' => $filters,
            'navigation' => app(PublicHomeData::class)->navigation(),
            'og_image' => PublicImageData::og($units->first(), 'cover') ?: PublicImageData::url('og-default.jpg'),
        ]);
    }

    public function show(string $locale, Unit $unit, UnitStartingPrice $startingPrice): Response
    {
        abort_unless($unit->is_active, 404);

        $unit->load(['media', 'rateRules', 'unitRooms', 'amenities', 'galleryItems', 'property']);
        $starting = $startingPrice->handle($unit);
        $timezone = (string) config('booking.timezone');
        $today = today($timezone)->toDateString();

        $from = today($timezone);
        $to = $from->copy()->addDays(366);

        return Inertia::render('Villas/Show', [
            'villa' => PublicUnitDetailResource::make($unit)->resolve(),
            'navigation' => app(PublicHomeData::class)->navigation(),
            'checkout_href' => Route::has('booking.checkout')
                ? route('booking.checkout', ['locale' => $locale])
                : null,
            'starting_price' => $starting,
            'starting_price_is_base' => $starting === $unit->base_price,
            'today' => $today,
            'jsonld' => self::jsonLd($unit),
            'og_image' => PublicImageData::og($unit, 'cover') ?: PublicImageData::url('og-default.jpg'),
            'gallery' => fn (): array => $unit->galleryItems
                ->filter(fn ($item): bool => $item->is_active)
                ->map(fn ($item): array => ['image' => PublicImageData::make(
                    $item,
                    'gallery',
                    PublicTranslation::value($item->getTranslations('caption'), (string) app()->getLocale()),
                )])
                ->all(),
            'amenities' => fn (): array => $unit->amenities
                ->map(fn ($amenity): array => ['icon' => $amenity->icon, 'name' => PublicTranslation::value($amenity->getTranslations('name'), (string) app()->getLocale())])
                ->all(),
            'rooms' => fn (): array => $unit->unitRooms
                ->map(fn ($room): array => ['name' => PublicTranslation::value($room->getTranslations('name'), (string) app()->getLocale()), 'bed_type' => $room->bed_type])
                ->all(),
            'unavailableNights' => Inertia::defer(function () use ($unit, $from, $to): array {
                return (new AvailabilityQuery($unit))->execute($from, $to, 1)['unavailable_nights'];
            }),
        ]);
    }

    private static function jsonLd(Unit $unit): string
    {
        $locale = (string) app()->getLocale();
        $property = $unit->property;
        $type = match ($unit->type) {
            UnitType::Room => 'HotelRoom',
            UnitType::Bungalow => 'House',
            UnitType::Villa => 'Accommodation',
        };

        $data = array_filter([
            '@context' => 'https://schema.org',
            '@type' => $type,
            'name' => PublicTranslation::value($unit->getTranslations('name'), $locale),
            'description' => PublicTranslation::value($unit->getTranslations('summary'), $locale),
            'image' => PublicImageData::og($unit, 'cover') ?: null,
            'accommodationCategory' => $unit->type === UnitType::Villa ? 'villa' : null,
            'numberOfBedrooms' => $unit->bedrooms,
            'numberOfBathroomsTotal' => $unit->bathrooms,
            'occupancy' => [
                '@type' => 'QuantitativeValue',
                'maxValue' => $unit->max_guests,
                'unitCode' => 'C62',
            ],
            'amenityFeature' => $unit->amenities->map(
                fn ($amenity): array => [
                    '@type' => 'LocationFeatureSpecification',
                    'name' => PublicTranslation::value($amenity->getTranslations('name'), $locale),
                    'value' => true,
                ],
            )->all() ?: null,
            'address' => $property === null ? null : array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $property->address,
                'addressLocality' => $property->city,
            ]),
            'geo' => $property !== null && $property->lat !== null && $property->lng !== null ? [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) $property->lat,
                'longitude' => (float) $property->lng,
            ] : null,
        ]);

        return json_encode($data, JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    }
}
