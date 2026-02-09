<div class="py-12 px-6 lg:px-10">
    <div class="max-w-4xl mx-auto">
        <div class="mb-10 animate-in fade-in slide-in-from-top-4 duration-700">
            <a href="{{ route('admin.indicator-statuses.index') }}" wire:navigate
                class="inline-flex items-center text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-indigo-600 transition-all mb-4">
                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Registry
            </a>
            <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight">
                {{ $isEdit ? 'Update' : 'Initialize' }} <span class="text-indigo-600">Lifecycle Status Registry</span>
            </h2>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                Operational State Definition & Visual Identity Registry
            </p>
        </div>

        <form wire:submit.prevent="save" class="space-y-8">
            <div
                class="glass-card p-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-100 fill-mode-both border-indigo-50/50 dark:border-gray-800/50">
                <div class="flex items-center gap-3 mb-8 border-b border-gray-100 dark:border-gray-800 pb-4">
                    <div class="p-2 bg-indigo-50 dark:bg-indigo-950/30 rounded-lg text-indigo-600 dark:text-indigo-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-900 dark:text-gray-100">Status
                        Parameters</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-6">
                        <!-- Name -->
                        <div class="space-y-2">
                            <label
                                class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">State
                                Nomenclature</label>
                            <input type="text" wire:model="name" placeholder="Active, Pending, Archived, etc."
                                class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all px-6">
                            @error('name') <span
                            class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Color -->
                        <div class="space-y-2">
                            <label
                                class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Visual
                                Marker (Hex Color)</label>
                            <div class="flex gap-4">
                                <input type="color" wire:model="color_code"
                                    class="w-14 h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl cursor-pointer p-1">
                                <input type="text" wire:model="color_code" placeholder="#6366F1"
                                    class="flex-1 h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-black focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all px-6 uppercase">
                            </div>
                            @error('color_code') <span
                            class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Operational
                            Definition</label>
                        <textarea wire:model="description" rows="5"
                            placeholder="Define the triggers and meaning of this lifecycle state..."
                            class="w-full h-full bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all p-6"></textarea>
                        @error('description') <span
                        class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div
                class="flex items-center justify-between gap-4 pt-8 animate-in fade-in slide-in-from-bottom-4 duration-700 delay-200 fill-mode-both">
                <p
                    class="text-[10px] font-bold text-gray-400 uppercase tracking-widest max-w-xs leading-relaxed italic opacity-60">
                    Marker colors are used throughout the dashboard to represent the development progress of associated
                    indicators.
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('admin.indicator-statuses.index') }}" wire:navigate
                        class="px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">Cancel</a>
                    <button type="submit"
                        class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-indigo-500/20 transition-all hover:scale-105 active:scale-95">
                        {{ $isEdit ? 'Authorize Lifecycle' : 'Establish State' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>