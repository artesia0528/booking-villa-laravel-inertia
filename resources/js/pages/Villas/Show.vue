<script setup lang="ts">
import { computed, defineAsyncComponent, onMounted, ref, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { usePage } from '@inertiajs/vue3';
import { Deferred, useHttp } from '@inertiajs/vue3';
import { parseDate } from '@internationalized/date';
import AppHead from '@/components/public/AppHead.vue';
import JsonLd from '@/components/public/JsonLd';
import AppImage from '@/components/public/AppImage.vue';
import SafeHtml from '@/components/public/SafeHtml.vue';
import PriceSummary from '@/components/villa/PriceSummary.vue';
import BookingMethodPicker from '@/components/villa/BookingMethodPicker.vue';
import { quote } from '@/actions/App/Http/Controllers/VillaBookingController';
import type { PublicQuote, PublicUnavailableNight } from '@/types/public';
import type {
    PublicAmenity,
    PublicGalleryImage,
    PublicRoom,
    PublicVillaDetail,
} from '@/types/villas';
import type { StaySelection } from '@/lib/booking';

const AvailabilityCalendar = defineAsyncComponent(
    () => import('@/components/villa/AvailabilityCalendar.vue'),
);

const props = defineProps<{
    villa: PublicVillaDetail;
    today: string;
    checkout_href?: string;
    starting_price: number;
    starting_price_is_base: boolean;
    jsonld: string;
    og_image?: string;
    gallery?: PublicGalleryImage[];
    amenities?: PublicAmenity[];
    rooms?: PublicRoom[];
    unavailableNights?: PublicUnavailableNight[];
}>();

const { t, locale } = useI18n();
const page = usePage();

const villaName = computed(() => props.villa.name);
const title = computed(() => villaName.value);
const description = computed(() => props.villa.summary);

const money = computed(
    () =>
        new Intl.NumberFormat(locale.value, {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }),
);
const dateFormatter = computed(
    () => new Intl.DateTimeFormat(locale.value, { dateStyle: 'medium' }),
);

function formatDate(iso: string): string {
    return dateFormatter.value.format(parseDate(iso).toDate('UTC'));
}

function formatRange(selection: StaySelection): string | null {
    if (selection.checkIn === null || selection.checkOut === null) {
        return null;
    }

    return `${formatDate(selection.checkIn)} → ${formatDate(selection.checkOut)}`;
}

const activeImage = ref(0);
const isInitialLoad = ref(true);
const images = computed(() => [
    props.villa.cover,
    ...(props.gallery ?? []).map((item) => item.image),
]);
const guests = ref(props.villa.base_guests || 1);

const mapUrl = computed(() => {
    const location = props.villa.location;

    if (!location) {
        return '';
    }

    if (location.lat !== null && location.lng !== null) {
        return `https://www.google.com/maps?q=${location.lat},${location.lng}`;
    }

    return `https://www.google.com/maps?q=${encodeURIComponent(`${location.address}, ${location.city}`)}`;
});

onMounted(() => {
    isInitialLoad.value = false;
});

const selection = ref<StaySelection>({ checkIn: null, checkOut: null });
const nights = computed(() => {
    if (selection.value.checkIn === null || selection.value.checkOut === null) {
        return 0;
    }

    const checkIn = parseDate(selection.value.checkIn);
    const checkOut = parseDate(selection.value.checkOut);
    let count = 0;

    for (
        let day = checkIn;
        day.compare(checkOut) < 0;
        day = day.add({ days: 1 })
    ) {
        count++;
    }

    return count;
});

type QuoteForm = { check_in: string; check_out: string; guests: number };

const http = useHttp<QuoteForm, { quote: PublicQuote }>({
    check_in: '',
    check_out: '',
    guests: 1,
});
const quoteData = ref<PublicQuote | null>(null);

let debounceTimer: ReturnType<typeof setTimeout> | undefined;

function requestQuote(): void {
    if (nights.value < 1) {
        quoteData.value = null;

        return;
    }

    http.post(quote({ unit: props.villa.slug }).url, {
        onSuccess: (data: { quote: PublicQuote }) => {
            quoteData.value = data.quote;
        },
    });
}

watch([selection, guests], () => {
    http.check_in = selection.value.checkIn ?? '';
    http.check_out = selection.value.checkOut ?? '';
    http.guests = guests.value;

    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(requestQuote, 400);
});

const calendarData = computed<PublicUnavailableNight[]>(
    () => props.unavailableNights ?? [],
);
const calendarReady = computed(() => props.unavailableNights !== undefined);
</script>

<template>
    <div>
        <AppHead :title="title" :description="description" :image="og_image" />

        <main id="main-content" class="pt-[4.5rem]">
            <article class="bg-sand">
                <!-- Imersive gallery -->
                <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-8">
                    <div
                        class="rounded-arch aspect-[16/10] overflow-hidden bg-mist"
                    >
                        <AppImage
                            :image="images[activeImage] ?? villa.cover"
                            :alt="villa.name"
                            sizes="(min-width: 1280px) 1216px, 100vw"
                            :priority="isInitialLoad && activeImage === 0"
                        />
                    </div>
                    <div
                        v-if="images.length > 1"
                        class="mt-3 flex gap-2 overflow-x-auto pb-1"
                        role="list"
                        :aria-label="t('villas.gallery')"
                    >
                        <button
                            v-for="(image, index) in images"
                            :key="image.original + String(index)"
                            type="button"
                            class="size-20 shrink-0 overflow-hidden rounded-card ring-2 transition-opacity"
                            :class="
                                index === activeImage
                                    ? 'ring-clay-dark'
                                    : 'opacity-70 ring-transparent hover:opacity-100'
                            "
                            :aria-label="`${t('villas.gallery')} ${index + 1}`"
                            :aria-pressed="index === activeImage"
                            @click="activeImage = index"
                        >
                            <AppImage
                                :image="image"
                                :alt="villa.name"
                                sizes="80px"
                                class="size-20 object-cover"
                            />
                        </button>
                    </div>
                </div>

                <div
                    class="content-wrap grid gap-12 py-14 md:py-20 lg:grid-cols-[minmax(0,1fr)_26rem]"
                >
                    <div class="min-w-0 space-y-12">
                        <header class="space-y-3">
                            <p
                                class="text-xs font-semibold tracking-[0.22em] text-lagoon uppercase"
                            >
                                {{ t(`villas.type_labels.${villa.type}`) }}
                            </p>
                            <h1
                                class="font-display text-5xl leading-tight text-ink sm:text-6xl"
                            >
                                {{ villa.name }}
                            </h1>
                            <p
                                class="max-w-2xl text-base leading-7 text-ink-soft"
                            >
                                {{ villa.summary }}
                            </p>
                            <p class="text-sm text-ink-soft">
                                {{ villa.bedrooms }}
                                {{ t('villas.bedrooms') }} ·
                                {{ villa.bathrooms }}
                                {{ t('villas.bathrooms') }} ·
                                {{ villa.max_guests }} {{ t('villas.guests') }}
                            </p>
                            <p class="text-base text-ink-soft">
                                {{
                                    t('villas.per_night', {
                                        price: money.format(starting_price),
                                    })
                                }}
                            </p>
                        </header>

                        <section
                            v-if="villa.description_html"
                            class="space-y-4"
                        >
                            <h2 class="font-display text-4xl text-ink">
                                {{ t('villas.description_label') }}
                            </h2>
                            <SafeHtml
                                :html="villa.description_html"
                                class="max-w-2xl text-base leading-8 text-ink-soft"
                            />
                        </section>

                        <section
                            v-if="amenities && amenities.length > 0"
                            class="space-y-4"
                        >
                            <h2 class="font-display text-4xl text-ink">
                                {{ t('villas.amenities') }}
                            </h2>
                            <ul class="grid max-w-2xl gap-3 sm:grid-cols-2">
                                <li
                                    v-for="amenity in amenities"
                                    :key="amenity.name"
                                    class="flex items-center gap-3 text-sm text-ink"
                                >
                                    <i
                                        :data-lucide="amenity.icon"
                                        class="size-4 text-palm"
                                        aria-hidden="true"
                                    ></i>
                                    {{ amenity.name }}
                                </li>
                            </ul>
                        </section>

                        <section
                            v-if="rooms && rooms.length > 0"
                            class="space-y-4"
                        >
                            <h2 class="font-display text-4xl text-ink">
                                {{ t('villas.rooms') }}
                            </h2>
                            <ul class="max-w-2xl divide-y divide-dune">
                                <li
                                    v-for="room in rooms"
                                    :key="room.name"
                                    class="flex justify-between py-3 text-sm"
                                >
                                    <span class="font-medium text-ink">{{
                                        room.name
                                    }}</span>
                                    <span class="text-ink-soft">{{
                                        room.bed_type
                                    }}</span>
                                </li>
                            </ul>
                        </section>

                        <section v-if="mapUrl" class="space-y-4">
                            <h2 class="font-display text-4xl text-ink">
                                {{ t('villas.location') }}
                            </h2>
                            <p class="max-w-xl text-sm leading-7 text-ink-soft">
                                {{ villa.location?.address }},
                                {{ villa.location?.city }}
                            </p>
                            <a
                                :href="mapUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-11 items-center text-sm font-semibold text-lagoon underline underline-offset-4 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                            >
                                {{ t('villas.open_map') }}
                            </a>
                        </section>

                        <section class="space-y-4">
                            <h2 class="font-display text-4xl text-ink">
                                {{ t('villas.calendar.heading') }}
                            </h2>

                            <div class="flex items-center gap-4">
                                <label
                                    class="text-sm font-semibold text-ink"
                                    for="villa-guests"
                                >
                                    {{ t('villas.guests_label') }}
                                </label>
                                <input
                                    id="villa-guests"
                                    v-model.number="guests"
                                    type="number"
                                    min="1"
                                    :max="villa.max_guests"
                                    class="h-12 w-24 rounded-input border border-dune px-3 text-ink focus:border-lagoon focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                                />
                            </div>

                            <Deferred data="unavailableNights">
                                <template #fallback>
                                    <p
                                        class="text-sm text-ink-soft"
                                        aria-live="polite"
                                    >
                                        {{ t('villas.calendar.loading') }}
                                    </p>
                                    <div
                                        class="mt-4 h-64 w-full max-w-md animate-pulse rounded-card bg-dune/60"
                                    ></div>
                                </template>

                                <AvailabilityCalendar
                                    v-if="calendarReady"
                                    :today="today"
                                    :min-stay="villa.min_stay"
                                    :max-stay="villa.max_stay"
                                    :unavailable="calendarData"
                                    :disabled="false"
                                    @change="
                                        (range) =>
                                            (selection = {
                                                checkIn: range.start,
                                                checkOut: range.end,
                                            })
                                    "
                                />
                            </Deferred>

                            <p class="max-w-md text-xs leading-6 text-ink-soft">
                                {{ t('villas.calendar.hint') }}
                                <template v-if="villa.max_stay !== null">
                                    {{
                                        t('villas.calendar.min_stay', {
                                            min: villa.min_stay,
                                        })
                                    }}
                                    ·
                                    {{
                                        t('villas.calendar.max_stay', {
                                            max: villa.max_stay,
                                        })
                                    }}
                                </template>
                                <template v-else>
                                    {{
                                        t('villas.calendar.min_stay', {
                                            min: villa.min_stay,
                                        })
                                    }}
                                </template>
                            </p>
                        </section>
                    </div>

                    <aside class="lg:sticky lg:top-24 lg:self-start">
                        <div class="space-y-5">
                            <PriceSummary
                                :quote="quoteData"
                                :nights="nights"
                                :processing="http.processing"
                            />
                            <BookingMethodPicker
                                :villa="villa"
                                :selection="selection"
                                :guests="guests"
                                :locale="locale"
                                :checkout-href="checkout_href"
                                :format-dates="formatRange"
                            />
                            <p
                                v-if="
                                    quoteData === null &&
                                    nights > 0 &&
                                    !http.processing
                                "
                                class="text-sm text-ink-soft"
                            >
                                {{ t('villas.price.loading') }}
                            </p>
                        </div>
                    </aside>
                </div>
            </article>
        </main>

        <div
            class="sticky bottom-0 z-30 border-t border-dune bg-sand p-4 md:hidden"
        >
            <div
                class="mx-auto flex max-w-7xl flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
            >
                <p class="text-sm text-ink-soft">
                    <template v-if="nights > 0">
                        {{ t('villas.price.total') }}
                        <span class="block font-display text-2xl text-ink">
                            {{
                                money.format(quoteData?.total ?? starting_price)
                            }}
                        </span>
                    </template>
                    <template v-else>
                        {{
                            t('villas.per_night', {
                                price: money.format(starting_price),
                            })
                        }}
                    </template>
                </p>
                <BookingMethodPicker
                    :villa="villa"
                    :selection="selection"
                    :guests="guests"
                    :locale="locale"
                    :checkout-href="checkout_href"
                    :format-dates="formatRange"
                />
            </div>
        </div>

        <JsonLd :jsonld="jsonld" />
    </div>
</template>
