<div>
    <!-- Breadcrumb -->
    <nav class="mb-4 flex items-center gap-2 text-xs font-medium text-gray-500 dark:text-gray-400">
        <a href="{{ route('console.municipalities.index') }}" wire:navigate class="hover:text-brand-600 dark:hover:text-brand-400 transition">Municipalities</a>
        <svg class="h-3 w-3 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        <span class="text-gray-900 dark:text-gray-100">{{ $municipality->name }}</span>
    </nav>

    <!-- Header -->
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold text-gray-950 dark:text-white">{{ $municipality->name }}</h2>
            <div class="mt-1 flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset ring-blue-200 dark:ring-blue-800 text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/30">{{ $municipality->code }}</span>
                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $municipality->type }}</span>
                @if($municipality->area)
                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $municipality->area }} km²</span>
                @endif
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('public.municipalities.show', $municipality->id) }}" wire:navigate target="_blank"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm transition hover:bg-gray-50 dark:hover:bg-gray-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                Public Page
            </a>
            <a href="{{ route('console.municipalities.edit', $municipality->id) }}" wire:navigate
                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm transition hover:bg-gray-50 dark:hover:bg-gray-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5">
            <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">{{ $municipality->data_points_count }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Data Points</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5">
            <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">{{ $indicatorsCovered }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Indicators Covered</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5">
            <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">{{ $latestYear ?? '—' }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Latest Data Year</div>
        </div>
    </div>

    <!-- Data Points -->
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
            <h3 class="text-sm font-medium text-gray-950 dark:text-white">Data Points</h3>
            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Measurements recorded for this municipality, newest first</p>
        </div>
        @if($dataPoints->isEmpty())
            <p class="py-12 text-center text-sm text-gray-400">No data points recorded for this municipality.</p>
        @else
            <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Indicator</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Year</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Value</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Organization</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                    @foreach($dataPoints as $dp)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                            <td class="px-4 py-2.5">
                                <div class="text-xs font-medium text-brand-600 dark:text-brand-400">{{ $dp->indicator?->code }}</div>
                                <div class="text-xs text-gray-400 truncate max-w-[220px]">{{ $dp->indicator?->title }}</div>
                            </td>
                            <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300 tabular-nums">{{ $dp->year }}</td>
                            <td class="px-4 py-2.5 text-xs font-medium text-gray-900 dark:text-gray-100 tabular-nums">{{ $dp->formatted_value }}</td>
                            <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300">{{ $dp->organization?->name ?? '—' }}</td>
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
                {{ $dataPoints->links() }}
            </div>
        @endif
    </div>
</div>
