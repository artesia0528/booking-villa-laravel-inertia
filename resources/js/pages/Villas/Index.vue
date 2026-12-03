<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { usePage } from '@inertiajs/vue3';
import AppHead from '@/components/public/AppHead.vue';
import VillaCard from '@/components/villa/VillaCard.vue';
import { index } from '@/actions/App/Http/Controllers/VillasController';
import type { PublicFilters, PublicVillaCard } from '@/types/villas';

defineProps<{
    villas: PublicVillaCard[];
    filters?: PublicFilters;
    og_image?: string;
}>();

const { t } = useI18n();
const page = usePage();
const site = computed(() => page.props.site as { name: string });
const title = computed(() => t('villas.title'));
const description = computed(() => t('villas.description'));

const hasFilters = computed(
    () => Object.keys(page.props.filters ?? {}).length > 0,
);
</script>

<template>
    <div>
        <AppHead :title="title" :description="description" :image="og_image" />

        <main id="main-content" class="pt-[4.5rem]">
            <section class="bg-sand">
                <div class="content-wrap py-16 md:py-24">
                    <h1
                        class="font-display text-5xl leading-tight text-ink sm:text-6xl"
                    >
                        {{ title }}
                    </h1>
                    <p class="mt-4 max-w-xl text-base leading-7 text-ink-soft">
                        {{ description }}
                    </p>

                    <div v-if="hasFilters" class="mt-6">
                        <a
                            :href="index.url()"
                            class="inline-flex min-h-11 items-center text-sm font-semibold text-lagoon underline underline-offset-4 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                        >
                            {{ t('villas.reset_filters') }}
                        </a>
                    </div>

                    <div
                        v-if="villas.length > 0"
                        class="mt-14 grid gap-x-8 gap-y-14 md:grid-cols-2 lg:grid-cols-3"
                    >
                        <VillaCard
                            v-for="villa in villas"
                            :key="villa.slug"
                            :villa="villa"
                        />
                    </div>

                    <p
                        v-else
                        class="mt-14 max-w-xl text-base leading-7 text-ink-soft"
                    >
                        {{ t('villas.empty') }}
                    </p>
                </div>
            </section>
        </main>
    </div>
</template>
