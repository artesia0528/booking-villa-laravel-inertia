<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { availableSectionLink } from '@/lib/publicSections';
import type { PublicNavigation, PublicSection } from '@/types/public';

const props = defineProps<{
    section: PublicSection;
    navigation?: PublicNavigation;
}>();

const { t } = useI18n();

const cards = computed(() =>
    [1, 2, 3, 4]
        .map((number) => {
            const target = props.section.settings[`card_${number}_target`];

            return {
                title: props.section.content[`card_${number}_title`] ?? '',
                body: props.section.content[`card_${number}_body`] ?? '',
                target: typeof target === 'string' ? target : '',
                href: availableSectionLink(target, props.navigation),
            };
        })
        .filter((card) => card.title || card.body),
);
</script>

<template>
    <section class="bg-dune/40">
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

            <div class="mt-12 grid gap-5 sm:grid-cols-2">
                <article
                    v-for="(card, index) in cards"
                    :key="index"
                    class="border-t border-dune py-6"
                >
                    <h3 class="font-display text-3xl leading-tight text-ink">
                        {{ card.title }}
                    </h3>
                    <p class="mt-3 max-w-xl text-base leading-7 text-ink-soft">
                        {{ card.body }}
                    </p>
                    <Link
                        v-if="card.href && card.target"
                        :href="card.href"
                        class="mt-4 inline-flex min-h-11 items-center text-sm font-semibold text-clay-dark underline decoration-clay/50 underline-offset-4 hover:decoration-clay-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                    >
                        {{ t(`public.section_links.${card.target}`) }}
                    </Link>
                </article>
            </div>
        </div>
    </section>
</template>
