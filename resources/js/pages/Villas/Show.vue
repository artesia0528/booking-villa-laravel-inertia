<script setup lang="ts">
import { computed, defineAsyncComponent, onMounted, ref, watch } from "vue";
import { useI18n } from "vue-i18n";
import { usePage } from "@inertiajs/vue3";
import { Deferred, useHttp } from "@inertiajs/vue3";
import { parseDate } from "@internationalized/date";
import {
    ArrowDown,
    Bath,
    BedDouble,
    CalendarDays,
    CarFront,
    ChefHat,
    ExternalLink,
    MapPin,
    Sparkles,
    UsersRound,
    Waves,
    Wifi,
    Wind,
} from "@lucide/vue";
import type { Component } from "vue";
import AppHead from "@/components/public/AppHead.vue";
import JsonLd from "@/components/public/JsonLd";
import AppImage from "@/components/public/AppImage.vue";
import SafeHtml from "@/components/public/SafeHtml.vue";
import PriceSummary from "@/components/villa/PriceSummary.vue";
import BookingMethodPicker from "@/components/villa/BookingMethodPicker.vue";
import { quote } from "@/actions/App/Http/Controllers/VillaBookingController";
import type { PublicQuote, PublicUnavailableNight } from "@/types/public";
import type {
    PublicAmenity,
    PublicGalleryImage,
    PublicRoom,
    PublicVillaDetail,
} from "@/types/villas";
import type { StaySelection } from "@/lib/booking";

const AvailabilityCalendar = defineAsyncComponent(
    () => import("@/components/villa/AvailabilityCalendar.vue"),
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
            style: "currency",
            currency: "IDR",
            maximumFractionDigits: 0,
        }),
);
const dateFormatter = computed(
    () => new Intl.DateTimeFormat(locale.value, { dateStyle: "medium" }),
);

function formatDate(iso: string): string {
    return dateFormatter.value.format(parseDate(iso).toDate("UTC"));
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
        return "";
    }

    if (location.lat !== null && location.lng !== null) {
        return `https://www.google.com/maps?q=${location.lat},${location.lng}`;
    }

    return `https://www.google.com/maps?q=${encodeURIComponent(`${location.address}, ${location.city}`)}`;
});

const mapEmbedUrl = computed(() => {
    const location = props.villa.location;

    if (!location) {
        return "";
    }

    const query =
        location.lat !== null && location.lng !== null
            ? `${location.lat},${location.lng}`
            : `${location.address}, ${location.city}`;

    return `https://www.google.com/maps?${new URLSearchParams({ q: query, output: "embed" }).toString()}`;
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
    check_in: "",
    check_out: "",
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
    http.check_in = selection.value.checkIn ?? "";
    http.check_out = selection.value.checkOut ?? "";
    http.guests = guests.value;

    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(requestQuote, 400);
});

const calendarData = computed<PublicUnavailableNight[]>(
    () => props.unavailableNights ?? [],
);
const calendarReady = computed(() => props.unavailableNights !== undefined);

const amenityIcons: Record<string, Component> = {
    wifi: Wifi,
    waves: Waves,
    "chef-hat": ChefHat,
    wind: Wind,
    car: CarFront,
};

function amenityIcon(name: string | null): Component {
    return (name ? amenityIcons[name.toLowerCase()] : undefined) ?? Sparkles;
}
</script>

