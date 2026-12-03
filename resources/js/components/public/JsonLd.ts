import { defineComponent, h } from 'vue';

/**
 * Renders an application/ld+json script tag via a render function, because
 * the Vue DOM compiler forbids <script> tags inside SFC templates.
 * The content is server-built with JSON_HEX_* flags, never user HTML.
 */
export default defineComponent({
    props: {
        jsonld: { type: String, required: true },
    },
    setup: (props) => () =>
        h('script', { type: 'application/ld+json', innerHTML: props.jsonld }),
});
