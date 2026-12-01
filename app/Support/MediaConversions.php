<?php

declare(strict_types=1);

namespace App\Support;

use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;

final class MediaConversions
{
    /**
     * @param  list<string>  $collections
     */
    public static function register(HasMedia $model, array $collections, bool $hero = false, bool $og = false): void
    {
        if (app()->runningUnitTests() && ! function_exists('imagecreatefromstring') && ! extension_loaded('imagick')) {
            return;
        }

        foreach ([640, 1024, 1600] as $width) {
            $conversion = $model->addMediaConversion('w'.$width)
                ->performOnCollections(...$collections);

            $conversion->width($width)->format('webp');
        }

        if ($hero) {
            $conversion = $model->addMediaConversion('w2400')
                ->performOnCollections(...$collections);

            $conversion->width(2400)->format('webp');
        }

        if ($og) {
            $model->addMediaConversion('og')
                ->performOnCollections(...$collections)
                ->fit(Fit::Crop, 1200, 630)
                ->quality(80)
                ->format('jpg');
        }
    }

    public static function withoutQueue(callable $callback): mixed
    {
        $original = config('media-library.queue_conversions_by_default');

        config(['media-library.queue_conversions_by_default' => false]);

        try {
            return $callback();
        } finally {
            config(['media-library.queue_conversions_by_default' => $original]);
        }
    }
}
