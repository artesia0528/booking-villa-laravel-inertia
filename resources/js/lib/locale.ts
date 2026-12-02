export type Locale = 'id' | 'en';

export function localeFrom(value: unknown): Locale {
    return value === 'en' ? 'en' : 'id';
}

/**
 * Builds a locale-prefixed URL. This is the one deliberate exception to the
 * Wayfinder rule: locale routing swaps a path segment, which generated
 * per-locale routes cannot express.
 */
export function urlWithLocale(
    url: string,
    locales: readonly string[],
    locale: string,
    hash = '',
): string {
    const segments = locales.join('|');
    const match = new RegExp(`^/(${segments})(?=/|$|\\?)`).exec(url);

    return `/${locale}${match ? url.slice(match[0].length) : ''}${hash}`;
}
