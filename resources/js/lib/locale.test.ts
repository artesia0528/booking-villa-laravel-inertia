import { describe, expect, it } from 'vitest';
import { localeFrom } from './locale';

describe('localeFrom', () => {
    it('normalizes page locale props', () => {
        expect(localeFrom('en')).toBe('en');
        expect(localeFrom('id')).toBe('id');
        expect(localeFrom(undefined)).toBe('id');
        expect(localeFrom('fr')).toBe('id');
    });
});
