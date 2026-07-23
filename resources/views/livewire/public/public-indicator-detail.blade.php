<div>
    <!-- Navigation Breadcrumb -->
    <nav class="mb-8 flex items-center gap-2" aria-label="{{ __('Breadcrumb') }}">
        <a href="{{ route('home') }}" wire:navigate
            class="text-xs font-medium text-ink-500 transition-colors hover:text-accent-700 dark:text-ink-400 dark:hover:text-accent-400">{{ __('Portal') }}</a>
        <svg class="h-3 w-3 text-ink-300 dark:text-ink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <a href="{{ route('public.sdgs.detail', $indicator->sdg) }}" wire:navigate
            class="flex items-center gap-2 text-xs font-medium text-ink-500 transition-colors hover:text-accent-700 dark:text-ink-400 dark:hover:text-accent-400">
            <img src="{{ asset('assets/images/sdgs/sdg-' . $indicator->sdg->number . '.png') }}"
                class="h-4 w-4 rounded" alt="">
            {{ __('Goal') }} {{ $indicator->sdg->number }}</a>
        <svg class="h-3 w-3 text-ink-300 dark:text-ink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-xs font-medium text-accent-700 dark:text-accent-400">{{ $indicator->code }}</span>
    </nav>

    <!-- Header Section -->
    <div class="mb-8 flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
        <div class="max-w-4xl">
            <h1 class="mb-2 font-heading text-3xl font-semibold text-ink-900 dark:text-white">
                {{ $indicator->title }}
            </h1>
            <p class="text-sm leading-relaxed text-ink-600 dark:text-ink-400">
                {{ $indicator->description ?? __('Monitoring sustainable development progress through rigorous data collection and analysis.') }}
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button wire:click="exportData" type="button"
                class="cursor-pointer rounded-lg bg-ink-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-ink-800 dark:bg-white dark:text-ink-900 dark:hover:bg-ink-200">
                {{ __('Export CSV') }}
            </button>
            <a href="{{ route('console.reports.indicator.pdf', $indicator->id) }}"
                class="inline-flex cursor-pointer items-center rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-red-700">
                {{ __('PDF Report') }}
            </a>
            <a href="{{ route('console.reports.indicator.excel', $indicator->id) }}"
                class="inline-flex cursor-pointer items-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-emerald-700">
                {{ __('Excel Report') }}
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        <!-- Left Analysis Column -->
        <div class="space-y-6 lg:col-span-4">
            <!-- Latest Status Card -->
            <div class="rounded-xl border border-ink-200 bg-white p-6 dark:border-ink-700 dark:bg-ink-900">
                <span class="mb-4 block text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Current Performance') }}</span>
                <div class="mb-6 flex items-baseline gap-2">
                    <span class="text-4xl font-semibold tabular-nums text-ink-900 dark:text-white">{{ $indicator->latestValue ?? '0.0' }}</span>
                    <span class="text-sm font-medium text-ink-500 dark:text-ink-400">{{ __($indicator->unit) }}</span>
                </div>

                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between rounded-lg border border-ink-100 bg-ink-50 p-3 dark:border-ink-700 dark:bg-ink-800/50">
                        <span class="text-xs font-medium text-ink-600 dark:text-ink-400">{{ __('Reporting Year') }}</span>
                        <span class="text-sm font-semibold text-ink-900 dark:text-ink-100">{{ $indicator->latestYear ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border border-ink-100 bg-ink-50 p-3 dark:border-ink-700 dark:bg-ink-800/50">
                        <span class="text-xs font-medium text-ink-600 dark:text-ink-400">{{ __('Status') }}</span>
                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium text-white {{ $indicator->performance_color_class }}">
                            {{ $indicator->performance_label }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Target & Progress Card -->
            <div class="rounded-xl bg-ink-900 p-6 text-white shadow-sm dark:bg-accent-900/60">
                <div class="mb-6 flex items-start justify-between">
                    <div>
                        <span class="mb-1 block text-xs font-medium text-accent-300">{{ __('Target for') }} {{ $indicator->target_year ?? '2030' }}</span>
                        <div class="text-2xl font-semibold">{{ $indicator->target_value ?? 'TBD' }} <span class="text-sm text-accent-300">{{ __($indicator->unit) }}</span></div>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10">
                        <svg class="h-5 w-5 text-accent-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="flex items-end justify-between">
                        <span class="text-xs font-medium text-accent-300">{{ __('Progress to Target') }}</span>
                        <span class="text-xl font-semibold tabular-nums">{{ $indicator->progress_to_target ?? 0 }}%</span>
                    </div>
                    <div class="h-2 w-full overflow-hidden rounded-full bg-white/10">
                        <div class="h-full rounded-full bg-white transition-all duration-500"
                            style="width: {{ min(100, $indicator->progress_to_target ?? 0) }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Context Info -->
            <div class="rounded-xl border border-ink-200 bg-white p-6 dark:border-ink-700 dark:bg-ink-900">
                <h2 class="mb-4 text-xs font-medium text-ink-500 dark:text-ink-400">
                    {{ __('Metadata & Sources') }}
                </h2>
                <div class="space-y-4">
                    <div>
                        <span class="mb-2 block text-xs font-medium text-ink-600 dark:text-ink-400">{{ __('Custodian Organizations') }}</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach($indicator->organizations as $org)
                                <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-ink-600 ring-1 ring-inset ring-ink-200 dark:text-ink-300 dark:ring-ink-700">{{ $org->name }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <span class="mb-1 block text-xs font-medium text-ink-600 dark:text-ink-400">{{ __('Frequency of Monitoring') }}</span>
                        <p class="text-sm font-medium text-ink-900 dark:text-ink-100">
                            {{ __('Annual Collection Cycle') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Visual Column -->
        <div class="space-y-6 lg:col-span-8">
            <!-- Visualization Canvas -->
            <div class="rounded-xl border border-ink-200 bg-white p-6 dark:border-ink-700 dark:bg-ink-900">
                <div class="mb-6 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-ink-900 dark:text-white">
                        {{ __('Time Series Analysis') }}
                    </h2>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('public.map', ['indicator' => $indicator->slug]) }}" wire:navigate
                            class="inline-flex cursor-pointer items-center rounded-lg bg-accent-50 px-4 py-2 text-sm font-medium text-accent-700 shadow-sm transition-colors hover:bg-ink-900 hover:text-white dark:bg-accent-900/30 dark:text-accent-400 dark:hover:bg-accent-600">
                            <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                            {{ __('GIS Visualization') }}
                        </a>
                    </div>
                </div>

                <div class="relative h-[400px] w-full">
                    <canvas id="progressChart"></canvas>
                </div>
            </div>

            <!-- Raw Data Table -->
            <div class="rounded-xl border border-ink-200 bg-white p-6 dark:border-ink-700 dark:bg-ink-900">
                <h2 class="mb-6 text-lg font-semibold text-ink-900 dark:text-white">
                    {{ __('Data Points Breakdown') }}
                </h2>
                <div class="overflow-hidden rounded-lg border border-ink-200 dark:border-ink-700">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-ink-200 bg-ink-50 dark:border-ink-700 dark:bg-ink-800/50">
                                <th class="px-4 py-3 text-xs font-medium text-ink-500 dark:text-ink-400">
                                    {{ __('Fiscal Year') }}
                                </th>
                                <th class="px-4 py-3 text-xs font-medium text-ink-500 dark:text-ink-400">
                                    {{ __('Observed Value') }}
                                </th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-ink-500 dark:text-ink-400">
                                    {{ __('Notes') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink-100 dark:divide-ink-700">
                            @foreach($indicator->dataPoints as $dp)
                                <tr class="transition-colors hover:bg-ink-50 dark:hover:bg-white/5">
                                    <td class="px-4 py-3 text-sm font-medium text-ink-900 dark:text-ink-100">
                                        {{ $dp->year }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <span class="text-base font-semibold tabular-nums text-accent-700 dark:text-accent-400">{{ $dp->value }}</span>
                                            <span class="text-xs font-medium text-ink-500 dark:text-ink-400">{{ __($indicator->unit) }}</span>
                                        </div>
                                    </td>
                                    <td class="max-w-xs truncate px-4 py-3 text-right text-xs text-ink-500 dark:text-ink-400">
                                        {{ $dp->source_document ?? $dp->notes ?? __('Validated Official Data') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Action -->
    <div class="mt-12 flex justify-center">
        <a href="{{ route('public.sdgs.detail', $indicator->sdg) }}" wire:navigate
            class="group inline-flex cursor-pointer items-center gap-4 rounded-xl border border-ink-200 bg-white px-6 py-4 shadow-sm transition-shadow hover:shadow-md dark:border-ink-700 dark:bg-ink-900">
            <img src="{{ asset('assets/images/sdgs/sdg-' . $indicator->sdg->number . '.png') }}"
                alt="SDG {{ $indicator->sdg->number }}" class="h-12 w-12 rounded-lg shadow-sm">
            <div>
                <span class="block text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Back to Goal Monitoring') }}</span>
                <span class="text-sm font-semibold text-ink-900 dark:text-ink-100">{{ __('Goal') }} {{ $indicator->sdg->number }}: {{ $indicator->sdg->title }}</span>
            </div>
        </a>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:navigated', () => {
            initIndicatorChart();
        });

        function initIndicatorChart() {
            const ctx = document.getElementById('progressChart');
            if (!ctx) return;

            const chartData = @json($chartData);
            const labels = chartData.map(d => d.year);
            const data = chartData.map(d => d.value);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: "{{ __('Observed Progress') }}",
                        data: data,
                        borderColor: '#0369A1',
                        backgroundColor: (context) => {
                            const chart = context.chart;
                            const { ctx, chartArea } = chart;
                            if (!chartArea) return null;
                            const gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                            gradient.addColorStop(0, 'rgba(3, 105, 161, 0)');
                            gradient.addColorStop(1, 'rgba(3, 105, 161, 0.18)');
                            return gradient;
                        },
                        borderWidth: 4,
                        fill: true,
                        tension: 0.45,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#0369A1',
                        pointBorderWidth: 3,
                        pointHoverBorderWidth: 3,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { top: 20, bottom: 20, left: 10, right: 30 } },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0F172A',
                            padding: 16,
                            titleFont: { size: 14, weight: '700' },
                            bodyFont: { size: 13, weight: '600' },
                            cornerRadius: 10,
                            displayColors: false,
                            callbacks: {
                                label: function (context) {
                                    return ` {{ __('Value:') }} ${context.parsed.y} {{ $indicator->unit }}`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            grid: { color: 'rgba(100, 116, 139, 0.1)', drawBorder: false },
                            ticks: {
                                color: '#94A3B8',
                                font: { size: 11, weight: 'bold' },
                                padding: 15,
                                callback: function (value) { return value + ' {{ $indicator->unit }}'; }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#94A3B8', font: { size: 11, weight: 'bold' }, padding: 15 }
                        }
                    }
                }
            });
        }

        initIndicatorChart();
    </script>
@endpush
