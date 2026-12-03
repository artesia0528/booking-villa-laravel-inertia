<?php

declare(strict_types=1);

namespace App\Http\Resources\Public;

use App\Actions\UnitStartingPrice;
use App\Models\Unit;
use App\Support\PublicImageData;
use App\Support\PublicTranslation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Attributes\PreserveKeys;
use Illuminate\Http\Resources\Json\JsonResource;

#[PreserveKeys]
final class PublicUnitCardResource extends JsonResource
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
        $starting = app(UnitStartingPrice::class)->handle($unit);

        return [
            'slug' => $unit->slug,
            'name' => $name,
            'type' => $unit->type->value,
            'summary' => PublicTranslation::value($unit->getTranslations('summary'), $locale),
            'bedrooms' => $unit->bedrooms,
            'bathrooms' => $unit->bathrooms,
            'max_guests' => $unit->max_guests,
            'starting_price' => $starting,
            'starting_price_is_base' => $starting === $unit->base_price,
            'cover' => PublicImageData::make($unit, 'cover', $name, true),
        ];
    }
}
