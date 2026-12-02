<script setup lang="ts">
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AppHead from '@/components/public/AppHead.vue';
import SectionRenderer from '@/components/public/SectionRenderer.vue';
import { localeFrom } from '@/lib/locale';
import { visibleHomeSections } from '@/lib/publicSections';
import type {
    PublicGalleryImage,
    PublicNavigation,
    PublicSection,
    PublicSite,
    PublicTestimonial,
    PublicVilla,
} from '@/types/public';

const props = defineProps<{
    sections: PublicSection[];
    og_image: string;
    villas?: PublicVilla[];
    testimonials?: PublicTestimonial[];
    gallery?: PublicGalleryImage[];
    navigation?: PublicNavigation;
}>();

const page = usePage();
const locale = computed(() => localeFrom(page.props.locale));
const site = computed(() => page.props.site as PublicSite);

const hero = computed(() =>
    props.sections.find((section) => section.type === 'hero'),
);
const heroTitle = computed(() => hero.value?.content.title || site.value.name);
const heroSubtitle = computed(
    () => hero.value?.content.subtitle || site.value.tagline,
);

const heroPreload = computed(() => {
    const image = hero.value?.image;

    if (!image?.original) {
        return undefined;
    }

    return {
        href: image.original,
        srcset: Object.entries(image.sources)
            .sort(([widthA], [widthB]) => Number(widthA) - Number(widthB))
            .map(([width, url]) => `${url} ${width}w`)
            .join(', '),
        sizes: '100vw',
    };
});

const ctaHref = computed(() => props.navigation?.cta_href ?? undefined);

const rendered = computed(() =>
    visibleHomeSections(
        props.sections,
        props.villas ?? [],
        props.testimonials ?? [],
        props.gallery ?? [],
    ),
);
</script>

<template>
    <div>
        <AppHead
            :title="heroTitle"
            :description="heroSubtitle"
            :image="og_image"
            :preload="heroPreload"
        />

        <template v-for="section in rendered" :key="section.key">
            <div v-if="section.type === 'hero'">
                <SectionRenderer :section="section" :cta-href="ctaHref" />
            </div>
            <div v-else v-reveal>
                <SectionRenderer
                    :section="section"
                    :villas="villas ?? []"
                    :testimonials="testimonials ?? []"
                    :gallery="gallery ?? []"
                    :navigation="navigation"
                    :cta-href="ctaHref"
                />
            </div>
        </template>
    </div>
</template>
