<?php

declare(strict_types=1);

namespace App\Http\Resources\Public;

use App\Models\Unit;
use App\Support\MarkdownContent;
use App\Support\PublicImageData;
use App\Support\PublicTranslation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Attributes\PreserveKeys;
use Illuminate\Http\Resources\Json\JsonResource;

#[PreserveKeys]
final class PublicUnitDetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Unit $unit */
        $unit = $this->resource;
        $locale = (string) app()->getLocale();
        $name = PublicTranslation::value($unit->getTranslations('name'), $locale);
        $property = $unit->property;

        return [
            'slug' => $unit->slug,
            'name' => $name,
            'type' => $unit->type->value,
            'summary' => PublicTranslation::value($unit->getTranslations('summary'), $locale),
            'description_html' => MarkdownContent::render(PublicTranslation::value($unit->getTranslations('description'), $locale)),
            'base_price' => $unit->base_price,
            'bedrooms' => $unit->bedrooms,
            'bathrooms' => $unit->bathrooms,
            'max_guests' => $unit->max_guests,
            'base_guests' => $unit->base_guests,
            'extra_guest_fee' => $unit->extra_guest_fee,
            'cleaning_fee' => $unit->cleaning_fee,
            'min_stay' => $unit->min_stay,
            'max_stay' => $unit->max_stay,
            'check_in_time' => $unit->check_in_time,
            'check_out_time' => $unit->check_out_time,
            'allow_web_booking' => $unit->allow_web_booking,
            'allow_whatsapp' => $unit->allow_whatsapp,
            'external' => self::external($unit),
            'cover' => PublicImageData::make($unit, 'cover', $name, true),
            'location' => $property === null ? null : [
                'address' => $property->address,
                'city' => $property->city,
                'lat' => $property->lat === null ? null : (float) $property->lat,
                'lng' => $property->lng === null ? null : (float) $property->lng,
            ],
        ];
    }

    /**
     * @return array{platform: string, url: string}|null
     */
    private static function external(Unit $unit): ?array
    {
        $url = (string) $unit->external_url;

        if ($url === '' || ! str_starts_with($url, 'https://')) {
            return null;
        }

        return [
            'platform' => (string) $unit->external_platform,
            'url' => $url,
        ];
    }
}
