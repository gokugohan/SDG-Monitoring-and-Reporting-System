<div class="py-8 px-6 lg:px-10">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-950 dark:text-white">
                Reporting Dashboard
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Overview of your assigned indicators and recent activity
            </p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <div class="glass-card p-5">
                <div class="flex items-center gap-3 mb-3">
                    <div class="p-2 bg-indigo-50 dark:bg-indigo-950/30 rounded-lg text-indigo-600 dark:text-indigo-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Assigned Indicators</span>
                </div>
                <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">
                    {{ $stats['assigned_indicators'] }}
                </div>
            </div>

            <div class="glass-card p-5">
                <div class="flex items-center gap-3 mb-3">
                    <div class="p-2 bg-red-50 dark:bg-red-950/30 rounded-lg text-red-600 dark:text-red-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Missing Data</span>
                </div>
                <div class="text-2xl font-semibold text-red-600 tabular-nums">
                    {{ $stats['missing_data'] }}
                </div>
            </div>

            <div class="glass-card p-5 bg-indigo-600">
                <div class="flex flex-col h-full justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-white mb-1">Ready to report?</h3>
                        <p class="text-sm text-indigo-200 mb-4">Submit your next data entry</p>
                    </div>
                    <a href="{{ route('contributor.data-entry') }}" wire:navigate
                        class="inline-flex items-center justify-center rounded-lg bg-white px-4 py-2 text-sm font-medium text-indigo-600 shadow-sm hover:bg-gray-50 transition">
                        Start submission
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Assigned Indicators Table -->
            <div class="lg:col-span-2 space-y-4">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                    Assigned Indicators</h3>

                <div class="glass-card overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-800">
                        <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                    Indicator</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                    Latest Value</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                    Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach($assignedIndicators as $indicator)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ asset('assets/images/sdgs/sdg-' . $indicator->sdg->number . '.png') }}"
                                                alt="SDG {{ $indicator->sdg->number }}"
                                                class="w-9 h-9 rounded-lg">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                    {{ $indicator->code }}
                                                </div>
                                                <div class="text-xs text-gray-500 max-w-[280px] truncate mt-0.5">
                                                    {{ $indicator->title }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        @if($indicator->dataPoints->first())
                                            <div class="flex flex-col">
                                                <span class="text-sm font-semibold text-gray-900 dark:text-white tabular-nums">
                                                    {{ number_format($indicator->dataPoints->first()->value, 2) }}
                                                </span>
                                                <span class="text-xs text-gray-500 mt-0.5">
                                                    {{ $indicator->dataPoints->first()->year }}
                                                </span>
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-400">No data</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        {!! $indicator->status->badge_html !!}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="lg:col-span-1 space-y-4">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                    Recent Activity</h3>

                <div class="space-y-3">
                    @forelse($recentSubmissions as $submission)
                        <div class="glass-card p-4">
                            <div class="flex items-start gap-3">
                                <div class="flex-1">
                                    <div class="flex justify-between items-start mb-1">
                                        <span class="text-xs font-medium text-indigo-600">{{ $submission->year }}</span>
                                        <span class="text-xs text-gray-400">{{ $submission->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $submission->indicator->code }}: <span class="text-indigo-600 tabular-nums">{{ number_format($submission->value, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="glass-card p-8 text-center border-dashed">
                            <p class="text-sm text-gray-400">No submissions yet.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Info Card -->
                <div class="glass-card p-4 bg-amber-50/50 dark:bg-amber-950/10">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h4 class="text-xs font-medium text-amber-800 dark:text-amber-400">Note</h4>
                    </div>
                    <p class="text-xs text-amber-700/80 dark:text-amber-500/80 leading-relaxed">
                        Submissions should be consistent with previous methodology for accuracy.
                    </p>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="mt-10 grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Submission Activity Line Chart -->
            <div class="glass-card p-6">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-4">Submission Activity</h3>
                <div class="h-[300px] relative">
                    <canvas id="submissionActivityChart"></canvas>
                </div>
            </div>

            <!-- Indicator Performance Bar Chart -->
            <div class="glass-card p-6">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-4">Indicator Performance</h3>
                <div class="h-[300px] relative">
                    <canvas id="indicatorPerformanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('livewire:navigated', () => { initContributorCharts(); });

    function initContributorCharts() {
        const chartData = @json($chartData);

        // Submission Activity Line
        const actCtx = document.getElementById('submissionActivityChart');
        if (actCtx) {
            new Chart(actCtx, {
                type: 'line',
                data: {
                    labels: chartData.submissionActivity.labels,
                    datasets: [{
                        label: 'Submissions',
                        data: chartData.submissionActivity.data,
                        borderColor: '#6366F1',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#6366F1',
                        pointBorderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 10 } }, grid: { color: 'rgba(0,0,0,0.03)' } },
                        x: { ticks: { font: { size: 9 }, maxRotation: 45 }, grid: { display: false } }
                    }
                }
            });
        }

        // Indicator Performance Bar
        const perfCtx = document.getElementById('indicatorPerformanceChart');
        if (perfCtx) {
            new Chart(perfCtx, {
                type: 'bar',
                data: {
                    labels: chartData.indicatorPerformance.labels,
                    datasets: [{
                        label: 'Progress %',
                        data: chartData.indicatorPerformance.data,
                        backgroundColor: chartData.indicatorPerformance.data.map(v =>
                            v >= 85 ? '#28a745' : v >= 65 ? '#ffc107' : v >= 50 ? '#fd7e14' : '#dc3545'
                        ),
                        borderRadius: 6,
                        barThickness: 20,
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

    initContributorCharts();
</script>
@endpush