<div>
    <div>
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-950 dark:text-white">Import History</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Past CSV imports and the measurements they created</p>
            </div>
            <a href="{{ route('console.import-data') }}" wire:navigate
                class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-3 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-brand-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New Import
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
        <div class="mb-6 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Search File</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Filename..."
                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Imported By</label>
                    <select wire:model.live="filterUser"
                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            @if($search || $filterUser)
                <button wire:click="resetFilters" type="button" class="mt-3 text-xs font-medium text-brand-600 dark:text-brand-400 hover:text-brand-700 transition">
                    Clear filters
                </button>
            @endif
        </div>

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-hidden">
            <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <x-th-sortable field="created_at" :sort-field="$sortField" :sort-direction="$sortDirection">Date</x-th-sortable>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">File</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Imported By</th>
                        <x-th-sortable field="imported_count" :sort-field="$sortField" :sort-direction="$sortDirection" align="center">Imported</x-th-sortable>
                        <x-th-sortable field="error_count" :sort-field="$sortField" :sort-direction="$sortDirection" align="center">Skipped</x-th-sortable>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400">Still Active</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400">Approval</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($batches as $batch)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $batch->created_at->format('M j, Y') }}</div>
                                <div class="text-xs text-gray-400">{{ $batch->created_at->format('g:i A') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <span class="text-sm text-gray-700 dark:text-gray-300 truncate max-w-[220px]">{{ $batch->filename ?? 'Unnamed file' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $batch->user?->name ?? 'System' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center rounded-md bg-emerald-50 dark:bg-emerald-950/30 px-2 py-0.5 text-xs font-medium text-emerald-700 dark:text-emerald-400 ring-1 ring-inset ring-emerald-600/20 tabular-nums">
                                    {{ $batch->imported_count }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($batch->error_count > 0)
                                    <span class="inline-flex items-center rounded-md bg-red-50 dark:bg-red-950/30 px-2 py-0.5 text-xs font-medium text-red-700 dark:text-red-400 ring-1 ring-inset ring-red-600/20 tabular-nums">
                                        {{ $batch->error_count }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-300 dark:text-gray-600">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center text-sm text-gray-600 dark:text-gray-300 tabular-nums">{{ $batch->data_points_count }}</td>
                            <td class="px-4 py-3 text-center">
                                @if($batch->pending_count > 0)
                                    <span class="inline-flex items-center rounded-md bg-amber-50 dark:bg-amber-950/30 px-2 py-0.5 text-xs font-medium text-amber-700 dark:text-amber-400 ring-1 ring-inset ring-amber-600/20 tabular-nums">
                                        {{ $batch->pending_count }} pending
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-emerald-50 dark:bg-emerald-950/30 px-2 py-0.5 text-xs font-medium text-emerald-700 dark:text-emerald-400 ring-1 ring-inset ring-emerald-600/20">
                                        Reviewed
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('console.import-history.show', $batch->id) }}" wire:navigate
                                    class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 dark:text-brand-400 hover:text-brand-700 transition">
                                    View
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-16 text-center">
                                <p class="text-sm text-gray-400">No imports yet.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($batches->hasPages())
                <div class="border-t border-gray-200 dark:border-gray-700 px-4 py-3">
                    {{ $batches->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
