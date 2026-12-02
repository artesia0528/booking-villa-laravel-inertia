<script setup lang="ts">
import { computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { urlWithLocale } from '@/lib/locale';

const { locale, t } = useI18n();
const page = usePage();

const options = computed<string[]>(() => page.props.locales as string[]);

function switchTo(nextLocale: string): void {
    if (nextLocale === locale.value) {
        return;
    }

    router.visit(
        urlWithLocale(
            page.url,
            options.value,
            nextLocale,
            window.location.hash,
        ),
        {
            preserveScroll: true,
        },
    );
}
</script>

<template>
    <div
        class="inline-flex min-h-11 items-center gap-1 text-xs font-semibold tracking-wider uppercase"
        role="group"
        :aria-label="t('common.language_switcher')"
    >
        <template v-for="(option, index) in options" :key="option">
            <span v-if="index > 0" aria-hidden="true" class="opacity-60"
                >|</span
            >
            <button
                type="button"
                class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-input px-2 transition-opacity hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current"
                :class="
                    locale === option
                        ? 'font-bold underline underline-offset-4'
                        : 'opacity-75'
                "
                :aria-current="locale === option ? 'true' : undefined"
                @click="switchTo(option)"
            >
                {{ option.toUpperCase() }}
            </button>
        </template>
    </div>
</template>
