<div>
    <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <div class="flex items-center gap-4 mb-3">
                <img src="{{ asset('assets/images/sdgs/sdg-' . $sdg->number . '.png') }}" alt="{{ $sdg->title }}"
                    class="w-14 h-14 rounded-xl shadow-sm">
                <div>
                    <h2 class="text-xl font-semibold text-gray-950 dark:text-white">
                        {{ $sdg->title }}
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                        {{ __('Goal performance monitoring') }}
                    </p>
                </div>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed max-w-3xl">
                {{ $sdg->description }}
            </p>
        </div>

        <div class="flex items-center gap-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-5 py-3 shadow-sm">
            <div class="text-right">
                <div class="text-xs font-medium text-gray-500">{{ __('Composite Score') }}</div>
                <div class="text-2xl font-semibold tabular-nums text-indigo-600 leading-none mt-0.5">{{ round($sdg->composite_score) }}</div>
            </div>
            <div class="h-8 w-px bg-gray-200 dark:bg-gray-700"></div>
            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium text-white {{ $sdg->performance_color_class }}">
                {{ $sdg->performance_label }}
            </span>
        </div>
    </div>

    <!-- Summary Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-10">
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm bg-white dark:bg-gray-800 p-5 text-center">
            <div class="text-2xl font-semibold tabular-nums text-gray-900 dark:text-gray-100 mb-1">{{ $totalIndicators }}</div>
            <div class="text-xs font-medium text-gray-500">{{ __('Total Indicators') }}</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm bg-white dark:bg-gray-800 p-5 text-center">
            <div class="text-2xl font-semibold tabular-nums text-sdg-achieved mb-1">{{ $achievedCount }}</div>
            <div class="text-xs font-medium text-gray-500">{{ __('SDG Achieved') }}</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm bg-white dark:bg-gray-800 p-5 text-center">
            <div class="text-2xl font-semibold tabular-nums text-sdg-challenges mb-1">{{ $onTrackCount }}</div>
            <div class="text-xs font-medium text-gray-500">{{ __('Challenges Remain') }}</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm bg-white dark:bg-gray-800 p-5 text-center">
            <div class="text-2xl font-semibold tabular-nums text-sdg-major mb-1">{{ $atRiskCount }}</div>
            <div class="text-xs font-medium text-gray-500">{{ __('Major Challenges') }}</div>
        </div>
    </div>

    {{-- Goal-wise Performance Chart --}}
    <div class="mb-10 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm bg-white dark:bg-gray-800 p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-950 dark:text-white">
                    {{ __('Goal-wise Performance') }}
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                    {{ __('Composite Score Trends (2022-2024)') }}
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-medium text-gray-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
        <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-1 flex gap-1 w-fit mb-6">
            <button @click="activeTab = 'indicators'"
                :class="activeTab === 'indicators' ? 'bg-indigo-600 text-white rounded-md px-3 py-1.5 text-xs font-medium' : 'text-gray-600 dark:text-gray-400 rounded-md px-3 py-1.5 text-xs font-medium hover:bg-gray-50'"
                class="transition">
                {{ __('Indicators') }}
            </button>
            <button @click="activeTab = 'rankings'"
                :class="activeTab === 'rankings' ? 'bg-indigo-600 text-white rounded-md px-3 py-1.5 text-xs font-medium' : 'text-gray-600 dark:text-gray-400 rounded-md px-3 py-1.5 text-xs font-medium hover:bg-gray-50'"
                class="transition">
                {{ __('Municipality Rankings') }}
            </button>
        </div>

        {{-- Indicators Tab --}}
        <div x-show="activeTab === 'indicators'" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <!-- Search & Filter Area -->
            <div class="flex flex-col md:flex-row gap-4 mb-6">
                <div class="relative flex-1" wire:key="search-container">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" wire:model.live="search"
                        placeholder="{{ __('Search indicator code or title...') }}"
                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 pl-9 pr-4 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                </div>
                <div class="md:w-60">
                    <select wire:model.live="filterStatus"
                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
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
                    <a href="{{ route('public.indicators.show', $indicator->id) }}" wire:navigate class="group block"
                        wire:key="indicator-{{ $indicator->id }}">
                        <div class="rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm bg-white dark:bg-gray-800 p-4 hover:shadow-md hover:border-indigo-400 transition-all">
                            <div class="flex flex-col md:flex-row items-center gap-6">
                                <!-- Left Info -->
                                <div class="flex-1 flex items-center gap-5">
                                    <div class="w-16 h-16 rounded-xl bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center shrink-0 border border-gray-100 dark:border-gray-700">
                                        <span class="text-xs font-medium text-gray-500 mb-0.5">{{ __('Code') }}</span>
                                        <span class="text-base font-semibold text-indigo-600 leading-none">{{ $indicator->code }}</span>
                                    </div>

                                    <div>
                                        <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 transition">
                                            {{ $indicator->title }}
                                        </h4>
                                        <div class="flex items-center gap-3 mt-1.5">
                                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset ring-gray-200 dark:ring-gray-700 text-gray-500">{{ __($indicator->category->name ?? 'Policy') }}</span>
                                            <span class="text-xs text-gray-400">{{ __('Target:') }}
                                                <span class="text-gray-700 dark:text-gray-300">{{ $indicator->target_year ?? '2030' }}</span></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Stats -->
                                <div class="flex items-center gap-8">
                                    <div class="text-center">
                                        <div class="text-xs font-medium text-gray-500 mb-0.5">{{ __('Latest Value') }}</div>
                                        <div class="text-2xl font-semibold tabular-nums text-gray-900 dark:text-gray-100 leading-none">
                                            {{ $indicator->latestValue ?? '0.0' }}
                                        </div>
                                        <div class="text-xs text-gray-400 mt-0.5">{{ __($indicator->unit ?? 'Unit') }}</div>
                                    </div>

                                    <div class="flex flex-col items-center gap-1">
                                        <div class="text-xs font-medium text-gray-500">{{ __('Status') }}</div>
                                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium text-white {{ $indicator->performance_color_class }}">
                                            {{ $indicator->performance_label }}
                                        </span>
                                    </div>

                                    <div class="hidden lg:block w-36">
                                        <div class="h-2 rounded-full bg-gray-100 dark:bg-gray-700 overflow-hidden">
                                            <div class="h-full rounded-full {{ $indicator->performance_color_class }}"
                                                style="width: {{ min(100, $indicator->progress_to_target ?? 0) }}%"></div>
                                        </div>
                                        <div class="text-xs text-gray-400 text-center mt-1">{{ round($indicator->progress_to_target ?? 0) }}%</div>
                                    </div>

                                    <div class="w-9 h-9 rounded-lg bg-gray-50 dark:bg-gray-900 flex items-center justify-center group-hover:bg-indigo-600 transition-colors">
                                        <svg class="w-4 h-4 text-gray-400 group-hover:text-white transition-colors"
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
                    <div class="text-center py-16 rounded-xl border-2 border-dashed border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
                        <div class="w-14 h-14 bg-gray-50 dark:bg-gray-900 rounded-xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            {{ __('No Indicators Found') }}
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ __('Try adjusting your filters or search terms') }}
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Rankings Tab --}}
        <div x-show="activeTab === 'rankings'" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <div class="rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm bg-white dark:bg-gray-800 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-950 dark:text-white">
                            {{ __('Regional Performance') }}
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                            {{ __('Ranking by Municipality') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg">
                        <span class="text-xs font-medium text-indigo-600 dark:text-indigo-400">{{ __('2024 Data') }}</span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('Rank') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('Municipality') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('Score 2024') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('Score 2023') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('Change') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($municipalityRankings as $ranking)
                                <tr class="border-b border-gray-100 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-lg bg-gray-100 dark:bg-gray-900 flex items-center justify-center">
                                                <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $ranking['rank'] }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('public.municipalities.show', $ranking['municipality_id']) }}"
                                            wire:navigate class="flex flex-col group/muni">
                                            <span class="text-sm font-semibold text-gray-900 dark:text-gray-100 group-hover/muni:text-indigo-600 transition">{{ $ranking['municipality_name'] }}</span>
                                            <span class="text-xs text-gray-400">{{ $ranking['municipality_code'] }}</span>
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-lg font-semibold tabular-nums text-gray-900 dark:text-gray-100">{{ number_format($ranking['score_current'], 1) }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-sm text-gray-400">{{ number_format($ranking['score_previous'], 1) }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            @if($ranking['change'] > 0)
                                                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                                </svg>
                                                <span class="text-sm font-medium text-green-500">+{{ number_format($ranking['change'], 1) }}</span>
                                            @elseif($ranking['change'] < 0)
                                                <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                                </svg>
                                                <span class="text-sm font-medium text-red-500">{{ number_format($ranking['change'], 1) }}</span>
                                            @else
                                                <span class="text-sm text-gray-400">&mdash;</span>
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
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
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
                                color: '#9CA3AF',
                                callback: function (value) {
                                    return value + '%';
                                }
                            },
                            grid: {
                                color: 'rgba(156, 163, 175, 0.1)',
                                drawBorder: false
                            }
                        },
                        x: {
                            ticks: {
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                color: '#6B7280'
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