<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        @php
            $currentLocale = app()->getLocale();
            $segments = request()->segments();

            if (isset($segments[0]) && array_key_exists($segments[0], config('locales'))) {
                array_shift($segments);
            }

            $localizedUrl = fn (string $locale) => url('/'.$locale.(count($segments) > 0 ? '/'.implode('/', $segments) : ''));
        @endphp

        @foreach (array_keys(config('locales')) as $supportedLocale)
            <link rel="alternate" hreflang="{{ $supportedLocale }}" href="{{ $localizedUrl($supportedLocale) }}">
        @endforeach
        <link rel="alternate" hreflang="x-default" href="{{ $localizedUrl(config('app.locale')) }}">

        @if (\App\Support\PublicCanonical::noIndex(request()))
            <meta name="robots" content="noindex,nofollow">
        @else
            <link rel="canonical" href="{{ \App\Support\PublicCanonical::for(request(), $currentLocale) }}">
        @endif

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        {{-- Inline style to set the HTML background color based on our theme in app.css --}}
        <style>
            html {
                background-color: #faf6ef;
            }

            html.dark {
                background-color: #2b2622;
            }
        </style>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        <x-inertia::head>
            <title>{{ config('app.name') }}</title>
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>
