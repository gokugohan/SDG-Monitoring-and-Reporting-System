<div>
    <div>
        <!-- Breadcrumb -->
        <nav class="mb-4 flex items-center gap-2 text-xs font-medium text-gray-500 dark:text-gray-400">
            <a href="{{ route('console.import-history') }}" wire:navigate class="hover:text-brand-600 dark:hover:text-brand-400 transition">Import History</a>
            <svg class="h-3 w-3 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            <span class="text-gray-900 dark:text-gray-100">{{ $batch->filename ?? 'Import #' . $batch->id }}</span>
        </nav>

        <!-- Header -->
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-950 dark:text-white">{{ $batch->filename ?? 'Import #' . $batch->id }}</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Imported by {{ $batch->user?->name ?? 'System' }} on {{ $batch->created_at->format('M j, Y \a\t g:i A') }}
                </p>
            </div>
            <div class="flex items-center gap-6">
                <div class="text-center">
                    <div class="text-xl font-semibold text-emerald-600 dark:text-emerald-400 tabular-nums">{{ $batch->imported_count }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">Imported</div>
                </div>
                <div class="text-center">
                    <div class="text-xl font-semibold text-red-500 dark:text-red-400 tabular-nums">{{ $batch->error_count }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">Skipped</div>
                </div>
                <div class="text-center">
                    <div class="text-xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">{{ $records->count() }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">Still Active</div>
                </div>
            </div>
        </div>

        <!-- Batch Approval Bar -->
        @if($statusCounts['submitted'] > 0)
            <div class="mb-6 flex flex-col gap-3 rounded-xl border border-amber-200 dark:border-amber-800 bg-amber-50 dark:bg-amber-950/30 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <svg class="h-5 w-5 shrink-0 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <p class="text-sm text-amber-800 dark:text-amber-300">
                        <span class="font-semibold">{{ $statusCounts['submitted'] }}</span>
                        {{ Str::plural('measurement', $statusCounts['submitted']) }} from this import {{ $statusCounts['submitted'] === 1 ? 'is' : 'are' }} awaiting approval.
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <button wire:click="openBatchRejectModal" type="button"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm transition hover:bg-gray-50 dark:hover:bg-gray-700">
                        Reject All Pending
                    </button>
                    <button wire:click="approvePending" wire:confirm="Approve all {{ $statusCounts['submitted'] }} pending measurement(s) in this import?" type="button"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-emerald-700">
                        Approve All Pending
                    </button>
                </div>
            </div>
        @endif

        @if (session()->has('message'))
            <div class="mb-6 flex items-center gap-3 rounded-lg border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/30 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-400">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('message') }}
            </div>
        @endif

        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-hidden">
            @if($records->isEmpty())
                <p class="py-16 text-center text-sm text-gray-400">
                    No measurements from this import are still active — they may have been removed.
                </p>
            @else
                <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900/50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Indicator</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Year</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Value</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Organization</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Municipality</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                        @foreach($records as $record)
                            <tr wire:key="batch-record-{{ $record->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                                <td class="px-4 py-3">
                                    <div class="text-xs font-medium text-brand-600 dark:text-brand-400">{{ $record->indicator?->code }}</div>
                                    <div class="text-xs text-gray-400 truncate max-w-[220px]">{{ $record->indicator?->title }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-300 tabular-nums">{{ $record->year }}</td>
                                <td class="px-4 py-3 text-xs font-medium text-gray-900 dark:text-gray-100 tabular-nums">{{ $record->formatted_value }}</td>
                                <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-300">{{ $record->organization?->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-300">{{ $record->municipality?->name ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    @if($record->approval_status === 'submitted')
                                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-400 ring-amber-600/20">Pending</span>
                                    @elseif($record->approval_status === 'approved')
                                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 ring-emerald-600/20">Approved</span>
                                    @elseif($record->approval_status === 'rejected')
                                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400 ring-red-600/20" title="{{ $record->rejection_reason }}">Rejected</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('console.data-points.edit', ['indicatorId' => $record->indicator_id, 'dataPointId' => $record->id]) }}"
                                            wire:navigate
                                            class="p-1.5 text-gray-400 hover:text-brand-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition"
                                            title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <button wire:click="confirmDelete({{ $record->id }})" type="button"
                                            class="p-1.5 text-gray-400 hover:text-red-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition"
                                            title="Remove">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <!-- Remove Record Modal -->
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center">
            <div class="absolute inset-0 bg-gray-950/25 dark:bg-gray-950/50 backdrop-blur-sm" wire:click="$set('showDeleteModal', false)"></div>
            <div class="relative w-full max-w-sm mx-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-xl p-6 space-y-4">
                <h3 class="text-base font-semibold text-gray-950 dark:text-white">Remove this measurement?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">This deletes the imported data point. This action cannot be undone.</p>
                <div class="flex justify-end gap-3 pt-2">
                    <button wire:click="$set('showDeleteModal', false)" type="button"
                        class="rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm transition hover:bg-gray-50 dark:hover:bg-gray-600">
                        Cancel
                    </button>
                    <button wire:click="deleteDataPoint" type="button"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-red-700">
                        Remove
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Reject All Pending Modal -->
    @if($showBatchRejectModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center">
            <div class="absolute inset-0 bg-gray-950/25 dark:bg-gray-950/50 backdrop-blur-sm" wire:click="$set('showBatchRejectModal', false)"></div>
            <div class="relative w-full max-w-sm mx-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-xl p-6 space-y-4">
                <h3 class="text-base font-semibold text-gray-950 dark:text-white">Reject all pending measurements?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    This rejects {{ $statusCounts['submitted'] ?? 0 }} pending {{ Str::plural('measurement', $statusCounts['submitted'] ?? 0) }} from this import. Provide a reason so the submitter knows what to fix.
                </p>
                <div>
                    <textarea wire:model="batchRejectionReason" rows="3"
                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                        placeholder="e.g. Values look inconsistent with prior years, please re-check source."></textarea>
                    @error('batchRejectionReason')
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button wire:click="$set('showBatchRejectModal', false)" type="button"
                        class="rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm transition hover:bg-gray-50 dark:hover:bg-gray-600">
                        Cancel
                    </button>
                    <button wire:click="rejectPending" type="button"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-red-700">
                        Reject All
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
