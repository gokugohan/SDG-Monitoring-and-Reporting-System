<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SDG Monitoring & Reporting System') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-outfit text-gray-900 dark:text-gray-100 antialiased">
        <div class="flex min-h-screen">
            <!-- Form Column -->
            <div class="relative flex w-full flex-col justify-center bg-white px-6 py-12 dark:bg-gray-950 lg:w-1/2 lg:px-16">
                <button @click="darkMode = !darkMode" type="button"
                    class="absolute top-6 right-6 flex h-10 w-10 items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/5 dark:hover:text-gray-200 transition-colors cursor-pointer"
                    aria-label="{{ __('Toggle dark mode') }}">
                    <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                    <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </button>

                <div class="mx-auto w-full max-w-md">
                    <a href="/" class="mb-8 flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-500 text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </span>
                        <span class="text-lg font-semibold leading-tight text-gray-900 dark:text-white">
                            SDG <span class="text-brand-500">Monitor</span>
                        </span>
                    </a>

                    {{ $slot }}
                </div>
            </div>

            <!-- Brand Column -->
            <div class="relative hidden w-1/2 items-center justify-center overflow-hidden bg-brand-600 lg:flex">
                <div class="absolute inset-0 bg-gradient-to-br from-brand-500 via-brand-600 to-brand-800"></div>
                <svg class="absolute -right-24 -top-24 h-96 w-96 text-white/10" fill="currentColor" viewBox="0 0 200 200">
                    <path d="M45.7,-58.4C58.4,-49.6,67.4,-34.5,71.3,-17.9C75.2,-1.3,74,16.8,66.4,31.4C58.8,46,44.8,57.1,29.1,63.5C13.4,69.9,-4,71.6,-20.5,67.4C-37,63.2,-52.6,53.1,-62.6,38.7C-72.6,24.3,-77,5.6,-73.6,-11.3C-70.2,-28.2,-59,-43.3,-45,-52.2C-31,-61.1,-15.5,-63.8,0.8,-64.9C17.1,-66,34.1,-65.5,45.7,-58.4Z" transform="translate(100 100)" />
                </svg>
                <svg class="absolute -bottom-16 -left-16 h-72 w-72 text-white/10" fill="currentColor" viewBox="0 0 200 200">
                    <path d="M45.7,-58.4C58.4,-49.6,67.4,-34.5,71.3,-17.9C75.2,-1.3,74,16.8,66.4,31.4C58.8,46,44.8,57.1,29.1,63.5C13.4,69.9,-4,71.6,-20.5,67.4C-37,63.2,-52.6,53.1,-62.6,38.7C-72.6,24.3,-77,5.6,-73.6,-11.3C-70.2,-28.2,-59,-43.3,-45,-52.2C-31,-61.1,-15.5,-63.8,0.8,-64.9C17.1,-66,34.1,-65.5,45.7,-58.4Z" transform="translate(100 100)" />
                </svg>

                <div class="relative max-w-md px-12 text-center text-white">
                    <span class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10 backdrop-blur-sm">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </span>
                    <h2 class="mb-3 text-2xl font-semibold">{{ __('SDG Monitoring & Reporting System') }}</h2>
                    <p class="text-sm leading-relaxed text-brand-100">
                        {{ __('Manage indicator data, review submissions, and track national progress toward the 2030 Agenda — all in one place.') }}
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>
