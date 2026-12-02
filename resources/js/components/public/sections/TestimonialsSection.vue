<script setup lang="ts">
import AppImage from '@/components/public/AppImage.vue';
import StarRating from '@/components/public/StarRating.vue';
import type { PublicSection, PublicTestimonial } from '@/types/public';

defineProps<{
    section: PublicSection;
    testimonials: PublicTestimonial[];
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

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <figure
                    v-for="testimonial in testimonials"
                    :key="`${testimonial.name}-${testimonial.quote}`"
                    class="rounded-card border border-dune bg-white p-6"
                >
                    <blockquote
                        class="font-display text-2xl leading-snug text-ink"
                    >
                        “{{ testimonial.quote }}”
                    </blockquote>
                    <figcaption class="mt-8 flex items-center gap-4">
                        <AppImage
                            :image="testimonial.photo"
                            :alt="testimonial.name"
                            sizes="48px"
                            class="h-12 w-12 shrink-0 overflow-hidden rounded-full"
                        />
                        <div>
                            <p class="font-semibold text-ink">
                                {{ testimonial.name }}
                            </p>
                            <p class="text-sm text-ink-soft">
                                {{ testimonial.role }}
                            </p>
                            <StarRating :rating="testimonial.rating" />
                        </div>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>
</template>
