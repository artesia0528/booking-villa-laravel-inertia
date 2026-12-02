<script setup lang="ts">
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AppImage from '@/components/public/AppImage.vue';
import type { PublicSection, PublicSite } from '@/types/public';

const props = defineProps<{ section: PublicSection; ctaHref?: string }>();

const page = usePage();
const site = computed(() => page.props.site as PublicSite);
const title = computed(() => props.section.content.title || site.value.name);
const subtitle = computed(
    () => props.section.content.subtitle || site.value.tagline,
);
</script>

<template>
    <section
        class="relative isolate flex min-h-[calc(100svh-4.5rem)] items-end overflow-hidden bg-ink"
    >
        <AppImage
            v-if="section.image.original"
            :image="section.image"
            priority
            sizes="100vw"
            class="absolute inset-0 -z-20 h-full w-full"
        />
        <div
            class="absolute inset-0 -z-10 bg-linear-to-t from-ink/85 via-ink/30 to-ink/10"
        />
        <!-- Scrim for the fixed transparent header zone (WCAG 4.5:1). -->
        <div
            class="absolute inset-x-0 top-0 -z-10 h-40 bg-transparent"
        />

        <div class="content-wrap pt-36 pb-16 sm:pb-24">
            <!-- <p
                v-if="section.content.eyebrow"
                class="mb-5 text-sm font-semibold tracking-[0.18em] text-white/80 uppercase"
            >
                {{ section.content.eyebrow }}
            </p> -->
            <h1
                class="max-w-3xl font-display text-[clamp(3rem,8vw,6.5rem)] leading-[0.92] text-white"
            >
                {{ title }}
            </h1>
            <p
                class="mt-6 max-w-xl text-base leading-7 text-white/85 sm:text-lg"
            >
                {{ subtitle }}
            </p>
            <a
                v-if="section.content.cta_label && ctaHref"
                :href="ctaHref"
                class="mt-9 inline-flex min-h-12 items-center rounded-input bg-clay px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-clay-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
            >
                {{ section.content.cta_label }}
            </a>
        </div>
    </section>
</template>
