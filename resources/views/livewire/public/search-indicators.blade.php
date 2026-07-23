<div>
    <div class="mb-8">
        <h1 class="mb-2 font-heading text-2xl font-semibold text-ink-900 dark:text-white">{{ __('Search Indicators') }}</h1>
        <p class="max-w-2xl text-sm text-ink-600 dark:text-ink-400">
            {{ __('Find any SDG indicator by code, title, goal, category, or reporting organization.') }}
        </p>
    </div>

    <!-- Search Interface -->
    <div class="mb-8 rounded-xl border border-ink-200 bg-white p-6 dark:border-ink-700 dark:bg-ink-900">
        <div class="relative mb-6">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-ink-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="{{ __('Search indicators by code, title, or keywords...') }}"
                class="block w-full rounded-lg border border-ink-200 bg-ink-50 py-2.5 pl-10 pr-4 text-sm text-ink-900 placeholder:text-ink-400 transition-colors focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20 dark:border-ink-600 dark:bg-ink-800 dark:text-white">
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
            <!-- SDG Filter -->
            <div>
                <label class="mb-1.5 block text-xs font-medium text-ink-700 dark:text-ink-300">{{ __('SDG') }}</label>
                <select wire:model.live="filterSdg"
                    class="w-full rounded-lg border border-ink-200 bg-white px-3 py-2 text-sm text-ink-900 transition-colors focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20 dark:border-ink-600 dark:bg-ink-800 dark:text-white">
                    <option value="">{{ __('All SDGs') }}</option>
                    @foreach($sdgs as $sdg)
                        <option value="{{ $sdg->id }}">SDG {{ $sdg->number }}: {{ $sdg->title }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Category Filter -->
            <div>
                <label class="mb-1.5 block text-xs font-medium text-ink-700 dark:text-ink-300">{{ __('Category') }}</label>
                <select wire:model.live="filterCategory"
                    class="w-full rounded-lg border border-ink-200 bg-white px-3 py-2 text-sm text-ink-900 transition-colors focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20 dark:border-ink-600 dark:bg-ink-800 dark:text-white">
                    <option value="">{{ __('All Categories') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Org Filter -->
            <div>
                <label class="mb-1.5 block text-xs font-medium text-ink-700 dark:text-ink-300">{{ __('Organization') }}</label>
                <select wire:model.live="filterOrg"
                    class="w-full rounded-lg border border-ink-200 bg-white px-3 py-2 text-sm text-ink-900 transition-colors focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20 dark:border-ink-600 dark:bg-ink-800 dark:text-white">
                    <option value="">{{ __('All Organizations') }}</option>
                    @foreach($organizations as $org)
                        <option value="{{ $org->id }}">{{ $org->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Sort -->
            <div>
                <label class="mb-1.5 block text-xs font-medium text-ink-700 dark:text-ink-300">{{ __('Sort') }}</label>
                <select wire:model.live="sortOrder"
                    class="w-full rounded-lg border border-ink-200 bg-white px-3 py-2 text-sm text-ink-900 transition-colors focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20 dark:border-ink-600 dark:bg-ink-800 dark:text-white">
                    <option value="asc">{{ __('SDG (Ascending)') }}</option>
                    <option value="desc">{{ __('SDG (Descending)') }}</option>
                    <option value="latest">{{ __('Recent Updates') }}</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Results Section -->
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xs font-medium text-ink-600 dark:text-ink-400">
                {{ __('Indicators') }} ({{ $indicators->total() }})
            </h2>
            <div wire:loading class="flex items-center gap-2 text-xs text-accent-700 dark:text-accent-400">
                <div class="h-2 w-2 animate-pulse rounded-full bg-accent-600"></div>
                {{ __('Updating...') }}
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($indicators as $indicator)
                <a href="{{ route('public.indicators.show', $indicator) }}" wire:navigate class="group block cursor-pointer">
                    <div class="relative overflow-hidden rounded-xl border border-ink-200 bg-white p-6 transition-shadow hover:shadow-md dark:border-ink-700 dark:bg-ink-900">
                        <!-- Goal Badge & Sector -->
                        <div class="mb-6 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <img src="{{ asset('assets/images/sdgs/sdg-' . $indicator->sdg->number . '.png') }}"
                                    alt="SDG {{ $indicator->sdg->number }}" class="h-8 w-8 rounded-md shadow-sm">
                                <div class="rounded-md border border-ink-200 bg-ink-50 px-2 py-1 text-xs font-medium text-ink-600 dark:border-ink-700 dark:bg-ink-800 dark:text-ink-400">
                                    {{ __('SDG') }} {{ $indicator->sdg->number }}
                                </div>
                            </div>
                            <span class="text-xs font-medium text-accent-700 dark:text-accent-400">{{ $indicator->category->name ?? __('Policy') }}</span>
                        </div>

                        <!-- Indicator Info -->
                        <div class="mb-6">
                            <div class="mb-2 text-xs font-medium text-accent-700 dark:text-accent-400">
                                {{ $indicator->code }}
                            </div>
                            <h3 class="text-base font-semibold leading-tight text-ink-900 transition-colors group-hover:text-accent-700 dark:text-ink-100 dark:group-hover:text-accent-400">
                                {{ $indicator->title }}
                            </h3>
                        </div>

                        <!-- Performance Metrics -->
                        <div class="flex items-end justify-between border-t border-ink-200 pt-6 dark:border-ink-700">
                            <div>
                                <div class="mb-1 text-xs font-medium text-ink-500 dark:text-ink-400">
                                    {{ $indicator->latestYear ?? __('Latest') }}
                                </div>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-2xl font-semibold tabular-nums text-ink-900 dark:text-ink-100">{{ $indicator->latestValue ?? '0.0' }}</span>
                                    <span class="text-xs text-ink-500 dark:text-ink-400">{{ __($indicator->unit) }}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-white {{ $indicator->performance_color_class }}">
                                    {{ $indicator->performance_label }}
                                </span>
                            </div>
                        </div>

                        <!-- Decorative Indicator Progress Line -->
                        <div class="absolute bottom-0 left-0 h-1 opacity-30 transition {{ $indicator->performance_color_class }}"
                            style="width: {{ min(100, $indicator->progress_to_target ?? 0) }}%"></div>
                    </div>
                </a>
            @empty
                <div class="col-span-full rounded-xl border border-dashed border-ink-200 bg-ink-50 py-16 text-center dark:border-ink-700 dark:bg-ink-900">
                    <div class="mb-4 flex justify-center text-ink-300 dark:text-ink-700">
                        <svg class="h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-ink-600 dark:text-ink-400">{{ __('No indicators found') }}</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm text-ink-500">{{ __('Try adjusting your search or filters to find what you\'re looking for.') }}</p>
                    <button wire:click="resetFilters" type="button"
                        class="mt-6 inline-flex cursor-pointer items-center gap-2 rounded-lg bg-ink-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-ink-800 dark:bg-accent-600 dark:hover:bg-accent-700">
                        {{ __('Reset Filters') }}
                    </button>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-20 flex justify-center pb-20">
        {{ $indicators->links() }}
    </div>
</div>
