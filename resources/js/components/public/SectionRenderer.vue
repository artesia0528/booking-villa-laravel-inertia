<script setup lang="ts">
import { computed, type Component } from 'vue';
import CardsSection from '@/components/public/sections/CardsSection.vue';
import CtaSection from '@/components/public/sections/CtaSection.vue';
import FeaturedVillasSection from '@/components/public/sections/FeaturedVillasSection.vue';
import GallerySection from '@/components/public/sections/GallerySection.vue';
import HeroSection from '@/components/public/sections/HeroSection.vue';
import ImageTextSection from '@/components/public/sections/ImageTextSection.vue';
import TestimonialsSection from '@/components/public/sections/TestimonialsSection.vue';
import TextSection from '@/components/public/sections/TextSection.vue';
import type {
    PublicSection,
    PublicGalleryImage,
    PublicNavigation,
    PublicTestimonial,
    PublicVilla,
} from '@/types/public';

const props = defineProps<{
    section: PublicSection;
    villas?: PublicVilla[];
    testimonials?: PublicTestimonial[];
    gallery?: PublicGalleryImage[];
    navigation?: PublicNavigation;
    ctaHref?: string;
}>();

const registry: Record<string, Component> = {
    hero: HeroSection,
    text: TextSection,
    image_text: ImageTextSection,
    cards: CardsSection,
    cta: CtaSection,
    featured_villas: FeaturedVillasSection,
    gallery: GallerySection,
    testimonials: TestimonialsSection,
    faq_list: TextSection,
};

const component = computed(() => registry[props.section.type]);

const skip = computed(
    () =>
        !component.value ||
        (props.section.type === 'featured_villas' &&
            (props.villas?.length ?? 0) === 0) ||
        (props.section.type === 'testimonials' &&
            (props.testimonials?.length ?? 0) === 0) ||
        (props.section.type === 'gallery' &&
            (props.gallery?.length ?? 0) === 0),
);

const componentProps = computed(() => ({
    section: props.section,
    ...(props.section.type === 'hero' || props.section.type === 'cta'
        ? { ctaHref: props.ctaHref }
        : {}),
    ...(props.section.type === 'featured_villas'
        ? { villas: props.villas ?? [] }
        : {}),
    ...(props.section.type === 'testimonials'
        ? { testimonials: props.testimonials ?? [] }
        : {}),
    ...(props.section.type === 'gallery'
        ? { gallery: props.gallery ?? [] }
        : {}),
    ...(props.section.type === 'cards' ? { navigation: props.navigation } : {}),
}));
</script>

<template>
    <component :is="component" v-if="!skip" v-bind="componentProps" />
</template>
