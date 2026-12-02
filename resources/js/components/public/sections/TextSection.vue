<script setup lang="ts">
import SafeHtml from '@/components/public/SafeHtml.vue';
import type { PublicSection } from '@/types/public';

defineProps<{ section: PublicSection }>();
</script>

<template>
    <section class="bg-sand">
        <div
            class="content-wrap grid gap-8 py-20 md:grid-cols-[0.8fr_1.2fr] md:py-28"
        >
            <h2
                class="font-display text-4xl leading-tight text-ink sm:text-5xl"
            >
                {{ section.content.title }}
            </h2>
            <SafeHtml
                v-if="section.content.body_html"
                :html="section.content.body_html"
                class="max-w-none space-y-4 text-lg leading-8 text-ink-soft [&_a]:text-clay-dark [&_a]:underline [&_h2]:mt-8 [&_h2]:font-display [&_h2]:text-3xl [&_h2]:text-ink [&_h3]:mt-6 [&_h3]:font-display [&_h3]:text-2xl [&_h3]:text-ink [&_strong]:text-ink"
            />
            <p v-else class="max-w-2xl text-lg leading-8 text-ink-soft">
                {{ section.content.body }}
            </p>
        </div>
    </section>
</template>
