<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

final class ContentCache
{
    public const VERSION_KEY = 'content_version';

    public static function version(): string
    {
        return (string) Cache::rememberForever(self::VERSION_KEY, fn (): string => (string) Str::uuid());
    }

    public static function key(string $group, string $locale): string
    {
        return 'content:'.self::version().":{$group}:{$locale}";
    }

    public static function bump(): void
    {
        Cache::forever(self::VERSION_KEY, (string) Str::uuid());
    }
}
