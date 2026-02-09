<div>
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <div class="flex items-center gap-4 mb-4">
                <img src="{{ asset('assets/images/sdgs/sdg-' . $sdg->number . '.png') }}" alt="{{ $sdg->title }}"
                    class="w-20 h-20 rounded-2xl shadow-2xl transform transition-transform hover:scale-105">
                <div>
                    <h2 class="text-4xl font-black text-gray-900 dark:text-gray-100 uppercase tracking-tighter">
                        {{ $sdg->title }}
                    </h2>
                    <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mt-1">
                        {{ __('Goal Specific Performance Monitoring') }}
                    </p>
                </div>
            </div>
            <p class="text-lg text-gray-600 dark:text-gray-400 leading-relaxed max-w-3xl font-medium">
                {{ $sdg->description }}
            </p>
        </div>

        <div
            class="flex items-center gap-4 bg-white dark:bg-gray-900 px-6 py-4 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-xl shadow-gray-200/50 dark:shadow-none">
            <div class="text-right">
                <div class="text-[10px] font-black uppercase text-gray-400 mb-1">{{ __('Composite Score') }}</div>
                <div class="text-3xl font-black text-indigo-600 leading-none">{{ round($sdg->composite_score) }}</div>
            </div>
            <div class="h-10 w-[1px] bg-gray-100 dark:bg-gray-800 mx-2"></div>
            <span
                class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest text-white {{ $sdg->performance_color_class }}">
                {{ $sdg->performance_label }}
            </span>
        </div>
    </div>

    <!-- Summary Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
        <div
            class="bg-white dark:bg-gray-900 p-8 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-lg shadow-gray-100/50 dark:shadow-none text-center group hover:border-indigo-500 transition-colors">
            <div class="text-4xl font-black mb-2 text-gray-900 dark:text-gray-100">{{ $totalIndicators }}</div>
            <div class="text-[10px] font-black uppercase text-gray-400 tracking-widest">{{ __('Total Indicators') }}
            </div>
        </div>
        <div
            class="bg-white dark:bg-gray-900 p-8 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-lg shadow-gray-100/50 dark:shadow-none text-center group hover:border-sdg-frontrunner transition-colors">
            <div class="text-4xl font-black mb-2 text-sdg-frontrunner">{{ $onTrackCount + $achievedCount }}</div>
            <div class="text-[10px] font-black uppercase text-gray-400 tracking-widest">
                {{ __('Front Runner/Achieved') }}
            </div>
        </div>
        <div
            class="bg-white dark:bg-gray-900 p-8 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-lg shadow-gray-100/50 dark:shadow-none text-center group hover:border-sdg-performer transition-colors">
            <div class="text-4xl font-black mb-2 text-sdg-performer">
                {{ $totalIndicators - ($onTrackCount + $achievedCount + $atRiskCount) }}
            </div>
            <div class="text-[10px] font-black uppercase text-gray-400 tracking-widest">{{ __('Performers') }}</div>
        </div>
        <div
            class="bg-white dark:bg-gray-900 p-8 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-lg shadow-gray-100/50 dark:shadow-none text-center group hover:border-sdg-aspirant transition-colors">
            <div class="text-4xl font-black mb-2 text-sdg-aspirant">{{ $atRiskCount }}</div>
            <div class="text-[10px] font-black uppercase text-gray-400 tracking-widest">{{ __('Aspirants') }}</div>
        </div>
    </div>

    {{-- Goal-wise Performance Chart --}}
    <div
        class="mb-12 bg-white dark:bg-gray-900 p-10 rounded-[3rem] border border-gray-100 dark:border-gray-800 shadow-xl shadow-gray-100/50 dark:shadow-none">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="text-2xl font-black text-gray-900 dark:text-gray-100 uppercase tracking-tighter">
                    {{ __('Goal-wise Performance') }}
                </h3>
                <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mt-1">
                    {{ __('Composite Score Trends (2022-2024)') }}
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-black uppercase text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span>{{ __('Year-over-Year Analysis') }}</span>
            </div>
        </div>
        <div class="relative h-80">
            <canvas id="performanceChart"></canvas>
        </div>
    </div>

    {{-- Tabs Section --}}
    <div x-data="{ activeTab: 'indicators' }" class="mb-12">
        <div class="flex items-center gap-4 mb-8 bg-gray-50/50 dark:bg-gray-800/30 p-2 rounded-3xl w-fit">
            <button @click="activeTab = 'indicators'"
                :class="activeTab === 'indicators' ? 'bg-white dark:bg-gray-900 text-indigo-600 shadow-xl shadow-gray-200/50 dark:shadow-none' : 'text-gray-400 hover:text-gray-600 dark:hover:text-gray-200'"
                class="px-8 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition-all duration-300">
                {{ __('Indicators') }}
            </button>
            <button @click="activeTab = 'rankings'"
                :class="activeTab === 'rankings' ? 'bg-white dark:bg-gray-900 text-indigo-600 shadow-xl shadow-gray-200/50 dark:shadow-none' : 'text-gray-400 hover:text-gray-600 dark:hover:text-gray-200'"
                class="px-8 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition-all duration-300">
                {{ __('Municipality Rankings') }}
            </button>
        </div>

        {{-- Indicators Tab --}}
        <div x-show="activeTab === 'indicators'" x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform translate-y-4"
            x-transition:enter-end="opacity-100 transform translate-y-0">
            <!-- Search & Filter Area -->
            <div class="flex flex-col md:flex-row gap-6 mb-10">
                <div class="relative flex-1" wire:key="search-container">
                    <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" wire:model.live="search"
                        placeholder="{{ __('Search indicator code or title...') }}"
                        class="w-full bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-3xl pl-14 pr-6 py-5 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-bold shadow-xl shadow-gray-100/30 dark:shadow-none">
                </div>
                <div class="md:w-72">
                    <select wire:model.live="filterStatus"
                        class="w-full bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-3xl px-8 py-5 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-bold shadow-xl shadow-gray-100/30 dark:shadow-none appearance-none">
                        <option value="">{{ __('All Statuses') }}</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->id }}">{{ __($status->name) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Indicator Cards -->
            <div class="grid grid-cols-1 gap-6">
                @forelse($sdg->indicators as $indicator)
                    <a href="{{ route('public.indicators.show', $indicator->id) }}" class="group block"
                        wire:key="indicator-{{ $indicator->id }}">
                        <div
                            class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-[2.5rem] p-4 pr-10 shadow-xl shadow-gray-200/40 dark:shadow-none hover:shadow-2xl hover:scale-[1.01] hover:border-indigo-500 transition-all duration-500">
                            <div class="flex flex-col md:flex-row items-center gap-8">
                                <!-- Left Info -->
                                <div class="flex-1 flex items-center gap-8">
                                    <div
                                        class="w-24 h-24 rounded-[2rem] bg-gray-50 dark:bg-gray-800/50 flex flex-col items-center justify-center shrink-0 border border-gray-100 dark:border-gray-700">
                                        <span
                                            class="text-[10px] font-black uppercase text-gray-400 mb-1">{{ __('Indicator') }}</span>
                                        <span
                                            class="text-xl font-black text-indigo-600 leading-none">{{ $indicator->code }}</span>
                                    </div>

                                    <div>
                                        <h4
                                            class="text-xl font-black text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 transition tracking-tight">
                                            {{ $indicator->title }}
                                        </h4>
                                        <div class="flex items-center gap-4 mt-3">
                                            <span
                                                class="px-3 py-1 bg-gray-100 dark:bg-gray-800 rounded-full text-[10px] font-black uppercase tracking-widest text-gray-500">{{ __($indicator->category->name ?? 'Policy') }}</span>
                                            <span class="text-xs font-bold text-gray-400">{{ __('Target Year:') }}
                                                <span
                                                    class="text-gray-900 dark:text-gray-200">{{ $indicator->target_year ?? '2030' }}</span></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Stats -->
                                <div class="flex items-center gap-12">
                                    <div class="text-center">
                                        <div class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">
                                            {{ __('Latest Value') }}
                                        </div>
                                        <div class="text-3xl font-black text-gray-900 dark:text-gray-100 leading-none">
                                            {{ $indicator->latestValue ?? '0.0' }}
                                        </div>
                                        <div class="text-[10px] font-black uppercase text-gray-400 mt-1">
                                            {{ __($indicator->unit ?? 'Unit') }}
                                        </div>
                                    </div>

                                    <div class="flex flex-col items-center gap-2">
                                        <div class="text-[10px] font-black uppercase tracking-widest text-gray-400">
                                            {{ __('Classification') }}
                                        </div>
                                        <span
                                            class="px-5 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest text-white shadow-xl {{ $indicator->performance_color_class }}">
                                            {{ $indicator->performance_label }}
                                        </span>
                                    </div>

                                    <div
                                        class="hidden lg:block w-48 bg-gray-100 dark:bg-gray-800 rounded-full h-3 overflow-hidden relative">
                                        <div class="h-full rounded-full transition-all duration-1000 ease-out {{ $indicator->performance_color_class }}"
                                            style="width: {{ min(100, $indicator->progress_to_target ?? 0) }}%"></div>
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <span
                                                class="text-[8px] font-black text-white mix-blend-difference">{{ round($indicator->progress_to_target ?? 0) }}%</span>
                                        </div>
                                    </div>

                                    <div
                                        class="w-12 h-12 rounded-2xl bg-gray-50 dark:bg-gray-800 flex items-center justify-center group-hover:bg-indigo-600 transition-colors">
                                        <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition-colors"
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
                    <div
                        class="text-center py-24 bg-white dark:bg-gray-900 rounded-[3rem] border-2 border-dashed border-gray-100 dark:border-gray-800">
                        <div
                            class="w-20 h-20 bg-gray-50 dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-black text-gray-900 dark:text-gray-100 uppercase tracking-tighter">
                            {{ __('No Indicators Found') }}
                        </h3>
                        <p class="text-gray-500 mt-2 font-bold uppercase text-[10px] tracking-widest pl-2">
                            {{ __('Try adjusting your filters or search terms') }}
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Rankings Tab --}}
        <div x-show="activeTab === 'rankings'" x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform translate-y-4"
            x-transition:enter-end="opacity-100 transform translate-y-0">
            <div
                class="bg-white dark:bg-gray-900 p-10 rounded-[3rem] border border-gray-100 dark:border-gray-800 shadow-xl shadow-gray-100/50 dark:shadow-none">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-2xl font-black text-gray-900 dark:text-gray-100 uppercase tracking-tighter">
                            {{ __('Regional Performance') }}
                        </h3>
                        <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mt-1">
                            {{ __('Ranking by Municipality') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2 px-4 py-2 bg-indigo-50 dark:bg-indigo-900/20 rounded-full">
                        <span
                            class="text-xs font-black uppercase text-indigo-600 dark:text-indigo-400">{{ __('2024 Data') }}</span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-100 dark:border-gray-800">
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-widest text-gray-400">
                                    {{ __('Rank') }}
                                </th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-widest text-gray-400">
                                    {{ __('Municipality') }}
                                </th>
                                <th
                                    class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-gray-400">
                                    {{ __('Score 2024') }}
                                </th>
                                <th
                                    class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-gray-400">
                                    {{ __('Score 2023') }}
                                </th>
                                <th
                                    class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-gray-400">
                                    {{ __('Change') }}
                                </th>
                                <th
                                    class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-gray-400">
                                    {{ __('Status') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($municipalityRankings as $ranking)
                                <tr
                                    class="border-b border-gray-50 dark:border-gray-800/50 hover:bg-gray-50 dark:hover:bg-gray-800/30 transition-colors">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded-xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                                                <span
                                                    class="text-lg font-black text-gray-900 dark:text-gray-100">{{ $ranking['rank'] }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <a href="{{ route('public.municipalities.show', $ranking['municipality_id']) }}"
                                            class="flex flex-col group/muni">
                                            <span
                                                class="text-sm font-black text-gray-900 dark:text-gray-100 group-hover/muni:text-indigo-600 transition">{{ $ranking['municipality_name'] }}</span>
                                            <span
                                                class="text-[10px] font-bold text-gray-400 uppercase">{{ $ranking['municipality_code'] }}</span>
                                        </a>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        <span
                                            class="text-2xl font-black text-gray-900 dark:text-gray-100">{{ number_format($ranking['score_current'], 1) }}</span>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        <span
                                            class="text-lg font-bold text-gray-400">{{ number_format($ranking['score_previous'], 1) }}</span>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            @if($ranking['change'] > 0)
                                                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                                </svg>
                                                <span
                                                    class="text-sm font-black text-green-500">+{{ number_format($ranking['change'], 1) }}</span>
                                            @elseif($ranking['change'] < 0)
                                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                                </svg>
                                                <span
                                                    class="text-sm font-black text-red-500">{{ number_format($ranking['change'], 1) }}</span>
                                            @else
                                                <span class="text-sm font-black text-gray-400">—</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        <span
                                            class="px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest text-white shadow-lg"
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