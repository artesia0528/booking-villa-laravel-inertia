<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { dashboard } from '@/routes';

const { t } = useI18n();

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
</script>

<template>
    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <Head :title="t('common.dashboard')" />

        <div
            class="mx-auto max-w-3xl rounded-card border border-dune bg-white p-8 sm:p-12"
        >
            <p
                class="text-sm font-semibold tracking-[0.18em] text-clay-dark uppercase"
            >
                {{ t('common.dashboard') }}
            </p>
            <h1 class="mt-4 font-display text-4xl leading-tight text-ink">
                {{ t('dashboard.placeholder_title') }}
            </h1>
            <p class="mt-4 max-w-xl text-base leading-7 text-ink-soft">
                {{ t('dashboard.placeholder_body') }}
            </p>
        </div>
    </div>
</template>
