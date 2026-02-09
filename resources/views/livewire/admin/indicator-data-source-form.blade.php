<div class="py-12 px-6 lg:px-10">
    <div class="max-w-4xl mx-auto">
        <div class="mb-10 animate-in fade-in slide-in-from-top-4 duration-700">
            <a href="{{ route('admin.indicator-data-sources.index') }}" wire:navigate
                class="inline-flex items-center text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-indigo-600 transition-all mb-4">
                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Registry
            </a>
            <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight">
                {{ $isEdit ? 'Update' : 'Establish' }} <span class="text-indigo-600">Institutional Custody
                    Registry</span>
            </h2>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                Metric Authority & Data Source Governance Registry
            </p>
        </div>

        <form wire:submit.prevent="save" class="space-y-8">
            <div
                class="glass-card p-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-100 fill-mode-both border-indigo-50/50 dark:border-gray-800/50">
                <div class="flex items-center gap-3 mb-8 border-b border-gray-100 dark:border-gray-800 pb-4">
                    <div class="p-2 bg-indigo-50 dark:bg-indigo-950/30 rounded-lg text-indigo-600 dark:text-indigo-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-900 dark:text-gray-100">
                        Association Parameters</h3>
                </div>

                <div class="space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Indicator -->
                        <div class="space-y-2">
                            <label
                                class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Target
                                Metric (Indicator)</label>
                            <select wire:model="indicator_id"
                                class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                <option value="">Select indicator metric...</option>
                                @foreach($indicators as $indicator)
                                    <option value="{{ $indicator->id }}">{{ $indicator->code }}: {{ $indicator->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('indicator_id') <span
                            class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Organization -->
                        <div class="space-y-2">
                            <label
                                class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Custodian
                                Entity (Organization)</label>
                            <select wire:model="organization_id"
                                class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                <option value="">Select custodian organization...</option>
                                @foreach($organizations as $org)
                                    <option value="{{ $org->id }}">{{ $org->name }}</option>
                                @endforeach
                            </select>
                            @error('organization_id') <span
                            class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Preferred Toggle -->
                    <div class="glass-card p-6 border-indigo-500/10 bg-indigo-500/[0.02]">
                        <label class="flex items-center cursor-pointer group">
                            <div class="relative">
                                <input type="checkbox" wire:model="preferred_source" class="sr-only">
                                <div
                                    class="w-12 h-6 bg-gray-200 dark:bg-gray-700 rounded-full shadow-inner transition-colors group-[.peer-checked]:bg-indigo-600 pe-checked:bg-indigo-600">
                                </div>
                                <div
                                    class="dot absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow transition-transform">
                                </div>
                            </div>
                            <div class="ml-4 flex flex-col">
                                <span
                                    class="text-xs font-black text-gray-900 dark:text-gray-100 uppercase tracking-widest">Primary
                                    Custodian</span>
                                <span
                                    class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-0.5 italic">Define
                                    this as the authoritative source for national reporting</span>
                            </div>
                        </label>
                    </div>

                    <!-- Notes -->
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Governance
                            Provisions & Methodological Notes</label>
                        <textarea wire:model="notes" rows="4"
                            placeholder="Specify technical mandates, data collection frequencies, or institutional specificities..."
                            class="w-full bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all p-6"></textarea>
                        @error('notes') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div
                class="flex items-center justify-between gap-4 pt-8 animate-in fade-in slide-in-from-bottom-4 duration-700 delay-200 fill-mode-both">
                <p
                    class="text-[10px] font-bold text-gray-400 uppercase tracking-widest max-w-xs leading-relaxed italic opacity-60">
                    Establishing custody authorizes the organization to provide data for the selected metric within the
                    reporting period.
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('admin.indicator-data-sources.index') }}" wire:navigate
                        class="px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">Cancel</a>
                    <button type="submit"
                        class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-indigo-500/20 transition-all hover:scale-105 active:scale-95">
                        {{ $isEdit ? 'Authorize Association' : 'Establish Custody' }}
                    </button>
                </div>
            </div>
        </form>
    </div>

    <style>
        input:checked~.dot {
            transform: translateX(100%);
        }

        input:checked~div:first-child {
            background-color: #6366f1;
        }
    </style>
</div>