<template>
    <div>
        <AppHead :title="title" :description="description" :image="og_image" />

        <main id="main-content" class="pt-18">
            <article class="bg-sand">
                <!-- Imersive gallery -->
                <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-8">
                    <div
                        class="rounded-arch aspect-16/10 overflow-hidden bg-mist"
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
                            <ul
                                class="grid max-w-2xl grid-cols-3 border-y border-dune py-5"
                                :aria-label="t('villas.overview')"
                            >
                                <li class="flex items-center gap-3 pr-3">
                                    <BedDouble
                                        class="size-5 shrink-0 text-lagoon"
                                        aria-hidden="true"
                                    />
                                    <span class="text-sm text-ink">
                                        <strong class="block font-semibold">
                                            {{ villa.bedrooms }}
                                        </strong>
                                        <span class="text-ink-soft">
                                            {{ t("villas.bedrooms") }}
                                        </span>
                                    </span>
                                </li>
                                <li
                                    class="flex items-center gap-3 border-x border-dune px-3"
                                >
                                    <Bath
                                        class="size-5 shrink-0 text-lagoon"
                                        aria-hidden="true"
                                    />
                                    <span class="text-sm text-ink">
                                        <strong class="block font-semibold">
                                            {{ villa.bathrooms }}
                                        </strong>
                                        <span class="text-ink-soft">
                                            {{ t("villas.bathrooms") }}
                                        </span>
                                    </span>
                                </li>
                                <li class="flex items-center gap-3 pl-3">
                                    <UsersRound
                                        class="size-5 shrink-0 text-lagoon"
                                        aria-hidden="true"
                                    />
                                    <span class="text-sm text-ink">
                                        <strong class="block font-semibold">
                                            {{ villa.max_guests }}
                                        </strong>
                                        <span class="text-ink-soft">
                                            {{ t("villas.guests") }}
                                        </span>
                                    </span>
                                </li>
                            </ul>
                            <p class="text-base text-ink-soft">
                                {{
                                    t("villas.per_night", {
                                        price: money.format(starting_price),
                                    })
                                }}
                            </p>
                            <a
                                href="#availability-calendar"
                                class="inline-flex min-h-12 items-center gap-2 rounded-full bg-clay-dark px-7 text-sm font-semibold text-white transition-colors hover:bg-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                            >
                                {{ t("villas.book.choose_dates") }}
                                <ArrowDown class="size-4" aria-hidden="true" />
                            </a>
                        </header>

                        <section
                            v-if="villa.description_html"
                            class="space-y-4"
                        >
                            <h2 class="font-display text-4xl text-ink">
                                {{ t("villas.description_label") }}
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
                                {{ t("villas.amenities") }}
                            </h2>
                            <ul class="grid max-w-2xl gap-x-8 sm:grid-cols-2">
                                <li
                                    v-for="amenity in amenities"
                                    :key="amenity.name"
                                    class="flex min-h-16 items-center gap-3 border-b border-dune py-3 text-sm text-ink"
                                >
                                    <span
                                        class="flex size-10 shrink-0 items-center justify-center rounded-full bg-white text-lagoon"
                                        aria-hidden="true"
                                    >
                                        <component
                                            :is="amenityIcon(amenity.icon)"
                                            class="size-5"
                                            :stroke-width="1.7"
                                        />
                                    </span>
                                    {{ amenity.name }}
                                </li>
                            </ul>
                        </section>

                        <section
                            v-if="rooms && rooms.length > 0"
                            class="grid gap-5 border-t border-dune pt-8 md:grid-cols-[minmax(12rem,0.7fr)_minmax(0,1.3fr)] md:gap-8"
                        >
                            <header>
                                <h2 class="font-display text-4xl text-ink">
                                    {{ t("villas.rooms") }}
                                </h2>
                            </header>
                            <ul class="min-w-0">
                                <li
                                    v-for="room in rooms"
                                    :key="room.name"
                                    class="flex items-center gap-4 border-b border-dune py-5 first:pt-0"
                                >
                                    <span
                                        class="flex size-12 shrink-0 items-center justify-center rounded-full bg-white text-lagoon"
                                        aria-hidden="true"
                                    >
                                        <BedDouble
                                            class="size-5"
                                            :stroke-width="1.7"
                                        />
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <strong
                                            class="block font-display text-2xl font-medium text-ink"
                                        >
                                            {{ room.name }}
                                        </strong>
                                        <span
                                            v-if="room.bed_type"
                                            class="mt-1 block text-sm text-ink-soft"
                                        >
                                            {{
                                                t("villas.room_bed_label", {
                                                    type: room.bed_type,
                                                })
                                            }}
                                        </span>
                                    </span>
                                </li>
                            </ul>
                        </section>

                        <section
                            v-if="mapUrl && villa.location"
                            class="grid gap-5 border-t border-dune pt-8 md:grid-cols-[minmax(12rem,0.7fr)_minmax(0,1.3fr)] md:gap-8"
                        >
                            <div class="flex flex-col items-start gap-4">
                                <h2 class="font-display text-4xl text-ink">
                                    {{ t("villas.location") }}
                                </h2>
                                <p
                                    class="flex items-start gap-3 text-sm leading-7 text-ink-soft"
                                >
                                    <MapPin
                                        class="mt-1 size-4 shrink-0 text-lagoon"
                                        aria-hidden="true"
                                    />
                                    <span>
                                        {{ villa.location.address }},
                                        {{ villa.location.city }}
                                    </span>
                                </p>
                                <a
                                    :href="mapUrl"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-lagoon underline underline-offset-4 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                                >
                                    {{ t("villas.open_map") }}
                                    <ExternalLink
                                        class="size-4"
                                        aria-hidden="true"
                                    />
                                </a>
                            </div>
                            <div
                                class="h-64 overflow-hidden rounded-card border border-dune bg-dune md:h-100"
                            >
                                <iframe
                                    :src="mapEmbedUrl"
                                    :title="
                                        t('villas.map_embed_title', {
                                            name: villa.name,
                                        })
                                    "
                                    class="size-full border-0"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen
                                ></iframe>
                            </div>
                        </section>

                        <section
                            id="availability-calendar"
                            class="scroll-mt-28 space-y-4"
                        >
                            <h2 class="font-display text-4xl text-ink">
                                {{ t("villas.calendar.heading") }}
                            </h2>

                            <div class="flex items-center gap-4">
                                <label
                                    class="text-sm font-semibold text-ink"
                                    for="villa-guests"
                                >
                                    {{ t("villas.guests_label") }}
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
                                        {{ t("villas.calendar.loading") }}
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
                                {{ t("villas.calendar.hint") }}
                                <template v-if="villa.max_stay !== null">
                                    {{
                                        t("villas.calendar.min_stay", {
                                            min: villa.min_stay,
                                        })
                                    }}
                                    ·
                                    {{
                                        t("villas.calendar.max_stay", {
                                            max: villa.max_stay,
                                        })
                                    }}
                                </template>
                                <template v-else>
                                    {{
                                        t("villas.calendar.min_stay", {
                                            min: villa.min_stay,
                                        })
                                    }}
                                </template>
                            </p>
                        </section>
                    </div>

                    <aside
                        class="lg:sticky lg:top-24 lg:self-start"
                        :aria-label="t('villas.book.heading')"
                    >
                        <div class="space-y-5">
                            <h2
                                class="flex items-center gap-3 font-display text-3xl text-ink"
                            >
                                <CalendarDays
                                    class="size-5 text-lagoon"
                                    aria-hidden="true"
                                />
                                {{ t("villas.book.heading") }}
                            </h2>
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
                                {{ t("villas.price.loading") }}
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
                        {{ t("villas.price.total") }}
                        <span class="block font-display text-2xl text-ink">
                            {{
                                money.format(quoteData?.total ?? starting_price)
                            }}
                        </span>
                    </template>
                    <template v-else>
                        {{
                            t("villas.per_night", {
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
