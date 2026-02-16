<div class="py-8 px-6 lg:px-10">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('contributor.dashboard') }}" wire:navigate
                class="text-sm font-medium text-gray-500 hover:text-gray-700 transition inline-flex items-center gap-1.5 mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Dashboard
            </a>
            <h2 class="text-xl font-semibold text-gray-950 dark:text-white">
                Data Entry
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Submit indicator observations
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Data Point Form Card -->
            <div class="lg:col-span-2 space-y-4">
                @if (session()->has('message'))
                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ session('message') }}
                    </div>
                @endif

                <div class="glass-card p-6">
                    <div class="flex items-center gap-4 mb-6 border-b border-gray-100 dark:border-gray-800 pb-4">
                        @if($selectedIndicator)
                            <img src="{{ asset('assets/images/sdgs/sdg-' . $selectedIndicator->sdg->number . '.png') }}"
                                alt="SDG {{ $selectedIndicator->sdg->number }}"
                                class="w-10 h-10 rounded-lg">
                        @else
                            <div class="w-10 h-10 rounded-lg bg-indigo-50 dark:bg-indigo-950/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                        @endif
                        <div>
                            <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                New Submission</h2>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                Record an indicator observation</p>
                        </div>
                    </div>

                    <form wire:submit.prevent="save" class="space-y-5">
                        <!-- Indicator Selection -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Indicator</label>
                            <select wire:model.live="indicator_id"
                                class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                                <option value="">Select an indicator...</option>
                                @foreach($indicators as $indicator)
                                    <option value="{{ $indicator->id }}">[{{ $indicator->code }}]
                                        {{ $indicator->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('indicator_id') <span class="text-sm text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        @if($selectedIndicator)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <!-- Year -->
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Year</label>
                                    <input type="number" wire:model="year" placeholder="2024"
                                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                                    @error('year') <span class="text-sm text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <!-- Value -->
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Value ({{ $selectedIndicator->unit }})</label>
                                    <input type="number" step="0.01" wire:model="value" placeholder="0.00"
                                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                                    @error('value') <span class="text-sm text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Municipality Selection -->
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Municipality</label>
                                <select wire:model="municipality_id"
                                    class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                                    <option value="">National (default)</option>
                                    @foreach($municipalities as $municipality)
                                        <option value="{{ $municipality->id }}">{{ $municipality->name }}</option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-xs text-gray-400">
                                    Select a municipality only for localized data.
                                </p>
                                @error('municipality_id') <span class="text-sm text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Source Document -->
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Source Document</label>
                                <input type="text" wire:model="source_document"
                                    placeholder="Report name, volume, or citation..."
                                    class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                                @error('source_document') <span class="text-sm text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Notes -->
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">Notes</label>
                                <textarea wire:model="notes" rows="4"
                                    placeholder="Any methodology changes or context..."
                                    class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"></textarea>
                                @error('notes') <span class="text-sm text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="pt-4 flex items-center justify-end border-t border-gray-100 dark:border-gray-800">
                                <button type="submit"
                                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition">
                                    Submit
                                </button>
                            </div>
                        @else
                            <div class="py-12 text-center glass-card border-dashed border border-gray-200 dark:border-gray-700">
                                <p class="text-sm text-gray-400">
                                    Select an indicator to begin data entry.</p>
                            </div>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Guidance Sidebar -->
            <div class="space-y-4">
                <div class="glass-card p-5 bg-indigo-50 dark:bg-indigo-950/20">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-3">
                        Data Guidelines
                    </h3>
                    <ul class="space-y-2 text-xs text-gray-600 dark:text-gray-400 leading-relaxed">
                        <li class="flex gap-2">
                            <span class="text-indigo-500 font-medium">1.</span>
                            <span>Verify your result against primary records.</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="text-indigo-500 font-medium">2.</span>
                            <span>Provide a source citation for verification.</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="text-indigo-500 font-medium">3.</span>
                            <span>Records are locked after submission.</span>
                        </li>
                    </ul>
                </div>

                <div class="glass-card p-5">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-2">
                        Need Help?</h3>
                    <p class="text-xs text-gray-500 leading-relaxed mb-3">
                        Contact the statistics team for questions about your reporting scope.
                    </p>
                    <a href="mailto:support@sdg.gov.tl"
                        class="inline-flex items-center gap-1.5 text-xs font-medium text-indigo-600 hover:text-indigo-700 transition">
                        Contact Support
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>