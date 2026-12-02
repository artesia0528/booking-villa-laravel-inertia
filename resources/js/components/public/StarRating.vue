<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Star } from '@lucide/vue';

const props = defineProps<{ rating?: number | null }>();
const { t } = useI18n();

const rating = computed(() =>
    Number.isInteger(props.rating) && props.rating! >= 1 && props.rating! <= 5
        ? props.rating!
        : 0,
);
</script>

<template>
    <span
        v-if="rating > 0"
        class="inline-flex items-center gap-0.5 text-clay"
        role="img"
        :aria-label="t('public.rating_label', { rating })"
    >
        <Star
            v-for="star in 5"
            :key="star"
            class="size-4"
            :class="star <= rating ? 'fill-current' : 'fill-none opacity-40'"
            :fill="star <= rating ? 'currentColor' : 'none'"
            aria-hidden="true"
        />
    </span>
</template>
