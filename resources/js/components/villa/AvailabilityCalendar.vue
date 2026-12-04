<script setup lang="ts">
import { computed } from "vue";
import { useI18n } from "vue-i18n";
import { ChevronLeft, ChevronRight } from "@lucide/vue";
import {
    RangeCalendarCell,
    RangeCalendarCellTrigger,
    RangeCalendarGrid,
    RangeCalendarGridBody,
    RangeCalendarGridHead,
    RangeCalendarGridRow,
    RangeCalendarHeadCell,
    RangeCalendarHeader,
    RangeCalendarHeading,
    RangeCalendarNext,
    RangeCalendarPrev,
    RangeCalendarRoot,
    type DateRange,
} from "reka-ui";
import { parseDate, type DateValue } from "@internationalized/date";
import type { UnavailableNight } from "@/lib/booking";

const props = defineProps<{
    today: string;
    minStay: number;
    maxStay: number | null;
    unavailable: UnavailableNight[];
    disabled?: boolean;
}>();

const emit = defineEmits<{
    change: [range: { start: string | null; end: string | null }];
}>();

const { t, locale } = useI18n();

const minDate = computed(() => parseDate(props.today));
const maxDate = computed(() => minDate.value.add({ days: 366 }));
const unavailableSet = computed(
    () => new Set(props.unavailable.map((night) => night.night)),
);

const model = computed<DateRange | null>({
    get: () => null,
    set: (value) => {
        emit("change", {
            start: value?.start?.toString() ?? null,
            end: value?.end?.toString() ?? null,
        });
    },
});

function isDisabled(day: DateValue): boolean {
    return props.disabled === true || day.compare(minDate.value) < 0;
}

function isUnavailable(day: DateValue): boolean {
    return unavailableSet.value.has(day.toString());
}
</script>

<template>
    <RangeCalendarRoot
        v-slot="{ grid, weekDays }"
        v-model="model"
        :min-value="minDate"
        :max-value="maxDate"
        :placeholder="minDate"
        :locale="locale"
        :is-date-disabled="isDisabled"
        :is-date-unavailable="isUnavailable"
        :calendar-label="t('villas.calendar.heading')"
        :initial-focus="true"
        class="mx-auto w-full max-w-80"
    >
        <RangeCalendarHeader class="flex items-center justify-between">
            <RangeCalendarPrev
                class="inline-flex size-11 items-center justify-center rounded-full text-ink transition-colors hover:bg-dune/60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                :aria-label="t('villas.calendar.previous_month')"
            >
                <ChevronLeft class="size-5" aria-hidden="true" />
            </RangeCalendarPrev>
            <RangeCalendarHeading
                v-slot="{ headingValue }"
                class="font-display text-2xl text-ink"
            >
                {{ headingValue }}
            </RangeCalendarHeading>
            <RangeCalendarNext
                class="inline-flex size-11 items-center justify-center rounded-full text-ink transition-colors hover:bg-dune/60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                :aria-label="t('villas.calendar.next_month')"
            >
                <ChevronRight class="size-5" aria-hidden="true" />
            </RangeCalendarNext>
        </RangeCalendarHeader>

        <RangeCalendarGrid class="mt-4 w-full table-fixed border-collapse">
            <RangeCalendarGridHead>
                <RangeCalendarGridRow>
                    <RangeCalendarHeadCell
                        v-for="day in weekDays"
                        :key="day"
                        class="w-[14.285%] p-0 pb-2 text-center text-xs font-semibold tracking-wide text-ink-soft uppercase"
                    >
                        {{ day }}
                    </RangeCalendarHeadCell>
                </RangeCalendarGridRow>
            </RangeCalendarGridHead>
            <RangeCalendarGridBody>
                <template v-for="month in grid" :key="month.value.toString()">
                    <RangeCalendarGridRow
                        v-for="(week, index) in month.rows"
                        :key="`${month.value}-${index}`"
                    >
                        <RangeCalendarCell
                            v-for="day in week"
                            :key="day.toString()"
                            :date="day"
                            class="relative w-[14.285%] p-0 text-center"
                        >
                            <RangeCalendarCellTrigger
                                :day="day"
                                :month="month.value"
                                :disabled="isDisabled(day)"
                                class="inline-flex size-10 items-center justify-center rounded-input text-sm text-ink transition-colors hover:bg-dune/60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon data-[disabled=true]:cursor-not-allowed data-[disabled=true]:text-ink/30 data-[disabled=true]:line-through data-[outside-view=true]:hidden data-[selected=true]:bg-clay-dark data-[selected=true]:text-white"
                            >
                                {{ day.day }}
                            </RangeCalendarCellTrigger>
                        </RangeCalendarCell>
                    </RangeCalendarGridRow>
                </template>
            </RangeCalendarGridBody>
        </RangeCalendarGrid>
    </RangeCalendarRoot>
</template>
