<?php

declare(strict_types=1);

namespace App\Http\Resources\Public;

use App\Enums\PageSectionType;
use App\Models\PageSection;
use App\Support\MarkdownContent;
use App\Support\PublicImageData;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Attributes\PreserveKeys;
use Illuminate\Http\Resources\Json\JsonResource;

#[PreserveKeys]
final class PublicPageSectionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var PageSection $section */
        $section = $this->resource;
        $locale = (string) app()->getLocale();
        $translations = $section->getTranslations('content');
        $raw = $translations[$locale] ?? $translations['id'] ?? [];
        $content = [];

        foreach (is_array($raw) ? $raw : [] as $key => $value) {
            if (is_string($key)) {
                $content[$key] = is_scalar($value) ? (string) $value : '';
            }
        }

        if ($this->rendersMarkdown($section)) {
            $content['body_html'] = MarkdownContent::render($content['body'] ?? '');
        }

        return [
            'key' => $section->key,
            'type' => $section->type->value,
            'content' => $content,
            'settings' => $section->settings ?? [],
            'image' => PublicImageData::make(
                $section,
                $section->type === PageSectionType::ImageText ? 'images' : 'background',
                $content['title'] ?? '',
                $section->type === PageSectionType::Hero,
            ),
        ];
    }

    private function rendersMarkdown(PageSection $section): bool
    {
        return $section->type === PageSectionType::Text
            || str_starts_with($section->page, 'legal-');
    }
}
