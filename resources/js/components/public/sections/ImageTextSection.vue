<script setup lang="ts">
import { computed } from 'vue';
import AppImage from '@/components/public/AppImage.vue';
import type { PublicSection } from '@/types/public';

const props = defineProps<{ section: PublicSection }>();

const imageFirst = computed(
    () => (props.section.settings.image_position || 'left') === 'left',
);
</script>

<template>
    <section class="bg-sand">
        <div
            class="content-wrap grid items-center gap-10 py-20 md:grid-cols-2 md:py-28"
        >
            <div
                class="rounded-arch aspect-[4/5] overflow-hidden"
                :class="imageFirst ? 'md:order-1' : 'md:order-2'"
            >
                <AppImage
                    v-if="section.image.original"
                    :image="section.image"
                    sizes="(min-width: 768px) 50vw, 100vw"
                />
            </div>
            <div
                class="space-y-5"
                :class="imageFirst ? 'md:order-2' : 'md:order-1'"
            >
                <h2
                    class="font-display text-4xl leading-tight text-ink sm:text-5xl"
                >
                    {{ section.content.title }}
                </h2>
                <p class="max-w-xl text-lg leading-8 text-ink-soft">
                    {{ section.content.body }}
                </p>
            </div>
        </div>
    </section>
</template>
