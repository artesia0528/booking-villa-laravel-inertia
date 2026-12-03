import { createInertiaApp, router } from '@inertiajs/vue3';
import { createI18n } from 'vue-i18n';
import en from '@/locales/en.json';
import id from '@/locales/id.json';
import { initializeTheme } from '@/composables/useAppearance';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { initializeFlashToast } from '@/lib/flashToast';
import { reveal } from '@/directives/reveal';
import { localeFrom } from '@/lib/locale';
import type { PublicSite } from '@/types/public';
import PublicLayout from '@/layouts/PublicLayout.vue';
import { setUrlDefaults } from '@/wayfinder';

const appName = import.meta.env.VITE_APP_NAME || 'Villa';
let siteName = appName;
const initialLocale = localeFrom(undefined);

const i18n = createI18n({
    legacy: false,
    globalInjection: true,
    locale: initialLocale,
    fallbackLocale: 'en',
    messages: { id, en },
});

setUrlDefaults(() => ({ locale: i18n.global.locale.value }));

router.on('navigate', (event) => {
    const locale = localeFrom(event.detail.page.props.locale ?? initialLocale);

    if (locale !== i18n.global.locale.value) {
        i18n.global.locale.value = locale;

        if (typeof document !== 'undefined') {
            document.documentElement.lang = locale;
        }
    }
});

void createInertiaApp({
    title: (title) => (title ? `${title} - ${siteName}` : siteName),
    layout: (name) => {
        switch (true) {
            case name === 'Welcome':
            case name.startsWith('Villas'):
                return PublicLayout;
            case name.startsWith('auth/'):
                return AuthLayout;
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];
            default:
                return AppLayout;
        }
    },
    withApp: (app, { page }) => {
        const locale = localeFrom(page.props.locale ?? initialLocale);
        const site = page.props.site as PublicSite | undefined;

        siteName = site?.name || appName;
        i18n.global.locale.value = locale;

        if (typeof document !== 'undefined') {
            document.documentElement.lang = locale;
        }

        app.use(i18n);
        app.directive('reveal', reveal);
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#2F6F73',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

// This will listen for flash toast data from the server...
initializeFlashToast();
