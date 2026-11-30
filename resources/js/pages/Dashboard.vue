<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { BedDouble, Users } from '@lucide/vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { dashboard } from '@/routes';

type Section = {
    key: string;
    type: string;
    content: Record<string, string>;
    image: string;
    image_alt: { id: string; en: string };
};

type Villa = {
    slug: string;
    name: string;
    summary: string;
    base_price: number;
    bedrooms: number;
    max_guests: number;
    cover: string;
    cover_alt: { id: string; en: string };
};

type Testimonial = {
    name: string;
    role: string;
    quote: string;
    rating: number;
    photo: string;
    photo_alt: { id: string; en: string };
};

const props = defineProps<{
    sections: Section[];
    villas: Villa[];
    testimonials: Testimonial[];
}>();

const { t } = useI18n();
const page = usePage();
const locale = String(page.props.locale ?? 'id');

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'common.dashboard',
                href: dashboard(),
            },
        ],
    },
});

const section = (key: string): Section | undefined =>
    props.sections.find((item) => item.key === key);

const hero = computed(() => section('hero'));
const featured = computed(() => section('featured'));
const stories = computed(() => section('testimonials'));

const text = (
    item: Section | undefined,
    key: string,
    fallback: string,
): string => item?.content[key] || t(fallback);

const heroImage = computed(
    () => hero.value?.image || props.villas[0]?.cover || '',
);
const heroEyebrow = computed(() =>
    text(hero.value, 'eyebrow', 'dashboard.eyebrow'),
);
const heroTitle = computed(() =>
    text(hero.value, 'title', 'dashboard.hero_title'),
);
const heroSubtitle = computed(() =>
    text(hero.value, 'subtitle', 'dashboard.hero_subtitle'),
);
const heroCta = computed(() =>
    text(hero.value, 'cta_label', 'dashboard.explore'),
);
const altFor = (value?: { id: string; en: string }): string =>
    value?.[locale === 'en' ? 'en' : 'id'] ?? '';
const heroAlt = computed(
    () => altFor(hero.value?.image_alt) || heroTitle.value,
);

