<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SDG Monitoring & Reporting System') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=lexend:500,600,700|source-sans-3:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="font-sans antialiased bg-ink-50 dark:bg-ink-950 text-ink-900 dark:text-ink-100">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-lg focus:bg-ink-900 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        {{ __('Skip to main content') }}
    </a>

    <div class="flex min-h-screen flex-col" x-data="{ mobileNavOpen: false }">
        <header class="sticky top-0 z-40">
            <!-- Identity Strip -->
            <div class="bg-ink-900 text-ink-300">
                <div class="mx-auto flex max-w-screen-2xl items-center justify-between gap-4 px-4 py-1.5 text-xs sm:px-6 lg:px-8">
                    <p class="truncate">{{ __('Democratic Republic of Timor-Leste') }} &middot; {{ __('Official SDG Data Portal') }}</p>
                    <div class="flex shrink-0 items-center gap-3">
                        <div class="flex items-center gap-1" role="group" aria-label="{{ __('Language') }}">
                            <a href="{{ route('locale.switch', 'pt') }}"
                                class="rounded px-1.5 py-0.5 font-semibold transition-colors {{ app()->getLocale() === 'pt' ? 'bg-white/15 text-white' : 'text-ink-400 hover:text-white' }}">PT</a>
                            <a href="{{ route('locale.switch', 'en') }}"
                                class="rounded px-1.5 py-0.5 font-semibold transition-colors {{ app()->getLocale() === 'en' ? 'bg-white/15 text-white' : 'text-ink-400 hover:text-white' }}">EN</a>
                        </div>
                        <span class="hidden h-3 w-px bg-white/15 sm:block"></span>
                        @auth
                            @php
                                $consoleUrl = Auth::user()->isAdmin()
                                    ? route('console.dashboard')
                                    : (Auth::user()->isContributor() ? route('contributor.dashboard') : route('home'));
                            @endphp
                            <a href="{{ $consoleUrl }}" wire:navigate class="hidden font-medium text-ink-300 hover:text-white transition-colors sm:inline">{{ __('Dashboard') }}</a>
                            <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline">
                                @csrf
                                <button type="submit" class="font-medium text-ink-300 hover:text-white transition-colors cursor-pointer">{{ __('Sign out') }}</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" wire:navigate class="font-medium text-ink-300 hover:text-white transition-colors">{{ __('Contributor Login') }}</a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Main Header -->
            <div class="border-b border-ink-200 bg-white/95 backdrop-blur dark:border-ink-800 dark:bg-ink-900/95">
                <div class="mx-auto flex max-w-screen-2xl items-center gap-4 px-4 py-3 sm:px-6 lg:px-8">
                    <a href="{{ route('home') }}" wire:navigate class="flex shrink-0 items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-ink-900 text-white dark:bg-accent-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </span>
                        <span class="hidden flex-col leading-tight sm:flex">
                            <span class="font-heading text-base font-semibold text-ink-900 dark:text-white">{{ __('SDG Monitor') }}</span>
                            <span class="text-xs text-ink-500 dark:text-ink-400">{{ __('Timor-Leste') }}</span>
                        </span>
                    </a>

                    <nav class="ml-2 hidden items-center gap-1 lg:flex" aria-label="{{ __('Primary') }}">
                        <a href="{{ route('home') }}" wire:navigate
                            class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('home') ? 'bg-ink-100 text-ink-900 dark:bg-white/10 dark:text-white' : 'text-ink-600 hover:bg-ink-50 hover:text-ink-900 dark:text-ink-300 dark:hover:bg-white/5 dark:hover:text-white' }}">
                            {{ __('Overview') }}
                        </a>
                        <a href="{{ route('public.map') }}" wire:navigate
                            class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('public.map') ? 'bg-ink-100 text-ink-900 dark:bg-white/10 dark:text-white' : 'text-ink-600 hover:bg-ink-50 hover:text-ink-900 dark:text-ink-300 dark:hover:bg-white/5 dark:hover:text-white' }}">
                            {{ __('Interactive Map') }}
                        </a>
                        <a href="{{ route('public.search') }}" wire:navigate
                            class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('public.search') ? 'bg-ink-100 text-ink-900 dark:bg-white/10 dark:text-white' : 'text-ink-600 hover:bg-ink-50 hover:text-ink-900 dark:text-ink-300 dark:hover:bg-white/5 dark:hover:text-white' }}">
                            {{ __('Search Indicators') }}
                        </a>
                    </nav>

                    <div class="ml-auto flex items-center gap-2 sm:gap-4">
                        <!-- Global Score Chip -->
                        <div class="hidden items-center gap-3 rounded-lg border border-ink-200 bg-ink-50 px-3 py-1.5 dark:border-ink-700 dark:bg-ink-800 md:flex">
                            <div class="text-right leading-tight">
                                <span class="block text-[10px] font-medium uppercase tracking-wide text-ink-500 dark:text-ink-400">{{ __('National Index') }}</span>
                                <span class="block text-lg font-semibold tabular-nums text-accent-700 dark:text-accent-400">{{ \App\Models\Sdg::getGlobalCompositeScore() }}</span>
                            </div>
                            <span class="h-7 w-px bg-ink-200 dark:bg-ink-700"></span>
                            <span class="rounded-md border px-2 py-0.5 text-xs font-medium {{ \App\Models\Sdg::getGlobalPerformanceColorClass() }}">
                                {{ \App\Models\Sdg::getGlobalPerformanceLabel() }}
                            </span>
                        </div>

                        <!-- Dark Mode Toggle -->
                        <button @click="darkMode = !darkMode"
                            class="flex h-10 w-10 items-center justify-center rounded-lg text-ink-500 transition-colors hover:bg-ink-100 hover:text-ink-700 dark:text-ink-400 dark:hover:bg-white/10 dark:hover:text-white cursor-pointer"
                            aria-label="{{ __('Toggle dark mode') }}">
                            <svg x-show="!darkMode" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                            <svg x-show="darkMode" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </button>

                        <!-- Mobile Nav Toggle -->
                        <button @click="mobileNavOpen = !mobileNavOpen"
                            class="flex h-10 w-10 items-center justify-center rounded-lg text-ink-500 transition-colors hover:bg-ink-100 dark:text-ink-400 dark:hover:bg-white/10 lg:hidden cursor-pointer"
                            :aria-expanded="mobileNavOpen" aria-label="{{ __('Toggle navigation menu') }}">
                            <svg x-show="!mobileNavOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <svg x-show="mobileNavOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Mobile Nav Panel -->
                <nav x-show="mobileNavOpen" x-cloak
                    x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                    class="border-t border-ink-200 bg-white px-4 py-3 dark:border-ink-800 dark:bg-ink-900 lg:hidden" aria-label="{{ __('Primary') }}">
                    <div class="flex flex-col gap-1">
                        <a href="{{ route('home') }}" wire:navigate class="rounded-lg px-3 py-2 text-sm font-medium text-ink-600 hover:bg-ink-50 dark:text-ink-300 dark:hover:bg-white/5">{{ __('Overview') }}</a>
                        <a href="{{ route('public.map') }}" wire:navigate class="rounded-lg px-3 py-2 text-sm font-medium text-ink-600 hover:bg-ink-50 dark:text-ink-300 dark:hover:bg-white/5">{{ __('Interactive Map') }}</a>
                        <a href="{{ route('public.search') }}" wire:navigate class="rounded-lg px-3 py-2 text-sm font-medium text-ink-600 hover:bg-ink-50 dark:text-ink-300 dark:hover:bg-white/5">{{ __('Search Indicators') }}</a>
                    </div>
                </nav>
            </div>

            <!-- Goal Quick-Nav Strip -->
            @livewire('public.sidebar')
        </header>

        <!-- Page Content -->
        <main id="main-content" class="flex-1">
            <div class="mx-auto max-w-screen-2xl p-4 sm:p-6 lg:p-8">
                {{ $slot }}
            </div>
        </main>

        <!-- Footer -->
        <footer class="border-t border-ink-200 bg-white dark:border-ink-800 dark:bg-ink-900">
            <div class="mx-auto grid max-w-screen-2xl gap-8 px-4 py-10 sm:px-6 lg:grid-cols-3 lg:px-8">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-ink-900 text-white dark:bg-accent-600">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </span>
                        <span class="font-heading text-sm font-semibold text-ink-900 dark:text-white">{{ __('SDG Monitor') }} &middot; {{ __('Timor-Leste') }}</span>
                    </div>
                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-ink-500 dark:text-ink-400">
                        {{ __('Tracking national progress toward the 2030 Agenda through open, verified indicator data across all 17 Sustainable Development Goals.') }}
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-ink-400 dark:text-ink-500">{{ __('Explore') }}</h3>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" wire:navigate class="text-ink-600 hover:text-accent-700 dark:text-ink-300 dark:hover:text-accent-400">{{ __('National Overview') }}</a></li>
                        <li><a href="{{ route('public.map') }}" wire:navigate class="text-ink-600 hover:text-accent-700 dark:text-ink-300 dark:hover:text-accent-400">{{ __('Interactive Map') }}</a></li>
                        <li><a href="{{ route('public.search') }}" wire:navigate class="text-ink-600 hover:text-accent-700 dark:text-ink-300 dark:hover:text-accent-400">{{ __('Search Indicators') }}</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-ink-400 dark:text-ink-500">{{ __('Data & Methodology') }}</h3>
                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-ink-500 dark:text-ink-400">
                        {{ __('Performance classifications follow the Global SDSN standardized scoring methodology. Data is contributed and verified by partner organizations.') }}
                    </p>
                    @guest
                        <a href="{{ route('login') }}" wire:navigate class="mt-3 inline-flex items-center gap-1.5 text-sm font-medium text-accent-700 hover:text-accent-800 dark:text-accent-400 dark:hover:text-accent-300">
                            {{ __('Contributor login') }}
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    @endguest
                </div>
            </div>

            <div class="border-t border-ink-200 dark:border-ink-800">
                <div class="mx-auto max-w-screen-2xl px-4 py-4 text-xs text-ink-400 sm:px-6 lg:px-8">
                    &copy; {{ now()->year }} {{ __('Government of Timor-Leste. All rights reserved.') }}
                </div>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>

</html>
