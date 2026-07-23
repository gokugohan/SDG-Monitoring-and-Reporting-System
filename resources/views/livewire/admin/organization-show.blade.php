<div>
    <!-- Breadcrumb -->
    <nav class="mb-4 flex items-center gap-2 text-xs font-medium text-gray-500 dark:text-gray-400">
        <a href="{{ route('console.organizations.index') }}" wire:navigate class="hover:text-brand-600 dark:hover:text-brand-400 transition">Organizations</a>
        <svg class="h-3 w-3 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        <span class="text-gray-900 dark:text-gray-100">{{ $organization->name }}</span>
    </nav>

    <!-- Header -->
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="flex items-start gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800 text-lg font-semibold text-gray-500 dark:text-gray-400">
                {{ substr($organization->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-xl font-semibold text-gray-950 dark:text-white">{{ $organization->name }}</h2>
                <div class="mt-1 flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset bg-brand-50 dark:bg-brand-950/30 text-brand-700 dark:text-brand-400 ring-brand-600/20">{{ $organization->type }}</span>
                    @if($organization->email)
                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $organization->email }}</span>
                    @endif
                    @if($organization->phone)
                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $organization->phone }}</span>
                    @endif
                    @if($organization->website)
                        <a href="{{ $organization->website }}" target="_blank" rel="noopener" class="text-xs text-brand-600 dark:text-brand-400 hover:underline">{{ $organization->website }}</a>
                    @endif
                </div>
                @if($organization->contact_info)
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $organization->contact_info }}</p>
                @endif
            </div>
        </div>
        <a href="{{ route('console.organizations.edit', $organization->id) }}" wire:navigate
            class="inline-flex items-center gap-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm transition hover:bg-gray-50 dark:hover:bg-gray-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            Edit
        </a>
    </div>

    <!-- Stats -->
    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5">
            <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">{{ $organization->indicators_count }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Indicators</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5">
            <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">{{ $organization->data_points_count }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Data Points</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5">
            <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">{{ $organization->users_count }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Users</div>
        </div>
    </div>

    <!-- Indicators -->
    <div class="mb-8 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
            <h3 class="text-sm font-medium text-gray-950 dark:text-white">Indicators</h3>
            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Indicators this organization is a registered data source for</p>
        </div>
        @if($indicators->isEmpty())
            <p class="py-12 text-center text-sm text-gray-400">No indicators associated with this organization.</p>
        @else
            <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Code</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Title</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">SDG</th>
                        <th class="px-4 py-2.5 text-center text-xs font-medium text-gray-500 dark:text-gray-400">Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                    @foreach($indicators as $indicator)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                            <td class="px-4 py-2.5">
                                <a href="{{ route('console.indicators.data-points', $indicator->id) }}" wire:navigate class="text-xs font-medium text-brand-600 dark:text-brand-400 hover:underline">{{ $indicator->code }}</a>
                            </td>
                            <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300 truncate max-w-[280px]">{{ $indicator->title }}</td>
                            <td class="px-4 py-2.5 text-xs text-gray-500 dark:text-gray-400">SDG {{ $indicator->sdg->number ?? '—' }}</td>
                            <td class="px-4 py-2.5 text-center">
                                @if($indicator->pivot->preferred_source)
                                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset bg-brand-50 dark:bg-brand-950/30 text-brand-700 dark:text-brand-400 ring-brand-600/20">Primary</span>
                                @else
                                    <span class="text-xs text-gray-400 dark:text-gray-500">Contributor</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="border-t border-gray-200 dark:border-gray-700 px-4 py-3">
                {{ $indicators->links() }}
            </div>
        @endif
    </div>

    <!-- Data Points -->
    <div class="mb-8 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
            <h3 class="text-sm font-medium text-gray-950 dark:text-white">Data Points</h3>
            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Measurements submitted by this organization, newest first</p>
        </div>
        @if($dataPoints->isEmpty())
            <p class="py-12 text-center text-sm text-gray-400">No data points submitted by this organization.</p>
        @else
            <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Indicator</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Year</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Value</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Municipality</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                    @foreach($dataPoints as $dp)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                            <td class="px-4 py-2.5">
                                <div class="text-xs font-medium text-brand-600 dark:text-brand-400">{{ $dp->indicator?->code }}</div>
                                <div class="text-xs text-gray-400 truncate max-w-[200px]">{{ $dp->indicator?->title }}</div>
                            </td>
                            <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300 tabular-nums">{{ $dp->year }}</td>
                            <td class="px-4 py-2.5 text-xs font-medium text-gray-900 dark:text-gray-100 tabular-nums">{{ $dp->formatted_value }}</td>
                            <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300">{{ $dp->municipality?->name ?? 'National' }}</td>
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

    <!-- Users -->
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
            <h3 class="text-sm font-medium text-gray-950 dark:text-white">Users</h3>
            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Accounts belonging to this organization</p>
        </div>
        @if($users->isEmpty())
            <p class="py-12 text-center text-sm text-gray-400">No users belong to this organization.</p>
        @else
            <div class="divide-y divide-gray-50 dark:divide-gray-800">
                @foreach($users as $user)
                    <a href="{{ route('console.users.show', $user->id) }}" wire:navigate class="flex items-center justify-between px-6 py-3 hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800 text-xs font-medium text-gray-500 dark:text-gray-400">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="text-sm text-gray-900 dark:text-gray-100">{{ $user->name }}</div>
                                <div class="text-xs text-gray-400">{{ $user->email }}</div>
                            </div>
                        </div>
                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $user->role === 'admin' ? 'bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400 ring-red-600/20' : ($user->role === 'contributor' ? 'bg-brand-50 dark:bg-brand-950/30 text-brand-700 dark:text-brand-400 ring-brand-600/20' : 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 ring-emerald-600/20') }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
