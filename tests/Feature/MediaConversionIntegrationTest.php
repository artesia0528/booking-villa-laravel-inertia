<?php

use App\Models\Unit;
use App\Support\MediaConversions;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

test('real media conversions produce webp widths and a 1200x630 og image', function () {
    $required = getenv('REQUIRE_IMAGE_DRIVER') === '1';

    if (! extension_loaded('gd') && ! extension_loaded('imagick')) {
        $required
            ? $this->fail('REQUIRE_IMAGE_DRIVER=1 but neither GD nor Imagick is loaded.')
            : $this->markTestSkipped('Requires the GD or Imagick extension.');
    }

    if (extension_loaded('gd') && ! function_exists('imagewebp') && ! extension_loaded('imagick')) {
        $required
            ? $this->fail('REQUIRE_IMAGE_DRIVER=1 but GD has no WebP support.')
            : $this->markTestSkipped('Requires WebP support in GD or the Imagick extension.');
    }

    $unit = Unit::factory()->create();

    $media = MediaConversions::withoutQueue(function () use ($unit): Media {
        $unit
            ->addMediaFromBase64('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
            ->usingFileName('pixel.png')
            ->toMediaCollection('cover');

        $media = $unit->getFirstMedia('cover');

        expect($media)->toBeInstanceOf(Media::class);

        return $media;
    });

    $disk = Storage::disk($media->disk);

    foreach ([640, 1024, 1600] as $width) {
        $path = $media->getPathRelativeToRoot('w'.$width);

        expect($disk->exists($path))->toBeTrue();

        $image = getimagesizefromstring($disk->get($path));

        expect($image[2])->toBe(IMAGETYPE_WEBP)
            ->and((int) $image[0])->toBe($width);
    }

    $ogPath = $media->getPathRelativeToRoot('og');

    expect($disk->exists($ogPath))->toBeTrue();

    $og = getimagesizefromstring($disk->get($ogPath));

    expect($og[2])->toBe(IMAGETYPE_JPEG)
        ->and((int) $og[0])->toBe(1200)
        ->and((int) $og[1])->toBe(630);

    $media->delete();
});
