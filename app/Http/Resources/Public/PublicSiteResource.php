<?php

declare(strict_types=1);

namespace App\Http\Resources\Public;

use App\Models\Property;
use App\Support\PublicImageData;
use App\Support\PublicTranslation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class PublicSiteResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $property = $this->resource;
        $locale = (string) app()->getLocale();

        if (! $property instanceof Property) {
            return [
                'name' => (string) config('app.name'),
                'tagline' => '',
                'phone' => '',
                'email' => '',
                'address' => '',
                'og_image' => PublicImageData::make(null, 'cover', ''),
            ];
        }

        $name = PublicTranslation::value($property->getTranslations('name'), $locale);

        return [
            'name' => $name !== '' ? $name : (string) config('app.name'),
            'tagline' => PublicTranslation::value($property->getTranslations('tagline'), $locale),
            'phone' => (string) $property->phone,
            'email' => (string) $property->email,
            'address' => (string) $property->address,
            'og_image' => PublicImageData::make($property, 'cover', $name, true),
        ];
    }
}
