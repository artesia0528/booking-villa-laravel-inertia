<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { usePage } from '@inertiajs/vue3';
import type { PublicQuote } from '@/types/public';

const props = defineProps<{
    quote: PublicQuote | null;
    nights: number;
    processing: boolean;
}>();

const { t, locale } = useI18n();
const page = usePage();

const money = computed(
    () =>
        new Intl.NumberFormat(locale.value, {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }),
);
const badgeSavings = computed(() =>
    String(
        (page.props.settings as { badge_savings?: string }).badge_savings ?? '',
    ),
);
</script>

<template>
    <div class="rounded-card border border-dune bg-white p-6">
        <h2 class="font-display text-3xl text-ink">
            {{ t('villas.price.heading') }}
        </h2>

        <p v-if="nights < 1" class="mt-4 text-sm leading-7 text-ink-soft">
            {{ t('villas.price.select_dates') }}
        </p>

        <dl
            v-else
            class="mt-4 space-y-3 text-sm"
            :class="{ 'opacity-60': processing }"
        >
            <div class="flex justify-between">
                <dt class="text-ink-soft">
                    {{ t('villas.price.nights', { n: nights }) }}
                </dt>
                <dd class="font-semibold text-ink">
                    {{ money.format(quote?.subtotal ?? 0) }}
                </dd>
            </div>
            <div
                v-if="quote && quote.extraGuestTotal > 0"
                class="flex justify-between"
            >
                <dt class="text-ink-soft">
                    {{ t('villas.price.extra_guests') }}
                </dt>
                <dd class="font-semibold text-ink">
                    {{ money.format(quote.extraGuestTotal) }}
                </dd>
            </div>
            <div
                v-if="quote && quote.cleaningFee > 0"
                class="flex justify-between"
            >
                <dt class="text-ink-soft">{{ t('villas.price.cleaning') }}</dt>
                <dd class="font-semibold text-ink">
                    {{ money.format(quote.cleaningFee) }}
                </dd>
            </div>
            <div
                class="flex justify-between border-t border-dune pt-3 text-base"
            >
                <dt class="font-semibold text-ink">
                    {{ t('villas.price.total') }}
                </dt>
                <dd class="font-semibold text-ink">
                    {{ money.format(quote?.total ?? 0) }}
                </dd>
            </div>
            <p v-if="badgeSavings" class="text-xs font-semibold text-palm">
                {{ t('villas.book.savings', { savings: badgeSavings }) }}
            </p>
        </dl>

        <p
            v-if="processing"
            class="mt-3 text-xs text-ink-soft"
            aria-live="polite"
        >
            {{ t('villas.price.loading') }}
        </p>
    </div>
</template>
