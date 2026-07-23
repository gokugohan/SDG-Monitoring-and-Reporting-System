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
    <style>[x-cloak] { display: none !important; }</style>
    @stack('styles')
</head>

<body class="font-outfit antialiased bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100"
    x-data="{
        sidebarExpanded: localStorage.getItem('sidebarExpanded') !== 'false',
        mobileSidebarOpen: false,
    }"
    x-init="$watch('sidebarExpanded', val => localStorage.setItem('sidebarExpanded', val))">

    <!-- Dashboard Sidebar -->
    @if(Auth::user()->isAdmin())
        @include('layouts.parts.admin-sidebar')
    @elseif(Auth::user()->isContributor())
        @include('layouts.parts.contributor-sidebar')
    @endif

    <!-- Mobile Backdrop -->
    <div x-show="mobileSidebarOpen" x-cloak @click="mobileSidebarOpen = false"
        x-transition:enter="transition-opacity ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-40 bg-gray-900/50 lg:hidden"></div>

    <div class="flex min-h-screen flex-col transition-all duration-300 ease-in-out"
        :class="sidebarExpanded ? 'lg:ml-[290px]' : 'lg:ml-[90px]'">
        <!-- Top Bar -->
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-gray-200 bg-white px-4 dark:border-gray-800 dark:bg-gray-900 sm:px-6">
            <div class="flex items-center gap-3">
                <!-- Mobile menu toggle -->
                <button @click="mobileSidebarOpen = true" type="button"
                    class="flex h-10 w-10 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5 lg:hidden cursor-pointer"
                    aria-label="{{ __('Open sidebar') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <!-- Desktop collapse toggle -->
                <button @click="sidebarExpanded = !sidebarExpanded" type="button"
                    class="hidden h-10 w-10 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5 lg:flex cursor-pointer"
                    aria-label="{{ __('Toggle sidebar') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                    </svg>
                </button>

                <div class="hidden h-6 w-px bg-gray-200 dark:bg-gray-800 md:block"></div>
                <span class="hidden text-sm font-medium text-gray-500 dark:text-gray-400 md:inline">
                    {{ Auth::user()->role === 'admin' ? __('Administration') : __('Data Contribution') }}
                </span>
            </div>

            <!-- Search -->
            <div class="hidden max-w-md flex-1 md:block">
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" placeholder="{{ __('Search or type a command...') }}"
                        class="w-full rounded-lg border border-gray-200 bg-gray-50 py-2.5 pl-10 pr-14 text-sm text-gray-700 placeholder:text-gray-400 focus:border-brand-300 focus:bg-white focus:ring-2 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-white/5 dark:text-gray-200 dark:focus:bg-gray-900">
                    <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center gap-0.5 text-xs font-medium text-gray-400">
                        <kbd class="rounded border border-gray-200 bg-white px-1.5 py-0.5 dark:border-gray-700 dark:bg-white/5">&#8984;K</kbd>
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-1 sm:gap-2">
                <a href="{{ route('home') }}"
                    class="hidden items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-brand-600 transition-colors hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-white/5 sm:flex cursor-pointer">
                    {{ __('Public Portal') }}
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>

                <!-- Dark Mode Toggle -->
                <button @click="darkMode = !darkMode" type="button"
                    class="flex h-10 w-10 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5 cursor-pointer" aria-label="{{ __('Toggle dark mode') }}">
                    <svg x-show="!darkMode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                    <svg x-show="darkMode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </button>

                <livewire:shared.notification-bell />

                <div class="mx-1 hidden h-6 w-px bg-gray-200 dark:bg-gray-800 sm:block"></div>

                <!-- User menu -->
                <div class="relative" x-data="{ userMenuOpen: false }">
                    <button @click="userMenuOpen = !userMenuOpen" @click.outside="userMenuOpen = false" type="button"
                        class="flex items-center gap-2.5 rounded-lg py-1.5 pl-1.5 pr-2 hover:bg-gray-100 dark:hover:bg-white/5 cursor-pointer">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-500 text-xs font-semibold text-white">
                            {{ collect(explode(' ', Auth::user()->name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}
                        </span>
                        <span class="hidden flex-col text-left sm:flex">
                            <span class="text-sm font-medium leading-tight text-gray-900 dark:text-gray-100">{{ Auth::user()->name }}</span>
                            <span class="text-xs leading-tight text-gray-400">{{ Auth::user()->organization->name ?? __('System Staff') }}</span>
                        </span>
                        <svg class="hidden h-4 w-4 text-gray-400 sm:block" :class="userMenuOpen && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="userMenuOpen" x-cloak
                        x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 z-40 mt-2 w-56 origin-top-right rounded-xl border border-gray-200 bg-white p-1.5 shadow-lg dark:border-gray-700 dark:bg-gray-900">
                        <div class="px-3 py-2">
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ Auth::user()->name }}</p>
                            <p class="truncate text-xs text-gray-400">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="my-1 h-px bg-gray-100 dark:bg-gray-800"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium text-error-600 hover:bg-error-50 dark:text-error-400 dark:hover:bg-error-500/10">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                </svg>
                                {{ __('Sign out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto">
            <div class="mx-auto max-w-screen-2xl p-4 md:p-6">
                {{ $slot }}
            </div>
        </main>
    </div>

    @stack('scripts')
</body>

</html>
