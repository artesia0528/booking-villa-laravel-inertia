import type { PublicNavigation, PublicSection } from '@/types/public';

export function visibleHomeSections(
    sections: PublicSection[],
    villas: unknown[],
    testimonials: unknown[],
    gallery: unknown[],
): PublicSection[] {
    return sections.filter(
        (section) =>
            (section.type !== 'featured_villas' || villas.length > 0) &&
            (section.type !== 'testimonials' || testimonials.length > 0) &&
            (section.type !== 'gallery' || gallery.length > 0),
    );
}

export function availableSectionLink(
    target: unknown,
    navigation?: PublicNavigation,
): string | undefined {
    if (typeof target !== 'string') {
        return undefined;
    }

    return navigation?.pages.find((page) => page.key === target)?.href;
}
