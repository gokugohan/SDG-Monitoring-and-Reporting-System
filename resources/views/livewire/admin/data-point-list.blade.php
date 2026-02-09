<div>
    <div class="py-12 px-6 lg:px-10">
        <div class="max-w-7xl mx-auto">
            <!-- Breadcrumbs / Navigation -->
            <nav class="flex mb-10 animate-in fade-in slide-in-from-top-2 duration-500" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 md:space-x-4">
                    <li>
                        <a href="{{ route('admin.indicators.index') }}" wire:navigate
                            class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-indigo-600 transition-colors">Indicator
                            Registry</a>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span
                            class="ml-2 text-[10px] font-black uppercase tracking-widest text-indigo-500">{{ $indicator->code }}
                            Dataset</span>
                    </li>
                </ol>
            </nav>

            <div
                class="flex flex-col md:flex-row justify-between items-end mb-12 gap-8 animate-in fade-in slide-in-from-top-4 duration-700">
                <div class="flex items-start gap-6">
                    <div class="relative group">
                        <div
                            class="absolute -inset-2 bg-white dark:bg-gray-800 rounded-2xl blur-[4px] opacity-0 group-hover:opacity-100 transition-all duration-700">
                        </div>
                        <div class="relative w-16 h-16 rounded-2xl flex items-center justify-center text-white text-xl font-black shadow-2xl transition-transform duration-500 group-hover:scale-110"
                            style="background-color: {{ $indicator->sdg->color_code }}">
                            {{ $indicator->sdg->number }}
                        </div>
                    </div>
                    <div>
                        <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight leading-tight">
                            {{ $indicator->title }}
                        </h2>
                        <div class="flex items-center gap-3 mt-2">
                            <span
                                class="px-3 py-1 bg-white dark:bg-gray-900 border border-indigo-100 dark:border-indigo-950 rounded-lg text-[10px] font-black text-indigo-600 tracking-widest uppercase shadow-sm">Metric
                                #{{ $indicator->code }}</span>
                            <span class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">Historical
                                Performance Datasets</span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('admin.data-points.create', $indicator->id) }}"
                    class="inline-flex items-center gap-2 px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-indigo-500/20 transition-all hover:-translate-y-0.5 active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    Ingest New Data
                </a>
            </div>

            <!-- Filters Area -->
            <div
                class="glass-card mb-10 p-8 animate-in fade-in slide-in-from-top-6 duration-700 delay-100 fill-mode-both border-emerald-50/50 dark:border-gray-800/50">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 ml-1">Temporal
                            Scope</label>
                        <select wire:model.live="filterYear"
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="">Full History</option>
                            @foreach($years as $year)
                                <option value="{{ $year }}">{{ $year }} Reporting Period</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 ml-1">Data
                            Source</label>
                        <select wire:model.live="filterOrganization"
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="">All Contributing Organizations</option>
                            @foreach($organizations as $org)
                                <option value="{{ $org->id }}">{{ $org->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 ml-1">Geospatial
                            Granularity</label>
                        <select wire:model.live="filterMunicipality"
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="">National Consolidated View</option>
                            @foreach($municipalities as $mun)
                                <option value="{{ $mun->id }}">{{ $mun->name }} Territory</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Table Container -->
            <div
                class="glass-card overflow-hidden animate-in fade-in slide-in-from-bottom-8 duration-1000 delay-200 fill-mode-both">
                <div class="overflow-x-auto no-scrollbar">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-gray-50/30 dark:bg-gray-800/20 backdrop-blur-md border-b border-gray-100 dark:border-gray-800">
                                <th class="px-8 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Period</th>
                                <th class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Reported Value</th>
                                <th class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Custodian Entity</th>
                                <th class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Spatial Context</th>
                                <th class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Evidence</th>
                                <th
                                    class="px-8 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em] text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-800/50">
                            @forelse($dataPoints as $dp)
                                <tr class="group hover:bg-emerald-50/30 dark:hover:bg-emerald-950/10 transition-all duration-500 animate-in fade-in slide-in-from-bottom-2 duration-700"
                                    style="animation-delay: {{ $loop->index * 30 }}ms; animation-fill-mode: both;">
                                    <td class="px-8 py-6 whitespace-nowrap">
                                        <div class="flex flex-col">
                                            <span
                                                class="text-xs font-black text-gray-900 dark:text-gray-100">{{ $dp->year }}</span>
                                            <span
                                                class="text-[8px] font-bold text-gray-400 uppercase tracking-widest mt-0.5 group-hover:text-indigo-500 transition-colors">Reporting
                                                Cycle</span>
                                        </div>
                                    </td>
                                    <td
                                        class="px-6 py-6 whitespace-nowrap border-l-4 border-indigo-500/0 group-hover:border-indigo-500 transition-all">
                                        <div class="flex items-baseline gap-1.5">
                                            <span
                                                class="text-xl font-black text-gray-900 dark:text-gray-100 tracking-tighter">{{ $dp->value }}</span>
                                            <span
                                                class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">{{ $dp->unit }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-6">
                                        <div class="flex items-start gap-2">
                                            <div
                                                class="w-2 h-2 rounded-full bg-indigo-400 mt-1 opacity-40 group-hover:opacity-100 transition-all">
                                            </div>
                                            <div class="flex flex-col">
                                                <span
                                                    class="text-[11px] font-black text-gray-900 dark:text-gray-100 line-clamp-1 group-hover:text-indigo-600 transition-colors">{{ $dp->organization->name ?? 'N/A' }}</span>
                                                <span
                                                    class="text-[8px] font-bold text-gray-400 uppercase tracking-widest leading-none mt-1">Primary
                                                    Source</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-6 whitespace-nowrap">
                                        @if($dp->municipality)
                                            <div
                                                class="inline-flex items-center px-4 py-1.5 rounded-xl border border-white/50 dark:border-gray-700 text-[9px] font-black uppercase tracking-widest shadow-lg shadow-gray-200/20 dark:shadow-none bg-white/50 dark:bg-gray-800/50 text-blue-600 dark:text-blue-400">
                                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                {{ $dp->municipality->name }}
                                            </div>
                                        @else
                                            <div
                                                class="inline-flex items-center px-4 py-1.5 rounded-xl border border-dashed border-gray-200 dark:border-gray-700 text-[9px] font-black uppercase tracking-widest text-gray-400 italic">
                                                National Aggregation
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-6">
                                        <p
                                            class="text-[10px] font-bold text-gray-500 italic max-w-xs group-hover:text-gray-900 transition-colors line-clamp-1">
                                            {{ $dp->source_document }}
                                        </p>
                                    </td>
                                    <td class="px-8 py-6 text-right whitespace-nowrap">
                                        <div
                                            class="flex justify-end items-center gap-2 opacity-40 group-hover:opacity-100 transition-opacity">
                                            <a href="{{ route('admin.data-points.edit', ['indicatorId' => $indicator->id, 'dataPointId' => $dp->id]) }}"
                                                wire:navigate
                                                class="p-2.5 bg-indigo-50 text-indigo-600 dark:bg-indigo-950/30 dark:text-indigo-400 rounded-xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm"
                                                title="Edit Data Record">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <button wire:click="confirmDelete({{ $dp->id }})"
                                                class="p-2.5 bg-red-50 text-red-600 dark:bg-red-950/30 dark:text-red-400 rounded-xl hover:bg-red-600 hover:text-white transition-all shadow-sm"
                                                title="Purge Record">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-8 py-20 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="p-5 bg-gray-50 dark:bg-gray-800 rounded-3xl mb-4">
                                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                        d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                                                </svg>
                                            </div>
                                            <span class="text-xs font-black uppercase tracking-widest text-gray-400">Zero
                                                data points recorded</span>
                                            <p class="text-[10px] text-gray-500 mt-1">This indicator's dataset is currently
                                                empty</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-8 py-6 bg-gray-50/30 dark:bg-gray-800/20 border-t border-gray-100 dark:border-gray-800">
                    {{ $dataPoints->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>

<!-- Delete Confirmation Modal -->
@if($showDeleteModal)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full shadow-2xl">
            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Delete Data Point?</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6 font-medium">Are you sure you want to permanently
                delete this data point for {{ $indicator->code }} in
                {{ App\Models\DataPoint::find($dataPointToDelete)->year ?? '' }}?
            </p>
            <div class="flex justify-end space-x-3">
                <button wire:click="$set('showDeleteModal', false)"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-md">Cancel</button>
                <button wire:click="deleteDataPoint"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md">Delete</button>
            </div>
        </div>
    </div>
@endif
</div>