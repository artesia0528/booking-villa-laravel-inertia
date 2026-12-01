<?php

use App\Support\MarkdownContent;

test('markdown keeps semantic headings and strips unsafe html', function () {
    $html = MarkdownContent::render(
        "## Aman\n\n[x](javascript:alert(1))\n\n<img src=x onerror=alert(1)>\n\n<script>alert(1)</script>",
    );

    expect($html)->toContain('<h2>Aman</h2>')
        ->not->toContain('javascript:')
        ->not->toContain('onerror')
        ->not->toContain('<script');
});
