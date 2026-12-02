<script setup lang="ts">
import AppImage from '@/components/public/AppImage.vue';
import type { PublicGalleryImage, PublicSection } from '@/types/public';

defineProps<{
    section: PublicSection;
    gallery: PublicGalleryImage[];
}>();
</script>

<template>
    <section class="bg-sand">
        <div class="content-wrap py-20 md:py-28">
            <div class="max-w-2xl">
                <h2
                    class="font-display text-4xl leading-tight text-ink sm:text-5xl"
                >
                    {{ section.content.title }}
                </h2>
                <p class="mt-4 text-base leading-7 text-ink-soft">
                    {{ section.content.subtitle }}
                </p>
            </div>

            <div class="mt-12 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-5">
                <div
                    v-for="(item, index) in gallery"
                    :key="index"
                    class="rounded-arch aspect-[4/5] overflow-hidden"
                >
                    <AppImage
                        :image="item.image"
                        :sizes="'(min-width: 640px) 30vw, 48vw'"
                    />
                </div>
            </div>
        </div>
    </section>
</template>
