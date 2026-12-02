<script setup lang="ts">
import {
    computed,
    nextTick,
    onBeforeUnmount,
    onMounted,
    ref,
    watch,
} from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { Menu } from '@lucide/vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import {
    Sheet,
    SheetContent,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import { localeFrom } from '@/lib/locale';
import { home } from '@/routes';
import type {
    PublicNavigation,
    PublicSettings,
    PublicSite,
} from '@/types/public';

const { t } = useI18n();
const page = usePage();
const locale = computed(() => localeFrom(page.props.locale));
const site = computed(() => page.props.site as PublicSite);
const settings = computed(() => page.props.settings as PublicSettings);
const navigation = computed(
    () => page.props.navigation as PublicNavigation | undefined,
);
const homeUrl = computed(() => home({ locale: locale.value }).url);
const ctaHref = computed(() => navigation.value?.cta_href ?? undefined);
const overlapsHero = computed(() => page.props.overlapsHero === true);

const isTop = ref(true);
const topMarker = ref<HTMLElement | null>(null);
const menuOpen = ref(false);
let topObserver: IntersectionObserver | undefined;

onMounted(() => {
    if (!overlapsHero.value) {
        return;
    }

    if (!('IntersectionObserver' in window)) {
        isTop.value = false;

        return;
    }

    topObserver = new IntersectionObserver((entries) => {
        isTop.value = entries.some((entry) => entry.isIntersecting);
    });

    if (topMarker.value) {
        topObserver.observe(topMarker.value);
    }
});

watch(overlapsHero, (value) => {
    if (value) {
        return;
    }

    topObserver?.disconnect();
    topObserver = undefined;
    isTop.value = true;
});

watch(
    () => page.url,
    () => {
        menuOpen.value = false;
    },
);

onBeforeUnmount(() => topObserver?.disconnect());

const transparent = computed(
    () => overlapsHero.value && isTop.value && !menuOpen.value,
);
const whatsappUrl = computed(() => {
    const number = settings.value.whatsapp_number.replace(/\D/g, '');

    return number ? `https://wa.me/${number}` : '';
});

function closeSheetAnchor(event: MouseEvent): void {
    if (!ctaHref.value?.startsWith('#')) {
        menuOpen.value = false;

        return;
    }

    event.preventDefault();
    void followAnchor(ctaHref.value);
}

async function followAnchor(href: string): Promise<void> {
    menuOpen.value = false;

    await nextTick();

    const target = document.getElementById(href.slice(1));

    if (!target) {
        return;
    }

    target.scrollIntoView({
        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches
            ? 'auto'
            : 'smooth',
        block: 'start',
    });
}
</script>

