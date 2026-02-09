<div class="py-12 px-6 lg:px-10">
    <div class="max-w-4xl mx-auto">
        <div class="mb-10 animate-in fade-in slide-in-from-top-4 duration-700">
            <a href="{{ route('admin.municipalities.index') }}" wire:navigate
                class="inline-flex items-center text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-indigo-600 transition-all mb-4">
                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Registry
            </a>
            <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight">
                {{ $isEdit ? 'Update' : 'Initialize' }} <span class="text-indigo-600">Geographical Registry</span>
            </h2>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                Spatial Domain & Administrative Territory Registry
            </p>
        </div>

        <form wire:submit.prevent="save" class="space-y-8">
            <div
                class="glass-card p-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-100 fill-mode-both border-emerald-50/50 dark:border-gray-800/50">
                <div class="flex items-center gap-3 mb-8 border-b border-gray-100 dark:border-gray-800 pb-4">
                    <div
                        class="p-2 bg-emerald-50 dark:bg-emerald-950/30 rounded-lg text-emerald-600 dark:text-emerald-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-900 dark:text-gray-100">Spatial
                        Parameters</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Name -->
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Official
                            Territory Designation</label>
                        <input type="text" wire:model="name" placeholder="Municipality Name..."
                            class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all px-6">
                        @error('name') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Code -->
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">ISO /
                            System Identification Code</label>
                        <input type="text" wire:model="code" placeholder="MUN-01"
                            class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-black focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all px-6 uppercase">
                        @error('code') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Type -->
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Administrative
                            Classification</label>
                        <select wire:model="type"
                            class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-black focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="Municipality">Municipality</option>
                            <option value="Region">Autonomous Region</option>
                            <option value="National">National Aggregate</option>
                            <option value="District">Administrative District</option>
                        </select>
                        @error('type') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Area -->
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Land
                            Area Context (km²)</label>
                        <input type="number" step="0.001" wire:model="area" placeholder="0.000"
                            class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all px-6">
                        @error('area') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div
                class="flex items-center justify-between gap-4 pt-8 animate-in fade-in slide-in-from-bottom-4 duration-700 delay-200 fill-mode-both">
                <p
                    class="text-[10px] font-bold text-gray-400 uppercase tracking-widest max-w-xs leading-relaxed italic opacity-60">
                    Spatial metadata is used for GIS mapping and granular data disaggregation across all monitoring
                    metrics.
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('admin.municipalities.index') }}" wire:navigate
                        class="px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">Cancel</a>
                    <button type="submit"
                        class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-indigo-500/20 transition-all hover:scale-105 active:scale-95">
                        {{ $isEdit ? 'Authorize Domain' : 'Initialize Territory' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>