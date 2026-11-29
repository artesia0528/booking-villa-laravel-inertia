import { createInertiaApp, router } from '@inertiajs/vue3';
import { createI18n } from 'vue-i18n';
import en from '@/locales/en.json';
import id from '@/locales/id.json';
import { initializeTheme } from '@/composables/useAppearance';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { initializeFlashToast } from '@/lib/flashToast';
import { setUrlDefaults } from '@/wayfinder';

const appName = import.meta.env.VITE_APP_NAME || 'Villa';
const pathLocale = window.location.pathname.split('/')[1];
const initialLocale: 'id' | 'en' = ['id', 'en'].includes(pathLocale)
    ? (pathLocale as 'id' | 'en')
    : 'id';

const i18n = createI18n({
    legacy: false,
    globalInjection: true,
    locale: initialLocale,
    fallbackLocale: 'en',
    messages: { id, en },
});

setUrlDefaults(() => ({ locale: i18n.global.locale.value }));

router.on('navigate', (event) => {
    const requestedLocale = String(
        event.detail.page.props.locale ?? initialLocale,
    );
    const locale: 'id' | 'en' = requestedLocale === 'en' ? 'en' : 'id';

    if (locale !== i18n.global.locale.value) {
        i18n.global.locale.value = locale;

        if (typeof document !== 'undefined') {
            document.documentElement.lang = locale;
        }
    }
});

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
        switch (true) {
            case name === 'Welcome':
                return null;
            case name.startsWith('auth/'):
                return AuthLayout;
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];
            default:
                return AppLayout;
        }
    },
    withApp: (app, { page }) => {
        const requestedLocale = String(page.props.locale ?? initialLocale);
        const locale: 'id' | 'en' = requestedLocale === 'en' ? 'en' : 'id';

        i18n.global.locale.value = locale;

        if (typeof document !== 'undefined') {
            document.documentElement.lang = locale;
        }

        app.use(i18n);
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
