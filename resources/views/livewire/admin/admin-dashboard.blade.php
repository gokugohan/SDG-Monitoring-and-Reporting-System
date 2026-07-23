<div>
    <div>
        <!-- Header Section -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800 dark:text-white/90">
                    Dashboard
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    SDG monitoring and institutional performance overview
                </p>
            </div>

            <!-- Export Actions -->
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('console.reports.sdg-summary.pdf') }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-white/[0.03] px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/10 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    SDG Summary
                </a>
                <a href="{{ route('console.reports.municipalities.pdf') }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-white/[0.03] px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/10 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    Municipality Comparison
                </a>
            </div>
        </div>

        <!-- Metric Row -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 mb-6">
            <!-- Indicators Tracked -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                <span class="text-sm text-gray-500 dark:text-gray-400">Indicators Tracked</span>
                <div class="mt-2 flex items-baseline gap-2">
                    <h4 class="text-title-sm font-bold text-gray-800 dark:text-white/90 tabular-nums" style="font-size:1.75rem;line-height:2.25rem">{{ $stats['total_indicators'] }}</h4>
                    <span class="text-xs text-gray-400">across {{ $stats['total_sdgs'] }} SDGs</span>
                </div>
            </div>

            <!-- Measurements -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                <span class="text-sm text-gray-500 dark:text-gray-400">Measurements</span>
                <div class="mt-2 flex items-center gap-2">
                    <h4 class="font-bold text-gray-800 dark:text-white/90 tabular-nums" style="font-size:1.75rem;line-height:2.25rem">{{ $stats['total_data_points'] }}</h4>
                    @if($stats['data_points_trend'] > 0)
                        <span class="inline-flex items-center gap-0.5 rounded-full bg-success-50 px-2 py-0.5 text-xs font-medium text-success-600 dark:bg-success-500/15 dark:text-success-500">
                            <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4l7 8h-5v8h-4v-8H5z"/></svg>
                            {{ $stats['data_points_trend'] }}%
                        </span>
                    @elseif($stats['data_points_trend'] < 0)
                        <span class="inline-flex items-center gap-0.5 rounded-full bg-error-50 px-2 py-0.5 text-xs font-medium text-error-600 dark:bg-error-500/15 dark:text-error-500">
                            <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 20l-7-8h5V4h4v8h5z"/></svg>
                            {{ abs($stats['data_points_trend']) }}%
                        </span>
                    @endif
                </div>
                <span class="text-xs text-gray-400">Vs last month</span>
            </div>

            <!-- Pending Approvals -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                <span class="text-sm text-gray-500 dark:text-gray-400">Pending Approvals</span>
                <div class="mt-2 flex items-center gap-2">
                    <h4 class="font-bold text-gray-800 dark:text-white/90 tabular-nums" style="font-size:1.75rem;line-height:2.25rem">{{ $stats['pending_approvals'] }}</h4>
                    @if($stats['approval_rate'] !== null)
                        <span class="inline-flex items-center rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                            {{ $stats['approval_rate'] }}% approved
                        </span>
                    @endif
                </div>
                <span class="text-xs text-gray-400">Awaiting review</span>
            </div>

            <!-- Platform Users -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                <span class="text-sm text-gray-500 dark:text-gray-400">Platform Users</span>
                <div class="mt-2 flex items-center gap-2">
                    <h4 class="font-bold text-gray-800 dark:text-white/90 tabular-nums" style="font-size:1.75rem;line-height:2.25rem">{{ $stats['total_users'] }}</h4>
                    @if($stats['new_users_this_month'] > 0)
                        <span class="inline-flex items-center gap-0.5 rounded-full bg-success-50 px-2 py-0.5 text-xs font-medium text-success-600 dark:bg-success-500/15 dark:text-success-500">
                            <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4l7 8h-5v8h-4v-8H5z"/></svg>
                            +{{ $stats['new_users_this_month'] }}
                        </span>
                    @endif
                </div>
                <span class="text-xs text-gray-400">{{ $stats['total_organizations'] }} partner institutions</span>
            </div>
        </div>

        <!-- Hero Chart -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6 mb-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Data Collection Activity</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Measurements submitted over the last 12 months</p>
                </div>
                <span class="inline-flex w-fit items-center rounded-lg border border-gray-200 dark:border-gray-700 px-3 py-1.5 text-xs font-medium text-gray-600 dark:text-gray-300">
                    Last 12 months
                </span>
            </div>
            <div class="h-[280px] relative">
                <canvas id="monthlySubmissionsChart"></canvas>
            </div>
        </div>

        <!-- Three Column Row -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-6">
            <!-- Top Contributing Organizations -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4">Top Contributing Organizations</h3>
                <div class="space-y-0">
                    <div class="grid grid-cols-[1fr_auto] gap-2 pb-2 text-xs text-gray-400 border-b border-gray-100 dark:border-gray-800">
                        <span>Organization</span>
                        <span>Measurements</span>
                    </div>
                    @forelse($topOrganizations as $org)
                        <div class="grid grid-cols-[1fr_auto] items-center gap-2 py-3 border-b border-gray-50 dark:border-gray-800/50 last:border-0">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-200 truncate">{{ $org->name }}</span>
                            <span class="text-sm font-semibold text-gray-800 dark:text-white/90 tabular-nums">{{ $org->data_points_count }}</span>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-gray-400">No submissions yet.</p>
                    @endforelse
                </div>
                <a href="{{ route('console.organizations.index') }}" wire:navigate
                    class="mt-4 flex w-full items-center justify-center gap-1.5 rounded-lg border border-gray-200 dark:border-gray-700 px-4 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                    All Organizations
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                </a>
            </div>

            <!-- Most Reported Indicators -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4">Most Reported Indicators</h3>
                <div class="space-y-0">
                    <div class="grid grid-cols-[1fr_auto] gap-2 pb-2 text-xs text-gray-400 border-b border-gray-100 dark:border-gray-800">
                        <span>Indicator</span>
                        <span>Measurements</span>
                    </div>
                    @forelse($topIndicators as $ind)
                        <div class="grid grid-cols-[1fr_auto] items-center gap-2 py-3 border-b border-gray-50 dark:border-gray-800/50 last:border-0">
                            <div class="min-w-0">
                                <span class="block text-sm font-medium text-brand-600 dark:text-brand-400">{{ $ind->code }}</span>
                                <span class="block text-xs text-gray-400 truncate">{{ Str::limit($ind->title, 30) }}</span>
                            </div>
                            <span class="text-sm font-semibold text-gray-800 dark:text-white/90 tabular-nums">{{ $ind->data_points_count }}</span>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-gray-400">No submissions yet.</p>
                    @endforelse
                </div>
                <a href="{{ route('console.indicators.index') }}" wire:navigate
                    class="mt-4 flex w-full items-center justify-center gap-1.5 rounded-lg border border-gray-200 dark:border-gray-700 px-4 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                    All Indicators
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                </a>
            </div>

            <!-- SDG Performance Headline -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4">National SDG Performance</h3>
                <div class="flex items-baseline gap-1">
                    <span class="text-3xl font-bold text-gray-800 dark:text-white/90 tabular-nums">{{ $globalScore }}</span>
                    <span class="text-sm text-gray-400">/ 100</span>
                </div>
                <span class="mt-2 inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium {{ $globalColorClass }}">{{ $globalLabel }}</span>
                <div class="mt-4 h-[140px] relative">
                    <canvas id="sdgRadarChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Two Column Chart Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4">Status Distribution</h3>
                <div class="h-[300px] relative">
                    <canvas id="statusDoughnutChart"></canvas>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4">Top & Bottom Indicators</h3>
                <div class="h-[300px] relative">
                    <canvas id="topBottomChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Missing Data + Recent Submissions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Missing Data</h3>
                    <span class="text-xs font-medium text-error-500 dark:text-error-400">Action required</span>
                </div>
                <div class="space-y-3">
                    @forelse ($indicatorsMissingData as $indicator)
                        <div class="flex items-center justify-between rounded-lg border border-gray-100 dark:border-gray-800 p-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 shrink-0 rounded-lg flex items-center justify-center text-white text-xs font-semibold"
                                    style="background-color: {{ $indicator->sdg->color_code }}">
                                    {{ $indicator->sdg->number }}
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $indicator->code }}</div>
                                    <div class="text-xs text-gray-500 truncate">{{ Str::limit($indicator->title, 40) }}</div>
                                </div>
                            </div>
                            <a href="{{ route('console.indicators.data-points', $indicator->id) }}"
                                class="p-1.5 shrink-0 text-gray-400 hover:text-brand-600 rounded-lg hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </a>
                        </div>
                    @empty
                        <p class="py-10 text-center text-sm text-gray-500">All indicators have data for this cycle.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
                <div class="flex items-center justify-between p-5 pb-0 md:p-6 md:pb-0">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Recent Submissions</h3>
                    <a href="{{ route('console.data-approval') }}" wire:navigate class="text-sm font-medium text-brand-600 dark:text-brand-400 hover:text-brand-700 transition-colors">See all</a>
                </div>
                <div class="overflow-x-auto mt-4">
                    <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-800">
                        <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Indicator</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Year</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Value</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Contributor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($recentDataPoints as $dp)
                                <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                                    <td class="px-4 py-3">
                                        <div class="text-sm font-medium text-brand-600 dark:text-brand-400">{{ $dp->indicator->code }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $dp->year }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100 tabular-nums">
                                        {{ number_format($dp->value, 2) }}</td>
                                    <td class="px-4 py-3">
                                        <div class="text-xs text-gray-500 truncate max-w-[140px]">
                                            {{ $dp->organization->name ?? 'System' }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-10 text-center">
                                        <p class="text-sm text-gray-400">No measurements recorded yet.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('livewire:navigated', () => { initAdminCharts(); });

    function initAdminCharts() {
        const chartData = @json($chartData);

        // SDG Radar
        const radarCtx = document.getElementById('sdgRadarChart');
        if (radarCtx) {
            new Chart(radarCtx, {
                type: 'radar',
                data: {
                    labels: chartData.radar.labels,
                    datasets: [{
                        label: 'Composite Score',
                        data: chartData.radar.data,
                        backgroundColor: 'rgba(70, 95, 255, 0.15)',
                        borderColor: '#465FFF',
                        borderWidth: 2,
                        pointBackgroundColor: '#465FFF',
                        pointRadius: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        r: {
                            beginAtZero: true,
                            max: 100,
                            ticks: { display: false, stepSize: 25 },
                            pointLabels: { font: { size: 8 } }
                        }
                    }
                }
            });
        }

        // Status Doughnut
        const doughnutCtx = document.getElementById('statusDoughnutChart');
        if (doughnutCtx) {
            new Chart(doughnutCtx, {
                type: 'doughnut',
                data: {
                    labels: chartData.statusDoughnut.labels,
                    datasets: [{
                        data: chartData.statusDoughnut.data,
                        backgroundColor: chartData.statusDoughnut.colors,
                        borderWidth: 0,
                        spacing: 3,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: { position: 'bottom', labels: { padding: 15, font: { size: 10, weight: 'bold' }, usePointStyle: true } }
                    }
                }
            });
        }

        // Monthly Submissions (hero chart)
        const monthlyCtx = document.getElementById('monthlySubmissionsChart');
        if (monthlyCtx) {
            new Chart(monthlyCtx, {
                type: 'bar',
                data: {
                    labels: chartData.monthlySubmissions.labels,
                    datasets: [{
                        label: 'Measurements',
                        data: chartData.monthlySubmissions.data,
                        backgroundColor: '#465FFF',
                        borderRadius: 6,
                        maxBarThickness: 28,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { backgroundColor: '#1D2939', padding: 10, cornerRadius: 8 }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { font: { size: 11 }, color: '#98A2B3' }, grid: { color: 'rgba(152,162,179,0.12)' } },
                        x: { ticks: { font: { size: 11 }, color: '#98A2B3' }, grid: { display: false } }
                    }
                }
            });
        }

        // Top/Bottom Indicators
        const tbCtx = document.getElementById('topBottomChart');
        if (tbCtx) {
            const topLabels = chartData.topBottomIndicators.top.labels;
            const topData = chartData.topBottomIndicators.top.data;
            const bottomLabels = chartData.topBottomIndicators.bottom.labels;
            const bottomData = chartData.topBottomIndicators.bottom.data;

            new Chart(tbCtx, {
                type: 'bar',
                data: {
                    labels: [...topLabels, ...bottomLabels],
                    datasets: [{
                        label: 'Progress %',
                        data: [...topData, ...bottomData],
                        backgroundColor: [...topData.map(() => '#12B76A'), ...bottomData.map(() => '#F04438')],
                        borderRadius: 6,
                        barThickness: 18,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { beginAtZero: true, max: 100, ticks: { font: { size: 10 }, callback: v => v + '%' }, grid: { color: 'rgba(0,0,0,0.03)' } },
                        y: { ticks: { font: { size: 10, weight: 'bold' } }, grid: { display: false } }
                    }
                }
            });
        }
    }

    initAdminCharts();
</script>
@endpush
