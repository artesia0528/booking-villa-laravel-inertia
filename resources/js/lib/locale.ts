export type Locale = 'id' | 'en';

export function localeFrom(value: unknown): Locale {
    return value === 'en' ? 'en' : 'id';
}
