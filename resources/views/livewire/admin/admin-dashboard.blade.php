<div class="py-8 px-6 lg:px-10">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-950 dark:text-white">
                Dashboard
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                SDG monitoring and institutional performance overview
            </p>
        </div>

        <!-- Export Actions -->
        <div class="flex flex-wrap gap-2 mb-8">
            <a href="{{ route('admin.reports.sdg-summary.pdf') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                SDG Summary PDF
            </a>
            <a href="{{ route('admin.reports.sdg-summary.excel') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                SDG Summary Excel
            </a>
            <a href="{{ route('admin.reports.municipalities.pdf') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                Municipality Comparison PDF
            </a>
            <a href="{{ route('admin.reports.municipalities.excel') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                Municipality Comparison Excel
            </a>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-10">
            <div class="glass-card p-5">
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Total SDGs</div>
                <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">
                    {{ $stats['total_sdgs'] }}</div>
            </div>

            <div class="glass-card p-5">
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Indicators</div>
                <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">
                    {{ $stats['total_indicators'] }}</div>
            </div>

            <div class="glass-card p-5">
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Measurements</div>
                <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">
                    {{ $stats['total_data_points'] }}</div>
            </div>

            <div class="glass-card p-5">
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Institutions</div>
                <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">
                    {{ $stats['total_organizations'] }}</div>
            </div>

            <div class="glass-card p-5">
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Users</div>
                <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">
                    {{ $stats['total_users'] }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Data Points -->
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3">
                    <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100">Recent Submissions</h3>
                    <span class="text-xs text-gray-400 dark:text-gray-500">Latest activity</span>
                </div>

                <div class="glass-card overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-800">
                        <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                    Indicator</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                    Year</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                    Value</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                    Contributor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($recentDataPoints as $dp)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                                    <td class="px-4 py-3">
                                        <div class="text-sm font-medium text-indigo-600">{{ $dp->indicator->code }}</div>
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
                                        <p class="text-sm text-gray-400">
                                            No measurements recorded yet.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Missing Data Alerts -->
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3">
                    <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100">Missing Data</h3>
                    <span class="text-xs text-red-500 dark:text-red-400">Action required</span>
                </div>

                <div class="space-y-3">
                    @forelse ($indicatorsMissingData as $indicator)
                        <div class="glass-card p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-semibold"
                                        style="background-color: {{ $indicator->sdg->color_code }}">
                                        {{ $indicator->sdg->number }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $indicator->code }}</div>
                                        <div class="text-xs text-gray-500">
                                            {{ Str::limit($indicator->title, 45) }}</div>
                                    </div>
                                </div>
                                <a href="{{ route('admin.indicators.data-points', $indicator->id) }}"
                                    class="p-1.5 text-gray-400 hover:text-indigo-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center glass-card">
                            <p class="text-sm text-gray-500">All indicators have data for this cycle.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="mt-10 grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- SDG Radar Chart -->
            <div class="glass-card p-5">
                <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-4">SDG Performance</h3>
                <div class="h-[350px] relative">
                    <canvas id="sdgRadarChart"></canvas>
                </div>
            </div>

            <!-- Status Distribution Doughnut -->
            <div class="glass-card p-5">
                <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-4">Status Distribution</h3>
                <div class="h-[350px] relative">
                    <canvas id="statusDoughnutChart"></canvas>
                </div>
            </div>

            <!-- Monthly Submissions Bar Chart -->
            <div class="glass-card p-5">
                <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-4">Monthly Submissions</h3>
                <div class="h-[350px] relative">
                    <canvas id="monthlySubmissionsChart"></canvas>
                </div>
            </div>

            <!-- Top/Bottom Indicators Horizontal Bar -->
            <div class="glass-card p-5">
                <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-4">Top & Bottom Indicators</h3>
                <div class="h-[350px] relative">
                    <canvas id="topBottomChart"></canvas>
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
                        backgroundColor: 'rgba(99, 102, 241, 0.15)',
                        borderColor: '#6366F1',
                        borderWidth: 2,
                        pointBackgroundColor: '#6366F1',
                        pointRadius: 4,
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
                            ticks: { stepSize: 20, font: { size: 9 } },
                            pointLabels: { font: { size: 10, weight: 'bold' } }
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

        // Monthly Submissions
        const monthlyCtx = document.getElementById('monthlySubmissionsChart');
        if (monthlyCtx) {
            new Chart(monthlyCtx, {
                type: 'bar',
                data: {
                    labels: chartData.monthlySubmissions.labels,
                    datasets: [{
                        label: 'Submissions',
                        data: chartData.monthlySubmissions.data,
                        backgroundColor: '#6366F1',
                        borderRadius: 8,
                        barThickness: 20,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { font: { size: 10 } }, grid: { color: 'rgba(0,0,0,0.03)' } },
                        x: { ticks: { font: { size: 9 }, maxRotation: 45 }, grid: { display: false } }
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
                        backgroundColor: [...topData.map(() => '#10B981'), ...bottomData.map(() => '#EF4444')],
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