<script setup lang="ts">
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { localeFrom } from '@/lib/locale';
import type { PublicImage } from '@/types/public';

const props = withDefaults(
    defineProps<{
        image: PublicImage;
        alt?: string;
        sizes?: string;
        priority?: boolean;
        class?: string;
    }>(),
    {
        alt: undefined,
        sizes: '100vw',
        priority: false,
        class: '',
    },
);

const page = usePage();
const locale = computed(() => localeFrom(page.props.locale));
const alt = computed(
    () =>
        props.alt || props.image.alt[locale.value] || props.image.alt.id || '',
);
const srcset = computed(() =>
    Object.entries(props.image.sources)
        .sort(([widthA], [widthB]) => Number(widthA) - Number(widthB))
        .map(([width, url]) => `${url} ${width}w`)
        .join(', '),
);
</script>

<template>
    <div :class="class">
        <picture v-if="image.original">
            <source
                v-if="srcset"
                type="image/webp"
                :srcset="srcset"
                :sizes="sizes"
            />
            <img
                :src="image.original"
                :alt="alt"
                :width="image.width || undefined"
                :height="image.height || undefined"
                :loading="priority ? 'eager' : 'lazy'"
                :fetchpriority="priority ? 'high' : undefined"
                decoding="async"
                class="h-full w-full object-cover"
            />
        </picture>
        <div
            v-else
            class="h-full w-full bg-dune"
            role="img"
            :aria-label="alt"
        />
    </div>
</template>
