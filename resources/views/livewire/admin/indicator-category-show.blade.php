<div>
    <!-- Breadcrumb -->
    <nav class="mb-4 flex items-center gap-2 text-xs font-medium text-gray-500 dark:text-gray-400">
        <a href="{{ route('console.indicator-categories.index') }}" wire:navigate class="hover:text-brand-600 dark:hover:text-brand-400 transition">Categories</a>
        <svg class="h-3 w-3 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        <span class="text-gray-900 dark:text-gray-100">{{ $category->name }}</span>
    </nav>

    <!-- Header -->
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold text-gray-950 dark:text-white">{{ $category->name }}</h2>
            <p class="mt-1 max-w-2xl text-sm text-gray-500 dark:text-gray-400">{{ $category->description ?: 'No description provided.' }}</p>
        </div>
        <a href="{{ route('console.indicator-categories.edit', $category->id) }}" wire:navigate
            class="inline-flex items-center gap-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm transition hover:bg-gray-50 dark:hover:bg-gray-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            Edit
        </a>
    </div>

    <!-- Stats -->
    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5">
            <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">{{ $category->indicators_count }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Indicators</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-5">
            <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100 tabular-nums">{{ number_format($dataPointsCount) }}</div>
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Data Points</div>
        </div>
    </div>

    <!-- Indicators -->
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
            <h3 class="text-sm font-medium text-gray-950 dark:text-white">Indicators</h3>
            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Indicators classified under this category</p>
        </div>
        @if($indicators->isEmpty())
            <p class="py-12 text-center text-sm text-gray-400">No indicators in this category.</p>
        @else
            <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Code</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Title</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">SDG</th>
                        <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                    @foreach($indicators as $indicator)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                            <td class="px-4 py-2.5">
                                <a href="{{ route('console.indicators.data-points', $indicator->id) }}" wire:navigate class="text-xs font-medium text-brand-600 dark:text-brand-400 hover:underline">{{ $indicator->code }}</a>
                            </td>
                            <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300 truncate max-w-[320px]">{{ $indicator->title }}</td>
                            <td class="px-4 py-2.5 text-xs text-gray-500 dark:text-gray-400">SDG {{ $indicator->sdg->number ?? '—' }}</td>
                            <td class="px-4 py-2.5">
                                {!! $indicator->status->badge_html ?? '<span class="text-xs text-gray-400">N/A</span>' !!}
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
</div>
