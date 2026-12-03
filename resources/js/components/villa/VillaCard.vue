<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Link } from '@inertiajs/vue3';
import AppImage from '@/components/public/AppImage.vue';
import { show } from '@/actions/App/Http/Controllers/VillasController';
import type { PublicVillaCard } from '@/types/villas';

const props = defineProps<{ villa: PublicVillaCard }>();

const { t, locale } = useI18n();

const detailUrl = computed(() => show({ unit: props.villa.slug }).url);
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
    <article class="group">
        <Link
            :href="detailUrl"
            class="rounded-arch block aspect-[4/5] overflow-hidden focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
        >
            <AppImage
                :image="villa.cover"
                :alt="villa.name"
                sizes="(min-width: 768px) 33vw, 100vw"
                class="h-full w-full transition-transform duration-700 group-hover:scale-[1.04]"
            />
        </Link>
        <div class="mt-5 space-y-2">
            <p
                class="text-xs font-semibold tracking-[0.22em] text-lagoon uppercase"
            >
                {{ t(`villas.type_labels.${villa.type}`) }}
            </p>
            <h3 class="font-display text-3xl leading-tight text-ink">
                <Link
                    :href="detailUrl"
                    class="hover:text-clay-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                >
                    {{ villa.name }}
                </Link>
            </h3>
            <p class="line-clamp-2 text-sm leading-7 text-ink-soft">
                {{ villa.summary }}
            </p>
            <p class="text-sm text-ink-soft">
                {{ villa.bedrooms }} {{ t('villas.bedrooms') }} ·
                {{ villa.max_guests }} {{ t('villas.guests') }}
            </p>
            <p class="text-base text-ink-soft">
                {{
                    t('villas.per_night', {
                        price: money.format(villa.starting_price),
                    })
                }}
            </p>
            <Link
                :href="detailUrl"
                class="mt-2 inline-flex min-h-11 items-center text-sm font-semibold text-clay-dark underline decoration-clay/50 underline-offset-4 hover:decoration-clay-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
            >
                {{ t('villas.view_detail') }}
            </Link>
        </div>
    </article>
</template>
