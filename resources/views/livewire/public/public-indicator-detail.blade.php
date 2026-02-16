<div>
    <!-- Navigation Breadcrumb -->
    <div class="mb-10 flex items-center gap-3">
        <a href="{{ route('home') }}" wire:navigate
            class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-indigo-600 transition">{{ __('Portal') }}</a>
        <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
        </svg>
        <a href="{{ route('public.sdgs.detail', $indicator->sdg_id) }}" wire:navigate
            class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-indigo-600 transition">
            <img src="{{ asset('assets/images/sdgs/sdg-' . $indicator->sdg->number . '.png') }}"
                class="w-5 h-5 rounded shadow-sm">
            {{ __('Goal') }} {{ $indicator->sdg->number }}</a>
        <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-[10px] font-black uppercase tracking-widest text-indigo-600">{{ $indicator->code }}</span>
    </div>

    <!-- Header Section -->
    <div class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-end gap-8">
        <div class="max-w-4xl">
            <h1 class="text-5xl font-black text-gray-900 dark:text-gray-100 tracking-tighter leading-tight mb-4 group">
                {{ $indicator->title }}
            </h1>
            <p class="text-lg text-gray-500 font-medium leading-relaxed">
                {{ $indicator->description ?? __('Monitoring sustainable development progress through rigorous data collection and analysis.') }}
            </p>
        </div>
        <div class="flex gap-3">
            <button wire:click="exportData"
                class="px-6 py-4 bg-gray-900 dark:bg-white text-white dark:text-gray-900 rounded-3xl font-black text-[10px] uppercase tracking-widest hover:bg-indigo-600 dark:hover:bg-indigo-500 hover:text-white transition shadow-2xl">
                {{ __('Export CSV') }}
            </button>
            <a href="{{ route('admin.reports.indicator.pdf', $indicator->id) }}"
                class="px-6 py-4 bg-red-600 text-white rounded-3xl font-black text-[10px] uppercase tracking-widest hover:bg-red-700 transition shadow-2xl inline-flex items-center">
                {{ __('PDF Report') }}
            </a>
            <a href="{{ route('admin.reports.indicator.excel', $indicator->id) }}"
                class="px-6 py-4 bg-emerald-600 text-white rounded-3xl font-black text-[10px] uppercase tracking-widest hover:bg-emerald-700 transition shadow-2xl inline-flex items-center">
                {{ __('Excel Report') }}
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Left Analysis Column -->
        <div class="lg:col-span-4 space-y-8">
            <!-- Latest Status Card -->
            <div
                class="bg-white dark:bg-gray-900 p-10 rounded-[3rem] border border-gray-100 dark:border-gray-800 shadow-2xl shadow-gray-200/50 dark:shadow-none relative overflow-hidden group">
                <div
                    class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 dark:bg-indigo-900/10 rounded-bl-[5rem] -mr-10 -mt-10 transition-transform group-hover:scale-110">
                </div>

                <span
                    class="text-[10px] font-black uppercase text-gray-400 tracking-widest block mb-4">{{ __('Current Performance') }}</span>
                <div class="flex items-baseline gap-3 mb-8">
                    <span
                        class="text-7xl font-black text-gray-900 dark:text-gray-100 tracking-tighter">{{ $indicator->latestValue ?? '0.0' }}</span>
                    <span class="text-xl font-bold text-gray-400">{{ __($indicator->unit) }}</span>
                </div>

                <div class="flex flex-col gap-4">
                    <div
                        class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-800/50 rounded-2xl border border-gray-100 dark:border-gray-700">
                        <span
                            class="text-[10px] font-black uppercase text-gray-500 tracking-tight">{{ __('Reporting Year') }}</span>
                        <span class="text-sm font-black">{{ $indicator->latestYear ?? 'N/A' }}</span>
                    </div>
                    <div
                        class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-800/50 rounded-2xl border border-gray-100 dark:border-gray-700">
                        <span
                            class="text-[10px] font-black uppercase text-gray-500 tracking-tight">{{ __('Status') }}</span>
                        <span
                            class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest text-white shadow-xl {{ $indicator->performance_color_class }}">
                            {{ $indicator->performance_label }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Target & Progress Card -->
            <div
                class="bg-gray-900 dark:bg-indigo-950 p-10 rounded-[3rem] text-white shadow-2xl shadow-indigo-200/50 dark:shadow-none">
                <div class="flex justify-between items-start mb-10">
                    <div>
                        <span
                            class="text-[10px] font-black uppercase text-indigo-300 tracking-widest block mb-1">{{ __('Target for') }}
                            {{ $indicator->target_year ?? '2030' }}</span>
                        <div class="text-4xl font-black tracking-tighter">{{ $indicator->target_value ?? 'TBD' }} <span
                                class="text-sm text-indigo-300">{{ __($indicator->unit) }}</span></div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex justify-between items-end">
                        <span
                            class="text-xs font-black uppercase tracking-widest text-indigo-300">{{ __('Progress to Target') }}</span>
                        <span class="text-2xl font-black">{{ $indicator->progress_to_target ?? 0 }}%</span>
                    </div>
                    <div class="w-full bg-white/10 rounded-full h-3 overflow-hidden">
                        <div class="h-full bg-white rounded-full transition-all duration-1000 ease-out shadow-[0_0_20px_rgba(255,255,255,0.5)]"
                            style="width: {{ min(100, $indicator->progress_to_target ?? 0) }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Context Info -->
            <div class="px-6">
                <h4 class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-4">
                    {{ __('Metadata & Sources') }}
                </h4>
                <div class="space-y-6">
                    <div>
                        <span
                            class="text-[10px] font-black uppercase text-indigo-600 block mb-1">{{ __('Custodian Organizations') }}</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach($indicator->organizations as $org)
                                <span
                                    class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-xl text-xs font-bold text-gray-600 dark:text-gray-300 shadow-sm">{{ $org->name }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <span
                            class="text-[10px] font-black uppercase text-indigo-600 block mb-1">{{ __('Frequency of Monitoring') }}</span>
                        <p class="text-sm font-bold text-gray-900 dark:text-gray-100">
                            {{ __('Annual Collection Cycle') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Visual Column -->
        <div class="lg:col-span-8 space-y-10">
            <!-- Visualization Canvas -->
            <div
                class="bg-white dark:bg-gray-900 rounded-[3rem] p-10 border border-gray-100 dark:border-gray-800 shadow-2xl shadow-gray-200/50 dark:shadow-none">
                <div class="flex justify-between items-center mb-10">
                    <h3 class="text-xl font-black text-gray-900 dark:text-white uppercase tracking-tighter">
                        {{ __('Time Series Analysis') }}
                    </h3>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('public.map', ['indicator' => $indicator->id]) }}" wire:navigate
                            class="inline-flex items-center px-6 py-3 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 hover:text-white transition shadow-lg transition-transform hover:-translate-y-0.5">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                            {{ __('GIS Visualization') }}
                        </a>
                    </div>
                </div>

                <div class="h-[500px] w-full relative">
                    <canvas id="progressChart"></canvas>
                </div>
            </div>

            <!-- Raw Data Table -->
            <div
                class="bg-white dark:bg-gray-900 rounded-[3rem] p-10 border border-gray-100 dark:border-gray-800 shadow-2xl shadow-gray-200/50 dark:shadow-none">
                <h3 class="text-xl font-black text-gray-900 dark:text-white uppercase tracking-tighter mb-8">
                    {{ __('Data points breakdown') }}
                </h3>
                <div class="overflow-hidden border border-gray-50 dark:border-gray-800 rounded-3xl">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/50">
                                <th class="px-8 py-5 text-[10px] font-black uppercase text-gray-400 tracking-widest">
                                    {{ __('Fiscal Year') }}
                                </th>
                                <th class="px-8 py-5 text-[10px] font-black uppercase text-gray-400 tracking-widest">
                                    {{ __('Observed Value') }}
                                </th>
                                <th
                                    class="px-8 py-5 text-[10px] font-black uppercase text-gray-400 tracking-widest text-right">
                                    {{ __('Notes') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                            @foreach($indicator->dataPoints as $dp)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30 transition-colors">
                                    <td class="px-8 py-6 text-sm font-black text-gray-900 dark:text-gray-100">
                                        {{ $dp->year }}
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-2">
                                            <span class="text-lg font-black text-indigo-600">{{ $dp->value }}</span>
                                            <span
                                                class="text-[10px] font-bold text-gray-400 uppercase">{{ __($indicator->unit) }}</span>
                                        </div>
                                    </td>
                                    <td
                                        class="px-8 py-6 text-right text-xs text-gray-400 font-medium italic max-w-xs truncate ml-auto">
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
    <div class="mt-16 flex justify-center pb-20">
        <a href="{{ route('public.sdgs.detail', $indicator->sdg_id) }}" wire:navigate
            class="group inline-flex items-center gap-4 px-10 py-5 bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-[2rem] shadow-xl hover:shadow-2xl transition hover:-translate-y-1">
            <img src="{{ asset('assets/images/sdgs/sdg-' . $indicator->sdg->number . '.png') }}"
                alt="SDG {{ $indicator->sdg->number }}" class="w-16 h-16 rounded-xl shadow-lg">
            <div>
                <span
                    class="text-[10px] font-black uppercase text-gray-400 block tracking-widest">{{ __('Back to Goal Monitoring') }}</span>
                <span
                    class="text-sm font-black text-gray-900 dark:text-gray-100 uppercase tracking-tighter">{{ __('Goal') }}
                    {{ $indicator->sdg->number }}: {{ $indicator->sdg->title }}</span>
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
                        borderColor: '#6366F1',
                        backgroundColor: (context) => {
                            const chart = context.chart;
                            const { ctx, chartArea } = chart;
                            if (!chartArea) return null;
                            const gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                            gradient.addColorStop(0, 'rgba(99, 102, 241, 0)');
                            gradient.addColorStop(1, 'rgba(99, 102, 241, 0.2)');
                            return gradient;
                        },
                        borderWidth: 5,
                        fill: true,
                        tension: 0.45,
                        pointRadius: 8,
                        pointHoverRadius: 10,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#6366F1',
                        pointBorderWidth: 3,
                        pointHoverBorderWidth: 4,
                        shadowBlur: 15,
                        shadowColor: 'rgba(99, 102, 241, 0.4)',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { top: 20, bottom: 20, left: 10, right: 30 } },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#111827',
                            padding: 20,
                            titleFont: { size: 14, weight: '900', family: 'Inter' },
                            bodyFont: { size: 13, family: 'Inter', weight: 'bold' },
                            cornerRadius: 16,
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
                            grid: { color: 'rgba(0,0,0,0.03)', drawBorder: false },
                            ticks: {
                                color: '#9CA3AF',
                                font: { size: 11, weight: 'bold' },
                                padding: 15,
                                callback: function (value) { return value + ' {{ $indicator->unit }}'; }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#9CA3AF', font: { size: 11, weight: 'bold' }, padding: 15 }
                        }
                    }
                }
            });
        }

        initIndicatorChart();
    </script>
@endpush