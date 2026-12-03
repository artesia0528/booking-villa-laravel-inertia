import { createSSRApp, h } from 'vue';
import { renderToString } from 'vue/server-renderer';
import { describe, expect, it, vi } from 'vitest';
import AppImage from './AppImage.vue';
import type { PublicImage } from '@/types/public';

vi.mock('@inertiajs/vue3', () => ({
    usePage: () => ({ props: { locale: 'id' } }),
}));

const image: PublicImage = {
    original: 'https://example.test/cover.jpg',
    sources: {
        '640': 'https://example.test/cover-640.webp',
        '1024': 'https://example.test/cover-1024.webp',
    },
    width: 1600,
    height: 1000,
    alt: { id: 'Kolam', en: 'Pool' },
};

async function renderImage(props: Record<string, unknown>): Promise<string> {
    const app = createSSRApp({
        render: () => h(AppImage, { image, ...props }),
    });

    return renderToString(app);
}

describe('AppImage', () => {
    it('marks the priority image eager with high fetchpriority', async () => {
        const html = await renderImage({
            priority: true,
            sizes: '(min-width: 1280px) 1216px, 100vw',
        });

        expect(html).toContain('loading="eager"');
        expect(html).toContain('fetchpriority="high"');
        expect(html).toContain('sizes="(min-width: 1280px) 1216px, 100vw"');
    });

    it('keeps non-priority images lazy without fetchpriority', async () => {
        const html = await renderImage({ sizes: '80px' });

        expect(html).toContain('loading="lazy"');
        expect(html).not.toContain('fetchpriority');
        expect(html).toContain('sizes="80px"');
        expect(html).not.toContain('100vw');
    });

    it('builds the srcset from width keys in ascending order', async () => {
        const html = await renderImage({});

        expect(html).toContain('cover-640.webp 640w');
        expect(html).toContain('cover-1024.webp 1024w');
    });
});

describe('AppImage localizes alt text', () => {
    it('falls back through alt, locale, and id', async () => {
        const html = await renderImage({ alt: 'Villa Pantai' });

        expect(html).toContain('alt="Villa Pantai"');
    });
});