<template>
    <div class="relative min-h-svh bg-sand text-ink">
        <div
            ref="topMarker"
            aria-hidden="true"
            class="pointer-events-none absolute top-0 h-1 w-full"
        ></div>

        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-input focus:bg-white focus:px-4 focus:py-3 focus:text-sm focus:font-semibold focus:text-ink focus:shadow-lg"
        >
            {{ t('public.skip_to_content') }}
        </a>

        <header
            :class="[
                'fixed inset-x-0 top-0 z-40 border-b transition-colors duration-200',
                transparent
                    ? 'border-transparent bg-transparent text-white'
                    : 'border-dune bg-sand text-ink',
            ]"
        >
            <div
                class="mx-auto flex min-h-18 w-full max-w-7xl items-center justify-between gap-3 px-4 sm:gap-6 sm:px-8"
            >
                <Link
                    :href="homeUrl"
                    class="max-w-[48vw] min-w-0 truncate font-display text-2xl leading-none tracking-tight sm:max-w-xs"
                >
                    {{ site.name }}
                </Link>

                <nav
                    class="hidden min-w-0 flex-1 items-center justify-center gap-3 md:flex lg:gap-6"
                    :aria-label="t('common.navigation_menu')"
                >
                    <Link
                        v-for="item in navigation?.pages ?? []"
                        :key="item.key"
                        :href="item.href"
                        class="inline-flex min-h-11 items-center text-sm font-medium whitespace-nowrap underline-offset-4 opacity-85 hover:underline hover:opacity-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current"
                    >
                        {{ t(`public.nav.${item.key}`) }}
                    </Link>
                </nav>

                <div
                    class="hidden shrink-0 items-center gap-3 md:flex lg:gap-5"
                >
                    <LanguageSwitcher />
                    <Link
                        v-if="ctaHref?.startsWith('/')"
                        :href="ctaHref"
                        class="inline-flex min-h-11 items-center justify-center rounded-full bg-clay-dark px-5 text-sm font-semibold text-white transition-colors hover:bg-clay focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                    >
                        {{ t('public.book_now') }}
                    </Link>
                    <a
                        v-else-if="ctaHref"
                        :href="ctaHref"
                        class="inline-flex min-h-11 items-center justify-center rounded-full bg-clay-dark px-5 text-sm font-semibold text-white transition-colors hover:bg-clay focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                    >
                        {{ t('public.book_now') }}
                    </a>
                </div>

                <Sheet v-model:open="menuOpen">
                    <SheetTrigger as-child>
                        <button
                            type="button"
                            class="inline-flex size-11 shrink-0 items-center justify-center rounded-input transition-colors hover:bg-current/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current md:hidden"
                            :aria-label="t('public.open_menu')"
                        >
                            <Menu class="size-6" aria-hidden="true" />
                        </button>
                    </SheetTrigger>

                    <SheetContent
                        side="right"
                        class="w-[min(20rem,calc(100vw-1rem))] bg-sand p-0 text-ink"
                    >
                        <div
                            class="flex h-full flex-col gap-6 overflow-y-auto p-5 pt-12"
                        >
                            <SheetTitle
                                class="truncate font-display text-xl text-ink"
                            >
                                {{ site.name }}
                            </SheetTitle>

                            <nav
                                class="flex flex-col gap-1"
                                :aria-label="t('common.navigation_menu')"
                            >
                                <Link
                                    v-for="item in navigation?.pages ?? []"
                                    :key="item.key"
                                    :href="item.href"
                                    class="flex min-h-11 items-center rounded-input px-3 text-base font-medium text-ink hover:bg-dune/60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                                >
                                    {{ t(`public.nav.${item.key}`) }}
                                </Link>
                            </nav>

                            <div
                                class="mt-auto flex flex-col items-start gap-4"
                            >
                                <LanguageSwitcher />
                                <Link
                                    v-if="ctaHref?.startsWith('/')"
                                    :href="ctaHref"
                                    class="inline-flex min-h-11 w-full items-center justify-center rounded-full bg-clay-dark px-5 text-sm font-semibold text-white hover:bg-clay focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                                    @click="menuOpen = false"
                                >
                                    {{ t('public.book_now') }}
                                </Link>
                                <a
                                    v-else-if="ctaHref"
                                    :href="ctaHref"
                                    class="inline-flex min-h-11 w-full items-center justify-center rounded-full bg-clay-dark px-5 text-sm font-semibold text-white hover:bg-clay focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                                    @click="closeSheetAnchor"
                                >
                                    {{ t('public.book_now') }}
                                </a>
                            </div>
                        </div>
                    </SheetContent>
                </Sheet>
            </div>
        </header>

        <main id="main-content" :class="overlapsHero ? '' : 'pt-[4.5rem]'">
            <slot />
        </main>

        <footer class="bg-ink text-sand">
            <div
                class="mx-auto grid w-full max-w-7xl gap-10 px-5 py-12 sm:px-8 md:grid-cols-[1.2fr_1fr_1fr]"
            >
                <div class="space-y-3">
                    <p class="font-display text-3xl">
                        {{ site.name }}
                    </p>
                    <p class="max-w-md text-sm leading-7 text-sand/75">
                        {{ site.tagline }}
                    </p>
                </div>

                <div class="space-y-3 text-sm text-sand/75">
                    <p class="font-semibold text-sand">
                        {{ t('public.contact') }}
                    </p>
                    <a
                        v-if="site.phone"
                        :href="`tel:${site.phone}`"
                        class="block min-h-11 py-2 hover:text-white"
                    >
                        {{ site.phone }}
                    </a>
                    <a
                        v-if="site.email"
                        :href="`mailto:${site.email}`"
                        class="block min-h-11 py-2 hover:text-white"
                    >
                        {{ site.email }}
                    </a>
                    <a
                        v-if="whatsappUrl"
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="block min-h-11 py-2 hover:text-white"
                    >
                        {{ t('public.book_whatsapp') }}
                    </a>
                    <p v-if="site.address" class="max-w-xs leading-7">
                        {{ site.address }}
                    </p>
                </div>

                <div class="space-y-3 text-sm text-sand/75">
                    <p class="font-semibold text-sand">
                        {{ t('public.follow') }}
                    </p>
                    <a
                        v-if="settings.instagram_url"
                        :href="settings.instagram_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="block min-h-11 py-2 hover:text-white"
                    >
                        {{ t('public.instagram') }}
                    </a>
                    <a
                        v-if="settings.facebook_url"
                        :href="settings.facebook_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="block min-h-11 py-2 hover:text-white"
                    >
                        {{ t('public.facebook') }}
                    </a>
                    <a
                        v-if="settings.tiktok_url"
                        :href="settings.tiktok_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="block min-h-11 py-2 hover:text-white"
                    >
                        {{ t('public.tiktok') }}
                    </a>
                </div>
            </div>
        </footer>
    </div>
</template>
