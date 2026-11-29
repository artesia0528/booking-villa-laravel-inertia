<?php

declare(strict_types=1);

namespace App\Enums;

enum PageSectionType: string
{
    case Hero = 'hero';
    case Text = 'text';
    case ImageText = 'image_text';
    case Cards = 'cards';
    case Gallery = 'gallery';
    case Faq = 'faq';
    case Cta = 'cta';
}
