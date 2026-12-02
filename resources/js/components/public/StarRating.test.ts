import { createSSRApp } from 'vue';
import { renderToString } from 'vue/server-renderer';
import { createI18n } from 'vue-i18n';
import { describe, expect, it } from 'vitest';
import en from '@/locales/en.json';
import id from '@/locales/id.json';
import StarRating from './StarRating.vue';

async function renderRating(
    rating: number | null,
    locale = 'en',
): Promise<string> {
    const app = createSSRApp(StarRating, { rating });
    app.use(
        createI18n({
            legacy: false,
            locale,
            messages: { en, id },
        }),
    );

    return renderToString(app);
}

describe('StarRating', () => {
    it('fills one star per rating point and provides the localized image label', async () => {
        const html = await renderRating(3);

        expect(html.match(/fill="currentColor"/g)).toHaveLength(3);
        expect(html.match(/fill="none"/g)).toHaveLength(2);
        expect(html).toContain('role="img"');
        expect(html).toContain('aria-label="Rated 3 out of 5"');
        expect(html.replace(/<[^>]*>/g, '')).not.toContain('out of');
    });

    it('uses the Indonesian rating label', async () => {
        expect(await renderRating(5, 'id')).toContain(
            'aria-label="Dinilai 5 dari 5"',
        );
    });

    it('does not render a rating when it is empty', async () => {
        const html = await renderRating(null);

        expect(html).not.toContain('role="img"');
        expect(html).not.toContain('<svg');
    });
});
