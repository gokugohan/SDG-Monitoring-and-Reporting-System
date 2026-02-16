<div class="py-12 px-6 lg:px-10">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('admin.indicators.index') }}" wire:navigate
                class="text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition inline-flex items-center gap-1.5 mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Indicators
            </a>
            <h2 class="text-xl font-semibold text-gray-950 dark:text-white">
                {{ $isEdit ? 'Edit' : 'Create' }} Indicator
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Define indicator details and configuration.
            </p>
        </div>

        <form wire:submit.prevent="save" class="space-y-8">
            <!-- Details Section -->
            <div class="glass-card p-8">
                <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-6">
                    <h3 class="text-sm font-medium text-gray-950 dark:text-white">Details</h3>
                </div>

                <div class="space-y-6">
                    <!-- SDG Selection -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">SDG</label>
                        <select wire:model="sdg_id"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                            <option value="">Select a goal...</option>
                            @foreach($sdgs as $sdg)
                                <option value="{{ $sdg->id }}">Goal {{ $sdg->number }}: {{ $sdg->title }}</option>
                            @endforeach
                        </select>
                        @error('sdg_id') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Code -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Code</label>
                            <input type="text" wire:model="code" placeholder="e.g. 1.1.1"
                                class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                            @error('code') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Unit -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Unit</label>
                            <input type="text" wire:model="unit" placeholder="Percentage, US$, Ratio, etc."
                                class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                            @error('unit') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Title</label>
                        <input type="text" wire:model="title" placeholder="Indicator title"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                        @error('title') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Description</label>
                        <textarea wire:model="description" rows="4"
                            placeholder="Indicator description and methodology"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 p-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition"></textarea>
                        @error('description') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Configuration Section -->
            <div class="glass-card p-8">
                <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-6">
                    <h3 class="text-sm font-medium text-gray-950 dark:text-white">Configuration</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Category -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Category</label>
                        <select wire:model="category_id"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                            <option value="">Select category...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Status -->
                    <div class="space-y-1.5" x-data="{ override: @entangle('status_override') }">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Status</label>

                        <!-- Auto-calculated status display -->
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-xs text-gray-500">Auto-calculated:</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-600">
                                {{ $calculated_status_name ?: 'Not calculated' }}
                            </span>
                        </div>

                        <!-- Override toggle -->
                        <label class="flex items-center gap-2 cursor-pointer mb-2">
                            <input type="checkbox" wire:model.live="status_override" x-model="override"
                                class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500/20">
                            <span class="text-xs text-gray-500">Manual override</span>
                        </label>

                        <!-- Manual status select (shown only when override is on) -->
                        <select wire:model="status_id" x-show="override" x-transition
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                            <option value="">Select status...</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                        @error('status_id') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <!-- Target Value -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Target Value</label>
                        <input type="number" step="0.01" wire:model="target_value" placeholder="Numeric target"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                        @error('target_value') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Target Year -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Target Year</label>
                        <input type="number" wire:model="target_year" placeholder="e.g. 2030"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                        @error('target_year') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Data Providers Section -->
            <div class="glass-card p-8">
                <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-6">
                    <h3 class="text-sm font-medium text-gray-950 dark:text-white">Data Providers</h3>
                </div>

                <div class="space-y-4">
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Organizations</label>
                    <div
                        class="grid grid-cols-1 md:grid-cols-2 gap-3 bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg border border-gray-200 dark:border-gray-700 max-h-64 overflow-y-auto">
                        @foreach($organizations as $org)
                            <label
                                class="group flex items-center p-3 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-indigo-300 dark:hover:border-indigo-800 transition cursor-pointer">
                                <div class="relative flex items-center justify-center">
                                    <input type="checkbox" wire:model="selectedOrganizations" value="{{ $org->id }}"
                                        class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500/20 transition">
                                </div>
                                <div class="ml-3 flex flex-col">
                                    <span class="text-sm text-gray-700 dark:text-gray-300 group-hover:text-indigo-600 transition-colors">{{ $org->name }}</span>
                                    <span class="text-xs text-gray-400 mt-0.5">{{ $org->type }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('selectedOrganizations') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="flex items-center justify-end gap-3 pt-6">
                <a href="{{ route('admin.indicators.index') }}" wire:navigate
                    class="rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 transition">Cancel</a>
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition">
                    {{ $isEdit ? 'Save' : 'Create' }}
                </button>
            </div>
        </form>
    </div>
</div>