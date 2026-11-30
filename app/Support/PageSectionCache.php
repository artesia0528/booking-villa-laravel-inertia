<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Cache;

final class PageSectionCache
{
    public static function key(string $page, string $locale): string
    {
        return "page_sections:{$page}:{$locale}";
    }

    public static function forgetPage(string $page): void
    {
        foreach (array_keys(config('locales')) as $locale) {
            Cache::forget(self::key($page, (string) $locale));
        }
    }

    public static function forgetAll(): void
    {
        foreach (SectionRegistry::pages() as $page) {
            self::forgetPage($page);
        }
    }
}
