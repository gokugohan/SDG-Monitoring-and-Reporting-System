<div>
    <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h2 class="text-xl font-semibold text-gray-950 dark:text-white">{{ __('SDG Index') }} {{ __('Goal Performance') }}</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ __('Status of Sustainable Development Goals in Timor-Leste') }}</p>
        </div>

        {{-- View Mode Toggle --}}
        <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-1 flex gap-1">
            <button wire:click="setViewMode('card')"
                class="{{ $viewMode === 'card' ? 'bg-indigo-600 text-white rounded-md px-3 py-1.5 text-xs font-medium' : 'text-gray-600 dark:text-gray-400 rounded-md px-3 py-1.5 text-xs font-medium hover:bg-gray-50' }}">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>{{ __('Cards') }}</span>
                </div>
            </button>
            <button wire:click="setViewMode('table')"
                class="{{ $viewMode === 'table' ? 'bg-indigo-600 text-white rounded-md px-3 py-1.5 text-xs font-medium' : 'text-gray-600 dark:text-gray-400 rounded-md px-3 py-1.5 text-xs font-medium hover:bg-gray-50' }}">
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
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm bg-white dark:bg-gray-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                {{ __('Rank') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                {{ __('Sustainable Development Goal') }}</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400">
                                {{ __('Indicators') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                {{ __('Composite Score') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                {{ __('Classification') }}</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400">
                                {{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach ($sdgs as $index => $sdg)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <!-- Goal Number & Icon -->
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-4">
                                        <span class="text-sm font-medium text-gray-400 tabular-nums">#{{ $loop->iteration }}</span>
                                        <img src="{{ asset('assets/images/sdgs/sdg-' . $sdg->number . '.png') }}"
                                            alt="{{ $sdg->title }}"
                                            class="w-10 h-10 rounded-lg shadow-sm">
                                    </div>
                                </td>

                                <!-- Title & Desc -->
                                <td class="px-4 py-4">
                                    <div class="max-w-xs">
                                        <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 transition-colors">
                                            {{ $sdg->title }}
                                        </h4>
                                        <p class="text-xs text-gray-500 line-clamp-1 mt-0.5">
                                            {{ $sdg->description }}
                                        </p>
                                    </div>
                                </td>

                                <!-- Indicators Count -->
                                <td class="px-4 py-4 text-center">
                                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset ring-gray-200 dark:ring-gray-700 text-gray-600 dark:text-gray-400">{{ $sdg->indicators_count }}</span>
                                </td>

                                <!-- Score & Bar -->
                                <td class="px-4 py-4">
                                    <div class="flex flex-col gap-2 min-w-[180px]">
                                        <div class="flex justify-between items-end">
                                            <div class="flex items-baseline gap-1">
                                                <span class="text-2xl font-semibold tabular-nums {{ $sdg->performance_color_class === 'bg-sdg-major' ? 'text-red-500' : ($sdg->performance_color_class === 'bg-sdg-significant' ? 'text-orange-500' : ($sdg->performance_color_class === 'bg-sdg-challenges' ? 'text-amber-500' : 'text-emerald-600')) }}">
                                                    {{ round($sdg->composite_score) }}
                                                </span>
                                                <span class="text-xs text-gray-400">/100</span>
                                            </div>
                                            <span class="text-xs text-gray-400">{{ __('Progress') }}</span>
                                        </div>
                                        <div class="h-2 rounded-full bg-gray-100 dark:bg-gray-700 overflow-hidden">
                                            <div class="h-full rounded-full {{ $sdg->performance_color_class }}"
                                                style="width: {{ $sdg->composite_score }}%"></div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Classification Label -->
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium text-white {{ $sdg->performance_color_class }}">
                                        {{ $sdg->performance_label }}
                                    </span>
                                </td>

                                <!-- Action -->
                                <td class="px-4 py-4 text-right">
                                    <a href="{{ route('public.sdgs.detail', $sdg->id) }}" wire:navigate
                                        class="rounded-lg bg-indigo-600 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition inline-flex items-center gap-1.5">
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
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-5 gap-5 mb-10">
            @foreach ($sdgs as $sdg)
                <a href="{{ route('public.sdgs.detail', $sdg->id) }}" wire:navigate
                    class="group block rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm bg-white dark:bg-gray-800 hover:shadow-md transition-shadow overflow-hidden">

                    {{-- SDG Icon --}}
                    <div class="relative h-40 overflow-hidden bg-gray-50 dark:bg-gray-900">
                        <img src="{{ asset('assets/images/sdgs/sdg-' . $sdg->number . '.png') }}" alt="{{ $sdg->title }}"
                            class="w-full h-full object-cover">
                        <div class="absolute top-3 right-3 w-9 h-9 rounded-lg bg-white/90 dark:bg-gray-900/90 flex items-center justify-center shadow-sm">
                            <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $sdg->number }}</span>
                        </div>
                    </div>

                    {{-- Card Content --}}
                    <div class="p-4">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-3 line-clamp-2 group-hover:text-indigo-600 transition-colors">
                            {{ $sdg->title }}
                        </h3>

                        {{-- Stats Grid --}}
                        <div class="grid grid-cols-2 gap-2 mb-3">
                            <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-2.5">
                                <div class="text-2xl font-semibold tabular-nums text-indigo-600">{{ round($sdg->composite_score) }}</div>
                                <div class="text-xs font-medium text-gray-500">{{ __('Score') }}</div>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-2.5">
                                <div class="text-2xl font-semibold tabular-nums text-gray-900 dark:text-gray-100">{{ $sdg->indicators_count }}</div>
                                <div class="text-xs font-medium text-gray-500">{{ __('Indicators') }}</div>
                            </div>
                        </div>

                        {{-- Performance Badge --}}
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium text-white {{ $sdg->performance_color_class }}">
                                {{ $sdg->performance_label }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-indigo-600 transition-colors"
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
    <div class="mt-10 p-6 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm bg-white dark:bg-gray-800 flex flex-col md:flex-row items-center gap-6">
        <div class="w-14 h-14 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center shrink-0">
            <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M13 16h-11v-4h11v4zm0-6h-11v-4h11v4zm6 10h-11v-4h11v4zm0-6h-11v-4h11v4z" />
            </svg>
        </div>
        <div class="flex-1 text-center md:text-left">
            <h5 class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('Scoring & Methodology') }}</h5>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 leading-relaxed max-w-2xl">
                {{ __('The SDG Index Score is a weighted composite calculated from verified national and municipal indicators. Our classification follows the Global SDSN standard, categorizing performance tiers from') }} <span
                    class="text-red-500 font-medium">{{ __('Major Challenges') }}</span> {{ __('to') }} <span
                    class="text-emerald-600 font-medium">{{ __('SDG Achieved') }}</span>.
            </p>
        </div>
        <div class="flex gap-2 p-2 bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-100 dark:border-gray-700">
            @foreach(['major', 'significant', 'challenges', 'achieved'] as $cat)
                <div class="relative group">
                    <div class="w-4 h-4 rounded-full bg-sdg-{{ $cat }} cursor-help"></div>
                    <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 bg-gray-900 text-white text-xs font-medium rounded-md opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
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