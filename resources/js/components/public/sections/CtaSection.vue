<script setup lang="ts">
import type { PublicSection } from '@/types/public';

defineProps<{ section: PublicSection; ctaHref?: string }>();
</script>

<template>
    <section class="bg-sand">
        <div class="content-wrap py-20 text-center md:py-28">
            <h2
                class="font-display text-4xl leading-tight text-ink sm:text-5xl"
            >
                {{ section.content.title }}
            </h2>
            <p class="mx-auto mt-4 max-w-xl text-base leading-7 text-ink-soft">
                {{ section.content.subtitle }}
            </p>
            <a
                v-if="ctaHref && section.content.cta_label"
                :href="ctaHref"
                class="mt-9 inline-flex min-h-12 items-center rounded-input bg-clay-dark px-9 py-3.5 text-base font-semibold text-white transition-colors hover:bg-clay focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
            >
                {{ section.content.cta_label }}
            </a>
        </div>
    </section>
</template>
