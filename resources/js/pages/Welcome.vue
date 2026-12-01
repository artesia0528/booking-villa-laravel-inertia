<script setup lang="ts">
import { computed } from 'vue';
import { motion } from 'motion-v';
import { useI18n } from 'vue-i18n';
import { usePage } from '@inertiajs/vue3';
import AppHead from '@/components/public/AppHead.vue';
import AppImage from '@/components/public/AppImage.vue';
import SafeHtml from '@/components/public/SafeHtml.vue';
import { localeFrom } from '@/lib/locale';
import type {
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
}>();

const { t } = useI18n();
const page = usePage();
const locale = computed(() => localeFrom(page.props.locale));
const site = computed(() => page.props.site as PublicSite);
const hero = computed(() =>
    props.sections.find((section) => section.type === 'hero'),
);
const intro = computed(() =>
    props.sections.find((section) => section.type === 'text'),
);
const featured = computed(() =>
    props.sections.find(
        (section) =>
            section.type === 'featured_villas' || section.key === 'featured',
    ),
);
const stories = computed(() =>
    props.sections.find(
        (section) =>
            section.type === 'testimonials' || section.key === 'testimonials',
    ),
);
const heroTitle = computed(() => hero.value?.content.title || site.value.name);
const heroSubtitle = computed(
    () => hero.value?.content.subtitle || site.value.tagline,
);

const money = computed(
    () =>
        new Intl.NumberFormat(locale.value, {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }),
);
</script>

