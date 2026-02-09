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

<body
    class="font-sans antialiased bg-[#fafafa] dark:bg-gray-950 text-gray-900 dark:text-gray-100 selection:bg-indigo-100 selection:text-indigo-900">
    <!-- SDG Vertical Sidebar -->
    @livewire('public.sidebar')

    <div class="min-h-screen ml-20 transition-all duration-500">
        <!-- Global Performance Header -->
        <header
            class="sticky top-0 z-40 bg-white/60 dark:bg-gray-900/60 backdrop-blur-2xl border-b border-white/20 dark:border-gray-800/50 shadow-sm shadow-gray-200/20">
            <div class="max-w-7xls mx-auto px-8 h-20 flex items-center justify-between">
                <div class="flex flex-col">
                    <h1 class="text-xl font-black uppercase tracking-tighter text-gray-900 dark:text-gray-100">
                        {{ __('SDG Portal') }} <span
                            class="bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">Timor-Leste</span>
                    </h1>
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-[0.2em]">
                            {{ __('Decade of Action & Monitoring') }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-8">
                    <!-- Dynamic Global Score -->
                    <div
                        class="flex items-center gap-5 bg-white/80 dark:bg-gray-800/40 px-6 py-2.5 rounded-2xl border border-white/40 dark:border-gray-700/30 shadow-premium">
                        <div class="text-right">
                            <span
                                class="text-[8px] font-black uppercase text-gray-400 block leading-tight tracking-widest">{{ __('Global Index') }}</span>
                            <span
                                class="text-3xl font-black bg-gradient-to-br from-indigo-600 to-violet-700 bg-clip-text text-transparent leading-none tracking-tighter">{{ \App\Models\Sdg::getGlobalCompositeScore() }}</span>
                        </div>
                        <div class="h-8 w-[1px] bg-gray-200/50 dark:bg-gray-700/50"></div>
                        <div class="flex flex-col">
                            <span
                                class="text-[8px] font-black uppercase text-gray-400 block leading-tight tracking-widest">{{ __('Status') }}</span>
                            <span
                                class="text-[10px] font-black uppercase px-2 py-0.5 border rounded-md {{ \App\Models\Sdg::getGlobalPerformanceColorClass() }}">{{ \App\Models\Sdg::getGlobalPerformanceLabel() }}</span>
                        </div>
                    </div>

                    @auth
                        <div class="h-10 w-[1px] bg-gray-100 dark:bg-gray-800"></div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-bold">{{ Auth::user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
        <main class="p-6 lg:p-10">
            {{ $slot }}
        </main>
    </div>

    @stack('scripts')
</body>

</html>