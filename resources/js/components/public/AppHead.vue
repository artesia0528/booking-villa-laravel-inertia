<script setup lang="ts">
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import { localeFrom } from '@/lib/locale';
import type { PublicSite } from '@/types/public';

const props = withDefaults(
    defineProps<{
        title?: string;
        description?: string;
        image?: string;
        preload?: { href: string; srcset: string; sizes: string };
    }>(),
    {
        title: '',
        description: '',
        image: '',
        preload: undefined,
    },
);

const page = usePage();
const site = computed(() => page.props.site as PublicSite);
const locale = computed(() => localeFrom(page.props.locale));
const title = computed(() => props.title || site.value.name);
const description = computed(() => props.description || site.value.tagline);
const image = computed(() => props.image);
</script>

<template>
    <Head>
        <title>{{ title }}</title>
        <meta name="description" :content="description" />
        <meta property="og:type" content="website" />
        <meta property="og:title" :content="title" />
        <meta property="og:description" :content="description" />
        <meta v-if="image" property="og:image" :content="image" />
        <meta v-if="image" property="og:image:width" content="1200" />
        <meta v-if="image" property="og:image:height" content="630" />
        <meta
            property="og:locale"
            :content="locale === 'id' ? 'id_ID' : 'en_US'"
        />
        <link
            v-if="preload?.href"
            rel="preload"
            as="image"
            :href="preload.href"
            :imagesrcset="preload.srcset"
            :imagesizes="preload.sizes"
            fetchpriority="high"
        />
    </Head>
</template>
