<?php

declare(strict_types=1);

namespace App\Http\Resources\Public;

use App\Models\Testimonial;
use App\Support\PublicImageData;
use App\Support\PublicTranslation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Attributes\PreserveKeys;
use Illuminate\Http\Resources\Json\JsonResource;

#[PreserveKeys]
final class PublicTestimonialResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Testimonial $testimonial */
        $testimonial = $this->resource;
        $locale = (string) app()->getLocale();

        return [
            'name' => $testimonial->guest_name,
            'role' => PublicTranslation::value($testimonial->getTranslations('role'), $locale),
            'quote' => PublicTranslation::value($testimonial->getTranslations('quote'), $locale),
            'rating' => $testimonial->rating,
            'photo' => PublicImageData::make(
                $testimonial,
                'photo',
                (string) $testimonial->guest_name,
            ),
        ];
    }
}
