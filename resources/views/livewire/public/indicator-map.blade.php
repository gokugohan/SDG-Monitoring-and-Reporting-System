<div class="indicator-map-container">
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

        <div
            class="flex flex-wrap gap-4 bg-white dark:bg-gray-900 px-6 py-4 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-xl shadow-gray-100/30 dark:shadow-none">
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
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Map Sidebar -->
        <div class="lg:col-span-3 space-y-8">
            <!-- Legend Card -->
            <div
                class="bg-white dark:bg-gray-900 p-8 rounded-[2.5rem] border border-gray-100 dark:border-gray-800 shadow-xl shadow-gray-100/30 dark:shadow-none font-bold">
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
                            <span
                                class="text-xs text-gray-900 dark:text-gray-100 leading-none">{{ __('SDG Achieved') }}</span>
                            <span
                                class="text-[9px] text-gray-400 uppercase">{{ __('85-100% Progress - SDG target benchmark met or exceeded') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-4 h-4 rounded shadow-sm bg-sdg-challenges"></div>
                        <div class="flex flex-col">
                            <span
                                class="text-xs text-gray-900 dark:text-gray-100 leading-none">{{ __('Challenges Remain') }}</span>
                            <span
                                class="text-[9px] text-gray-400 uppercase">{{ __('65-84% Progress - Challenges remain toward meeting targets') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-4 h-4 rounded shadow-sm bg-sdg-significant"></div>
                        <div class="flex flex-col">
                            <span
                                class="text-xs text-gray-900 dark:text-gray-100 leading-none">{{ __('Significant Challenges') }}</span>
                            <span
                                class="text-[9px] text-gray-400 uppercase">{{ __('50-64% Progress - Significant challenges to overcome') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-4 h-4 rounded shadow-sm bg-sdg-major"></div>
                        <div class="flex flex-col">
                            <span
                                class="text-xs text-gray-900 dark:text-gray-100 leading-none">{{ __('Major Challenges') }}</span>
                            <span
                                class="text-[9px] text-gray-400 uppercase">{{ __('0-49% Progress - Major challenges, high priority for action') }}</span>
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
            <div
                class="p-8 rounded-[2.5rem] bg-indigo-50 dark:bg-indigo-900/10 border border-indigo-100 dark:border-indigo-900/30">
                <div class="flex items-center gap-3 mb-4">
                    <div
                        class="w-8 h-8 rounded-xl bg-white dark:bg-gray-800 flex items-center justify-center text-indigo-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span
                        class="text-[10px] font-black uppercase text-indigo-600 tracking-tight">{{ __('Data Context') }}</span>
                </div>
                <div class="space-y-4">
                    <div>
                        <span
                            class="text-[8px] font-black uppercase text-indigo-400 block mb-1">{{ __('Unit of measurement') }}</span>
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
            <div id="map" class="h-[700px] rounded-[3.5rem] border border-gray-100 dark:border-gray-800 shadow-2xl z-0"
                wire:ignore></div>

            <!-- Floating Navigation Hint -->
            <div class="absolute bottom-10 left-10 right-10 flex justify-center pointer-events-none">
                <div
                    class="bg-gray-900/80 backdrop-blur-md px-6 py-3 rounded-2xl text-white text-[10px] font-black uppercase tracking-widest shadow-2xl pointer-events-auto">
                    {{ __('Hover over municipalities to inspect local performance') }}
                </div>
            </div>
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
    <script>
        window.leafletMap = null;
        window.geoJsonLayer = null;

        document.addEventListener('livewire:navigated', () => {
            initMap();
        });

        // Listen for Livewire updates
        window.addEventListener('map-updated', (event) => {
            const mapData = event.detail.mapData;
            console.log('Map update received:', mapData);

            if (window.geoJsonLayer) {
                window.geoJsonLayer.eachLayer(layer => {
                    const code = layer.feature.properties.CODE;
                    const data = mapData.find(d => d.code === code);

                    if (data) {
                        layer.setStyle({
                            fillColor: data.color,
                            fillOpacity: 0.85
                        });

                        const label = `
                                                    <div class="p-2 font-inter text-center">
                                                        <div class="text-[10px] font-black uppercase text-gray-400 mb-1">${data.name}</div>
                                                        <div class="text-lg font-black text-gray-900">${data.formatted}</div>
                                                         <div class="text-[8px] font-bold text-indigo-500 uppercase mt-1">{{ __('Status') }}: ${data.color === '#28a745' ? '{{ __('SDG Achieved') }}' : (data.color === '#ffc107' ? '{{ __('Challenges Remain') }}' : (data.color === '#fd7e14' ? '{{ __('Significant Challenges') }}' : '{{ __('Major Challenges') }}'))}</div>
                                                    </div>
                                                `;
                        layer.setTooltipContent(label);
                    } else {
                        layer.setStyle({
                            fillColor: '#E5E7EB',
                            fillOpacity: 0.5
                        });
                        layer.setTooltipContent(layer.feature.properties.NAME_1 || 'Unknown');
                    }
                });
            }
        });

        function initMap() {
            const mapContainer = document.getElementById('map');
            if (!mapContainer) return;

            // Clear previous map instance if exists
            if (window.leafletMap) {
                window.leafletMap.remove();
                window.leafletMap = null;
            }

            // Also clear Leaflet internal tracking
            const container = L.DomUtil.get('map');
            if (container != null) {
                container._leaflet_id = null;
            }

            // Initialize map
            window.leafletMap = L.map('map', {
                attributionControl: false,
                scrollWheelZoom: false,
                zoomControl: false
            }).setView([-8.8742, 125.7275], 9);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                subdomains: 'abcd',
                maxZoom: 20
            }).addTo(window.leafletMap);

            // Fetch GeoJSON
            fetch('/Municipality_Boundaries.geojson')
                .then(response => response.json())
                .then(geojsonData => {
                    const mapData = @json($mapData);

                    window.geoJsonLayer = L.geoJSON(geojsonData, {
                        style: function (feature) {
                            const code = feature.properties.CODE;
                            const data = mapData.find(d => d.code === code);

                            return {
                                fillColor: data ? data.color : '#E5E7EB',
                                weight: 2,
                                opacity: 1,
                                color: '#fff',
                                fillOpacity: 0.85
                            };
                        },
                        onEachFeature: function (feature, layer) {
                            const code = feature.properties.CODE;
                            const data = mapData.find(d => d.code === code);

                            layer.on({
                                mouseover: (e) => {
                                    const layer = e.target;
                                    layer.setStyle({ fillOpacity: 1, weight: 3, color: '#6366F1' });
                                    layer.bringToFront();
                                },
                                mouseout: (e) => {
                                    const layer = e.target;
                                    layer.setStyle({ fillOpacity: 0.85, weight: 2, color: '#fff' });
                                }
                            });

                            const label = data ? `
                                                                <div class="p-2 font-inter text-center">
                                                                    <div class="text-[10px] font-black uppercase text-gray-400 mb-1">${data.name}</div>
                                                                    <div class="text-lg font-black text-gray-900">${data.formatted}</div>
                                                                    <div class="text-[8px] font-bold text-indigo-500 uppercase mt-1">{{ __('Inspection Active') }}</div>
                                                                </div>
                                                            ` : feature.properties.NAME_1;

                            layer.bindTooltip(label, {
                                sticky: true,
                                className: 'rounded-2xl border-none shadow-2xl p-0 overflow-hidden bg-white/95 backdrop-blur-sm ring-1 ring-black/5'
                            });
                        }
                    }).addTo(window.leafletMap);
                });
        }

        initMap();
    </script>
@endpush