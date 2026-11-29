<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const { locale, t } = useI18n();

const options = ['id', 'en'] as const;

function switchTo(nextLocale: 'id' | 'en'): void {
    if (nextLocale === locale.value) {
        return;
    }

    const segments = window.location.pathname.split('/').filter(Boolean);

    if (['id', 'en'].includes(segments[0] ?? '')) {
        segments[0] = nextLocale;
    } else {
        segments.unshift(nextLocale);
    }

    router.visit(`/${segments.join('/')}`, {
        preserveScroll: true,
    });
}
</script>

<template>
    <div
        class="inline-flex items-center gap-1 rounded-full border border-dune bg-white p-1"
        role="group"
        :aria-label="t('common.language_switcher')"
    >
        <button
            v-for="option in options"
            :key="option"
            type="button"
            class="rounded-full px-2.5 py-1 text-xs font-semibold tracking-wider uppercase transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
            :class="
                locale === option
                    ? 'bg-clay-dark text-white'
                    : 'text-ink-soft hover:text-ink'
            "
            :aria-pressed="locale === option"
            @click="switchTo(option)"
        >
            {{ option }}
        </button>
    </div>
</template>
