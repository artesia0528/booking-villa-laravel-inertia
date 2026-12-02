import { describe, expect, it } from 'vitest';
import { availableSectionLink, visibleHomeSections } from './publicSections';
import type { PublicNavigation, PublicSection } from '@/types/public';

const sections = (types: string[]): PublicSection[] =>
    types.map((type, index) => ({
        key: `${type}-${index}`,
        type,
        content: {},
        settings: {},
        image: {
            original: '',
            sources: {},
            width: 0,
            height: 0,
            alt: { id: '', en: '' },
        },
    }));

describe('visibleHomeSections', () => {
    it('omits empty gallery, villa, and testimonial sections', () => {
        expect(
            visibleHomeSections(
                sections([
                    'hero',
                    'gallery',
                    'featured_villas',
                    'testimonials',
                ]),
                [],
                [],
                [],
            ),
        ).toHaveLength(1);
    });

    it('renders gallery after active images are available', () => {
        expect(
            visibleHomeSections(
                sections(['hero', 'gallery']),
                [],
                [],
                [{ image: {} }],
            ),
        ).toHaveLength(2);
    });
});

describe('availableSectionLink', () => {
    const navigation: PublicNavigation = {
        pages: [{ key: 'gallery', href: '/id/gallery' }],
        anchors: { villas: true },
        cta_href: '#villas',
    };

    it('returns a link only when its page is available', () => {
        expect(availableSectionLink('gallery', navigation)).toBe('/id/gallery');
        expect(availableSectionLink('story', navigation)).toBeUndefined();
        expect(availableSectionLink(undefined, navigation)).toBeUndefined();
    });
});