<template>
    <div>
        <AppHead
            :title="heroTitle"
            :description="heroSubtitle"
            :image="og_image"
        />

        <section
            class="relative isolate flex min-h-[calc(100svh-4.5rem)] items-end overflow-hidden bg-ink"
        >
            <AppImage
                v-if="hero"
                :image="hero.image"
                priority
                sizes="100vw"
                class="absolute inset-0 -z-20 h-full w-full"
            />
            <div
                class="absolute inset-0 -z-10 bg-linear-to-t from-ink/85 via-ink/30 to-ink/10"
            />

            <div
                class="mx-auto w-full max-w-7xl px-5 pt-36 pb-16 sm:px-8 sm:pb-24"
            >
                <p
                    v-if="hero?.content.eyebrow"
                    class="mb-5 text-sm font-semibold tracking-[0.18em] text-white/80 uppercase"
                >
                    {{ hero.content.eyebrow }}
                </p>
                <h1
                    class="max-w-3xl font-display text-[clamp(3rem,8vw,6.5rem)] leading-[0.92] text-white"
                >
                    {{ heroTitle }}
                </h1>
                <p
                    class="mt-6 max-w-xl text-base leading-7 text-white/85 sm:text-lg"
                >
                    {{ heroSubtitle }}
                </p>
                <a
                    href="#villas"
                    class="mt-9 inline-flex min-h-12 items-center rounded-input bg-clay px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-clay-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                >
                    {{ hero?.content.cta_label || t('public.discover') }}
                </a>
            </div>
        </section>

        <section v-if="intro" class="bg-sand">
            <div
                class="mx-auto grid w-full max-w-7xl gap-8 px-5 py-20 sm:px-8 md:grid-cols-[0.8fr_1.2fr] md:py-28"
            >
                <h2
                    class="font-display text-4xl leading-tight text-ink sm:text-5xl"
                >
                    {{ intro.content.title }}
                </h2>
                <SafeHtml
                    v-if="intro.content.body_html"
                    :html="intro.content.body_html"
                    class="max-w-none space-y-4 text-lg leading-8 text-ink-soft [&_a]:text-clay-dark [&_a]:underline [&_h2]:mt-8 [&_h2]:font-display [&_h2]:text-3xl [&_h2]:text-ink [&_h3]:mt-6 [&_h3]:font-display [&_h3]:text-2xl [&_h3]:text-ink [&_strong]:text-ink"
                />
                <p v-else class="max-w-2xl text-lg leading-8 text-ink-soft">
                    {{ intro.content.body }}
                </p>
            </div>
        </section>

        <motion.section
            id="villas"
            class="bg-dune/40"
            :initial="{ opacity: 0, y: 16 }"
            :while-in-view="{ opacity: 1, y: 0 }"
            :viewport="{ once: true, amount: 0.15 }"
        >
            <div class="mx-auto w-full max-w-7xl px-5 py-20 sm:px-8 md:py-28">
                <div class="max-w-2xl">
                    <h2
                        class="font-display text-4xl leading-tight text-ink sm:text-5xl"
                    >
                        {{
                            featured?.content.title ||
                            t('dashboard.villas_title')
                        }}
                    </h2>
                    <p class="mt-4 text-base leading-7 text-ink-soft">
                        {{
                            featured?.content.subtitle ||
                            t('dashboard.villas_subtitle')
                        }}
                    </p>
                </div>

                <div v-if="!villas" class="mt-12 grid gap-6 md:grid-cols-3">
                    <div
                        v-for="index in 3"
                        :key="index"
                        class="aspect-[4/5] animate-pulse rounded-card bg-dune"
                        aria-hidden="true"
                    />
                </div>
                <div
                    v-else-if="villas.length > 0"
                    class="mt-12 grid gap-6 md:grid-cols-3"
                >
                    <article
                        v-for="villa in villas"
                        :key="villa.slug"
                        class="group overflow-hidden rounded-card bg-white"
                    >
                        <div class="aspect-[4/5] overflow-hidden">
                            <AppImage
                                :image="villa.cover"
                                :alt="villa.name"
                                sizes="(min-width: 768px) 33vw, 100vw"
                                class="h-full w-full transition-transform duration-700 group-hover:scale-[1.03]"
                            />
                        </div>
                        <div class="space-y-4 p-6">
                            <div>
                                <h3
                                    class="font-display text-3xl leading-tight text-ink"
                                >
                                    {{ villa.name }}
                                </h3>
                                <p
                                    class="mt-2 line-clamp-3 text-sm leading-7 text-ink-soft"
                                >
                                    {{ villa.summary }}
                                </p>
                            </div>
                            <div
                                class="flex flex-wrap gap-x-5 gap-y-2 text-xs font-semibold tracking-wide text-ink-soft uppercase"
                            >
                                <span
                                    >{{ villa.bedrooms }}
                                    {{ t('dashboard.bedrooms') }}</span
                                >
                                <span
                                    >{{ villa.max_guests }}
                                    {{ t('dashboard.guests') }}</span
                                >
                            </div>
                            <p class="text-sm text-ink-soft">
                                {{ t('dashboard.from_price') }}
                                <span class="font-semibold text-ink">{{
                                    money.format(villa.base_price)
                                }}</span>
                                {{ t('dashboard.per_night') }}
                            </p>
                        </div>
                    </article>
                </div>
                <p v-else class="mt-10 text-ink-soft">
                    {{ t('dashboard.empty_villas') }}
                </p>
            </div>
        </motion.section>

        <motion.section
            class="bg-sand"
            :initial="{ opacity: 0, y: 16 }"
            :while-in-view="{ opacity: 1, y: 0 }"
            :viewport="{ once: true, amount: 0.15 }"
        >
            <div class="mx-auto w-full max-w-7xl px-5 py-20 sm:px-8 md:py-28">
                <div class="max-w-2xl">
                    <h2
                        class="font-display text-4xl leading-tight text-ink sm:text-5xl"
                    >
                        {{
                            stories?.content.title ||
                            t('dashboard.stories_title')
                        }}
                    </h2>
                    <p class="mt-4 text-base leading-7 text-ink-soft">
                        {{
                            stories?.content.subtitle ||
                            t('dashboard.stories_subtitle')
                        }}
                    </p>
                </div>

                <div
                    v-if="!testimonials"
                    class="mt-12 grid gap-6 md:grid-cols-3"
                >
                    <div
                        v-for="index in 3"
                        :key="index"
                        class="h-56 animate-pulse rounded-card bg-dune"
                        aria-hidden="true"
                    />
                </div>
                <div
                    v-else-if="testimonials.length > 0"
                    class="mt-12 grid gap-6 md:grid-cols-3"
                >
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
                                <p
                                    class="mt-1 text-xs font-semibold text-clay-dark"
                                >
                                    {{
                                        t('public.rating', {
                                            rating: testimonial.rating,
                                        })
                                    }}
                                </p>
                            </div>
                        </figcaption>
                    </figure>
                </div>
                <p v-else class="mt-10 text-ink-soft">
                    {{ t('dashboard.empty_testimonials') }}
                </p>
            </div>
        </motion.section>
    </div>
</template>
