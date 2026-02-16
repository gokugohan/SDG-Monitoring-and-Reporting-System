<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="font-sans antialiased bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100">
    <!-- SDG Vertical Sidebar -->
    @livewire('public.sidebar')

    <div class="min-h-screen ml-20 transition-all duration-500">
        <!-- Header -->
        <header class="sticky top-0 z-40 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
                <div class="flex flex-col">
                    <h1 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                        {{ __('SDG Portal') }} <span class="text-indigo-600 dark:text-indigo-400">Timor-Leste</span>
                    </h1>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        {{ __('Decade of Action & Monitoring') }}
                    </p>
                </div>

                <div class="flex items-center gap-6">
                    <!-- Global Score -->
                    <div class="flex items-center gap-4 bg-gray-50 dark:bg-gray-800 px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-700">
                        <div class="text-right">
                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400 block">{{ __('Global Index') }}</span>
                            <span class="text-2xl font-semibold text-indigo-600 dark:text-indigo-400 leading-none tabular-nums">{{ \App\Models\Sdg::getGlobalCompositeScore() }}</span>
                        </div>
                        <div class="h-8 w-px bg-gray-200 dark:bg-gray-700"></div>
                        <div class="flex flex-col">
                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400 block">{{ __('Status') }}</span>
                            <span class="text-xs font-medium px-2 py-0.5 border rounded-md {{ \App\Models\Sdg::getGlobalPerformanceColorClass() }}">{{ \App\Models\Sdg::getGlobalPerformanceLabel() }}</span>
                        </div>
                    </div>

                    @auth
                        <div class="h-8 w-px bg-gray-200 dark:bg-gray-700"></div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition rounded-lg hover:bg-red-50 dark:hover:bg-red-950/30">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-6 lg:p-8">
            {{ $slot }}
        </main>
    </div>

    @stack('scripts')
</body>

</html>
