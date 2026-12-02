<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { usePage } from '@inertiajs/vue3';
import AppImage from '@/components/public/AppImage.vue';
import { localeFrom } from '@/lib/locale';
import type { PublicSection, PublicVilla } from '@/types/public';

defineProps<{ section: PublicSection; villas: PublicVilla[] }>();

const { t } = useI18n();
const page = usePage();
const locale = computed(() => localeFrom(page.props.locale));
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
    <section id="villas" class="scroll-mt-24 bg-dune/40">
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
                <article
                    v-for="villa in villas"
                    :key="villa.slug"
                    class="group overflow-hidden rounded-card bg-white"
                >
                    <div class="rounded-arch aspect-[4/5] overflow-hidden">
                        <AppImage
                            :image="villa.cover"
                            :alt="villa.name"
                            sizes="(min-width: 768px) 33vw, 100vw"
                            class="transition-transform duration-700 group-hover:scale-[1.04]"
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
        </div>
    </section>
</template>
