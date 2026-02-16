<div class="py-8 px-6 lg:px-10">
    <div class="max-w-7xl mx-auto">
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-950 dark:text-white">
                Submission Status
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Track the status of your data submissions
            </p>
        </div>

        <!-- Status Filter Tabs -->
        <div class="flex gap-2 mb-6">
            <button wire:click="$set('statusFilter', '')"
                class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ !$statusFilter ? 'bg-indigo-600 text-white shadow-sm' : 'bg-gray-100 dark:bg-gray-800 text-gray-500 hover:bg-gray-200 dark:hover:bg-gray-700' }}">
                All
            </button>
            @foreach(['submitted' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $status => $label)
                <button wire:click="$set('statusFilter', '{{ $status }}')"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                        {{ $statusFilter === $status
                            ? 'bg-indigo-600 text-white shadow-sm'
                            : 'bg-gray-100 dark:bg-gray-800 text-gray-500 hover:bg-gray-200 dark:hover:bg-gray-700' }}">
                    {{ $label }}
                    <span class="ml-1 px-1.5 py-0.5 rounded-md text-xs {{ $statusFilter === $status ? 'bg-white/20' : 'bg-gray-200 dark:bg-gray-700' }}">
                        {{ $counts[$status] ?? 0 }}
                    </span>
                </button>
            @endforeach
        </div>

        <!-- Submissions Table -->
        <div class="glass-card overflow-hidden">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800">
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Indicator</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Municipality</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Year</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Value</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Submitted</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Reviewed By</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                    @forelse($dataPoints as $dp)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $dp->indicator->code ?? '-' }}</div>
                                <div class="text-xs text-gray-500 truncate max-w-[200px]">{{ $dp->indicator->title ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $dp->municipality->name ?? 'National' }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100 tabular-nums">{{ $dp->year }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100 tabular-nums">{{ $dp->formatted_value }}</td>
                            <td class="px-4 py-3 text-xs text-gray-500">{{ $dp->submitted_at?->diffForHumans() ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $badgeClass = match($dp->approval_status) {
                                        'submitted' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                        'approved' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                        'rejected' => 'bg-red-50 text-red-700 ring-red-600/20',
                                        default => 'bg-gray-50 text-gray-500 ring-gray-600/20',
                                    };
                                @endphp
                                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $badgeClass }}">
                                    {{ ucfirst($dp->approval_status) }}
                                </span>
                                @if($dp->approval_status === 'rejected' && $dp->rejection_reason)
                                    <div class="text-xs text-red-600 dark:text-red-400 mt-1 max-w-[200px]" title="{{ $dp->rejection_reason }}">
                                        {{ Str::limit($dp->rejection_reason, 50) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-500">
                                {{ $dp->reviewer->name ?? '-' }}
                                @if($dp->reviewed_at)
                                    <div class="text-xs text-gray-400">{{ $dp->reviewed_at->diffForHumans() }}</div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-sm text-gray-400">
                                No submissions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-800">
                {{ $dataPoints->links() }}
            </div>
        </div>
    </div>
</div>