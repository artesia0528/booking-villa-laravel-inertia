<?php

declare(strict_types=1);

namespace App\Http\Resources\Public;

use App\Models\Unit;
use App\Support\PublicImageData;
use App\Support\PublicTranslation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Attributes\PreserveKeys;
use Illuminate\Http\Resources\Json\JsonResource;

#[PreserveKeys]
final class PublicUnitResource extends JsonResource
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

        return [
            'slug' => $unit->slug,
            'name' => $name,
            'summary' => PublicTranslation::value($unit->getTranslations('summary'), $locale),
            'base_price' => $unit->base_price,
            'bedrooms' => $unit->bedrooms,
            'max_guests' => $unit->max_guests,
            'allow_web_booking' => $unit->allow_web_booking,
            'cover' => PublicImageData::make($unit, 'cover', $name, true),
        ];
    }
}
