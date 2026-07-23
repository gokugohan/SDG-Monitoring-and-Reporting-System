<div x-data="overviewController()" x-init="init()" class="space-y-8">

    {{-- Hero --}}
    <section class="overflow-hidden rounded-2xl border border-ink-200 bg-white dark:border-ink-800 dark:bg-ink-900">
        <div class="grid gap-8 p-6 sm:p-8 lg:grid-cols-[1.6fr_1fr] lg:items-center lg:p-10">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-accent-50 px-3 py-1 text-xs font-semibold text-accent-700 dark:bg-accent-900/30 dark:text-accent-400">
                    {{ __('2030 Agenda') }} &middot; {{ __('National Progress Report') }}
                </span>
                <h1 class="mt-4 font-heading text-3xl font-semibold leading-tight text-ink-900 dark:text-white sm:text-4xl">
                    {{ __('SDG Index — Timor-Leste') }}
                </h1>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-ink-500 dark:text-ink-400 sm:text-base">
                    {{ __('Live, verified progress across all 17 Goals and every municipality — tracking national performance toward the 2030 Agenda.') }}
                </p>
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="#goal-performance"
                        class="inline-flex items-center gap-2 rounded-lg bg-ink-900 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-ink-800 dark:bg-accent-600 dark:hover:bg-accent-700 cursor-pointer">
                        {{ __('Explore the 17 Goals') }}
                    </a>
                    <a href="{{ route('public.map') }}" wire:navigate
                        class="inline-flex items-center gap-2 rounded-lg border border-ink-300 px-4 py-2.5 text-sm font-semibold text-ink-700 transition-colors hover:bg-ink-50 dark:border-ink-600 dark:text-ink-200 dark:hover:bg-white/5 cursor-pointer">
                        {{ __('Open Interactive Map') }}
                    </a>
                </div>
            </div>

            {{-- National Score Card --}}
            <div class="rounded-xl border border-ink-200 bg-ink-50 p-6 dark:border-ink-700 dark:bg-ink-800/60">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wide text-ink-500 dark:text-ink-400">{{ __('National Average Score') }}</span>
                    <span class="text-xs text-ink-400">{{ $selectedYear }}</span>
                </div>
                <div class="mt-2 flex items-baseline gap-1">
                    <span class="text-5xl font-semibold tabular-nums text-ink-900 dark:text-white">{{ $nationalAverage }}</span>
                    <span class="text-lg text-ink-400">/ 100</span>
                </div>
                <div class="mt-4 h-2 overflow-hidden rounded-full bg-ink-200 dark:bg-ink-700">
                    <div class="h-full rounded-full bg-accent-600" style="width: {{ min(100, max(0, $nationalAverage)) }}%"></div>
                </div>
                <dl class="mt-5 grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-sdg-achieved"></span>
                        <dt class="truncate text-ink-500 dark:text-ink-400">{{ __('Achieved') }}</dt>
                        <dd class="ml-auto font-semibold tabular-nums text-ink-900 dark:text-white">{{ $achieverCount }}</dd>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-sdg-challenges"></span>
                        <dt class="truncate text-ink-500 dark:text-ink-400">{{ __('Challenges') }}</dt>
                        <dd class="ml-auto font-semibold tabular-nums text-ink-900 dark:text-white">{{ $challengesCount }}</dd>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-sdg-significant"></span>
                        <dt class="truncate text-ink-500 dark:text-ink-400">{{ __('Significant') }}</dt>
                        <dd class="ml-auto font-semibold tabular-nums text-ink-900 dark:text-white">{{ $significantCount }}</dd>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-sdg-major"></span>
                        <dt class="truncate text-ink-500 dark:text-ink-400">{{ __('Major') }}</dt>
                        <dd class="ml-auto font-semibold tabular-nums text-ink-900 dark:text-white">{{ $majorCount }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    {{-- Legend --}}
    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs">
        <span class="font-semibold uppercase tracking-wide text-ink-400 dark:text-ink-500">{{ __('Performance Scale') }}</span>
        <div class="flex items-center gap-1.5">
            <span class="h-2.5 w-2.5 rounded-sm bg-sdg-achieved"></span>
            <span class="font-medium text-ink-600 dark:text-ink-300">{{ __('SDG Achieved') }}</span>
            <span class="text-ink-400">85–100</span>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="h-2.5 w-2.5 rounded-sm bg-sdg-challenges"></span>
            <span class="font-medium text-ink-600 dark:text-ink-300">{{ __('Challenges Remain') }}</span>
            <span class="text-ink-400">65–84</span>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="h-2.5 w-2.5 rounded-sm bg-sdg-significant"></span>
            <span class="font-medium text-ink-600 dark:text-ink-300">{{ __('Significant Challenges') }}</span>
            <span class="text-ink-400">50–64</span>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="h-2.5 w-2.5 rounded-sm bg-sdg-major"></span>
            <span class="font-medium text-ink-600 dark:text-ink-300">{{ __('Major Challenges') }}</span>
            <span class="text-ink-400">0–49</span>
        </div>
    </div>

    {{-- Controls Row --}}
    <div class="flex flex-col gap-4 md:flex-row md:items-center">

        {{-- Map / Table toggle --}}
        <div class="flex shrink-0 rounded-lg border border-ink-200 bg-white p-1 dark:border-ink-700 dark:bg-ink-800" role="group" aria-label="{{ __('View mode') }}">
            <button wire:click="$set('mapView', 'map')"
                class="rounded-md px-4 py-1.5 text-sm font-medium transition-colors cursor-pointer {{ $mapView === 'map' ? 'bg-ink-900 text-white dark:bg-accent-600' : 'text-ink-600 hover:bg-ink-50 dark:text-ink-400 dark:hover:bg-white/5' }}">
                {{ __('Map') }}
            </button>
            <button wire:click="$set('mapView', 'table')"
                class="rounded-md px-4 py-1.5 text-sm font-medium transition-colors cursor-pointer {{ $mapView === 'table' ? 'bg-ink-900 text-white dark:bg-accent-600' : 'text-ink-600 hover:bg-ink-50 dark:text-ink-400 dark:hover:bg-white/5' }}">
                {{ __('Table') }}
            </button>
        </div>

        {{-- Year Slider --}}
        @if($availableYears->count() > 0)
            <div class="flex-1 rounded-xl border border-ink-200 bg-white px-5 py-3 dark:border-ink-700 dark:bg-ink-800">
                <div class="flex items-center gap-4">
                    <button @click="togglePlay()"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg transition-colors cursor-pointer"
                        :class="playing ? 'bg-red-50 text-red-600 dark:bg-red-900/30' : 'bg-accent-50 text-accent-700 dark:bg-accent-900/30 dark:text-accent-400'"
                        :aria-label="playing ? '{{ __('Pause') }}' : '{{ __('Play') }}'">
                        <svg x-show="!playing" class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        <svg x-show="playing" class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                    </button>
                    <div class="flex-1">
                        <input type="range" x-model="sliderIndex" @input="onSlide()"
                            :min="0" :max="years.length - 1" step="1"
                            class="h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-ink-200 accent-accent-600 dark:bg-ink-700">
                        <div class="mt-1.5 flex justify-between">
                            <template x-for="(yr, idx) in years" :key="idx">
                                <span class="cursor-pointer select-none text-xs transition-colors"
                                    :class="idx === sliderIndex ? 'font-semibold text-accent-700 dark:text-accent-400' : 'text-ink-400'"
                                    @click="sliderIndex = idx; onSlide()">
                                    <span x-text="yr"></span>
                                </span>
                            </template>
                        </div>
                    </div>
                    <div class="min-w-[52px] shrink-0 text-center">
                        <div class="text-xl font-semibold tabular-nums text-accent-700 dark:text-accent-400" x-text="years[sliderIndex]"></div>
                        <div class="text-xs text-ink-500 dark:text-ink-400">{{ __('Year') }}</div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Main Layout: Map/Table + Rankings --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

        {{-- Left: Map or SDG Score Matrix --}}
        <div class="lg:col-span-7">

            @if($mapView === 'map')
                <div class="overflow-hidden rounded-xl border border-ink-200 bg-white dark:border-ink-700 dark:bg-ink-800">
                    <div id="overview-map" class="z-0 h-[520px] w-full" wire:ignore></div>
                </div>
            @else
                <div class="overflow-hidden rounded-xl border border-ink-200 bg-white dark:border-ink-700 dark:bg-ink-800">
                    <div class="flex items-center justify-between border-b border-ink-200 px-4 py-3 dark:border-ink-700">
                        <h3 class="text-sm font-semibold text-ink-900 dark:text-white">{{ __('Goal-wise Performance by Area') }}</h3>
                        <span class="text-xs text-ink-500 dark:text-ink-400">{{ $selectedYear }}</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead>
                                <tr class="border-b border-ink-100 bg-ink-50 dark:border-ink-700 dark:bg-ink-900/50">
                                    <th class="sticky left-0 z-10 min-w-[130px] whitespace-nowrap bg-ink-50 px-4 py-2.5 text-left font-medium text-ink-600 dark:bg-ink-900 dark:text-ink-400">
                                        {{ __('Municipality') }}
                                    </th>
                                    <th class="whitespace-nowrap px-2 py-2.5 text-center font-medium text-ink-500 dark:text-ink-400">{{ __('Score') }}</th>
                                    @foreach($sdgs as $sdg)
                                        <th class="whitespace-nowrap px-2 py-2.5 text-center font-medium text-ink-500 dark:text-ink-400" title="{{ $sdg->title }}">
                                            <a href="{{ route('public.sdgs.detail', $sdg) }}" wire:navigate
                                                class="transition-colors hover:text-accent-700 dark:hover:text-accent-400">SDG {{ $sdg->number }}</a>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-ink-100 dark:divide-ink-700/50">
                                @foreach($municipalities as $m)
                                    <tr class="transition-colors hover:bg-ink-50 dark:hover:bg-white/5">
                                        <td class="sticky left-0 z-10 whitespace-nowrap bg-white px-4 py-2.5 font-medium text-ink-900 dark:bg-ink-800 dark:text-white">
                                            <div class="flex items-center gap-2">
                                                @if(isset($m['rank']))
                                                    <span class="inline-flex h-5 w-5 items-center justify-center rounded text-[10px] font-semibold
                                                        {{ $m['rank'] <= 3 ? 'bg-ink-900 text-white dark:bg-accent-600' : 'bg-ink-100 text-ink-500 dark:bg-ink-700 dark:text-ink-300' }}">
                                                        {{ $m['rank'] }}
                                                    </span>
                                                @endif
                                                {{ $m['name'] }}
                                            </div>
                                        </td>
                                        <td class="px-2 py-2.5 text-center">
                                            @if($m['score'] !== null)
                                                <span class="inline-block rounded px-1.5 py-0.5 font-semibold tabular-nums"
                                                    style="background:{{ $m['performanceColor'] }}20;color:{{ $m['performanceColor'] }}">
                                                    {{ $m['score'] }}
                                                </span>
                                            @else
                                                <span class="text-ink-300 dark:text-ink-600">—</span>
                                            @endif
                                        </td>
                                        @foreach($sdgs as $sdg)
                                            @php $cell = $sdgMatrix[$m['id']][$sdg->id] ?? null; @endphp
                                            <td class="px-2 py-2.5 text-center">
                                                @if($cell !== null)
                                                    @php
                                                        if ($cell >= 85)      { $c = '#28a745'; }
                                                        elseif ($cell >= 65)  { $c = '#ffc107'; }
                                                        elseif ($cell >= 50)  { $c = '#fd7e14'; }
                                                        else                  { $c = '#dc3545'; }
                                                    @endphp
                                                    <span class="inline-block rounded px-1.5 py-0.5 font-semibold tabular-nums"
                                                        style="background:{{ $c }}20;color:{{ $c }}">
                                                        {{ $cell }}
                                                    </span>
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
                </div>
            @endif
        </div>

        {{-- Right: Municipality Rankings --}}
        <div class="lg:col-span-5">
            <div class="flex h-full flex-col overflow-hidden rounded-xl border border-ink-200 bg-white dark:border-ink-700 dark:bg-ink-800">
                <div class="flex items-center justify-between border-b border-ink-200 px-4 py-3 dark:border-ink-700">
                    <h3 class="text-sm font-semibold text-ink-900 dark:text-white">{{ __('Municipality Rankings') }}</h3>
                    <div class="flex items-center gap-2 text-xs text-ink-400">
                        <span class="font-medium text-ink-600 dark:text-ink-300">{{ $selectedYear }}</span>
                        <span>/</span>
                        <span>{{ $selectedYear - 1 }}</span>
                    </div>
                </div>
                <div class="divide-y divide-ink-100 overflow-y-auto dark:divide-ink-700" style="max-height: 520px">
                    @foreach($municipalities as $m)
                        <div class="flex items-center gap-3 px-4 py-2.5 transition-colors hover:bg-ink-50 dark:hover:bg-white/5">
                            <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-xs font-semibold
                                {{ isset($m['rank']) && $m['rank'] <= 3 ? 'bg-ink-900 text-white dark:bg-accent-600' : 'bg-ink-100 text-ink-600 dark:bg-ink-700 dark:text-ink-300' }}">
                                {{ $m['rank'] ?? '—' }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="mb-1 flex items-center justify-between">
                                    <span class="truncate text-sm font-medium text-ink-900 dark:text-white">{{ $m['name'] }}</span>
                                    @if($m['trendDirection'] === 'up')
                                        <svg class="ml-1 h-3 w-3 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
                                        </svg>
                                    @elseif($m['trendDirection'] === 'down')
                                        <svg class="ml-1 h-3 w-3 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    @endif
                                </div>
                                @if($m['score'] !== null)
                                    <div class="h-2 overflow-hidden rounded-full bg-ink-100 dark:bg-ink-700">
                                        <div class="h-full rounded-full {{ $m['colorClass'] }}" style="width: {{ min(100, $m['score']) }}%"></div>
                                    </div>
                                @else
                                    <div class="h-2 rounded-full bg-ink-100 dark:bg-ink-700"></div>
                                @endif
                            </div>

                            <div class="flex shrink-0 items-center gap-3 text-right">
                                <div class="text-sm font-semibold tabular-nums text-ink-900 dark:text-white">{{ $m['score'] ?? '—' }}</div>
                                <div class="min-w-[28px] text-xs tabular-nums text-ink-400">{{ $m['previousScore'] ?? '—' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center gap-3 border-t border-ink-100 px-4 py-2 text-xs text-ink-500 dark:border-ink-700 dark:text-ink-400">
                    <span class="font-medium">{{ __('Score Status') }}</span>
                    <span class="text-emerald-600">&uarr; {{ __('Improved') }}</span>
                    <span>&rarr; {{ __('No change') }}</span>
                    <span class="text-red-600">&darr; {{ __('Dropped') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Goal-wise SDG Performance --}}
    <div id="goal-performance" class="scroll-mt-24 rounded-xl border border-ink-200 bg-white p-6 dark:border-ink-700 dark:bg-ink-800">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h3 class="text-base font-semibold text-ink-900 dark:text-white">{{ __('Goal-wise SDG Performance') }}</h3>
                <p class="mt-0.5 text-xs text-ink-500 dark:text-ink-400">{{ __('Click a bar to view indicators for that SDG') }}</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-ink-400">
                <span class="font-medium text-ink-700 dark:text-ink-300">{{ $selectedYear }}</span>
                <span>{{ __('vs') }}</span>
                <span>{{ $selectedYear - 1 }}</span>
            </div>
        </div>

        <div class="relative" style="height: 260px">
            <canvas id="sdg-chart" wire:ignore></canvas>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-center">
                <tbody>
                    <tr>
                        <td class="py-1 pr-4 text-left text-xs font-medium text-ink-500 dark:text-ink-400" style="min-width:90px">
                            {{ __('Score') }} {{ $selectedYear }}
                        </td>
                        @foreach($sdgChartData as $s)
                            <td class="px-0.5 py-1">
                                @if($s['score'] !== null)
                                    <span class="inline-block rounded px-1.5 py-0.5 text-[11px] font-semibold tabular-nums"
                                        style="background:{{ $s['color'] }}25;color:{{ $s['color'] }}">
                                        {{ $s['score'] }}
                                    </span>
                                @else
                                    <span class="text-xs text-ink-300 dark:text-ink-600">—</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="py-1 pr-4 text-left text-xs font-medium text-ink-400 dark:text-ink-500">
                            {{ __('Score') }} {{ $selectedYear - 1 }}
                        </td>
                        @foreach($sdgChartData as $s)
                            <td class="px-0.5 py-1">
                                @if($s['prevScore'] !== null)
                                    <span class="inline-block rounded px-1.5 py-0.5 text-[11px] font-semibold tabular-nums"
                                        style="background:{{ $s['prevColor'] }}25;color:{{ $s['prevColor'] }}">
                                        {{ $s['prevScore'] }}
                                    </span>
                                @else
                                    <span class="text-xs text-ink-300 dark:text-ink-600">—</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Goal grid navigation --}}
        <div class="mt-6 grid grid-cols-4 gap-2 border-t border-ink-100 pt-6 dark:border-ink-700 sm:grid-cols-6 lg:grid-cols-9">
            @foreach($sdgs as $sdg)
                <a href="{{ route('public.sdgs.detail', $sdg) }}" wire:navigate
                    title="{{ __('Goal') }} {{ $sdg->number }}: {{ $sdg->title }}"
                    class="group relative aspect-square overflow-hidden rounded-lg ring-1 ring-ink-200 transition hover:ring-2 hover:ring-accent-500 dark:ring-ink-700">
                    <img src="{{ asset('assets/images/sdgs/sdg-' . $sdg->number . '.png') }}"
                        alt="{{ __('Goal') }} {{ $sdg->number }}: {{ $sdg->title }}" class="h-full w-full object-cover">
                    <div class="absolute inset-0 bg-black/0 transition group-hover:bg-black/10"></div>
                </a>
            @endforeach
        </div>
    </div>
</div>

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        const sdgChartData = @json($sdgChartData);
        const mapData = @json($mapData);
        let overviewLeafletMap = null;
        let overviewGeoJsonLayer = null;
        let sdgChartInstance = null;
        let geojsonCache = null;

        function overviewController() {
            const years = @json($availableYears);
            const currentYear = @json($selectedYear);
            const initIdx = years.indexOf(currentYear);

            return {
                years: years,
                sliderIndex: initIdx >= 0 ? initIdx : Math.max(0, years.length - 1),
                playing: false,
                playInterval: null,

                init() {
                    this.$nextTick(() => {
                        initSdgChart();
                        @if($mapView === 'map')
                            initOverviewMap();
                        @endif
                    });
                },

                togglePlay() {
                    if (this.playing) {
                        clearInterval(this.playInterval);
                        this.playing = false;
                    } else {
                        this.playing = true;
                        this.playInterval = setInterval(() => {
                            if (this.sliderIndex >= this.years.length - 1) {
                                this.sliderIndex = 0;
                            } else {
                                this.sliderIndex++;
                            }
                            this.$wire.set('selectedYear', this.years[this.sliderIndex]);
                        }, 1500);
                    }
                },

                onSlide() {
                    this.$wire.set('selectedYear', this.years[this.sliderIndex]);
                }
            };
        }

        function initSdgChart() {
            const canvas = document.getElementById('sdg-chart');
            if (!canvas) return;
            if (sdgChartInstance) { sdgChartInstance.destroy(); sdgChartInstance = null; }

            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(255,255,255,0.08)' : 'rgba(15,23,42,0.06)';
            const textColor = isDark ? '#94A3B8' : '#64748B';

            sdgChartInstance = new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: sdgChartData.map(d => d.label),
                    datasets: [{
                        data: sdgChartData.map(d => d.score ?? 0),
                        backgroundColor: sdgChartData.map(d => d.color),
                        hoverBackgroundColor: sdgChartData.map(d => d.color + 'cc'),
                        borderRadius: 4,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    onClick: (_, elements) => {
                        if (elements.length > 0) {
                            window.location.href = sdgChartData[elements[0].index].url;
                        }
                    },
                    onHover: (event, elements) => {
                        event.native.target.style.cursor = elements.length > 0 ? 'pointer' : 'default';
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                title: ctx => sdgChartData[ctx[0].dataIndex].label,
                                label: ctx => {
                                    const d = sdgChartData[ctx[0].dataIndex];
                                    const prev = d.prevScore != null ? ` (prev: ${d.prevScore})` : '';
                                    return ` Score: ${ctx.raw}${prev}  — click to view`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            min: 0,
                            max: 100,
                            ticks: { color: textColor, stepSize: 25 },
                            grid: { color: gridColor },
                            border: { dash: [4, 4] }
                        },
                        x: {
                            ticks: { color: textColor, font: { size: 11 } },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        async function loadGeoJson() {
            if (geojsonCache) return geojsonCache;
            const res = await fetch('/Municipality_Boundaries.geojson');
            geojsonCache = await res.json();
            return geojsonCache;
        }

        async function initOverviewMap() {
            const el = document.getElementById('overview-map');
            if (!el) return;

            if (el._leaflet_id != null) el._leaflet_id = null;

            if (overviewLeafletMap) {
                overviewLeafletMap.remove();
                overviewLeafletMap = null;
            }

            overviewLeafletMap = L.map('overview-map', {
                attributionControl: false,
                scrollWheelZoom: false,
                zoomControl: false,
            }).setView([-8.8742, 125.7275], 9);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                subdomains: 'abcd',
                maxZoom: 20,
            }).addTo(overviewLeafletMap);

            const geojson = await loadGeoJson();

            const colorMap = {};
            mapData.forEach(m => {
                if (m.code) { colorMap[m.code] = m; colorMap[m.code.toUpperCase()] = m; }
                if (m.name) { colorMap[m.name] = m; colorMap[m.name.toUpperCase()] = m; }
            });

            overviewGeoJsonLayer = L.geoJSON(geojson, {
                style: feature => {
                    const code = feature.properties?.CODE || '';
                    const name = feature.properties?.DISTR_NAME || feature.properties?.NAME_1 || '';
                    const mData = colorMap[code] || colorMap[name] || colorMap[name.toUpperCase()] || null;
                    return {
                        fillColor: mData?.color || '#E2E8F0',
                        fillOpacity: 0.85,
                        color: '#ffffff',
                        weight: 2,
                        opacity: 1,
                    };
                },
                onEachFeature: (feature, layer) => {
                    const code = feature.properties?.CODE || '';
                    const name = feature.properties?.DISTR_NAME || feature.properties?.NAME_1 || 'Unknown';
                    const mData = colorMap[code] || colorMap[name] || colorMap[name.toUpperCase()] || null;

                    layer.bindTooltip(`
                        <div class="p-2 text-center">
                            <div style="font-size:11px;color:#64748B;margin-bottom:2px">${name}</div>
                            ${mData?.rank ? `<div style="font-size:10px;color:#64748B">Rank #${mData.rank}</div>` : ''}
                            <div style="font-size:14px;font-weight:600;color:#0F172A">${mData?.score != null ? mData.score : 'No data'}</div>
                            ${mData?.label ? `<div style="font-size:10px;color:#64748B">${mData.label}</div>` : ''}
                        </div>
                    `, {
                        sticky: true,
                        className: 'rounded-lg border-none shadow-md p-0 overflow-hidden bg-white/95 backdrop-blur-sm ring-1 ring-black/5',
                    });

                    layer.on({
                        mouseover: e => {
                            e.target.setStyle({ fillOpacity: 1, weight: 3, color: '#0369A1' });
                            e.target.bringToFront();
                        },
                        mouseout: e => {
                            e.target.setStyle({ fillOpacity: 0.85, weight: 2, color: '#ffffff' });
                        },
                    });
                }
            }).addTo(overviewLeafletMap);

            overviewLeafletMap.fitBounds(overviewGeoJsonLayer.getBounds(), { padding: [10, 10] });
        }

        function updateOverviewGeoJsonLayer(newMapData) {
            if (!overviewGeoJsonLayer) return;

            const colorMap = {};
            newMapData.forEach(m => {
                if (m.code) { colorMap[m.code] = m; colorMap[m.code.toUpperCase()] = m; }
                if (m.name) { colorMap[m.name] = m; colorMap[m.name.toUpperCase()] = m; }
            });

            overviewGeoJsonLayer.eachLayer(featureLayer => {
                const code = featureLayer.feature.properties?.CODE || '';
                const name = featureLayer.feature.properties?.DISTR_NAME || featureLayer.feature.properties?.NAME_1 || '';
                const mData = colorMap[code] || colorMap[name] || colorMap[name.toUpperCase()] || null;

                featureLayer.setStyle({ fillColor: mData?.color || '#E2E8F0', fillOpacity: 0.85 });

                const tooltipHtml = `
                    <div class="p-2 text-center">
                        <div style="font-size:11px;color:#64748B;margin-bottom:2px">${name}</div>
                        ${mData?.rank ? `<div style="font-size:10px;color:#64748B">Rank #${mData.rank}</div>` : ''}
                        <div style="font-size:14px;font-weight:600;color:#0F172A">${mData?.score != null ? mData.score : 'No data'}</div>
                        ${mData?.label ? `<div style="font-size:10px;color:#64748B">${mData.label}</div>` : ''}
                    </div>
                `;
                if (featureLayer.getTooltip()) featureLayer.setTooltipContent(tooltipHtml);
            });
        }

        window.addEventListener('overview-map-updated', (event) => {
            updateOverviewGeoJsonLayer(event.detail.mapData);
        });

        document.addEventListener('livewire:navigated', () => {
            setTimeout(() => {
                initSdgChart();
                const mapEl = document.getElementById('overview-map');
                if (mapEl) initOverviewMap();
            }, 100);
        });

        const observer = new MutationObserver(() => initSdgChart());
        observer.observe(document.documentElement, { attributeFilter: ['class'] });
    </script>
@endpush
