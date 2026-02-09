<div class="py-12 px-6 lg:px-10">
    <div class="max-w-4xl mx-auto">
        <div class="mb-10 animate-in fade-in slide-in-from-top-4 duration-700">
            <a href="{{ route('admin.sdgs.index') }}" wire:navigate
                class="inline-flex items-center text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-indigo-600 transition-all mb-4">
                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Framework
            </a>
            <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight">
                {{ $isEdit ? 'Update' : 'Establish' }} <span class="text-indigo-600">SDG Registry</span>
            </h2>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                SDG Architecture & Visual Identity Registry
            </p>
        </div>

        <form wire:submit.prevent="save" class="space-y-8">
            <!-- Core Mission Section -->
            <div
                class="glass-card p-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-100 fill-mode-both border-amber-50/50 dark:border-gray-800/50">
                <div class="flex items-center gap-3 mb-8 border-b border-gray-100 dark:border-gray-800 pb-4">
                    <div class="p-2 bg-amber-50 dark:bg-amber-950/30 rounded-lg text-amber-600 dark:text-amber-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 21a9.003 9.003 0 008.34-13h-2.113a7.003 7.003 0 01-12.454 0H3.66A9.003 9.003 0 0012 21zM8.618 13h6.764a6.975 6.975 0 00-6.764 0zM3.661 7h2.114a7.003 7.003 0 0112.454 0h2.113a9.003 9.003 0 00-16.681 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-900 dark:text-gray-100">Framework
                        Identification</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Number -->
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Sequence
                            #</label>
                        <input type="number" wire:model="number" placeholder="1"
                            class="w-full h-16 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-2xl text-3xl font-black text-center focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                        @error('number') <span
                        class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Title -->
                    <div class="md:col-span-3 space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Official
                            UN Title</label>
                        <input type="text" wire:model="title" placeholder="No Poverty, Zero Hunger, etc."
                            class="w-full h-16 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-2xl text-lg font-black focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all px-6">
                        @error('title') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div class="space-y-2 mt-8">
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Mission
                        Meta-Description</label>
                    <textarea wire:model="description" rows="5" placeholder="Strategic objective definition..."
                        class="w-full bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-2xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all p-6"></textarea>
                    @error('description') <span
                    class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Branding Section -->
            <div
                class="glass-card p-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-200 fill-mode-both border-blue-50/50 dark:border-gray-800/50">
                <div class="flex items-center gap-3 mb-8 border-b border-gray-100 dark:border-gray-800 pb-4">
                    <div class="p-2 bg-blue-50 dark:bg-blue-950/30 rounded-lg text-blue-600 dark:text-blue-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-900 dark:text-gray-100">Visual
                        Identity Assets</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <!-- Color -->
                    <div class="space-y-4">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Official
                            UN Hex Color</label>
                        <div class="flex gap-4">
                            <div class="flex-1 relative">
                                <input type="text" wire:model="color_code" placeholder="#E5243B"
                                    class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-black focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all pl-6">
                                <div class="absolute right-4 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg shadow-sm border border-white/20"
                                    style="background-color: {{ $color_code ?: '#eee' }}"></div>
                            </div>
                        </div>
                        @error('color_code') <span
                        class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Icon -->
                    <div class="space-y-4">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Resource
                            Icon Identifier</label>
                        <div class="relative">
                            <input type="text" wire:model="icon" placeholder="sdg1-no-poverty"
                                class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-black focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all px-6">
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 text-lg opacity-40">🖼️</div>
                        </div>
                        @error('icon') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div
                class="flex items-center justify-between gap-4 pt-8 animate-in fade-in slide-in-from-bottom-4 duration-700 delay-300 fill-mode-both">
                <div class="flex items-center gap-3">
                    <div class="w-1.5 h-1.5 rounded-full bg-indigo-600 animate-pulse"></div>
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Awaiting Framework
                        Confirmation</p>
                </div>
                <div class="flex gap-4">
                    <a href="{{ route('admin.sdgs.index') }}" wire:navigate
                        class="px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">Cancel</a>
                    <button type="submit"
                        class="px-12 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-indigo-500/20 transition-all hover:scale-105 active:scale-95">
                        {{ $isEdit ? 'Save Framework' : 'Establish Goal' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>