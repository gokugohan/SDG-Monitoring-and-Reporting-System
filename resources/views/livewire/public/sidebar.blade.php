<div
    class="fixed left-0 top-0 h-full w-20 bg-white dark:bg-gray-950 border-r border-gray-200 dark:border-gray-800 flex flex-col items-center py-6 z-50">
    <!-- Brand / Home -->
    <a href="{{ route('home') }}" wire:navigate
        class="mb-8 p-3 bg-indigo-600 rounded-2xl shadow-lg shadow-indigo-200 dark:shadow-none hover:scale-110 transition group relative">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
        </svg>
        <span
            class="absolute left-full ml-4 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">{{ __('Home') }}</span>
    </a>

    <!-- SDG Icon List (Scrollable) -->
    <div class="flex-1 overflow-y-auto no-scrollbar py-2 px-3 w-full flex flex-col items-center gap-3">
        @foreach($sdgs as $sdg)
            <a href="{{ route('public.sdgs.detail', $sdg->id) }}" wire:navigate
                class="group relative w-12 h-12 flex items-center justify-center rounded-xl transition-all duration-300 hover:scale-110 {{ request()->is('sdgs/' . $sdg->id) ? 'shadow-lg ring-2 ring-offset-2 ring-gray-200 dark:ring-gray-700 scale-105' : 'opacity-80 hover:opacity-100' }}">
                <img src="{{ asset('assets/images/sdgs/sdg-' . $sdg->number . '.png') }}" alt="{{ $sdg->title }}"
                    class="w-full h-full object-cover rounded-xl transform transition-transform group-hover:scale-105">

                <!-- Tooltip Label -->
                <div
                    class="absolute left-full ml-4 px-3 py-2 bg-gray-900 dark:bg-gray-800 text-white text-[10px] font-bold uppercase tracking-wider rounded-lg opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap shadow-xl transform group-hover:translate-x-1 pointer-events-none z-[60]">
                    {{ $sdg->title }}
                    <div
                        class="absolute right-full top-1/2 -translate-y-1/2 border-[6px] border-transparent border-r-gray-900 dark:border-r-gray-800">
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <!-- Search Tool -->
    <a href="{{ route('public.search') }}" wire:navigate
        class="mt-4 p-4 text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition group relative">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <span
            class="absolute left-full ml-4 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">{{ __('Global Search') }}</span>
    </a>

    <!-- Map Tool -->
    <a href="{{ route('public.map') }}" wire:navigate
        class="p-4 text-gray-500 hover:text-emerald-600 dark:text-gray-400 dark:hover:text-emerald-400 transition group relative">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
        </svg>
        <span
            class="absolute left-full ml-4 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">{{ __('Interactive Map') }}</span>
    </a>

    <!-- Language Selector -->
    <div class="mt-4 flex flex-col items-center gap-2">
        <a href="{{ route('locale.switch', 'pt') }}"
            class="w-10 h-10 flex items-center justify-center rounded-xl transition-all duration-300 hover:scale-110 {{ app()->getLocale() === 'pt' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'bg-gray-50 dark:bg-gray-800 text-gray-500 hover:text-indigo-600' }} group relative">
            <span class="text-[10px] font-black">PT</span>
            <span
                class="absolute left-full ml-4 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">Português</span>
        </a>
        <a href="{{ route('locale.switch', 'en') }}"
            class="w-10 h-10 flex items-center justify-center rounded-xl transition-all duration-300 hover:scale-110 {{ app()->getLocale() === 'en' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'bg-gray-50 dark:bg-gray-800 text-gray-500 hover:text-indigo-600' }} group relative">
            <span class="text-[10px] font-black">EN</span>
            <span
                class="absolute left-full ml-4 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">English</span>
        </a>
    </div>

    <!-- User / Auth -->
    <div class="mt-auto py-6 border-t border-gray-100 dark:border-gray-800 w-full flex flex-col items-center gap-4">
        @auth
            <a href="{{ route('dashboard') }}" wire:navigate class="group relative">
                <div class="p-3 text-gray-400 hover:text-blue-500 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <span
                    class="absolute left-full ml-4 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">{{ __('Dashboard') }}</span>
            </a>
        @else
            <a href="{{ route('login') }}" wire:navigate class="group relative">
                <div class="p-3 text-gray-400 hover:text-blue-500 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                </div>
                <span
                    class="absolute left-full ml-4 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">{{ __('Login') }}</span>
            </a>
        @endauth
    </div>
</div>