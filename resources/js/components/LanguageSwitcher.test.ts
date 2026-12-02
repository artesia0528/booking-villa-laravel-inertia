import { createSSRApp } from 'vue';
import { renderToString } from 'vue/server-renderer';
import { createI18n } from 'vue-i18n';
import { describe, expect, it, vi } from 'vitest';
import en from '@/locales/en.json';
import id from '@/locales/id.json';

vi.mock('@inertiajs/vue3', () => ({
    router: { visit: vi.fn() },
    usePage: () => ({
        url: '/id/villas/abc?x=1',
        props: { locale: 'id', locales: ['id', 'en'] },
    }),
}));

import LanguageSwitcher from './LanguageSwitcher.vue';

describe('LanguageSwitcher', () => {
    it('renders the compact text toggle with the current locale marked', async () => {
        const app = createSSRApp(LanguageSwitcher);
        app.use(
            createI18n({ legacy: false, locale: 'id', messages: { id, en } }),
        );

        const html = await renderToString(app);

        expect(html).toContain('ID');
        expect(html).toContain('EN');
        expect(html).toContain('aria-current="true"');
        expect(html).toContain('min-h-11');
        expect(html).toContain('min-w-11');
        expect(html).not.toContain('aria-pressed');
    });
});
