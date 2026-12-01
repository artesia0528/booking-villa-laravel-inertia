<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

final class MarkdownContent
{
    public static function render(string $value): string
    {
        return Str::markdown($value, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }
}
