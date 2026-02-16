<div class="py-8 px-6 lg:px-10">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-950 dark:text-white">
                Data Approval Queue
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Review and approve submitted data points
            </p>
        </div>

        <!-- Flash Message -->
        @if (session()->has('message'))
            <div class="mb-6 rounded-lg border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/30 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-400">
                {{ session('message') }}
            </div>
        @endif

        <!-- Status Filter Tabs -->
        <div class="flex gap-2 mb-6">
            @foreach(['submitted' => 'Pending Review', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $status => $label)
                <button wire:click="$set('statusFilter', '{{ $status }}')"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                        {{ $statusFilter === $status
                            ? 'bg-indigo-600 text-white shadow-sm'
                            : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700' }}">
                    {{ $label }}
                    <span class="ml-1 px-1.5 py-0.5 rounded-full text-xs {{ $statusFilter === $status ? 'bg-white/20' : 'bg-gray-200 dark:bg-gray-700' }}">
                        {{ $counts[$status] ?? 0 }}
                    </span>
                </button>
            @endforeach
        </div>

        <!-- Data Points Table -->
        <div class="glass-card overflow-hidden">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Indicator</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Organization</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Municipality</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Year</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Value</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Submitted</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($dataPoints as $dp)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $dp->indicator->code ?? '-' }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 truncate max-w-[200px]">{{ $dp->indicator->title ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $dp->organization->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $dp->municipality->name ?? 'National' }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ $dp->year }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ $dp->formatted_value }}</td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-600 dark:text-gray-300">{{ $dp->submitter->name ?? '-' }}</div>
                                <div class="text-xs text-gray-400 dark:text-gray-500">{{ $dp->submitted_at?->diffForHumans() }}</div>
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if($dp->approval_status === 'submitted')
                                    <div class="flex items-center justify-end gap-2">
                                        <button wire:click="approve({{ $dp->id }})"
                                            class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-medium transition">
                                            Approve
                                        </button>
                                        <button wire:click="openRejectModal({{ $dp->id }})"
                                            class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-medium transition">
                                            Reject
                                        </button>
                                    </div>
                                @elseif($dp->approval_status === 'approved')
                                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 ring-emerald-600/20">Approved</span>
                                @elseif($dp->approval_status === 'rejected')
                                    <div>
                                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400 ring-red-600/20">Rejected</span>
                                        @if($dp->rejection_reason)
                                            <div class="text-xs text-red-500 dark:text-red-400 mt-1 max-w-[150px] truncate" title="{{ $dp->rejection_reason }}">{{ $dp->rejection_reason }}</div>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-16 text-center text-sm text-gray-500 dark:text-gray-400">
                                No data points found for this filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="px-4 py-3 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700">
                {{ $dataPoints->links() }}
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    @if($showRejectModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/25 backdrop-blur-sm" wire:click.self="$set('showRejectModal', false)">
            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-xl max-w-md w-full mx-4">
                <div class="px-6 pt-6 pb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Reject Data Point</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="text-xs font-medium text-gray-700 dark:text-gray-300 mb-1 block">Reason for rejection</label>
                            <textarea wire:model="rejectionReason" rows="3"
                                class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                                placeholder="Explain why this submission is being rejected..."></textarea>
                            @error('rejectionReason') <span class="text-red-600 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3 px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 rounded-b-xl">
                    <button wire:click="$set('showRejectModal', false)"
                        class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        Cancel
                    </button>
                    <button wire:click="reject"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-sm font-medium text-white rounded-lg shadow-sm transition">
                        Confirm Rejection
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
