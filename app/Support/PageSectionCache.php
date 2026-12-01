<?php

declare(strict_types=1);

namespace App\Support;

final class PageSectionCache
{
    public static function key(string $page, string $locale): string
    {
        return ContentCache::key('page_sections:'.$page, $locale);
    }
}
