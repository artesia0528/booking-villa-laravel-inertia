import { createSSRApp, h } from 'vue';
import { renderToString } from 'vue/server-renderer';
import { describe, expect, it } from 'vitest';
import JsonLd from './JsonLd';

const safe = '{"@type":"Accommodation","name":"Villa Pantai"}';

async function renderJsonLd(value: string): Promise<string> {
    const app = createSSRApp({ render: () => h(JsonLd, { jsonld: value }) });

    return renderToString(app);
}

describe('JsonLd', () => {
    it('renders an application/ld+json script tag with the payload', async () => {
        const html = await renderJsonLd(safe);

        expect(html).toContain('<script type="application/ld+json">');
        expect(html).toContain('"@type":"Accommodation"');
    });

    it('keeps escaped markup inert', async () => {
        const html = await renderJsonLd('{"name":"a\\u003cscript\\u003e"}');

        expect(html).toContain('\\u003cscript\\u003e');
        expect(html).not.toContain('<script>');
    });
});