const formatPrice = (value: number): string =>
    new Intl.NumberFormat(locale, {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value);
</script>

<template>
    <Head :title="$t('common.dashboard')" />

    <div class="min-h-svh bg-sand text-ink dark:bg-ink dark:text-sand">
        <section class="relative min-h-svh overflow-hidden">
            <img
                v-if="heroImage"
                :src="heroImage"
                :alt="heroAlt"
                width="1600"
                height="900"
                fetchpriority="high"
                class="absolute inset-0 h-full w-full object-cover"
            />
            <div
                class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-black/10"
            />
            <div
                class="relative mx-auto flex min-h-svh max-w-[1280px] flex-col justify-end px-5 py-20 lg:px-20 lg:py-28"
            >
                <p
                    class="text-xs font-semibold tracking-[0.24em] text-white/80 uppercase"
                >
                    {{ heroEyebrow }}
                </p>
                <h1
                    class="mt-4 max-w-4xl font-display text-5xl leading-none text-white sm:text-7xl lg:text-[88px]"
                >
                    {{ heroTitle }}
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/85">
                    {{ heroSubtitle }}
                </p>
                <a
                    href="#villas"
                    class="mt-8 inline-flex min-h-[52px] items-center justify-center rounded-full bg-clay-dark px-9 text-base font-semibold text-white transition-transform hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon active:translate-y-0"
                >
                    {{ heroCta }}
                </a>
            </div>
        </section>

        <section
            id="villas"
            class="mx-auto max-w-[1280px] px-5 py-24 lg:px-20 lg:py-32"
        >
            <p
                class="text-xs font-semibold tracking-[0.24em] text-lagoon uppercase"
            >
                {{ $t('dashboard.eyebrow') }}
            </p>
            <h2 class="mt-3 font-display text-4xl sm:text-5xl">
                {{ text(featured, 'title', 'dashboard.villas_title') }}
            </h2>
            <p
                class="mt-4 max-w-2xl text-base leading-relaxed text-ink-soft dark:text-mist"
            >
                {{ text(featured, 'subtitle', 'dashboard.villas_subtitle') }}
            </p>

            <div v-if="villas.length" class="mt-12 grid gap-10 md:grid-cols-12">
                <article
                    v-for="(villa, index) in villas"
                    :key="villa.slug"
                    :class="index === 0 ? 'md:col-span-5' : 'md:col-span-4'"
                >
                    <div class="overflow-hidden">
                        <img
                            v-if="villa.cover"
                            :src="villa.cover"
                            :alt="altFor(villa.cover_alt) || villa.name"
                            width="800"
                            height="900"
                            loading="lazy"
                            class="h-80 w-full rounded-t-[100px] rounded-b-[4px] object-cover transition-transform duration-500 hover:scale-[1.03] sm:h-96"
                        />
                        <div
                            v-else
                            class="h-80 w-full rounded-t-[100px] rounded-b-[4px] bg-dune sm:h-96"
                        />
                    </div>
                    <h3 class="mt-5 font-display text-2xl">{{ villa.name }}</h3>
                    <p
                        class="mt-2 text-sm leading-relaxed text-ink-soft dark:text-mist"
                    >
                        {{ villa.summary }}
                    </p>
                    <div
                        class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-ink-soft dark:text-mist"
                    >
                        <span class="inline-flex items-center gap-2">
                            <Users
                                :size="16"
                                :stroke-width="1.5"
                                aria-hidden="true"
                            />
                            {{ villa.max_guests }} {{ $t('dashboard.guests') }}
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <BedDouble
                                :size="16"
                                :stroke-width="1.5"
                                aria-hidden="true"
                            />
                            {{ villa.bedrooms }} {{ $t('dashboard.bedrooms') }}
                        </span>
                    </div>
                    <p class="mt-4 text-sm font-semibold">
                        {{ $t('dashboard.from_price') }}
                        {{ formatPrice(villa.base_price) }}
                        <span class="font-normal text-ink-soft dark:text-mist">
                            {{ $t('dashboard.per_night') }}
                        </span>
                    </p>
                </article>
            </div>
            <p v-else class="mt-12 text-ink-soft dark:text-mist">
                {{ $t('dashboard.empty_villas') }}
            </p>
        </section>

        <section
            class="border-t border-dune bg-white py-24 lg:py-32 dark:border-[#4a423a] dark:bg-[#3a332d]"
        >
            <div class="mx-auto max-w-[1280px] px-5 lg:px-20">
                <p
                    class="text-xs font-semibold tracking-[0.24em] text-lagoon uppercase"
                >
                    {{ $t('dashboard.eyebrow') }}
                </p>
                <h2 class="mt-3 font-display text-4xl sm:text-5xl">
                    {{ text(stories, 'title', 'dashboard.stories_title') }}
                </h2>
                <p
                    class="mt-4 max-w-2xl text-base leading-relaxed text-ink-soft dark:text-mist"
                >
                    {{
                        text(stories, 'subtitle', 'dashboard.stories_subtitle')
                    }}
                </p>

                <div
                    v-if="testimonials.length"
                    class="mt-12 grid gap-10 md:grid-cols-2"
                >
                    <figure v-for="item in testimonials" :key="item.name">
                        <blockquote class="font-display text-2xl leading-snug">
                            “{{ item.quote }}”
                        </blockquote>
                        <figcaption
                            class="mt-4 text-sm text-ink-soft dark:text-mist"
                        >
                            {{ item.name }} · {{ item.role }}
                        </figcaption>
                    </figure>
                </div>
                <p v-else class="mt-12 text-ink-soft dark:text-mist">
                    {{ $t('dashboard.empty_testimonials') }}
                </p>
            </div>
        </section>

        <footer class="border-t border-dune py-10 dark:border-[#4a423a]">
            <div
                class="mx-auto flex max-w-[1280px] flex-wrap items-center justify-between gap-4 px-5 text-sm text-ink-soft lg:px-20 dark:text-mist"
            >
                <p>{{ $t('dashboard.footer_note') }}</p>
                <Link
                    :href="dashboard()"
                    class="min-h-11 rounded-full border border-dune px-5 py-2 transition-colors hover:bg-dune dark:border-[#4a423a] dark:hover:bg-[#4a423a]"
                >
                    {{ $t('common.dashboard') }}
                </Link>
            </div>
        </footer>
    </div>
</template>
