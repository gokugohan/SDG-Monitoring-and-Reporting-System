<div class="py-12 px-6 lg:px-10">
    <div class="max-w-4xl mx-auto">
        <div class="mb-10 animate-in fade-in slide-in-from-top-4 duration-700">
            <a href="{{ route('admin.organizations.index') }}" wire:navigate
                class="inline-flex items-center text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-indigo-600 transition-all mb-4">
                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Registry
            </a>
            <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight">
                {{ $isEdit ? 'Update' : 'Onboard' }} <span class="text-indigo-600">Organization Registry</span>
            </h2>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                Institutional Profile & Governance Metadata Registry
            </p>
        </div>

        <form wire:submit.prevent="save" class="space-y-8">
            <!-- Institutional Identity Section -->
            <div
                class="glass-card p-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-100 fill-mode-both border-indigo-50/50 dark:border-gray-800/50">
                <div class="flex items-center gap-3 mb-8 border-b border-gray-100 dark:border-gray-800 pb-4">
                    <div class="p-2 bg-indigo-50 dark:bg-indigo-950/30 rounded-lg text-indigo-600 dark:text-indigo-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-900 dark:text-gray-100">
                        Institutional Identity</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Name -->
                    <div class="md:col-span-2 space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Official
                            Legal Designation</label>
                        <input type="text" wire:model="name"
                            placeholder="Ministry, Agency, or Organization nomenclature"
                            class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all px-6">
                        @error('name') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Type -->
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Entity
                            Classification</label>
                        <select wire:model="type"
                            class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-black focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="Government">Government / Ministry</option>
                            <option value="International Organization">International Organization</option>
                            <option value="NGO">Non-Governmental (NGO)</option>
                            <option value="Private Sector">Private Sector Entity</option>
                            <option value="Academic">Academic/Research</option>
                        </select>
                        @error('type') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Contact & Logistics Section -->
            <div
                class="glass-card p-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-200 fill-mode-both border-emerald-50/50 dark:border-gray-800/50">
                <div class="flex items-center gap-3 mb-8 border-b border-gray-100 dark:border-gray-800 pb-4">
                    <div
                        class="p-2 bg-emerald-50 dark:bg-emerald-950/30 rounded-lg text-emerald-600 dark:text-emerald-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-900 dark:text-gray-100">Contact &
                        Logistics</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Email -->
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Verified
                            Communication Channel</label>
                        <input type="email" wire:model="email" placeholder="official@domain.ext"
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                        @error('email') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Direct
                            Liaison Line</label>
                        <input type="text" wire:model="phone" placeholder="+670..."
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                        @error('phone') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Website -->
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Digital
                            Presence (URL)</label>
                        <input type="text" wire:model="website" placeholder="https://..."
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                        @error('website') <span
                        class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Address -->
                <div class="space-y-2 mt-8">
                    <label
                        class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Headquarters
                        Geographical Location</label>
                    <textarea wire:model="address" rows="3" placeholder="Detailed physical coordinates and address..."
                        class="w-full bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all p-4"></textarea>
                    @error('address') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Footer Actions -->
            <div
                class="flex items-center justify-between gap-4 pt-8 animate-in fade-in slide-in-from-bottom-4 duration-700 delay-300 fill-mode-both">
                <p
                    class="text-[10px] font-bold text-gray-400 uppercase tracking-widest max-w-xs leading-relaxed italic opacity-60">
                    Registration validates institutional authority to contribute to the national SDG datasets.
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('admin.organizations.index') }}" wire:navigate
                        class="px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">Cancel</a>
                    <button type="submit"
                        class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-indigo-500/20 transition-all hover:scale-105 active:scale-95">
                        {{ $isEdit ? 'Authorize Profile' : 'Commit Registration' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>