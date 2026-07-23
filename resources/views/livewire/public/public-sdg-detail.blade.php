<div>
    {{-- Breadcrumb Navigation --}}
    <nav class="mb-6 flex items-center text-sm text-ink-500 dark:text-ink-400" aria-label="{{ __('Breadcrumb') }}">
        <a href="{{ route('home') }}" wire:navigate class="transition-colors hover:text-accent-700 dark:hover:text-accent-400">{{ __('Home') }}</a>
        <svg class="mx-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="font-medium text-ink-900 dark:text-ink-100">{{ __('SDG') }} {{ $sdg->number }}: {{ $sdg->title }}</span>
    </nav>

    <div class="mb-8 flex flex-col justify-between gap-6 md:flex-row md:items-end">
        <div>
            <div class="mb-3 flex items-center gap-4">
                <img src="{{ asset('assets/images/sdgs/sdg-' . $sdg->number . '.png') }}" alt="{{ $sdg->title }}"
                    class="h-14 w-14 rounded-xl shadow-sm">
                <div>
                    <h1 class="font-heading text-xl font-semibold text-ink-900 dark:text-white">
                        {{ $sdg->title }}
                    </h1>
                    <p class="mt-0.5 text-sm text-ink-500 dark:text-ink-400">
                        {{ __('Goal performance monitoring') }}
                    </p>
                </div>
            </div>
            <p class="max-w-3xl text-sm leading-relaxed text-ink-600 dark:text-ink-400">
                {{ $sdg->description }}
            </p>
        </div>

        <div class="flex items-center gap-3">
            <div class="flex items-center gap-4 rounded-xl border border-ink-200 bg-white px-5 py-3 dark:border-ink-700 dark:bg-ink-800">
                <div class="text-right">
                    <div class="text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Composite Score') }}</div>
                    <div class="mt-0.5 text-2xl font-semibold leading-none tabular-nums text-accent-700 dark:text-accent-400">{{ round($sdg->composite_score) }}</div>
                </div>
                <div class="h-8 w-px bg-ink-200 dark:bg-ink-700"></div>
                @php
                    $zoneClass = $sdg->composite_score >= 75 ? 'bg-emerald-600' : ($sdg->composite_score >= 65 ? 'bg-sky-600' : ($sdg->composite_score >= 50 ? 'bg-amber-600' : 'bg-red-600'));
                    $zoneLabel = $sdg->composite_score >= 75 ? __('SDG Achieved') : ($sdg->composite_score >= 65 ? __('Front Runner') : ($sdg->composite_score >= 50 ? __('Performer') : __('Aspirant')));
                @endphp
                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium text-white {{ $zoneClass }}">
                    {{ $zoneLabel }}
                </span>
            </div>

            {{-- Export Buttons --}}
            <div class="flex items-center gap-2">
                <button type="button" class="flex cursor-pointer items-center gap-2 rounded-lg border border-ink-200 bg-white px-3 py-2 text-sm font-medium text-ink-700 transition-colors hover:bg-ink-50 dark:border-ink-700 dark:bg-ink-800 dark:text-ink-300 dark:hover:bg-white/5">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>{{ __('PDF') }}</span>
                </button>
                <button type="button" class="flex cursor-pointer items-center gap-2 rounded-lg border border-ink-200 bg-white px-3 py-2 text-sm font-medium text-ink-700 transition-colors hover:bg-ink-50 dark:border-ink-700 dark:bg-ink-800 dark:text-ink-300 dark:hover:bg-white/5">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>{{ __('CSV') }}</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Summary Stats Grid -->
    <div class="mb-10 grid grid-cols-1 gap-4 md:grid-cols-4">
        <div class="rounded-xl border border-ink-200 bg-white p-5 text-center dark:border-ink-700 dark:bg-ink-800">
            <div class="mb-1 text-2xl font-semibold tabular-nums text-ink-900 dark:text-white">{{ $totalIndicators }}</div>
            <div class="text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Total Indicators') }}</div>
        </div>
        <div class="rounded-xl border border-ink-200 bg-white p-5 text-center dark:border-ink-700 dark:bg-ink-800">
            <div class="mb-1 text-2xl font-semibold tabular-nums text-sdg-achieved">{{ $achievedCount }}</div>
            <div class="text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('SDG Achieved') }}</div>
        </div>
        <div class="rounded-xl border border-ink-200 bg-white p-5 text-center dark:border-ink-700 dark:bg-ink-800">
            <div class="mb-1 text-2xl font-semibold tabular-nums text-sdg-challenges">{{ $onTrackCount }}</div>
            <div class="text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Challenges Remain') }}</div>
        </div>
        <div class="rounded-xl border border-ink-200 bg-white p-5 text-center dark:border-ink-700 dark:bg-ink-800">
            <div class="mb-1 text-2xl font-semibold tabular-nums text-sdg-major">{{ $atRiskCount }}</div>
            <div class="text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Major Challenges') }}</div>
        </div>
    </div>

    {{-- Goal-wise Performance Chart --}}
    <div class="mb-10 rounded-xl border border-ink-200 bg-white p-6 dark:border-ink-700 dark:bg-ink-800">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-ink-900 dark:text-white">
                    {{ __('Goal-wise Performance') }}
                </h2>
                <p class="mt-0.5 text-sm text-ink-500 dark:text-ink-400">
                    {{ __('Composite Score Trends') }} ({{ collect($trendData)->min('year') }}–{{ collect($trendData)->max('year') }})
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-medium text-ink-500 dark:text-ink-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span>{{ __('Year-over-Year') }}</span>
            </div>
        </div>
        <div class="relative h-80">
            <canvas id="performanceChart"></canvas>
        </div>
    </div>

    {{-- Tabs Section --}}
    <div x-data="{ activeTab: 'indicators' }" class="mb-10">
        <div class="mb-6 flex w-fit gap-1 rounded-lg border border-ink-200 bg-white p-1 dark:border-ink-700 dark:bg-ink-800" role="tablist">
            <button type="button" @click="activeTab = 'indicators'"
                :class="activeTab === 'indicators' ? 'bg-ink-900 text-white dark:bg-accent-600' : 'text-ink-600 hover:bg-ink-50 dark:text-ink-400 dark:hover:bg-white/5'"
                class="cursor-pointer rounded-md px-3 py-1.5 text-xs font-medium transition-colors">
                {{ __('Indicators') }}
            </button>
            <button type="button" @click="activeTab = 'rankings'"
                :class="activeTab === 'rankings' ? 'bg-ink-900 text-white dark:bg-accent-600' : 'text-ink-600 hover:bg-ink-50 dark:text-ink-400 dark:hover:bg-white/5'"
                class="cursor-pointer rounded-md px-3 py-1.5 text-xs font-medium transition-colors">
                {{ __('Municipality Rankings') }}
            </button>
            <button type="button" @click="activeTab = 'matrix'"
                :class="activeTab === 'matrix' ? 'bg-ink-900 text-white dark:bg-accent-600' : 'text-ink-600 hover:bg-ink-50 dark:text-ink-400 dark:hover:bg-white/5'"
                class="cursor-pointer rounded-md px-3 py-1.5 text-xs font-medium transition-colors">
                {{ __('Indicator Data') }}
            </button>
        </div>

        {{-- Indicators Tab --}}
        <div x-show="activeTab === 'indicators'" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <!-- Search & Filter Area -->
            <div class="mb-6 flex flex-col gap-4 md:flex-row">
                <div class="relative flex-1" wire:key="search-container">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-4 w-4 text-ink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" wire:model.live="search"
                        placeholder="{{ __('Search indicator code or title...') }}"
                        class="w-full rounded-lg border border-ink-200 bg-white py-2 pl-9 pr-4 text-sm text-ink-900 focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20 dark:border-ink-600 dark:bg-ink-800 dark:text-white">
                </div>
                <div class="md:w-60">
                    <select wire:model.live="filterStatus"
                        class="w-full rounded-lg border border-ink-200 bg-white px-3 py-2 text-sm text-ink-900 focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20 dark:border-ink-600 dark:bg-ink-800 dark:text-white">
                        <option value="">{{ __('All Statuses') }}</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->id }}">{{ __($status->name) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Indicator Cards -->
            <div class="grid grid-cols-1 gap-4">
                @forelse($sdg->indicators as $indicator)
                    <a href="{{ route('public.indicators.show', $indicator) }}" wire:navigate class="group block cursor-pointer"
                        wire:key="indicator-{{ $indicator->id }}">
                        <div class="rounded-xl border border-ink-200 bg-white p-4 transition-all hover:border-accent-400 hover:shadow-md dark:border-ink-700 dark:bg-ink-800">
                            <div class="flex flex-col items-center gap-6 md:flex-row">
                                <!-- Left Info -->
                                <div class="flex flex-1 items-center gap-5">
                                    <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-xl border border-ink-100 bg-ink-50 dark:border-ink-700 dark:bg-ink-900">
                                        <span class="mb-0.5 text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Code') }}</span>
                                        <span class="text-base font-semibold leading-none text-accent-700 dark:text-accent-400">{{ $indicator->code }}</span>
                                    </div>

                                    <div>
                                        <h3 class="text-sm font-semibold text-ink-900 transition-colors group-hover:text-accent-700 dark:text-ink-100 dark:group-hover:text-accent-400">
                                            {{ $indicator->title }}
                                        </h3>
                                        <div class="mt-1.5 flex items-center gap-3">
                                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium text-ink-500 ring-1 ring-inset ring-ink-200 dark:text-ink-400 dark:ring-ink-700">{{ __($indicator->category->name ?? 'Policy') }}</span>
                                            <span class="text-xs text-ink-400">{{ __('Target:') }}
                                                <span class="text-ink-700 dark:text-ink-300">{{ $indicator->target_year ?? '2030' }}</span></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Stats -->
                                <div class="flex items-center gap-8">
                                    <div class="text-center">
                                        <div class="mb-0.5 text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Latest Value') }}</div>
                                        <div class="text-2xl font-semibold leading-none tabular-nums text-ink-900 dark:text-white">
                                            {{ $indicator->latestValue ?? '0.0' }}
                                        </div>
                                        <div class="mt-0.5 text-xs text-ink-400">{{ __($indicator->unit ?? 'Unit') }}</div>
                                    </div>

                                    <div class="flex flex-col items-center gap-1">
                                        <div class="text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Status') }}</div>
                                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium text-white {{ $indicator->performance_color_class }}">
                                            {{ $indicator->performance_label }}
                                        </span>
                                    </div>

                                    <div class="hidden w-36 lg:block">
                                        <div class="h-2 overflow-hidden rounded-full bg-ink-100 dark:bg-ink-700">
                                            <div class="h-full rounded-full {{ $indicator->performance_color_class }}"
                                                style="width: {{ min(100, $indicator->progress_to_target ?? 0) }}%"></div>
                                        </div>
                                        <div class="mt-1 text-center text-xs text-ink-400">{{ round($indicator->progress_to_target ?? 0) }}%</div>
                                    </div>

                                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-ink-50 transition-colors group-hover:bg-ink-900 dark:bg-ink-900 dark:group-hover:bg-accent-600">
                                        <svg class="h-4 w-4 text-ink-400 transition-colors group-hover:text-white"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="rounded-xl border-2 border-dashed border-ink-200 bg-white py-16 text-center dark:border-ink-700 dark:bg-ink-800">
                        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-xl bg-ink-50 dark:bg-ink-900">
                            <svg class="h-7 w-7 text-ink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-ink-900 dark:text-white">
                            {{ __('No Indicators Found') }}
                        </h3>
                        <p class="mt-1 text-sm text-ink-500 dark:text-ink-400">
                            {{ __('Try adjusting your filters or search terms') }}
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Rankings Tab --}}
        <div x-show="activeTab === 'rankings'" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <div class="rounded-xl border border-ink-200 bg-white p-6 dark:border-ink-700 dark:bg-ink-800">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-ink-900 dark:text-white">
                            {{ __('Regional Performance') }}
                        </h2>
                        <p class="mt-0.5 text-sm text-ink-500 dark:text-ink-400">
                            {{ __('Ranking by Municipality') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2 rounded-lg bg-accent-50 px-3 py-1.5 dark:bg-accent-900/20">
                        <span class="text-xs font-medium text-accent-700 dark:text-accent-400">{{ $latestYear }} {{ __('Data') }}</span>
                    </div>
                </div>
                <div class="overflow-x-auto" x-data="{ sortBy: 'rank', sortAsc: true }">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-ink-200 dark:border-ink-700">
                                <th class="px-4 py-3 text-left text-xs font-medium text-ink-500 dark:text-ink-400">
                                    <button type="button" @click="sortBy = 'rank'; sortAsc = !sortAsc" class="flex cursor-pointer items-center gap-1 transition-colors hover:text-accent-700 dark:hover:text-accent-400">
                                        {{ __('Rank') }}
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                        </svg>
                                    </button>
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Municipality') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-ink-500 dark:text-ink-400">
                                    <button type="button" @click="sortBy = 'score'; sortAsc = !sortAsc" class="mx-auto flex cursor-pointer items-center gap-1 transition-colors hover:text-accent-700 dark:hover:text-accent-400">
                                        {{ __('Score') }} {{ $latestYear }}
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                        </svg>
                                    </button>
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Score') }} {{ $latestYear - 1 }}</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-ink-500 dark:text-ink-400">
                                    <button type="button" @click="sortBy = 'change'; sortAsc = !sortAsc" class="mx-auto flex cursor-pointer items-center gap-1 transition-colors hover:text-accent-700 dark:hover:text-accent-400">
                                        {{ __('Change') }}
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                        </svg>
                                    </button>
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($municipalityRankings as $ranking)
                                <tr class="border-b border-ink-100 transition-colors hover:bg-ink-50 dark:border-ink-700/50 dark:hover:bg-white/5">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-ink-100 dark:bg-ink-900">
                                                <span class="text-sm font-semibold text-ink-900 dark:text-ink-100">{{ $ranking['rank'] }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('public.municipalities.show', $ranking['municipality_id']) }}"
                                            wire:navigate class="group/muni flex cursor-pointer flex-col">
                                            <span class="text-sm font-semibold text-ink-900 transition-colors group-hover/muni:text-accent-700 dark:text-ink-100 dark:group-hover/muni:text-accent-400">{{ $ranking['municipality_name'] }}</span>
                                            <span class="text-xs text-ink-400">{{ $ranking['municipality_code'] }}</span>
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-lg font-semibold tabular-nums text-ink-900 dark:text-ink-100">{{ number_format($ranking['score_current'], 1) }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-sm text-ink-400">{{ number_format($ranking['score_previous'], 1) }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            @if($ranking['change'] > 0)
                                                <svg class="h-3.5 w-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                                </svg>
                                                <span class="text-sm font-medium text-emerald-600">+{{ number_format($ranking['change'], 1) }}</span>
                                            @elseif($ranking['change'] < 0)
                                                <svg class="h-3.5 w-3.5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                                </svg>
                                                <span class="text-sm font-medium text-red-600">{{ number_format($ranking['change'], 1) }}</span>
                                            @else
                                                <span class="text-sm text-ink-400">&mdash;</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium text-white"
                                            style="background-color: {{ $ranking['performance_color'] }}">
                                            {{ $ranking['performance_label'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Indicator Data Matrix Tab --}}
        <div x-show="activeTab === 'matrix'" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <div class="overflow-hidden rounded-xl border border-ink-200 bg-white dark:border-ink-700 dark:bg-ink-800">
                <div class="flex items-center justify-between border-b border-ink-200 px-5 py-3 dark:border-ink-700">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-ink-900 dark:text-ink-100">
                        {{ $sdg->title }}: {{ __('Indicator List') }}
                    </h2>
                    <span class="text-xs text-ink-400">{{ __('Latest approved data per area') }}</span>
                </div>

                @if($allIndicators->isEmpty())
                    <div class="py-12 text-center text-sm text-ink-400">{{ __('No indicators found for this SDG.') }}</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead>
                                <tr class="border-b border-ink-200 bg-ink-50 dark:border-ink-700 dark:bg-ink-900/50">
                                    <th class="sticky left-0 z-10 min-w-[120px] whitespace-nowrap bg-ink-50 px-4 py-3 text-left font-medium text-ink-600 dark:bg-ink-900 dark:text-ink-400">
                                        {{ __('Area') }}
                                    </th>
                                    @foreach($allIndicators as $ind)
                                        <th class="min-w-[90px] px-3 py-3 text-center font-medium text-ink-500 dark:text-ink-400">
                                            <a href="{{ route('public.indicators.show', $ind) }}" wire:navigate
                                                class="block cursor-pointer transition-colors hover:text-accent-700 dark:hover:text-accent-400" title="{{ $ind->title }}">
                                                <span class="block font-semibold text-accent-700 dark:text-accent-400">{{ $ind->code }}</span>
                                                <span class="mt-0.5 block text-[10px] normal-case leading-tight text-ink-400">
                                                    {{ $ind->title }}
                                                </span>
                                            </a>
                                        </th>
                                    @endforeach
                                </tr>
                                {{-- Target row --}}
                                <tr class="border-b border-ink-100 bg-accent-50/50 dark:border-ink-700 dark:bg-accent-900/10">
                                    <td class="sticky left-0 z-10 whitespace-nowrap bg-accent-50 px-4 py-2 font-semibold text-accent-700 dark:bg-accent-900/10 dark:text-accent-400">
                                        {{ __('Target') }}
                                    </td>
                                    @foreach($allIndicators as $ind)
                                        <td class="px-3 py-2 text-center font-semibold tabular-nums text-accent-700 dark:text-accent-400">
                                            {{ $ind->target_value ?? '—' }}
                                        </td>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-ink-100 dark:divide-ink-700/50">
                                @foreach($municipalities as $municipality)
                                    <tr class="transition-colors hover:bg-ink-50 dark:hover:bg-white/5">
                                        <td class="sticky left-0 z-10 whitespace-nowrap bg-white px-4 py-2.5 font-medium text-ink-900 dark:bg-ink-800 dark:text-ink-100">
                                            {{ $municipality->name }}
                                        </td>
                                        @foreach($allIndicators as $ind)
                                            @php
                                                $dp = $indicatorMatrix[$municipality->id][$ind->id] ?? null;
                                                $val = $dp?->value;
                                                $score = $dp?->progress_score;
                                                $scoreColor = null;
                                                if ($score !== null) {
                                                    $s = min(100, $score);
                                                    $scoreColor = $s >= 85 ? '#28a745' : ($s >= 65 ? '#ffc107' : ($s >= 50 ? '#fd7e14' : '#dc3545'));
                                                }
                                            @endphp
                                            <td class="px-3 py-2.5 text-center tabular-nums">
                                                @if($val !== null)
                                                    <span class="inline-block rounded px-1.5 py-0.5 font-semibold"
                                                        @if($scoreColor) style="background:{{ $scoreColor }}20;color:{{ $scoreColor }}" @endif>
                                                        {{ number_format($val, 1) }}
                                                    </span>
                                                    @if($dp->year)
                                                        <div class="mt-0.5 text-[9px] text-ink-400">{{ $dp->year }}</div>
                                                    @endif
                                                @else
                                                    <span class="text-ink-300 dark:text-ink-600">—</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('livewire:navigated', () => {
            const trendData = @json($trendData);

            const ctx = document.getElementById('performanceChart');
            if (!ctx) return;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: trendData.map(d => d.year.toString()),
                    datasets: [{
                        label: "{{ __('Composite Score') }}",
                        data: trendData.map(d => d.score),
                        backgroundColor: trendData.map(d => d.color),
                        borderColor: trendData.map(d => d.color),
                        borderWidth: 2,
                        borderRadius: 12,
                        barThickness: 80,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            padding: 12,
                            titleFont: {
                                size: 14,
                                weight: 'bold'
                            },
                            bodyFont: {
                                size: 12
                            },
                            callbacks: {
                                label: function (context) {
                                    const index = context.dataIndex;
                                    const label = trendData[index].label;
                                    return `${context.parsed.y.toFixed(1)} - ${label}`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                font: {
                                    size: 12,
                                    weight: 'bold'
                                },
                                color: '#94A3B8',
                                callback: function (value) {
                                    return value + '%';
                                }
                            },
                            grid: {
                                color: 'rgba(100, 116, 139, 0.12)',
                                drawBorder: false
                            }
                        },
                        x: {
                            ticks: {
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                color: '#64748B'
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
