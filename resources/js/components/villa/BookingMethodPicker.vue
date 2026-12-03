<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { usePage } from '@inertiajs/vue3';
import {
    whatsappLink,
    whatsappMessage,
    type StaySelection,
} from '@/lib/booking';
import type { PublicSettings } from '@/types/public';
import type { PublicVillaDetail } from '@/types/villas';

const props = defineProps<{
    villa: PublicVillaDetail;
    selection: StaySelection;
    guests: number;
    locale: string;
    checkoutHref?: string;
    formatDates: (selection: StaySelection) => string | null;
}>();

const { t } = useI18n();
const page = usePage();
const settings = computed(() => page.props.settings as PublicSettings);
const webCheckoutEnabled = computed(
    () =>
        (page.props.booking as { web_checkout_enabled?: boolean })
            ?.web_checkout_enabled === true,
);

const savings = computed(() => String(settings.value.badge_savings ?? ''));

const whatsappHref = computed(() => {
    if (!props.villa.allow_whatsapp) {
        return '';
    }

    const dates = props.formatDates(props.selection);
    const message = whatsappMessage(settings.value.whatsapp_message, {
        unitName: props.villa.name,
        dates,
        guests: String(props.guests),
        locale: props.locale === 'en' ? 'en' : 'id',
    });

    return whatsappLink(settings.value.whatsapp_number, message);
});

const showWeb = computed(
    () =>
        webCheckoutEnabled.value &&
        props.villa.allow_web_booking &&
        Boolean(props.checkoutHref),
);
</script>

<template>
    <div class="flex flex-col gap-4">
        <button
            v-if="showWeb"
            type="button"
            class="inline-flex min-h-13 w-full items-center justify-center rounded-full bg-clay-dark px-9 text-base font-semibold text-white transition-colors hover:bg-clay focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
        >
            {{ t('villas.book.web') }}
            <span v-if="savings" class="sr-only"
                >— {{ t('villas.book.savings', { savings }) }}</span
            >
        </button>

        <a
            v-if="whatsappHref"
            :href="whatsappHref"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex min-h-13 w-full items-center justify-center rounded-full border-[1.5px] border-lagoon px-8 text-base font-semibold text-lagoon transition-colors hover:bg-lagoon/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
        >
            {{ t('villas.book.whatsapp') }}
        </a>

        <a
            v-if="villa.external"
            :href="villa.external.url"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex min-h-11 items-center justify-center text-sm font-medium text-ink underline underline-offset-4 hover:text-clay-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
        >
            {{
                t('villas.book.external', { platform: villa.external.platform })
            }}
        </a>
    </div>
</template>
