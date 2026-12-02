import { createSSRApp, h } from 'vue';
import { renderToString } from 'vue/server-renderer';
import { createI18n } from 'vue-i18n';
import { describe, expect, it, vi } from 'vitest';
import en from '@/locales/en.json';
import id from '@/locales/id.json';

vi.mock('@inertiajs/vue3', async () => {
    const vue = await import('vue');

    return {
        Link: vue.defineComponent({
            props: { href: { type: String, required: true } },
            setup(props, { attrs, slots }) {
                return () =>
                    vue.h(
                        'a',
                        { ...attrs, href: props.href },
                        slots.default?.(),
                    );
            },
        }),
        usePage: () => ({
            url: '/id',
            props: {
                locale: 'id',
                overlapsHero: false,
                site: {
                    name: 'Pantai Sari Retreat',
                    tagline: 'Ritme yang tenang.',
                    phone: '+623612345678',
                    email: 'stay@example.test',
                    address: 'Pantai Sari, Bali',
                },
                settings: {
                    whatsapp_number: '6281234567890',
                    whatsapp_message: '',
                    badge_savings: '',
                    instagram_url: '',
                    facebook_url: '',
                    tiktok_url: '',
                },
                navigation: {
                    pages: [{ key: 'gallery', href: '/id/gallery' }],
                    anchors: { villas: true },
                    cta_href: '#villas',
                },
            },
        }),
    };
});

vi.mock('@/components/LanguageSwitcher.vue', async () => {
    const vue = await import('vue');

    return {
        default: vue.defineComponent(() => () => vue.h('div', 'ID | EN')),
    };
});

vi.mock('@/components/ui/sheet', async () => {
    const vue = await import('vue');
    const Container = vue.defineComponent({
        setup(_, { slots }) {
            return () => vue.h('div', slots.default?.());
        },
    });

    return {
        Sheet: Container,
        SheetContent: Container,
        SheetTitle: Container,
        SheetTrigger: Container,
    };
});

import PublicLayout from './PublicLayout.vue';

async function renderLayout(): Promise<string> {
    const app = createSSRApp({
        setup: () => () =>
            h(PublicLayout, null, { default: () => h('p', 'Home') }),
    });
    app.use(createI18n({ legacy: false, locale: 'id', messages: { id, en } }));

    return renderToString(app);
}

describe('PublicLayout', () => {
    it('keeps WhatsApp out of the navbar while leaving it in the footer', async () => {
        const html = await renderLayout();
        const header = html.match(/<header\b.*?<\/header>/s)?.[0] ?? '';

        expect(header).not.toContain('wa.me');
        expect(header).not.toContain('WhatsApp');
        expect(html.match(/wa.me/g)).toHaveLength(1);
    });

    it('renders only the available navigation page and the villa anchor CTA', async () => {
        const html = await renderLayout();
        const header = html.match(/<header\b.*?<\/header>/s)?.[0] ?? '';

        expect(header).toContain('href="/id/gallery"');
        expect(header).toContain('#villas');
        expect(header).not.toContain('href="/id/about"');
        expect(header).not.toContain('Pengalaman');
        expect(header).not.toContain('Cerita Kami');
    });
});
