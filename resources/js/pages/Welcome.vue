<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import { dashboard, login, register } from '@/routes';
</script>

<template>
    <Head :title="$t('welcome.title')" />

    <div class="flex min-h-svh flex-col bg-sand text-ink">
        <header
            class="mx-auto flex w-full max-w-6xl items-center justify-between px-6 py-6"
        >
            <Link :href="login()" class="font-display text-xl font-medium">
                Villa
            </Link>

            <nav class="flex items-center gap-3">
                <LanguageSwitcher />
                <Link
                    v-if="$page.props.auth.user"
                    :href="dashboard()"
                    class="rounded-full border border-dune px-4 py-2 text-sm font-medium transition-colors hover:bg-dune"
                >
                    {{ $t('welcome.dashboard') }}
                </Link>
                <template v-else>
                    <Link
                        :href="login()"
                        class="rounded-full px-4 py-2 text-sm font-medium text-ink-soft transition-colors hover:text-ink"
                    >
                        {{ $t('welcome.login') }}
                    </Link>
                    <Link
                        :href="register()"
                        class="rounded-full bg-clay-dark px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-clay"
                    >
                        {{ $t('welcome.register') }}
                    </Link>
                </template>
            </nav>
        </header>

        <main
            class="mx-auto flex w-full max-w-6xl flex-1 items-center px-6 py-16 lg:py-24"
        >
            <div class="max-w-2xl space-y-6">
                <p
                    class="text-xs font-semibold tracking-[0.2em] text-lagoon uppercase"
                >
                    Villa
                </p>
                <h1
                    class="font-display text-4xl leading-tight font-medium sm:text-6xl"
                >
                    {{ $t('welcome.heading') }}
                </h1>
                <p class="text-lg text-ink-soft">
                    {{ $t('welcome.subtitle') }}
                </p>
                <p class="max-w-xl text-sm leading-relaxed text-ink-soft">
                    {{ $t('welcome.description') }}
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <Link
                        :href="register()"
                        class="rounded-md bg-clay-dark px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-clay"
                    >
                        {{ $t('welcome.register') }}
                    </Link>
                    <Link
                        :href="login()"
                        class="rounded-md border border-dune bg-white px-6 py-3 text-sm font-semibold text-ink transition-colors hover:border-clay"
                    >
                        {{ $t('welcome.login') }}
                    </Link>
                </div>
            </div>
        </main>
    </div>
</template>
