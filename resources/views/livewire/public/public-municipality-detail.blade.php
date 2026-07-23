<div>
    <div class="mb-8 flex flex-col justify-between gap-6 md:flex-row md:items-end">
        <div>
            <div class="mb-3 flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-ink-900 shadow-sm dark:bg-accent-600">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <h1 class="font-heading text-2xl font-semibold text-ink-900 dark:text-white">
                        {{ $municipality->name }}
                    </h1>
                    <p class="mt-0.5 text-sm text-ink-600 dark:text-ink-400">
                        {{ __('Municipality Performance Dashboard') }} ({{ $municipality->code }})
                    </p>
                </div>
            </div>
            <p class="max-w-3xl text-sm leading-relaxed text-ink-600 dark:text-ink-400">
                {{ __('Detailed performance analysis of Sustainable Development Goals (SDGs) for the municipality of') }}
                {{ $municipality->name }}.
            </p>
        </div>

        <div class="flex items-center gap-4 rounded-xl border border-ink-200 bg-white px-5 py-3 dark:border-ink-700 dark:bg-ink-900">
            <div class="text-right">
                <div class="mb-1 text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Overall Composite Score') }}</div>
                <div class="text-2xl font-semibold leading-none tabular-nums text-accent-700 dark:text-accent-400">{{ round($overallScore, 1) }}</div>
            </div>
            <div class="h-10 w-px bg-ink-200 dark:bg-ink-700"></div>
            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium text-white {{ $overallScore >= 85 ? 'bg-sdg-achieved' : ($overallScore >= 65 ? 'bg-sdg-challenges' : ($overallScore >= 50 ? 'bg-sdg-significant' : 'bg-sdg-major')) }}">
                {{ $overallScore >= 85 ? __('SDG Achieved') : ($overallScore >= 65 ? __('Challenges Remain') : ($overallScore >= 50 ? __('Significant Challenges') : __('Major Challenges'))) }}
            </span>
        </div>
    </div>

    <!-- SDG Performance Grid -->
    <div class="mb-10">
        <h2 class="mb-6 flex items-center gap-3 text-lg font-semibold text-ink-900 dark:text-white">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-accent-50 dark:bg-accent-900/30">
                <svg class="h-4 w-4 text-accent-700 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                </svg>
            </span>
            {{ __('Goal Performance Matrix') }}
        </h2>
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-9">
            @foreach($sdgs as $sdg)
                <a href="{{ route('public.sdgs.detail', $sdg['slug']) }}" wire:navigate class="group cursor-pointer">
                    <div class="relative overflow-hidden rounded-xl border border-ink-200 bg-white p-4 text-center shadow-sm transition-all group-hover:border-accent-400 group-hover:shadow-md dark:border-ink-700 dark:bg-ink-900">
                        <div class="absolute left-0 top-0 h-1 w-full {{ $sdg['performance_bg_class'] }}"></div>
                        <img src="{{ asset('assets/images/sdgs/sdg-' . $sdg['number'] . '.png') }}"
                            alt="SDG {{ $sdg['number'] }}" class="mx-auto mb-3 h-10 w-10 rounded-lg">
                        <div class="mb-1 text-lg font-semibold leading-none tabular-nums text-ink-900 dark:text-white">
                            {{ round($sdg['score']) }}</div>
                        <div class="truncate px-1 text-xs font-medium text-ink-500 dark:text-ink-400">
                            {{ __($sdg['performance_label']) }}</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Detailed Indicator Analysis -->
    <div class="rounded-xl border border-ink-200 bg-white p-6 dark:border-ink-700 dark:bg-ink-900">
        <div class="mb-6 flex flex-col justify-between gap-6 md:flex-row md:items-center">
            <div>
                <h2 class="text-lg font-semibold text-ink-900 dark:text-white">
                    {{ __('Indicator Data Drill-down') }}
                </h2>
                <p class="mt-1 text-sm text-ink-600 dark:text-ink-400">
                    {{ __('Detailed metrics and monitoring for') }} {{ $municipality->name }}
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <div class="relative">
                    <input type="text" wire:model.live="search" placeholder="{{ __('Search code or title...') }}"
                        class="w-64 rounded-lg border border-ink-200 bg-ink-50 py-2 pl-9 pr-4 text-sm text-ink-900 transition-colors focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20 dark:border-ink-600 dark:bg-ink-800 dark:text-white">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-4 w-4 text-ink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
                <select wire:model.live="filterSdg"
                    class="rounded-lg border border-ink-200 bg-white px-3 py-2 text-sm text-ink-900 transition-colors focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20 dark:border-ink-600 dark:bg-ink-800 dark:text-white">
                    <option value="">{{ __('All Goals') }}</option>
                    @foreach($allSdgs as $s)
                        <option value="{{ $s->id }}">SDG {{ $s->number }}: {{ $s->title }}</option>
                    @endforeach
                </select>
                <select wire:model.live="filterStatus"
                    class="rounded-lg border border-ink-200 bg-white px-3 py-2 text-sm text-ink-900 transition-colors focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20 dark:border-ink-600 dark:bg-ink-800 dark:text-white">
                    <option value="">{{ __('All Statuses') }}</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st->id }}">{{ __($st->name) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-ink-200 dark:border-ink-700">
                        <th class="px-4 py-3 text-left text-xs font-medium text-ink-500 dark:text-ink-400">
                            {{ __('Goal') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-ink-500 dark:text-ink-400">
                            {{ __('Indicator') }}
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-ink-500 dark:text-ink-400">
                            {{ __('Latest Value') }}
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-ink-500 dark:text-ink-400">
                            {{ __('Score') }}
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-ink-500 dark:text-ink-400">
                            {{ __('Status') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100 dark:divide-ink-700">
                    @foreach($indicators as $indicator)
                        <tr class="transition-colors hover:bg-ink-50 dark:hover:bg-white/5">
                            <td class="px-4 py-4">
                                <img src="{{ asset('assets/images/sdgs/sdg-' . $indicator->sdg->number . '.png') }}" alt=""
                                    class="h-8 w-8 rounded">
                            </td>
                            <td class="px-4 py-4">
                                <a href="{{ route('public.indicators.show', $indicator) }}" wire:navigate class="group flex cursor-pointer flex-col">
                                    <span class="text-sm font-semibold text-ink-900 transition-colors group-hover:text-accent-700 dark:text-ink-100 dark:group-hover:text-accent-400">{{ $indicator->title }}</span>
                                    <span class="text-xs font-medium text-ink-500 dark:text-ink-400">{{ $indicator->code }}</span>
                                </a>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <div class="flex flex-col">
                                    <span class="text-base font-semibold tabular-nums text-ink-900 dark:text-ink-100">{{ $indicator->latest_value ?? '—' }}</span>
                                    <span class="text-xs font-medium text-ink-500 dark:text-ink-400">{{ $indicator->unit }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <div class="h-2 w-16 overflow-hidden rounded-full bg-ink-100 dark:bg-ink-800">
                                        <div class="h-full rounded-full transition-all duration-500 {{ $indicator->performance_color_class }}"
                                            style="width: {{ min(100, $indicator->performance_score) }}%"></div>
                                    </div>
                                    <span class="text-sm font-semibold tabular-nums text-ink-900 dark:text-ink-100">{{ round($indicator->performance_score) }}%</span>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium text-white {{ $indicator->performance_color_class }}">
                                    {{ $indicator->performance_label }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
