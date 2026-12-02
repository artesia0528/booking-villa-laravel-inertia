<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\PageSectionType;

final class SectionRegistry
{
    /**
     * @return list<string>
     */
    public static function pages(): array
    {
        return [
            'home',
            'about',
            'facilities',
            'gallery',
            'contact',
            'faq',
            'legal-terms',
            'legal-privacy',
            'legal-cancellation',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function pageOptions(): array
    {
        return collect(self::pages())
            ->mapWithKeys(fn (string $page): array => [$page => __("admin.pages.{$page}")])
            ->all();
    }

    /**
     * @return array<string, array{key: string, label: string, control: string, options?: array<string, string>}>
     */
    public static function contentFields(PageSectionType $type): array
    {
        return match ($type) {
            PageSectionType::Hero => [
                'eyebrow' => ['key' => 'eyebrow', 'label' => __('admin.section.eyebrow'), 'control' => 'text'],
                'title' => ['key' => 'title', 'label' => __('admin.section.title'), 'control' => 'text'],
                'subtitle' => ['key' => 'subtitle', 'label' => __('admin.section.subtitle'), 'control' => 'textarea'],
                'cta_label' => ['key' => 'cta_label', 'label' => __('admin.section.cta_label'), 'control' => 'text'],
            ],
            PageSectionType::Text => [
                'title' => ['key' => 'title', 'label' => __('admin.section.title'), 'control' => 'text'],
                'body' => ['key' => 'body', 'label' => __('admin.section.body'), 'control' => 'textarea'],
            ],
            PageSectionType::ImageText => [
                'title' => ['key' => 'title', 'label' => __('admin.section.title'), 'control' => 'text'],
                'body' => ['key' => 'body', 'label' => __('admin.section.body'), 'control' => 'textarea'],
            ],
            PageSectionType::Cards => [
                'title' => ['key' => 'title', 'label' => __('admin.section.title'), 'control' => 'text'],
                'subtitle' => ['key' => 'subtitle', 'label' => __('admin.section.subtitle'), 'control' => 'textarea'],
                ...self::cardContentFields(),
            ],
            PageSectionType::Gallery => [
                'title' => ['key' => 'title', 'label' => __('admin.section.title'), 'control' => 'text'],
                'subtitle' => ['key' => 'subtitle', 'label' => __('admin.section.subtitle'), 'control' => 'textarea'],
            ],
            PageSectionType::Faq => [
                'title' => ['key' => 'title', 'label' => __('admin.section.title'), 'control' => 'text'],
                'subtitle' => ['key' => 'subtitle', 'label' => __('admin.section.subtitle'), 'control' => 'textarea'],
            ],
            PageSectionType::Cta => [
                'title' => ['key' => 'title', 'label' => __('admin.section.title'), 'control' => 'text'],
                'subtitle' => ['key' => 'subtitle', 'label' => __('admin.section.subtitle'), 'control' => 'textarea'],
                'cta_label' => ['key' => 'cta_label', 'label' => __('admin.section.cta_label'), 'control' => 'text'],
            ],
            PageSectionType::Testimonials, PageSectionType::FeaturedVillas, PageSectionType::FaqList => [
                'title' => ['key' => 'title', 'label' => __('admin.section.title'), 'control' => 'text'],
                'subtitle' => ['key' => 'subtitle', 'label' => __('admin.section.subtitle'), 'control' => 'textarea'],
            ],
        };
    }

    /**
     * @return array<string, array{key: string, label: string, control: string, options?: array<string, string>}>
     */
    public static function settingsFields(PageSectionType $type): array
    {
        $fields = match ($type) {
            PageSectionType::Hero => [
                'overlay' => ['key' => 'overlay', 'label' => __('admin.section.overlay'), 'control' => 'numeric'],
                'cta_route' => ['key' => 'cta_route', 'label' => __('admin.section.cta_route'), 'control' => 'text'],
            ],
            PageSectionType::ImageText => [
                'image_position' => ['key' => 'image_position', 'label' => __('admin.section.image_position'), 'control' => 'text'],
            ],
            PageSectionType::Cards => [
                ...self::cardTargetFields(),
            ],
            PageSectionType::Gallery, PageSectionType::FaqList => [
                'limit' => ['key' => 'limit', 'label' => __('admin.section.limit'), 'control' => 'numeric'],
            ],
            PageSectionType::Testimonials, PageSectionType::FeaturedVillas => [
                'source' => [
                    'key' => 'source',
                    'label' => __('admin.section.source'),
                    'control' => 'select',
                    'options' => [
                        'featured' => __('admin.section.source_featured'),
                        'latest' => __('admin.section.source_latest'),
                    ],
                ],
                'limit' => ['key' => 'limit', 'label' => __('admin.section.limit'), 'control' => 'numeric'],
            ],
            default => [],
        };

        return $fields;
    }

    /**
     * @return array<string, array{key: string, label: string, control: string}>
     */
    private static function cardContentFields(): array
    {
        $fields = [];

        foreach (range(1, 4) as $number) {
            foreach (['title' => 'text', 'body' => 'textarea'] as $field => $control) {
                $key = "card_{$number}_{$field}";
                $fields[$key] = [
                    'key' => $key,
                    'label' => __("admin.section.card_{$field}", ['number' => $number]),
                    'control' => $control,
                ];
            }
        }

        return $fields;
    }

    /**
     * @return array<string, array{key: string, label: string, control: string, options: array<string, string>}>
     */
    private static function cardTargetFields(): array
    {
        return collect([2, 4])
            ->mapWithKeys(function (int $number): array {
                $options = $number === 2
                    ? ['story' => __('admin.pages.about'), 'gallery' => __('admin.pages.gallery')]
                    : ['gallery' => __('admin.pages.gallery'), 'story' => __('admin.pages.about')];

                return ["card_{$number}_target" => [
                    'key' => "card_{$number}_target",
                    'label' => __('admin.section.card_target', ['number' => $number]),
                    'control' => 'select',
                    'options' => $options,
                ]];
            })
            ->all();
    }

    /**
     * @return array<string, array<string, string>>
     */
    public static function emptyContent(PageSectionType $type): array
    {
        $content = [];
        foreach ((array) config('locales') as $locale => $localeName) {
            $content[(string) $locale] = [];
            foreach (self::contentFields($type) as $field) {
                $content[(string) $locale][$field['key']] = '';
            }
        }

        return $content;
    }

    /**
     * @return array<string, mixed>
     */
    public static function emptySettings(PageSectionType $type): array
    {
        return collect(self::settingsFields($type))
            ->mapWithKeys(fn (array $field): array => [
                $field['key'] => match ($field['control']) {
                    'numeric' => 0,
                    'select' => array_key_first($field['options'] ?? []) ?? '',
                    default => '',
                },
            ])
            ->all();
    }

    public static function typeFrom(string|PageSectionType|null $type = null): PageSectionType
    {
        if ($type instanceof PageSectionType) {
            return $type;
        }

        return PageSectionType::tryFrom((string) $type) ?? PageSectionType::Text;
    }
}
