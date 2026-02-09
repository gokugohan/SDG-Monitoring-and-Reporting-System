<div>
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 uppercase tracking-tighter">{{ __('SDG Index') }} <span
                    class="text-indigo-600">{{ __('Goal Performance') }}</span></h2>
            <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mt-1">{{ __('Status of Sustainable Development Goals in Timor-Leste') }}</p>
        </div>

        {{-- View Mode Toggle --}}
        <div
            class="flex items-center gap-2 bg-white dark:bg-gray-900 rounded-full p-1.5 border border-gray-100 dark:border-gray-800 shadow-lg">
            <button wire:click="setViewMode('card')"
                class="px-5 py-2.5 rounded-full text-xs font-black uppercase tracking-widest transition-all duration-300 {{ $viewMode === 'card' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100' }}">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>{{ __('Cards') }}</span>
                </div>
            </button>
            <button wire:click="setViewMode('table')"
                class="px-5 py-2.5 rounded-full text-xs font-black uppercase tracking-widest transition-all duration-300 {{ $viewMode === 'table' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100' }}">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span>{{ __('Table') }}</span>
                </div>
            </button>
        </div>
    </div>

    @if($viewMode === 'table')
        {{-- Table View --}}
        <div class="glass-card overflow-hidden">
            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="border-b border-gray-100 dark:border-gray-800 bg-gray-50/30 dark:bg-gray-800/20 backdrop-blur-sm">
                            <th
                                class="px-8 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.2em] leading-none">
                                {{ __('Rank') }}</th>
                            <th
                                class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.2em] leading-none">
                                {{ __('Sustainable Development Goal') }}</th>
                            <th
                                class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.2em] text-center leading-none">
                                {{ __('Indicators') }}</th>
                            <th
                                class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.2em] leading-none">
                                {{ __('Composite Score') }}</th>
                            <th
                                class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.2em] leading-none">
                                {{ __('Classification') }}</th>
                            <th
                                class="px-8 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.2em] text-right leading-none">
                                {{ __('Analysis') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800/50">
                        @foreach ($sdgs as $index => $sdg)
                            <tr class="group hover:bg-indigo-50/30 dark:hover:bg-indigo-950/10 transition-all duration-500 animate-in fade-in slide-in-from-bottom-2 duration-700"
                                style="animation-delay: {{ $loop->index * 50 }}ms; animation-fill-mode: both;">
                                <!-- Goal Number & Icon -->
                                <td class="px-8 py-7">
                                    <div class="flex items-center gap-6">
                                        <span
                                            class="text-xl font-black text-gray-200 dark:text-gray-800 tabular-nums">#{{ $loop->iteration }}</span>
                                        <div class="relative group/icon">
                                            <div
                                                class="absolute -inset-2 bg-indigo-500/10 rounded-2xl scale-0 group-hover/icon:scale-100 transition-transform duration-500 backdrop-blur-sm">
                                            </div>
                                            <img src="{{ asset('assets/images/sdgs/sdg-' . $sdg->number . '.png') }}"
                                                alt="{{ $sdg->title }}"
                                                class="relative w-14 h-14 rounded-2xl shadow-xl shadow-gray-200/50 dark:shadow-none transform transition-all duration-500 group-hover:scale-110 group-hover:-rotate-3">
                                        </div>
                                    </div>
                                </td>

                                <!-- Title & Desc -->
                                <td class="px-6 py-7">
                                    <div class="max-w-xs">
                                        <h4
                                            class="text-sm font-black text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 transition-colors tracking-tight">
                                            {{ $sdg->title }}
                                        </h4>
                                        <p
                                            class="text-[11px] text-gray-400 line-clamp-1 mt-1 font-bold uppercase tracking-wide opacity-80 leading-relaxed">
                                            {{ $sdg->description }}
                                        </p>
                                    </div>
                                </td>

                                <!-- Indicators Count -->
                                <td class="px-6 py-7 text-center">
                                    <span
                                        class="px-4 py-1.5 bg-gray-50 dark:bg-gray-800/50 border border-gray-100 dark:border-gray-700 rounded-xl text-[10px] font-black text-gray-600 dark:text-gray-400 shadow-sm transition-all group-hover:bg-white dark:group-hover:bg-gray-800">{{ $sdg->indicators_count }}</span>
                                </td>

                                <!-- Score & Bar -->
                                <td class="px-6 py-7">
                                    <div class="flex flex-col gap-3 min-w-[220px]">
                                        <div class="flex justify-between items-end">
                                            <div class="flex items-baseline gap-1">
                                                <span
                                                    class="text-3xl font-black leading-none tracking-tighter {{ $sdg->performance_color_class === 'bg-sdg-major' ? 'text-red-500' : ($sdg->performance_color_class === 'bg-sdg-significant' ? 'text-orange-500' : ($sdg->performance_color_class === 'bg-sdg-challenges' ? 'text-amber-500' : 'text-emerald-600')) }}">
                                                    {{ round($sdg->composite_score) }}
                                                </span>
                                                <span class="text-[10px] font-black text-gray-400 opacity-50">/100</span>
                                            </div>
                                            <span class="text-[8px] font-black uppercase text-gray-400 tracking-widest">{{ __('Progress to 2030') }}</span>
                                        </div>
                                        <div
                                            class="w-full bg-gray-100 dark:bg-gray-800/80 rounded-full h-2.5 overflow-hidden p-[2px] border border-gray-50 dark:border-gray-700/50">
                                            <div class="h-full rounded-full transition-all duration-[1500ms] cubic-bezier(0.34, 1.56, 0.64, 1) opacity-90 shadow-[0_0_12px_rgba(0,0,0,0.1)] {{ $sdg->performance_color_class }}"
                                                style="width: {{ $sdg->composite_score }}%"></div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Classification Label -->
                                <td class="px-6 py-7">
                                    <div class="flex">
                                        <span
                                            class="px-4 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-[0.15em] text-white shadow-xl shadow-gray-200/20 ring-1 ring-white/20 {{ $sdg->performance_color_class }}">
                                            {{ $sdg->performance_label }}
                                        </span>
                                    </div>
                                </td>

                                <!-- Action -->
                                <td class="px-8 py-7 text-right">
                                    <a href="{{ route('public.sdgs.detail', $sdg->id) }}" wire:navigate
                                        class="inline-flex items-center gap-2.5 px-6 py-2.5 bg-gray-950 dark:bg-white text-white dark:text-gray-900 rounded-2xl text-[10px] font-black uppercase tracking-[0.15em] hover:bg-indigo-600 dark:hover:bg-indigo-500 hover:text-white transition-all duration-300 shadow-xl shadow-gray-300/30 dark:shadow-none hover:-translate-y-1">
                                        <!-- {{ __('Deep Dive') }} -->
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        {{-- Card View --}}
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-5 gap-6 mb-12">
            @foreach ($sdgs as $sdg)
                <a href="{{ route('public.sdgs.detail', $sdg->id) }}" wire:navigate
                    class="group block bg-white dark:bg-gray-900 rounded-[2rem] border border-gray-100 dark:border-gray-800 shadow-lg shadow-gray-100/50 dark:shadow-none hover:shadow-2xl hover:shadow-indigo-500/20 transition-all duration-500 overflow-hidden hover:-translate-y-2 animate-in fade-in slide-in-from-bottom-4 duration-700"
                    style="animation-delay: {{ $loop->index * 50 }}ms; animation-fill-mode: both;">

                    {{-- SDG Icon --}}
                    <div
                        class="relative h-48 overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-900">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        <img src="{{ asset('assets/images/sdgs/sdg-' . $sdg->number . '.png') }}" alt="{{ $sdg->title }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div
                            class="absolute top-4 right-4 w-12 h-12 rounded-full bg-white/90 dark:bg-gray-900/90 backdrop-blur-sm flex items-center justify-center shadow-xl">
                            <span class="text-xl font-black text-gray-900 dark:text-gray-100">{{ $sdg->number }}</span>
                        </div>
                    </div>

                    {{-- Card Content --}}
                    <div class="p-6">
                        <h3
                            class="text-lg font-black text-gray-900 dark:text-gray-100 mb-3 line-clamp-2 group-hover:text-indigo-600 transition-colors">
                            {{ $sdg->title }}
                        </h3>

                        {{-- Stats Grid --}}
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-3">
                                <div class="text-2xl font-black text-indigo-600">{{ round($sdg->composite_score) }}</div>
                                <div class="text-[9px] font-black uppercase text-gray-400 tracking-widest">{{ __('Score') }}</div>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-3">
                                <div class="text-2xl font-black text-gray-900 dark:text-gray-100">{{ $sdg->indicators_count }}
                                </div>
                                <div class="text-[9px] font-black uppercase text-gray-400 tracking-widest">{{ __('Indicators') }}</div>
                            </div>
                        </div>

                        {{-- Performance Badge --}}
                        <div class="flex items-center justify-between">
                            <span
                                class="px-4 py-2 rounded-full text-[9px] font-black uppercase tracking-widest text-white shadow-lg {{ $sdg->performance_color_class }}">
                                {{ $sdg->performance_label }}
                            </span>
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-indigo-600 group-hover:translate-x-1 transition-all"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    <!-- Methodology Note -->
    <div
        class="mt-12 p-10 glass-card bg-indigo-50/20 dark:bg-indigo-900/10 border-indigo-100/50 dark:border-indigo-900/30 flex flex-col md:flex-row items-center gap-8 animate-in fade-in slide-in-from-bottom-5 duration-1000 delay-500 fill-mode-both">
        <div
            class="w-20 h-20 rounded-3xl bg-white dark:bg-gray-900 flex items-center justify-center shrink-0 shadow-xl shadow-indigo-500/10 border border-indigo-50 dark:border-indigo-900/50">
            <svg class="w-10 h-10 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M13 16h-11v-4h11v4zm0-6h-11v-4h11v4zm6 10h-11v-4h11v4zm0-6h-11v-4h11v4z" />
            </svg>
        </div>
        <div class="flex-1 text-center md:text-left">
            <h5 class="text-xs font-black text-indigo-900 dark:text-indigo-100 uppercase tracking-[0.2em]">{{ __('Scoring & Methodology') }}</h5>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 font-medium leading-relaxed max-w-2xl">
                {{ __('The SDG Index Score is a weighted composite calculated from verified national and municipal indicators. Our classification follows the Global SDSN standard, categorizing performance tiers from') }} <span
                    class="text-red-500 font-bold">{{ __('Major Challenges') }}</span> {{ __('to') }} <span
                    class="text-emerald-600 font-bold">{{ __('SDG Achieved') }}</span>.
            </p>
        </div>
        <div
            class="flex gap-1.5 p-3 bg-white/50 dark:bg-gray-800/50 rounded-2xl border border-white/50 dark:border-gray-700/50 shadow-inner-light">
            @foreach(['major', 'significant', 'challenges', 'achieved'] as $cat)
                <div class="relative group">
                    <div
                        class="w-4 h-4 rounded-full bg-sdg-{{ $cat }} shadow-lg transition-transform hover:scale-125 cursor-help">
                    </div>
                    <div
                        class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-3 py-1 bg-gray-900 text-white text-[9px] font-black uppercase tracking-widest rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                        {{ __($cat) }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const savedViewMode = localStorage.getItem('sdg_view_mode') || 'card';
            if (savedViewMode !== @js($viewMode)) { @this.setViewMode(savedViewMode); }
            document.querySelectorAll('[wire\\:click^="setViewMode"]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const mode = btn.getAttribute('wire:click').match(/'([^']+)'/)[1];
                    localStorage.setItem('sdg_view_mode', mode);
                });
            });
        });
    </script>
@endpush