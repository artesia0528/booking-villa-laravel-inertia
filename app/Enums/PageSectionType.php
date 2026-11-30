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
    case Testimonials = 'testimonials';
    case FeaturedVillas = 'featured_villas';
    case FaqList = 'faq_list';
}
