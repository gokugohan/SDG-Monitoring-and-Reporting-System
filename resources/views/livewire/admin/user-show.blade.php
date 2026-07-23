<div>
    <!-- Breadcrumb -->
    <nav class="mb-4 flex items-center gap-2 text-xs font-medium text-gray-500 dark:text-gray-400">
        <a href="{{ route('console.users.index') }}" wire:navigate class="hover:text-brand-600 dark:hover:text-brand-400 transition">Users</a>
        <svg class="h-3 w-3 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        <span class="text-gray-900 dark:text-gray-100">{{ $user->name }}</span>
    </nav>

    <!-- Header -->
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="flex items-start gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800 text-lg font-semibold text-gray-500 dark:text-gray-400">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-xl font-semibold text-gray-950 dark:text-white">{{ $user->name }}</h2>
                <div class="mt-1 flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $user->role === 'admin' ? 'bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400 ring-red-600/20' : ($user->role === 'contributor' ? 'bg-brand-50 dark:bg-brand-950/30 text-brand-700 dark:text-brand-400 ring-brand-600/20' : 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 ring-emerald-600/20') }}">
                        {{ ucfirst($user->role) }}
                    </span>
                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</span>
                    @if($user->organization)
                        <a href="{{ route('console.organizations.show', $user->organization->id) }}" wire:navigate class="text-xs text-brand-600 dark:text-brand-400 hover:underline">{{ $user->organization->name }}</a>
                    @endif
                </div>
                <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Joined {{ $user->created_at->format('M j, Y') }}</p>
            </div>
        </div>
        <a href="{{ route('console.users.edit', $user->id) }}" wire:navigate
            class="inline-flex items-center gap-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm transition hover:bg-gray-50 dark:hover:bg-gray-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            Edit
        </a>
    </div>

    <!-- Stats -->
    <div class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-4">
            <div class="text-xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">{{ $submittedCount }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Submitted</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-4">
            <div class="text-xl font-semibold text-emerald-600 dark:text-emerald-400 tabular-nums">{{ $approvedCount }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Approved</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-4">
            <div class="text-xl font-semibold text-amber-600 dark:text-amber-400 tabular-nums">{{ $pendingCount }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Pending</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-4">
            <div class="text-xl font-semibold text-red-600 dark:text-red-400 tabular-nums">{{ $rejectedCount }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Rejected</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-4">
            <div class="text-xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">{{ $reviewedCount }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Reviewed</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-4">
            <div class="text-xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">{{ $importBatchCount }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Imports</div>
        </div>
    </div>

    <!-- Submitted Data Points -->
    <div class="mb-8 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
            <h3 class="text-sm font-medium text-gray-950 dark:text-white">Submitted Data Points</h3>
            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Measurements this user added, manually or via CSV import</p>
        </div>
        @if($submittedDataPoints->isEmpty())
            <p class="py-12 text-center text-sm text-gray-400">No data points submitted by this user.</p>
        @else
            <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Indicator</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Year</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Value</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Municipality</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Added</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                    @foreach($submittedDataPoints as $dp)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                            <td class="px-4 py-2.5">
                                <div class="text-xs font-medium text-brand-600 dark:text-brand-400">{{ $dp->indicator?->code }}</div>
                                <div class="text-xs text-gray-400 truncate max-w-[200px]">{{ $dp->indicator?->title }}</div>
                            </td>
                            <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300 tabular-nums">{{ $dp->year }}</td>
                            <td class="px-4 py-2.5 text-xs font-medium text-gray-900 dark:text-gray-100 tabular-nums">{{ $dp->formatted_value }}</td>
                            <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300">{{ $dp->municipality?->name ?? 'National' }}</td>
                            <td class="px-4 py-2.5 text-xs text-gray-500 dark:text-gray-400">{{ $dp->created_at->diffForHumans() }}</td>
                            <td class="px-4 py-2.5">
                                @if($dp->approval_status === 'submitted')
                                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-400 ring-amber-600/20">Pending</span>
                                @elseif($dp->approval_status === 'approved')
                                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 ring-emerald-600/20">Approved</span>
                                @elseif($dp->approval_status === 'rejected')
                                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400 ring-red-600/20">Rejected</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="border-t border-gray-200 dark:border-gray-700 px-4 py-3">
                {{ $submittedDataPoints->links() }}
            </div>
        @endif
    </div>

    <!-- Reviewed Data Points -->
    <div class="mb-8 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
            <h3 class="text-sm font-medium text-gray-950 dark:text-white">Reviewed Data Points</h3>
            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Submissions this user approved or rejected</p>
        </div>
        @if($reviewedDataPoints->isEmpty())
            <p class="py-12 text-center text-sm text-gray-400">This user has not reviewed any submissions.</p>
        @else
            <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Indicator</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Submitted By</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Reviewed</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Decision</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                    @foreach($reviewedDataPoints as $dp)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                            <td class="px-4 py-2.5">
                                <div class="text-xs font-medium text-brand-600 dark:text-brand-400">{{ $dp->indicator?->code }}</div>
                                <div class="text-xs text-gray-400 truncate max-w-[200px]">{{ $dp->indicator?->title }}</div>
                            </td>
                            <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300">{{ $dp->submitter?->name ?? '—' }}</td>
                            <td class="px-4 py-2.5 text-xs text-gray-500 dark:text-gray-400">{{ $dp->reviewed_at?->diffForHumans() }}</td>
                            <td class="px-4 py-2.5">
                                @if($dp->approval_status === 'approved')
                                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 ring-emerald-600/20">Approved</span>
                                @elseif($dp->approval_status === 'rejected')
                                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400 ring-red-600/20" title="{{ $dp->rejection_reason }}">Rejected</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="border-t border-gray-200 dark:border-gray-700 px-4 py-3">
                {{ $reviewedDataPoints->links() }}
            </div>
        @endif
    </div>

    <!-- Import Batches -->
    <div class="mb-8 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
            <h3 class="text-sm font-medium text-gray-950 dark:text-white">Import Batches</h3>
            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Most recent CSV imports run by this user</p>
        </div>
        @if($importBatches->isEmpty())
            <p class="py-12 text-center text-sm text-gray-400">This user has not run any imports.</p>
        @else
            <div class="divide-y divide-gray-50 dark:divide-gray-800">
                @foreach($importBatches as $batch)
                    <a href="{{ route('console.import-history.show', $batch->id) }}" wire:navigate class="flex items-center justify-between px-6 py-3 hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                        <div>
                            <div class="text-sm text-gray-900 dark:text-gray-100">{{ $batch->filename ?? 'Import #' . $batch->id }}</div>
                            <div class="text-xs text-gray-400">{{ $batch->created_at->format('M j, Y g:i A') }} &middot; {{ $batch->imported_count }} imported</div>
                        </div>
                        @if($batch->pending_count > 0)
                            <span class="inline-flex items-center rounded-md bg-amber-50 dark:bg-amber-950/30 px-2 py-0.5 text-xs font-medium text-amber-700 dark:text-amber-400 ring-1 ring-inset ring-amber-600/20 tabular-nums">
                                {{ $batch->pending_count }} pending
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-md bg-emerald-50 dark:bg-emerald-950/30 px-2 py-0.5 text-xs font-medium text-emerald-700 dark:text-emerald-400 ring-1 ring-inset ring-emerald-600/20">
                                Reviewed
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Activity Log -->
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
            <h3 class="text-sm font-medium text-gray-950 dark:text-white">Activity Log</h3>
            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">System-wide audit trail of actions this user performed</p>
        </div>
        @if($activityLogs->isEmpty())
            <p class="py-12 text-center text-sm text-gray-400">No recorded activity for this user.</p>
        @else
            <div class="divide-y divide-gray-50 dark:divide-gray-800">
                @foreach($activityLogs as $log)
                    <div class="flex items-center justify-between px-6 py-3">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset
                                {{ $log->event === 'created' ? 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 ring-emerald-600/20'
                                    : ($log->event === 'deleted' ? 'bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400 ring-red-600/20'
                                    : 'bg-blue-light-50 dark:bg-blue-light-500/15 text-blue-light-700 dark:text-blue-light-400 ring-blue-light-600/20') }}">
                                {{ ucfirst($log->event) }}
                            </span>
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ class_basename($log->model_type) }} #{{ $log->model_id }}</span>
                        </div>
                        <span class="text-xs text-gray-400" title="{{ $log->created_at->format('M j, Y g:i A') }}">{{ $log->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
            <div class="border-t border-gray-200 dark:border-gray-700 px-4 py-3">
                {{ $activityLogs->links() }}
            </div>
        @endif
    </div>
</div>
