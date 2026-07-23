<div>
    <div>
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-950 dark:text-white">Data Import</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Bulk import data points from CSV files</p>
            </div>
            <a href="{{ route('console.import-history') }}" wire:navigate
                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-white/[0.03] px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/10 transition-colors">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Import History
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

        <!-- Step 1: Upload -->
        @if($step === 1)
            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm">
                <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 px-6 py-4">
                    <h3 class="text-sm font-medium text-gray-950 dark:text-white">Upload CSV File</h3>
                    <button wire:click="openDownloadModal"
                        class="inline-flex items-center gap-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-sm transition hover:bg-gray-50 dark:hover:bg-gray-600">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Download Template
                    </button>
                </div>

                <div class="p-6 space-y-5">
                    <div class="rounded-lg border-2 border-dashed border-gray-200 dark:border-gray-600 px-6 py-12 text-center transition hover:border-gray-300 dark:hover:border-gray-500">
                        <input type="file" wire:model="file" accept=".csv" class="hidden" id="csv-upload">
                        <label for="csv-upload" class="cursor-pointer">
                            <svg class="mx-auto h-10 w-10 text-gray-300 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <p class="mt-3 text-sm font-medium text-gray-600 dark:text-gray-400">Click to upload CSV file</p>
                            <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Max 5MB, .csv format</p>
                        </label>
                    </div>

                    <div wire:loading wire:target="file" class="flex items-center justify-center gap-2 text-sm text-brand-600 dark:text-brand-400">
                        <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Processing file...
                    </div>

                    @error('file') <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror

                    <div class="rounded-lg bg-gray-50 dark:bg-gray-900/50 border border-gray-100 dark:border-gray-700 p-4">
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-2">Expected CSV Format</p>
                        <code class="text-xs text-gray-600 dark:text-gray-300 block font-mono">indicator_code, year, value, unit, organization_name, municipality_code, notes</code>
                    </div>
                </div>
            </div>
        @endif

        <!-- Step 2: Preview -->
        @if($step === 2)
            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 px-6 py-4">
                    <div>
                        <h3 class="text-sm font-medium text-gray-950 dark:text-white">Preview & Validate</h3>
                        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                            {{ collect($preview)->where('valid', true)->count() }} valid,
                            {{ collect($preview)->where('valid', false)->count() }} with errors
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <button wire:click="reset_form"
                            class="inline-flex items-center rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-sm transition hover:bg-gray-50 dark:hover:bg-gray-600">
                            Cancel
                        </button>
                        @if(collect($preview)->where('valid', true)->count() > 0)
                            <button wire:click="import"
                                class="inline-flex items-center rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-brand-700">
                                Import {{ collect($preview)->where('valid', true)->count() }} Valid Rows
                            </button>
                        @endif
                    </div>
                </div>

                <div class="max-h-[500px] overflow-y-auto">
                    <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700">
                        <thead class="sticky top-0 bg-gray-50 dark:bg-gray-900/50">
                            <tr>
                                <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Row</th>
                                <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Code</th>
                                <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Year</th>
                                <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Value</th>
                                <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Organization</th>
                                <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Municipality</th>
                                <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                            @foreach($preview as $item)
                                <tr class="{{ $item['valid'] ? '' : 'bg-red-50/50 dark:bg-red-950/10' }}">
                                    <td class="px-4 py-2.5 text-xs text-gray-500 dark:text-gray-400 tabular-nums">{{ $item['row'] }}</td>
                                    <td class="px-4 py-2.5 text-xs font-medium text-gray-900 dark:text-gray-100">{{ $item['data']['indicator_code'] ?? '' }}</td>
                                    <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300 tabular-nums">{{ $item['data']['year'] ?? '' }}</td>
                                    <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300 tabular-nums">{{ $item['data']['value'] ?? '' }}</td>
                                    <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300">{{ $item['data']['organization_name'] ?? '' }}</td>
                                    <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300">{{ $item['data']['municipality_code'] ?? '' }}</td>
                                    <td class="px-4 py-2.5">
                                        @if($item['valid'])
                                            <span class="inline-flex items-center rounded-md bg-emerald-50 dark:bg-emerald-950/30 px-2 py-0.5 text-xs font-medium text-emerald-700 dark:text-emerald-400 ring-1 ring-inset ring-emerald-600/20">Valid</span>
                                        @else
                                            <div>
                                                <span class="inline-flex items-center rounded-md bg-red-50 dark:bg-red-950/30 px-2 py-0.5 text-xs font-medium text-red-700 dark:text-red-400 ring-1 ring-inset ring-red-600/20">Error</span>
                                                @foreach($item['errors'] as $error)
                                                    <p class="mt-1 text-[10px] text-red-500 dark:text-red-400">{{ $error }}</p>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- Step 3: Results -->
        @if($step === 3)
            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-8 text-center space-y-6">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full {{ $errorCount === 0 ? 'bg-emerald-100 dark:bg-emerald-950/30' : 'bg-amber-100 dark:bg-amber-950/30' }}">
                    @if($errorCount === 0)
                        <svg class="h-6 w-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    @else
                        <svg class="h-6 w-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    @endif
                </div>
                <h3 class="text-lg font-semibold text-gray-950 dark:text-white">Import Complete</h3>
                @if($importedCount > 0)
                    <p class="mx-auto max-w-md text-xs text-amber-700 dark:text-amber-400 bg-amber-50 dark:bg-amber-950/30 rounded-lg px-3 py-2">
                        These {{ $importedCount }} {{ Str::plural('measurement', $importedCount) }} are awaiting approval and will not appear on the public dashboard until reviewed.
                    </p>
                @endif
                <div class="flex justify-center gap-8">
                    <div>
                        <div class="text-2xl font-semibold text-emerald-600 dark:text-emerald-400 tabular-nums">{{ $importedCount }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Imported</div>
                    </div>
                    <div>
                        <div class="text-2xl font-semibold text-red-500 dark:text-red-400 tabular-nums">{{ $errorCount }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Skipped</div>
                    </div>
                </div>
                <div class="flex items-center justify-center gap-3">
                    <button wire:click="reset_form"
                        class="inline-flex items-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-brand-700">
                        Import More Data
                    </button>
                    @if($importedCount > 0)
                        <a href="{{ route('console.data-approval') }}" wire:navigate
                            class="inline-flex items-center rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm transition hover:bg-gray-50 dark:hover:bg-gray-600">
                            Review in Approval Queue
                        </a>
                    @endif
                    @if($currentBatchId)
                        <a href="{{ route('console.import-history.show', $currentBatchId) }}" wire:navigate
                            class="inline-flex items-center rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm transition hover:bg-gray-50 dark:hover:bg-gray-600">
                            View in History
                        </a>
                    @endif
                </div>
            </div>

            <!-- Imported Records: view, edit, remove -->
            @if($importedRecords->count() > 0)
                <div class="mt-6 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm overflow-hidden">
                    <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
                        <h3 class="text-sm font-medium text-gray-950 dark:text-white">Imported Records</h3>
                        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">The {{ $importedRecords->count() }} measurements just added. Edit or remove any of them below.</p>
                    </div>
                    <div class="max-h-[500px] overflow-y-auto">
                        <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700">
                            <thead class="sticky top-0 bg-gray-50 dark:bg-gray-900/50">
                                <tr>
                                    <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Indicator</th>
                                    <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Year</th>
                                    <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Value</th>
                                    <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Organization</th>
                                    <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Municipality</th>
                                    <th class="px-4 py-2.5 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                                    <th class="px-4 py-2.5 text-right text-xs font-medium text-gray-500 dark:text-gray-400">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                                @foreach($importedRecords as $record)
                                    <tr wire:key="imported-{{ $record->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                                        <td class="px-4 py-2.5">
                                            <div class="text-xs font-medium text-brand-600 dark:text-brand-400">{{ $record->indicator?->code }}</div>
                                            <div class="text-xs text-gray-400 truncate max-w-[220px]">{{ $record->indicator?->title }}</div>
                                        </td>
                                        <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300 tabular-nums">{{ $record->year }}</td>
                                        <td class="px-4 py-2.5 text-xs font-medium text-gray-900 dark:text-gray-100 tabular-nums">{{ $record->formatted_value }}</td>
                                        <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300">{{ $record->organization?->name ?? '—' }}</td>
                                        <td class="px-4 py-2.5 text-xs text-gray-600 dark:text-gray-300">{{ $record->municipality?->name ?? '—' }}</td>
                                        <td class="px-4 py-2.5">
                                            <span class="inline-flex items-center rounded-md bg-amber-50 dark:bg-amber-950/30 px-2 py-1 text-xs font-medium text-amber-700 dark:text-amber-400">
                                                Pending Approval
                                            </span>
                                        </td>
                                        <td class="px-4 py-2.5">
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
                    </div>
                </div>
            @endif
        @endif

        <!-- Remove Imported Record Modal -->
        @if($showDeleteModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center" wire:key="delete-imported-modal">
                <div class="absolute inset-0 bg-gray-950/25 dark:bg-gray-950/50 backdrop-blur-sm" wire:click="$set('showDeleteModal', false)"></div>
                <div class="relative w-full max-w-sm mx-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-xl p-6 space-y-4">
                    <h3 class="text-base font-semibold text-gray-950 dark:text-white">Remove this measurement?</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">This deletes the imported data point. This action cannot be undone.</p>
                    <div class="flex justify-end gap-3 pt-2">
                        <button wire:click="$set('showDeleteModal', false)" type="button"
                            class="rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm transition hover:bg-gray-50 dark:hover:bg-gray-600">
                            Cancel
                        </button>
                        <button wire:click="deleteImportedDataPoint" type="button"
                            class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-red-700">
                            Remove
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Download Template Modal -->
    @if($showDownloadModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center" x-data="{
            recordCount: @entangle('downloadRecordCount'),
            municipality: @entangle('downloadMunicipality')
        }">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-gray-950/25 dark:bg-gray-950/50 backdrop-blur-sm" wire:click="closeDownloadModal"></div>

            <!-- Modal -->
            <div class="relative w-full max-w-lg mx-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-xl">
                <!-- Header -->
                <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
                    <h3 class="text-base font-semibold text-gray-950 dark:text-white">Download Template</h3>
                    <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Choose a download option below</p>
                </div>

                <!-- Body -->
                <div class="p-6 space-y-4">
                    <!-- Option 1: Empty Template -->
                    <a href="{{ route('console.import-template') }}"
                        class="flex items-center gap-4 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900/50 p-4 transition hover:border-brand-300 dark:hover:border-brand-700 hover:bg-brand-50/50 dark:hover:bg-brand-950/20 group">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800 group-hover:bg-brand-100 dark:group-hover:bg-brand-950/50 transition">
                            <svg class="h-5 w-5 text-gray-400 group-hover:text-brand-600 dark:group-hover:text-brand-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-medium text-gray-950 dark:text-white">Empty Template</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">Headers with 1 sample row</div>
                        </div>
                        <svg class="ml-auto h-4 w-4 shrink-0 text-gray-300 dark:text-gray-600 group-hover:text-brand-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

                    <!-- Divider -->
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200 dark:border-gray-700"></div></div>
                        <div class="relative flex justify-center"><span class="bg-white dark:bg-gray-800 px-3 text-xs text-gray-400 dark:text-gray-500">or</span></div>
                    </div>

                    <!-- Option 2: Export Existing Records -->
                    <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900/50 p-5 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 dark:bg-brand-950/30">
                                <svg class="h-5 w-5 text-brand-600 dark:text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7M4 7c0-2 1-3 3-3h10c2 0 3 1 3 3M4 7h16M9 11h6" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-medium text-gray-950 dark:text-white">Export Existing Records</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ number_format($totalRecords) }} approved records available</div>
                            </div>
                        </div>

                        <!-- Municipality Filter -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Municipality</label>
                            <select x-model="municipality"
                                class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                                <option value="all">All Municipalities</option>
                                @foreach($municipalities as $mun)
                                    <option value="{{ $mun->id }}">{{ $mun->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Record Count -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Number of Records</label>
                            <input type="number" x-model="recordCount" min="1" max="5000"
                                class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm text-gray-900 dark:text-gray-100 shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 tabular-nums">
                        </div>

                        <!-- Quick presets -->
                        <div class="flex gap-1.5">
                            @foreach([10, 50, 100, 500, 1000] as $preset)
                                <button @click="recordCount = {{ $preset }}"
                                    class="flex-1 rounded-md border px-2 py-1.5 text-xs font-medium transition"
                                    :class="recordCount == {{ $preset }}
                                        ? 'border-brand-300 dark:border-brand-700 bg-brand-50 dark:bg-brand-950/30 text-brand-700 dark:text-brand-400'
                                        : 'border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700'">
                                    {{ number_format($preset) }}
                                </button>
                            @endforeach
                        </div>

                        <!-- Download button -->
                        <a :href="'{{ route('console.import-export') }}?count=' + recordCount + '&municipality=' + municipality"
                            class="flex w-full items-center justify-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-brand-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Download <span x-text="recordCount">{{ $downloadRecordCount }}</span> Records
                        </a>
                    </div>
                </div>

                <!-- Footer -->
                <div class="border-t border-gray-200 dark:border-gray-700 px-6 py-4">
                    <button wire:click="closeDownloadModal"
                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm transition hover:bg-gray-50 dark:hover:bg-gray-600">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
