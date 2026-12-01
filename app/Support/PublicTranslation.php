<?php

declare(strict_types=1);

namespace App\Support;

final class PublicTranslation
{
    /**
     * @param  array<string, mixed>  $translations
     */
    public static function value(array $translations, string $locale): string
    {
        $value = $translations[$locale] ?? $translations['id'] ?? '';

        return is_string($value) ? $value : '';
    }
}
