<div>
    <div>
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-950 dark:text-white">Recent Data</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Every measurement added to the system, newest first — who added it, when, and how</p>
            </div>
            <a href="{{ route('console.import-data') }}" wire:navigate
                class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-3 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-brand-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Import Data
            </a>
        </div>

        @if (session()->has('message'))
            <div class="mb-6 flex items-center gap-3 rounded-lg border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/30 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-400">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('message') }}
            </div>
        @endif

        <!-- Filters -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm mb-6 p-5">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <div class="md:col-span-1">
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Search Indicator</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Code or title..."
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 pl-9 pr-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Source</label>
                    <select wire:model.live="filterSource"
                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                        <option value="">All Sources</option>
                        <option value="import">CSV Import</option>
                        <option value="manual">Manual Entry</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Organization</label>
                    <select wire:model.live="filterOrganization"
                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                        <option value="">All Organizations</option>
                        @foreach($organizations as $org)
                            <option value="{{ $org->id }}">{{ $org->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Municipality</label>
                    <select wire:model.live="filterMunicipality"
                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                        <option value="">All Municipalities</option>
                        @foreach($municipalities as $mun)
                            <option value="{{ $mun->id }}">{{ $mun->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            @if($search || $filterSource || $filterOrganization || $filterMunicipality)
                <button wire:click="resetFilters" type="button" class="mt-3 text-xs font-medium text-brand-600 dark:text-brand-400 hover:text-brand-700 transition">
                    Clear filters
                </button>
            @endif
        </div>

        <!-- Table -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50">
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Indicator</th>
                            <x-th-sortable field="year" :sort-field="$sortField" :sort-direction="$sortDirection">Year</x-th-sortable>
                            <x-th-sortable field="value" :sort-field="$sortField" :sort-direction="$sortDirection">Value</x-th-sortable>
                            <x-th-sortable field="organization" :sort-field="$sortField" :sort-direction="$sortDirection">Organization</x-th-sortable>
                            <x-th-sortable field="municipality" :sort-field="$sortField" :sort-direction="$sortDirection">Municipality</x-th-sortable>
                            <x-th-sortable field="submitter" :sort-field="$sortField" :sort-direction="$sortDirection">Added By</x-th-sortable>
                            <x-th-sortable field="created_at" :sort-field="$sortField" :sort-direction="$sortDirection">Added</x-th-sortable>
                            <x-th-sortable field="import_batch_id" :sort-field="$sortField" :sort-direction="$sortDirection">Source</x-th-sortable>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse($dataPoints as $dp)
                            <tr wire:key="recent-dp-{{ $dp->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="text-xs font-medium text-brand-600 dark:text-brand-400">{{ $dp->indicator?->code }}</div>
                                    <div class="text-xs text-gray-400 truncate max-w-[200px]">{{ $dp->indicator?->title }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 tabular-nums">{{ $dp->year }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100 tabular-nums">{{ $dp->value }}</span>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 ml-1">{{ $dp->unit }}</span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $dp->organization?->name ?? '—' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">{{ $dp->municipality?->name ?? 'National' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="text-sm text-gray-700 dark:text-gray-300">{{ $dp->submitter?->name ?? 'System' }}</span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="text-sm text-gray-600 dark:text-gray-300" title="{{ $dp->created_at->format('M j, Y g:i A') }}">
                                        {{ $dp->created_at->diffForHumans() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if($dp->importBatch)
                                        <a href="{{ route('console.import-history.show', $dp->import_batch_id) }}" wire:navigate
                                            class="inline-flex items-center gap-1 rounded-md bg-blue-light-50 dark:bg-blue-light-500/15 px-2 py-0.5 text-xs font-medium text-blue-light-700 dark:text-blue-light-400 hover:bg-blue-light-100 dark:hover:bg-blue-light-500/25 transition">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                            Import
                                        </a>
                                    @else
                                        <span class="inline-flex items-center rounded-md bg-gray-100 dark:bg-white/5 px-2 py-0.5 text-xs font-medium text-gray-600 dark:text-gray-300">
                                            Manual
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="flex justify-end items-center gap-1">
                                        <a href="{{ route('console.data-points.edit', ['indicatorId' => $dp->indicator_id, 'dataPointId' => $dp->id]) }}"
                                            wire:navigate
                                            class="p-1.5 text-gray-400 hover:text-brand-600 dark:hover:text-brand-400 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition"
                                            title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <button wire:click="confirmDelete({{ $dp->id }})" type="button"
                                            class="p-1.5 text-gray-400 hover:text-red-600 dark:hover:text-red-400 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition"
                                            title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-16 text-center text-sm text-gray-500 dark:text-gray-400">
                                    No data points match these filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($dataPoints->hasPages())
                <div class="px-4 py-3 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700">
                    {{ $dataPoints->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    @if($showDeleteModal)
        <div class="fixed inset-0 bg-gray-950/25 backdrop-blur-sm flex items-center justify-center z-50">
            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-xl max-w-md w-full mx-4">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Delete Data Point</h3>
                </div>
                <div class="px-6 py-4">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Are you sure you want to permanently delete this measurement? This cannot be undone.</p>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <button wire:click="$set('showDeleteModal', false)" type="button"
                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">Cancel</button>
                    <button wire:click="deleteDataPoint" type="button"
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition">Delete</button>
                </div>
            </div>
        </div>
    @endif
</div>
