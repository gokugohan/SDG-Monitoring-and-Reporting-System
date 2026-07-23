<div class="indicator-map-container" x-data="mapController()" x-init="init()">
    <div class="mb-8 flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
        <div class="flex items-center gap-4">
            <img src="{{ asset('assets/images/sdgs/sdg-' . $indicator->sdg->number . '.png') }}"
                alt="SDG {{ $indicator->sdg->number }}"
                class="h-12 w-12 rounded-lg shadow-sm ring-1 ring-ink-200 dark:ring-ink-700">
            <div>
                <h1 class="font-heading text-2xl font-semibold text-ink-900 dark:text-white">
                    {{ __('Interactive GIS Portal') }}
                </h1>
                <p class="mt-1 text-sm text-ink-600 dark:text-ink-400">
                    {{ __('Geographic progress visualization:') }} {{ $indicator->title }}
                </p>
            </div>
        </div>

        <div class="flex flex-wrap gap-4 rounded-xl border border-ink-200 bg-white px-5 py-3 dark:border-ink-700 dark:bg-ink-900">
            <div class="flex flex-col">
                <span class="mb-1 text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Select Indicator') }}</span>
                <select wire:model.live="indicatorId"
                    class="cursor-pointer appearance-none border-none bg-transparent p-0 pr-8 text-sm font-medium text-accent-700 focus:ring-0 dark:text-accent-400">
                    @foreach($indicators as $i)
                        <option value="{{ $i->id }}">{{ $i->code }}: {{ $i->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mx-2 w-px bg-ink-200 dark:bg-ink-700"></div>
            <div class="flex flex-col">
                <span class="mb-1 text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Reference Year') }}</span>
                <select wire:model.live="year"
                    class="cursor-pointer appearance-none border-none bg-transparent p-0 pr-8 text-center text-sm font-medium text-accent-700 focus:ring-0 dark:text-accent-400">
                    @foreach($availableYears as $y)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mx-2 w-px bg-ink-200 dark:bg-ink-700"></div>
            <div class="flex flex-col justify-center">
                <button wire:click="toggleComparison" type="button"
                    class="cursor-pointer rounded-lg px-3 py-1.5 text-sm font-medium transition-colors
                        {{ $comparisonMode ? 'bg-ink-900 text-white dark:bg-accent-600' : 'bg-ink-100 text-ink-600 hover:bg-ink-200 dark:bg-ink-800 dark:text-ink-300 dark:hover:bg-ink-700' }}">
                    {{ $comparisonMode ? __('Exit Compare') : __('Compare') }}
                </button>
            </div>
        </div>
    </div>

    <!-- Time Slider -->
    @if($allYearsSorted->count() > 1)
        <div class="mb-8 rounded-xl border border-ink-200 bg-white px-6 py-4 dark:border-ink-700 dark:bg-ink-900">
            <div class="flex items-center gap-4">
                <button @click="togglePlayback()" type="button" class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg transition-colors"
                    :class="playing ? 'bg-red-50 text-red-600 dark:bg-red-900/30' : 'bg-accent-50 text-accent-700 dark:bg-accent-900/30 dark:text-accent-400'">
                    <svg x-show="!playing" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                    <svg x-show="playing" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                    </svg>
                </button>
                <div class="relative flex-1">
                    <input type="range" x-model="sliderIndex" @input="onSliderChange()" :min="0" :max="years.length - 1" step="1"
                        class="h-2 w-full cursor-pointer appearance-none rounded-lg bg-ink-200 accent-accent-600 dark:bg-ink-700">
                    <div class="mt-2 flex justify-between">
                        @foreach($allYearsSorted as $idx => $y)
                            <span class="cursor-pointer text-xs font-medium {{ $y == $year ? 'text-accent-700 dark:text-accent-400' : 'text-ink-400' }}"
                                @click="sliderIndex = {{ $idx }}; onSliderChange()">{{ $y }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="min-w-[60px] text-center">
                    <div class="text-xl font-semibold tabular-nums text-accent-700 dark:text-accent-400" x-text="currentYear">{{ $year }}</div>
                    <div class="text-xs font-medium text-ink-500 dark:text-ink-400">{{ __('Year') }}</div>
                </div>
            </div>
        </div>
    @endif

    <!-- Comparison Mode: Second Indicator Selector -->
    @if($comparisonMode)
        <div class="mb-8 rounded-xl border border-accent-100 bg-accent-50 px-6 py-3 dark:border-accent-900/30 dark:bg-accent-900/10">
            <div class="flex items-center gap-4">
                <span class="text-sm font-medium text-accent-700 dark:text-accent-400">{{ __('Compare With') }}</span>
                <select wire:model.live="secondIndicatorId"
                    class="flex-1 cursor-pointer appearance-none border-none bg-transparent p-0 pr-8 text-sm font-medium text-accent-700 focus:ring-0 dark:text-accent-400">
                    @foreach($indicators as $i)
                        @if($i->id != $indicatorId)
                            <option value="{{ $i->id }}">{{ $i->code }}: {{ $i->title }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        <!-- Map Sidebar -->
        <div class="space-y-6 lg:col-span-3">
            <!-- Legend Card -->
            <div class="rounded-xl border border-ink-200 bg-white p-6 dark:border-ink-700 dark:bg-ink-900">
                <h2 class="mb-2 text-xs font-medium text-ink-500 dark:text-ink-400">
                    {{ __('Performance Index') }}
                </h2>
                <p class="mb-4 text-xs leading-relaxed text-ink-600 dark:text-ink-400">
                    {{ __('The index tracks regional progress toward 2030 targets using the Global SDSN standardized classification system.') }}
                </p>
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="h-4 w-4 rounded bg-sdg-achieved"></div>
                        <div class="flex flex-col">
                            <span class="text-xs font-medium leading-none text-ink-900 dark:text-ink-100">{{ __('SDG Achieved') }}</span>
                            <span class="text-xs text-ink-500 dark:text-ink-400">{{ __('85-100% Progress') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="h-4 w-4 rounded bg-sdg-challenges"></div>
                        <div class="flex flex-col">
                            <span class="text-xs font-medium leading-none text-ink-900 dark:text-ink-100">{{ __('Challenges Remain') }}</span>
                            <span class="text-xs text-ink-500 dark:text-ink-400">{{ __('65-84% Progress') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="h-4 w-4 rounded bg-sdg-significant"></div>
                        <div class="flex flex-col">
                            <span class="text-xs font-medium leading-none text-ink-900 dark:text-ink-100">{{ __('Significant Challenges') }}</span>
                            <span class="text-xs text-ink-500 dark:text-ink-400">{{ __('50-64% Progress') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="h-4 w-4 rounded bg-sdg-major"></div>
                        <div class="flex flex-col">
                            <span class="text-xs font-medium leading-none text-ink-900 dark:text-ink-100">{{ __('Major Challenges') }}</span>
                            <span class="text-xs text-ink-500 dark:text-ink-400">{{ __('0-49% Progress') }}</span>
                        </div>
                    </div>
                    <div class="my-2 h-px bg-ink-200 dark:bg-ink-700"></div>
                    <div class="flex items-center gap-3 opacity-60">
                        <div class="h-4 w-4 rounded bg-ink-200 dark:bg-ink-700"></div>
                        <span class="text-xs text-ink-500 dark:text-ink-400">{{ __('Not Reported') }}</span>
                    </div>
                </div>
            </div>

            <!-- Context Card -->
            <div class="rounded-xl border border-accent-100 bg-accent-50 p-6 dark:border-accent-900/30 dark:bg-accent-900/10">
                <div class="mb-4 flex items-center gap-3">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white text-accent-700 dark:bg-ink-800 dark:text-accent-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-accent-700 dark:text-accent-400">{{ __('Data Context') }}</span>
                </div>
                <div class="space-y-3">
                    <div>
                        <span class="mb-1 block text-xs font-medium text-accent-700 dark:text-accent-400">{{ __('Unit of measurement') }}</span>
                        <p class="text-sm font-medium text-ink-900 dark:text-white">{{ __($indicator->unit) }}</p>
                    </div>
                    <div>
                        <span class="mb-1 block text-xs font-medium text-accent-700 dark:text-accent-400">{{ __('Target for') }} {{ $indicator->target_year }}</span>
                        <p class="text-sm font-medium text-ink-900 dark:text-white">{{ $indicator->target_value }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map Area -->
        <div class="relative lg:col-span-9">
            @if($comparisonMode)
                <!-- Side-by-Side Comparison -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="mb-3 text-center">
                            <span class="text-sm font-medium text-accent-700 dark:text-accent-400">{{ $indicator->code }}</span>
                            <span class="block text-xs text-ink-500 dark:text-ink-400">{{ Str::limit($indicator->title, 40) }}</span>
                        </div>
                        <div id="map" class="z-0 h-[600px] rounded-xl border border-ink-200 shadow-sm transition-opacity duration-500 dark:border-ink-700"
                            wire:ignore></div>
                    </div>
                    <div>
                        <div class="mb-3 text-center">
                            <span class="text-sm font-medium text-emerald-600">{{ $secondIndicator?->code ?? '' }}</span>
                            <span class="block text-xs text-ink-500 dark:text-ink-400">{{ $secondIndicator ? Str::limit($secondIndicator->title, 40) : '' }}</span>
                        </div>
                        <div id="comparison-map" class="z-0 h-[600px] rounded-xl border border-ink-200 shadow-sm transition-opacity duration-500 dark:border-ink-700"
                            wire:ignore></div>
                    </div>
                </div>
            @else
                <!-- Single Map -->
                <div id="map" class="z-0 h-[700px] rounded-xl border border-ink-200 shadow-sm transition-opacity duration-500 dark:border-ink-700"
                    wire:ignore></div>
            @endif

            <!-- Floating Navigation Hint -->
            <div class="pointer-events-none absolute bottom-10 left-10 right-10 flex justify-center">
                <div class="pointer-events-auto rounded-lg bg-ink-900/90 px-4 py-2 text-sm font-medium text-white shadow-md backdrop-blur-sm">
                    {{ __('Hover over municipalities to inspect local performance') }}
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <style>
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 20px;
            height: 20px;
            background: #0369A1;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 0 10px rgba(3, 105, 161, 0.4);
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        window.leafletMap = null;
        window.comparisonMap = null;
        window.geoJsonLayer = null;
        window.comparisonGeoJsonLayer = null;
        window.geojsonCache = null;

        function mapController() {
            return {
                years: @json($allYearsSorted),
                sliderIndex: @json($allYearsSorted->search($year) !== false ? $allYearsSorted->search($year) : 0),
                currentYear: @json($year),
                playing: false,
                playInterval: null,

                init() {
                    this.$nextTick(() => initMap());

                    // The values above are only accurate for the very first page load —
                    // this script tag lives in the pushed scripts stack, which Livewire
                    // doesn't re-render on AJAX updates, so switching indicators would
                    // otherwise leave the slider stuck with the previous indicator's
                    // year range. Resync from the server on every render instead.
                    window.addEventListener('years-updated', (event) => {
                        this.years = event.detail.years;
                        this.currentYear = event.detail.year;
                        const idx = this.years.indexOf(this.currentYear);
                        this.sliderIndex = idx >= 0 ? idx : Math.max(0, this.years.length - 1);
                    });
                },

                togglePlayback() {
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
                            this.onSliderChange();
                        }, 1500);
                    }
                },

                onSliderChange() {
                    this.currentYear = this.years[this.sliderIndex];
                    @this.set('year', this.currentYear);
                }
            };
        }

        document.addEventListener('livewire:navigated', () => {
            initMap();
        });

        // Listen for main map updates
        window.addEventListener('map-updated', (event) => {
            const mapData = event.detail.mapData;
            updateGeoJsonLayer(window.geoJsonLayer, mapData);
        });

        // Listen for comparison map updates
        window.addEventListener('comparison-map-updated', (event) => {
            const mapData = event.detail.mapData;
            if (window.comparisonGeoJsonLayer) {
                updateGeoJsonLayer(window.comparisonGeoJsonLayer, mapData);
            }
        });

        function updateGeoJsonLayer(layer, mapData) {
            if (!layer) return;
            layer.eachLayer(featureLayer => {
                const code = featureLayer.feature.properties.CODE;
                const data = mapData.find(d => d.code === code);

                if (data) {
                    featureLayer.setStyle({
                        fillColor: data.color,
                        fillOpacity: 0.85
                    });
                    const label = `
                        <div class="p-2 font-inter text-center">
                            <div class="text-xs font-medium text-ink-500 mb-1">${data.name}</div>
                            <div class="text-base font-semibold text-ink-900">${data.formatted}</div>
                        </div>
                    `;
                    featureLayer.setTooltipContent(label);
                } else {
                    featureLayer.setStyle({
                        fillColor: '#E2E8F0',
                        fillOpacity: 0.5
                    });
                    featureLayer.setTooltipContent(featureLayer.feature.properties.NAME_1 || 'Unknown');
                }
            });
        }

        function createMapInstance(containerId, mapData) {
            const container = document.getElementById(containerId);
            if (!container) return null;

            // Clear Leaflet internal tracking
            const el = L.DomUtil.get(containerId);
            if (el != null) el._leaflet_id = null;

            const map = L.map(containerId, {
                attributionControl: false,
                scrollWheelZoom: false,
                zoomControl: false
            }).setView([-8.8742, 125.7275], 9);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                subdomains: 'abcd',
                maxZoom: 20
            }).addTo(map);

            return map;
        }

        function addGeoJsonToMap(map, geojsonData, mapData) {
            return L.geoJSON(geojsonData, {
                style: function (feature) {
                    const code = feature.properties.CODE;
                    const data = mapData.find(d => d.code === code);
                    return {
                        fillColor: data ? data.color : '#E2E8F0',
                        weight: 2,
                        opacity: 1,
                        color: '#fff',
                        fillOpacity: 0.85,
                        transition: 'fill-opacity 0.3s ease'
                    };
                },
                onEachFeature: function (feature, layer) {
                    const code = feature.properties.CODE;
                    const data = mapData.find(d => d.code === code);

                    layer.on({
                        mouseover: (e) => {
                            e.target.setStyle({ fillOpacity: 1, weight: 3, color: '#0369A1' });
                            e.target.bringToFront();
                        },
                        mouseout: (e) => {
                            e.target.setStyle({ fillOpacity: 0.85, weight: 2, color: '#fff' });
                        }
                    });

                    const label = data ? `
                        <div class="p-2 font-inter text-center">
                            <div class="text-xs font-medium text-ink-500 mb-1">${data.name}</div>
                            <div class="text-base font-semibold text-ink-900">${data.formatted}</div>
                        </div>
                    ` : feature.properties.NAME_1;

                    layer.bindTooltip(label, {
                        sticky: true,
                        className: 'rounded-lg border-none shadow-md p-0 overflow-hidden bg-white/95 backdrop-blur-sm ring-1 ring-black/5'
                    });
                }
            }).addTo(map);
        }

        async function loadGeoJson() {
            if (window.geojsonCache) return window.geojsonCache;
            const response = await fetch('/Municipality_Boundaries.geojson');
            window.geojsonCache = await response.json();
            return window.geojsonCache;
        }

        async function initMap() {
            const mapData = @json($mapData);

            // Clean up existing maps
            if (window.leafletMap) {
                window.leafletMap.remove();
                window.leafletMap = null;
            }
            if (window.comparisonMap) {
                window.comparisonMap.remove();
                window.comparisonMap = null;
            }

            const geojsonData = await loadGeoJson();

            // Initialize primary map
            window.leafletMap = createMapInstance('map', mapData);
            if (window.leafletMap) {
                window.geoJsonLayer = addGeoJsonToMap(window.leafletMap, geojsonData, mapData);
            }

            // Initialize comparison map if in comparison mode
            const comparisonContainer = document.getElementById('comparison-map');
            if (comparisonContainer) {
                const comparisonData = @json($comparisonMapData ?? []);
                window.comparisonMap = createMapInstance('comparison-map', comparisonData);
                if (window.comparisonMap) {
                    window.comparisonGeoJsonLayer = addGeoJsonToMap(window.comparisonMap, geojsonData, comparisonData);

                    // Sync zoom/pan between maps
                    window.leafletMap.on('moveend', () => {
                        if (window.comparisonMap && !window._syncingMap) {
                            window._syncingMap = true;
                            window.comparisonMap.setView(window.leafletMap.getCenter(), window.leafletMap.getZoom(), { animate: false });
                            window._syncingMap = false;
                        }
                    });
                    window.comparisonMap.on('moveend', () => {
                        if (window.leafletMap && !window._syncingMap) {
                            window._syncingMap = true;
                            window.leafletMap.setView(window.comparisonMap.getCenter(), window.comparisonMap.getZoom(), { animate: false });
                            window._syncingMap = false;
                        }
                    });
                }
            }
        }

        initMap();
    </script>
@endpush
