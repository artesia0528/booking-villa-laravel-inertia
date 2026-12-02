import { describe, expect, it } from 'vitest';
import { localeFrom, urlWithLocale } from './locale';

const locales = ['id', 'en'] as const;

describe('localeFrom', () => {
    it('normalizes page locale props', () => {
        expect(localeFrom('en')).toBe('en');
        expect(localeFrom('id')).toBe('id');
        expect(localeFrom(undefined)).toBe('id');
        expect(localeFrom('fr')).toBe('id');
    });
});

describe('urlWithLocale', () => {
    it('swaps the locale prefix and keeps path and query', () => {
        expect(urlWithLocale('/id', locales, 'en')).toBe('/en');
        expect(urlWithLocale('/id/', locales, 'en')).toBe('/en/');
        expect(urlWithLocale('/id?x=1', locales, 'en')).toBe('/en?x=1');
        expect(urlWithLocale('/id/villas/abc?x=1', locales, 'en')).toBe(
            '/en/villas/abc?x=1',
        );
        expect(urlWithLocale('/en/settings/profile', locales, 'id')).toBe(
            '/id/settings/profile',
        );
    });

    it('falls back to home for unprefixed URLs', () => {
        expect(urlWithLocale('/admin', locales, 'en')).toBe('/en');
        expect(urlWithLocale('/admin/users', locales, 'id')).toBe('/id');
        expect(urlWithLocale('/', locales, 'en')).toBe('/en');
    });

    it('does not match locales that merely start with a locale name', () => {
        expect(urlWithLocale('/idx/foo', locales, 'en')).toBe('/en');
        expect(urlWithLocale('/english/profile', ['id', 'en'], 'id')).toBe(
            '/id',
        );
    });

    it('appends the current hash', () => {
        expect(urlWithLocale('/admin', locales, 'en', '#villas')).toBe(
            '/en#villas',
        );
        expect(urlWithLocale('/id/villas/abc', locales, 'en', '#villas')).toBe(
            '/en/villas/abc#villas',
        );
        expect(urlWithLocale('/id', locales, 'en', '')).toBe('/en');
    });
});
