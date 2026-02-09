<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel Management') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link
        href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800|outfit:400,500,600,700,800&display=swap"
        rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
    @stack('styles')
</head>

<body
    class="font-sans antialiased bg-[#fdfdfd] dark:bg-gray-950 text-gray-900 dark:text-gray-100 selection:bg-indigo-100">
    <div class="flex min-h-screen">
        <!-- Dashboard Sidebar -->
        @if(Auth::user()->isAdmin())
            @include('layouts.parts.admin-sidebar')
        @elseif(Auth::user()->isContributor())
            @include('layouts.parts.contributor-sidebar')
        @endif

        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Dashboard Top Bar -->
            <header
                class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl border-b border-gray-100/80 dark:border-gray-800/50 h-16 flex items-center justify-between px-10 z-30 shadow-sm shadow-gray-200/20">
                <div class="flex items-center gap-5">
                    <h2 class="text-[10px] font-black uppercase tracking-[0.25em] text-gray-400">
                        {{ Auth::user()->role === 'admin' ? 'Administration' : 'Data Contribution' }}
                    </h2>
                    <div class="h-4 w-[1px] bg-gray-200 dark:bg-gray-700"></div>
                    <a href="{{ route('home') }}"
                        class="text-[11px] font-black uppercase tracking-widest text-indigo-600 hover:text-indigo-700 transition-colors flex items-center gap-2">
                        Public Portal
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>

                <div class="flex items-center gap-8">
                    <div class="flex flex-col text-right">
                        <span
                            class="text-xs font-black text-gray-900 dark:text-gray-100 tracking-tight">{{ Auth::user()->name }}</span>
                        <span
                            class="text-[9px] font-bold text-indigo-500/80 uppercase tracking-widest">{{ Auth::user()->organization->name ?? 'System Staff' }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="p-2.5 bg-gray-50/50 dark:bg-gray-800/50 rounded-xl text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 transition-all border border-gray-100/50 dark:border-gray-700/30">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto p-8 no-scrollbar">
                {{ $slot }}
            </main>
        </div>
    </div>

    @stack('scripts')
</body>

</html>