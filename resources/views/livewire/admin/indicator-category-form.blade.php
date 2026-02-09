<div class="py-12 px-6 lg:px-10">
    <div class="max-w-4xl mx-auto">
        <div class="mb-10 animate-in fade-in slide-in-from-top-4 duration-700">
            <a href="{{ route('admin.indicator-categories.index') }}" wire:navigate
                class="inline-flex items-center text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-indigo-600 transition-all mb-4">
                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Registry
            </a>
            <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight">
                {{ $isEdit ? 'Update' : 'Initialize' }} <span class="text-indigo-600">Indicator Category Registry</span>
            </h2>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                Classification Domains & Methodology Logical Grouping
            </p>
        </div>

        <form wire:submit.prevent="save" class="space-y-8">
            <div
                class="glass-card p-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-100 fill-mode-both border-indigo-50/50 dark:border-gray-800/50">
                <div class="flex items-center gap-3 mb-8 border-b border-gray-100 dark:border-gray-800 pb-4">
                    <div class="p-2 bg-indigo-50 dark:bg-indigo-950/30 rounded-lg text-indigo-600 dark:text-indigo-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-900 dark:text-gray-100">Category
                        Identity</h3>
                </div>

                <div class="space-y-6">
                    <!-- Name -->
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Official
                            Domain Designation</label>
                        <input type="text" wire:model="name" placeholder="Economic, Social, Environmental, etc."
                            class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all px-6">
                        @error('name') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Technical
                            Specification (Description)</label>
                        <textarea wire:model="description" rows="5"
                            placeholder="Methodological background and scope for this classification..."
                            class="w-full bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all p-6"></textarea>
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
                    Registry updates globally affect the classification architecture of associated metrics.
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('admin.indicator-categories.index') }}" wire:navigate
                        class="px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">Cancel</a>
                    <button type="submit"
                        class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-indigo-500/20 transition-all hover:scale-105 active:scale-95">
                        {{ $isEdit ? 'Authorize Update' : 'Initialize Category' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>