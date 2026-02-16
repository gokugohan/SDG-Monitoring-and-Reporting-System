<div class="indicator-map-container" x-data="mapController()" x-init="init()">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
        <div class="flex items-center gap-4">
            <img src="{{ asset('assets/images/sdgs/sdg-' . $indicator->sdg->number . '.png') }}"
                alt="SDG {{ $indicator->sdg->number }}"
                class="w-16 h-16 rounded-xl shadow-lg ring-1 ring-gray-200 dark:ring-gray-700">
            <div>
                <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 uppercase tracking-tighter">
                    {{ __('Interactive') }}
                    <span class="text-indigo-600">{{ __('GIS Portal') }}</span>
                </h2>
                <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mt-1">
                    {{ __('Geographic Progress Visualization:') }} {{ $indicator->title }}
                </p>
            </div>
        </div>

        <div class="flex flex-wrap gap-4 bg-white dark:bg-gray-900 px-6 py-4 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-xl shadow-gray-100/30 dark:shadow-none">
            <div class="flex flex-col">
                <span class="text-[10px] font-black uppercase text-gray-400 mb-1">{{ __('Select Indicator') }}</span>
                <select wire:model.live="indicatorId"
                    class="bg-transparent border-none p-0 pr-8 text-sm font-black text-indigo-600 focus:ring-0 appearance-none cursor-pointer">
                    @foreach($indicators as $i)
                        <option value="{{ $i->id }}">{{ $i->code }}: {{ $i->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-[1px] bg-gray-100 dark:bg-gray-800 mx-2"></div>
            <div class="flex flex-col">
                <span class="text-[10px] font-black uppercase text-gray-400 mb-1">{{ __('Reference Year') }}</span>
                <select wire:model.live="year"
                    class="bg-transparent border-none p-0 pr-8 text-sm font-black text-indigo-600 focus:ring-0 appearance-none cursor-pointer text-center">
                    @foreach($availableYears as $y)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-[1px] bg-gray-100 dark:bg-gray-800 mx-2"></div>
            <div class="flex flex-col justify-center">
                <button wire:click="toggleComparison"
                    class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all
                        {{ $comparisonMode ? 'bg-indigo-600 text-white shadow-lg' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                    {{ $comparisonMode ? __('Exit Compare') : __('Compare') }}
                </button>
            </div>
        </div>
    </div>

    <!-- Time Slider -->
    @if($allYearsSorted->count() > 1)
        <div class="mb-8 bg-white dark:bg-gray-900 px-8 py-6 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-xl shadow-gray-100/30 dark:shadow-none">
            <div class="flex items-center gap-4">
                <button @click="togglePlayback()" class="w-10 h-10 rounded-xl flex items-center justify-center transition-all"
                    :class="playing ? 'bg-red-100 text-red-600' : 'bg-indigo-100 text-indigo-600'">
                    <svg x-show="!playing" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                    <svg x-show="playing" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                    </svg>
                </button>
                <div class="flex-1 relative">
                    <input type="range" x-model="sliderIndex" @input="onSliderChange()" :min="0" :max="years.length - 1" step="1"
                        class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-indigo-600">
                    <div class="flex justify-between mt-2">
                        @foreach($allYearsSorted as $idx => $y)
                            <span class="text-[9px] font-bold {{ $y == $year ? 'text-indigo-600' : 'text-gray-400' }}"
                                style="cursor: pointer" @click="sliderIndex = {{ $idx }}; onSliderChange()">{{ $y }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="text-center min-w-[60px]">
                    <div class="text-2xl font-black text-indigo-600" x-text="currentYear">{{ $year }}</div>
                    <div class="text-[9px] font-black text-gray-400 uppercase tracking-widest">{{ __('Year') }}</div>
                </div>
            </div>
        </div>
    @endif

    <!-- Comparison Mode: Second Indicator Selector -->
    @if($comparisonMode)
        <div class="mb-8 bg-indigo-50 dark:bg-indigo-900/10 px-8 py-4 rounded-3xl border border-indigo-100 dark:border-indigo-900/30">
            <div class="flex items-center gap-4">
                <span class="text-[10px] font-black uppercase text-indigo-600 tracking-widest">{{ __('Compare With') }}</span>
                <select wire:model.live="secondIndicatorId"
                    class="bg-transparent border-none p-0 pr-8 text-sm font-black text-indigo-600 focus:ring-0 appearance-none cursor-pointer flex-1">
                    @foreach($indicators as $i)
                        @if($i->id != $indicatorId)
                            <option value="{{ $i->id }}">{{ $i->code }}: {{ $i->title }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Map Sidebar -->
        <div class="lg:col-span-3 space-y-8">
            <!-- Legend Card -->
            <div class="bg-white dark:bg-gray-900 p-8 rounded-[2.5rem] border border-gray-100 dark:border-gray-800 shadow-xl shadow-gray-100/30 dark:shadow-none font-bold">
                <h3 class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-2">
                    {{ __('Performance Index') }}
                </h3>
                <p class="text-[10px] font-medium text-gray-500 mb-6 leading-relaxed">
                    {{ __('The index tracks regional progress toward 2030 targets using the Global SDSN standardized classification system.') }}
                </p>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-4 h-4 rounded shadow-sm bg-sdg-achieved"></div>
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-900 dark:text-gray-100 leading-none">{{ __('SDG Achieved') }}</span>
                            <span class="text-[9px] text-gray-400 uppercase">{{ __('85-100% Progress') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-4 h-4 rounded shadow-sm bg-sdg-challenges"></div>
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-900 dark:text-gray-100 leading-none">{{ __('Challenges Remain') }}</span>
                            <span class="text-[9px] text-gray-400 uppercase">{{ __('65-84% Progress') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-4 h-4 rounded shadow-sm bg-sdg-significant"></div>
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-900 dark:text-gray-100 leading-none">{{ __('Significant Challenges') }}</span>
                            <span class="text-[9px] text-gray-400 uppercase">{{ __('50-64% Progress') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-4 h-4 rounded shadow-sm bg-sdg-major"></div>
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-900 dark:text-gray-100 leading-none">{{ __('Major Challenges') }}</span>
                            <span class="text-[9px] text-gray-400 uppercase">{{ __('0-49% Progress') }}</span>
                        </div>
                    </div>
                    <div class="h-[1px] bg-gray-50 dark:bg-gray-800 my-2"></div>
                    <div class="flex items-center gap-3 opacity-60">
                        <div class="w-4 h-4 rounded shadow-sm bg-gray-200 dark:bg-gray-700"></div>
                        <span class="text-xs text-gray-400">{{ __('Not Reported') }}</span>
                    </div>
                </div>
            </div>

            <!-- Context Card -->
            <div class="p-8 rounded-[2.5rem] bg-indigo-50 dark:bg-indigo-900/10 border border-indigo-100 dark:border-indigo-900/30">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-8 h-8 rounded-xl bg-white dark:bg-gray-800 flex items-center justify-center text-indigo-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-black uppercase text-indigo-600 tracking-tight">{{ __('Data Context') }}</span>
                </div>
                <div class="space-y-4">
                    <div>
                        <span class="text-[8px] font-black uppercase text-indigo-400 block mb-1">{{ __('Unit of measurement') }}</span>
                        <p class="text-sm font-black text-gray-900 dark:text-white">{{ __($indicator->unit) }}</p>
                    </div>
                    <div>
                        <span class="text-[8px] font-black uppercase text-indigo-400 block mb-1">{{ __('Target for') }}
                            {{ $indicator->target_year }}</span>
                        <p class="text-sm font-black text-gray-900 dark:text-white">{{ $indicator->target_value }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map Area -->
        <div class="lg:col-span-9 relative">
            @if($comparisonMode)
                <!-- Side-by-Side Comparison -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-center mb-3">
                            <span class="text-[10px] font-black uppercase tracking-widest text-indigo-600">{{ $indicator->code }}</span>
                            <span class="text-[9px] text-gray-400 block">{{ Str::limit($indicator->title, 40) }}</span>
                        </div>
                        <div id="map" class="h-[600px] rounded-[2rem] border border-gray-100 dark:border-gray-800 shadow-2xl z-0 transition-opacity duration-500"
                            wire:ignore></div>
                    </div>
                    <div>
                        <div class="text-center mb-3">
                            <span class="text-[10px] font-black uppercase tracking-widest text-emerald-600">{{ $secondIndicator?->code ?? '' }}</span>
                            <span class="text-[9px] text-gray-400 block">{{ $secondIndicator ? Str::limit($secondIndicator->title, 40) : '' }}</span>
                        </div>
                        <div id="comparison-map" class="h-[600px] rounded-[2rem] border border-gray-100 dark:border-gray-800 shadow-2xl z-0 transition-opacity duration-500"
                            wire:ignore></div>
                    </div>
                </div>
            @else
                <!-- Single Map -->
                <div id="map" class="h-[700px] rounded-[3.5rem] border border-gray-100 dark:border-gray-800 shadow-2xl z-0 transition-opacity duration-500"
                    wire:ignore></div>
            @endif

            <!-- Floating Navigation Hint -->
            <div class="absolute bottom-10 left-10 right-10 flex justify-center pointer-events-none">
                <div class="bg-gray-900/80 backdrop-blur-md px-6 py-3 rounded-2xl text-white text-[10px] font-black uppercase tracking-widest shadow-2xl pointer-events-auto">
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
            background: #4f46e5;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 0 10px rgba(79, 70, 229, 0.4);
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
                            <div class="text-[10px] font-black uppercase text-gray-400 mb-1">${data.name}</div>
                            <div class="text-lg font-black text-gray-900">${data.formatted}</div>
                        </div>
                    `;
                    featureLayer.setTooltipContent(label);
                } else {
                    featureLayer.setStyle({
                        fillColor: '#E5E7EB',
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
                        fillColor: data ? data.color : '#E5E7EB',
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
                            e.target.setStyle({ fillOpacity: 1, weight: 3, color: '#6366F1' });
                            e.target.bringToFront();
                        },
                        mouseout: (e) => {
                            e.target.setStyle({ fillOpacity: 0.85, weight: 2, color: '#fff' });
                        }
                    });

                    const label = data ? `
                        <div class="p-2 font-inter text-center">
                            <div class="text-[10px] font-black uppercase text-gray-400 mb-1">${data.name}</div>
                            <div class="text-lg font-black text-gray-900">${data.formatted}</div>
                        </div>
                    ` : feature.properties.NAME_1;

                    layer.bindTooltip(label, {
                        sticky: true,
                        className: 'rounded-2xl border-none shadow-2xl p-0 overflow-hidden bg-white/95 backdrop-blur-sm ring-1 ring-black/5'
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
