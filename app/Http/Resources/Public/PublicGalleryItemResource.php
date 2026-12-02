<?php

declare(strict_types=1);

namespace App\Http\Resources\Public;

use App\Models\GalleryItem;
use App\Support\PublicImageData;
use App\Support\PublicTranslation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Attributes\PreserveKeys;
use Illuminate\Http\Resources\Json\JsonResource;

#[PreserveKeys]
final class PublicGalleryItemResource extends JsonResource
{
    /**
     * @return array{image: array<string, mixed>}
     */
    public function toArray(Request $request): array
    {
        /** @var GalleryItem $item */
        $item = $this->resource;
        $caption = PublicTranslation::value($item->getTranslations('caption'), (string) app()->getLocale());

        return [
            'image' => PublicImageData::make($item, 'gallery', $caption),
        ];
    }
}
