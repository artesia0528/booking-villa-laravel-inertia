<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { MotionConfig } from 'motion-v';
import { useI18n } from 'vue-i18n';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import { localeFrom } from '@/lib/locale';
import { home } from '@/routes';
import type { PublicSettings, PublicSite } from '@/types/public';

const { t } = useI18n();
const page = usePage();
const locale = computed(() => localeFrom(page.props.locale));
const site = computed(() => page.props.site as PublicSite);
const settings = computed(() => page.props.settings as PublicSettings);
const homeUrl = computed(() => home({ locale: locale.value }).url);
const whatsappUrl = computed(() => {
    const number = settings.value.whatsapp_number.replace(/\D/g, '');

    return number ? `https://wa.me/${number}` : '';
});
</script>

<template>
    <MotionConfig reduced-motion="user">
        <div class="min-h-svh bg-sand text-ink">
            <a
                href="#main-content"
                class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-input focus:bg-white focus:px-4 focus:py-3 focus:text-sm focus:font-semibold focus:text-ink focus:shadow-lg"
            >
                {{ t('public.skip_to_content') }}
            </a>

            <header class="border-b border-dune/80 bg-sand/95">
                <div
                    class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-5 py-4 sm:px-8"
                >
                    <Link
                        :href="homeUrl"
                        class="font-display text-2xl leading-none tracking-tight text-ink"
                    >
                        {{ site.name }}
                    </Link>

                    <nav
                        class="flex items-center gap-3"
                        :aria-label="t('common.navigation_menu')"
                    >
                        <LanguageSwitcher />
                        <a
                            v-if="whatsappUrl"
                            :href="whatsappUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-11 items-center rounded-input bg-clay-dark px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-clay focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lagoon"
                        >
                            {{ t('public.book_whatsapp') }}
                        </a>
                    </nav>
                </div>
            </header>

            <main id="main-content">
                <slot />
            </main>

            <footer class="border-t border-dune bg-dune/30">
                <div
                    class="mx-auto grid w-full max-w-7xl gap-10 px-5 py-12 sm:px-8 md:grid-cols-[1.2fr_1fr_1fr]"
                >
                    <div class="space-y-3">
                        <p class="font-display text-3xl text-ink">
                            {{ site.name }}
                        </p>
                        <p class="max-w-md text-sm leading-7 text-ink-soft">
                            {{ site.tagline }}
                        </p>
                    </div>

                    <div class="space-y-3 text-sm text-ink-soft">
                        <p class="font-semibold text-ink">
                            {{ t('public.contact') }}
                        </p>
                        <a
                            v-if="site.phone"
                            :href="`tel:${site.phone}`"
                            class="block hover:text-ink"
                        >
                            {{ site.phone }}
                        </a>
                        <a
                            v-if="site.email"
                            :href="`mailto:${site.email}`"
                            class="block hover:text-ink"
                        >
                            {{ site.email }}
                        </a>
                        <p v-if="site.address" class="max-w-xs leading-7">
                            {{ site.address }}
                        </p>
                    </div>

                    <div class="space-y-3 text-sm text-ink-soft">
                        <p class="font-semibold text-ink">
                            {{ t('public.follow') }}
                        </p>
                        <a
                            v-if="settings.instagram_url"
                            :href="settings.instagram_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="block hover:text-ink"
                        >
                            {{ t('public.instagram') }}
                        </a>
                        <a
                            v-if="settings.facebook_url"
                            :href="settings.facebook_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="block hover:text-ink"
                        >
                            {{ t('public.facebook') }}
                        </a>
                        <a
                            v-if="settings.tiktok_url"
                            :href="settings.tiktok_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="block hover:text-ink"
                        >
                            {{ t('public.tiktok') }}
                        </a>
                    </div>
                </div>
            </footer>
        </div>
    </MotionConfig>
</template>
