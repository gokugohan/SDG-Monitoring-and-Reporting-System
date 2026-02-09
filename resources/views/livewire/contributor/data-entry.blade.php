<div class="py-12 px-6 lg:px-10">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="mb-10 animate-in fade-in slide-in-from-top-4 duration-700">
            <a href="{{ route('contributor.dashboard') }}" wire:navigate
                class="inline-flex items-center text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-indigo-600 transition-all mb-4">
                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Dashboard
            </a>
            <h2 class="text-4xl font-black text-gray-900 dark:text-gray-100 tracking-tight leading-tight">
                Data <span class="text-indigo-600">Entry</span> Protocol
            </h2>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                Official Institutional Submissions & Verification Registry
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Data Point Form Card -->
            <div class="lg:col-span-2 space-y-8">
                @if (session()->has('message'))
                    <div
                        class="p-4 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-100 dark:border-emerald-800 rounded-2xl flex items-center gap-3 text-emerald-700 dark:text-emerald-400 animate-in zoom-in duration-500 fill-mode-both">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-[11px] font-black uppercase tracking-widest">{{ session('message') }}</span>
                    </div>
                @endif

                <div
                    class="glass-card p-10 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-100 fill-mode-both border-indigo-50/50 dark:border-gray-800/50">
                    <div class="flex items-center gap-6 mb-12 border-b border-gray-100 dark:border-gray-800 pb-8">
                        @if($selectedIndicator)
                            <div class="relative">
                                <img src="{{ asset('assets/images/sdgs/sdg-' . $selectedIndicator->sdg->number . '.png') }}"
                                    alt="SDG {{ $selectedIndicator->sdg->number }}"
                                    class="w-16 h-16 rounded-2xl shadow-2xl transition-transform hover:scale-110 duration-500">
                                <div
                                    class="absolute -top-2 -right-2 w-6 h-6 bg-indigo-600 text-white text-[10px] font-black flex items-center justify-center rounded-lg shadow-xl border-2 border-white dark:border-gray-900">
                                    {{ $selectedIndicator->sdg->number }}
                                </div>
                            </div>
                        @else
                            <div
                                class="w-16 h-16 rounded-2xl bg-indigo-50 dark:bg-indigo-950/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 text-2xl shadow-inner border border-indigo-100/50 dark:border-indigo-800/50">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                        @endif
                        <div>
                            <h2
                                class="text-2xl font-black text-gray-900 dark:text-gray-100 tracking-tight leading-tight">
                                Data Submission Registry</h2>
                            <p
                                class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-1 opacity-70 italic">
                                Commit Institutional Observations to the Framework</p>
                        </div>
                    </div>

                    <form wire:submit.prevent="save" class="space-y-10">
                        <!-- Indicator Selection -->
                        <div class="space-y-3">
                            <label
                                class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Delegated
                                Strategic Indicator</label>
                            <div class="relative">
                                <select wire:model.live="indicator_id"
                                    class="w-full h-16 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-2xl px-8 text-sm font-black focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all appearance-none">
                                    <option value="">Select organizational metric...</option>
                                    @foreach($indicators as $indicator)
                                        <option value="{{ $indicator->id }}">[{{ $indicator->code }}]
                                            {{ $indicator->title }}
                                        </option>
                                    @endforeach
                                </select>
                                <div
                                    class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                            @error('indicator_id') <span
                                class="text-red-500 text-[10px] font-bold mt-2 block ml-1 uppercase tracking-wider">{{ $message }}</span>
                            @enderror
                        </div>

                        @if($selectedIndicator)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                                <!-- Year -->
                                <div class="space-y-3">
                                    <label
                                        class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Observation
                                        Cycle (Year)</label>
                                    <input type="number" wire:model="year" placeholder="2024"
                                        class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl px-6 text-lg font-black focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all">
                                    @error('year') <span
                                        class="text-red-500 text-[10px] font-bold mt-2 block ml-1 uppercase tracking-wider">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Value -->
                                <div class="space-y-3">
                                    <label
                                        class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Measured
                                        Result ({{ $selectedIndicator->unit }})</label>
                                    <input type="number" step="0.01" wire:model="value" placeholder="0.00"
                                        class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl px-6 text-lg font-black focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all">
                                    @error('value') <span
                                        class="text-red-500 text-[10px] font-bold mt-2 block ml-1 uppercase tracking-wider">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Municipality Selection -->
                            <div class="space-y-3">
                                <label
                                    class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Geographical
                                    Domain (Spatial Resolution)</label>
                                <div class="relative">
                                    <select wire:model="municipality_id"
                                        class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl px-8 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all appearance-none">
                                        <option value="">National Aggregate Level (Standard Profile)</option>
                                        @foreach($municipalities as $municipality)
                                            <option value="{{ $municipality->id }}">{{ $municipality->name }}</option>
                                        @endforeach
                                    </select>
                                    <div
                                        class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                                <p
                                    class="mt-2 text-[9px] text-gray-400 font-bold uppercase tracking-[0.1em] pl-1 opacity-70">
                                    * Select a specific administrative region only for localized spatial visualization data.
                                </p>
                                @error('municipality_id') <span
                                    class="text-red-500 text-[10px] font-bold mt-2 block ml-1 uppercase tracking-wider">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Source Document -->
                            <div class="space-y-3">
                                <label
                                    class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Verifiable
                                    Publication (Proof of Evidence)</label>
                                <input type="text" wire:model="source_document"
                                    placeholder="Identify official report, volume, or registry citation..."
                                    class="w-full h-14 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl px-8 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all">
                                @error('source_document') <span
                                    class="text-red-500 text-[10px] font-bold mt-2 block ml-1 uppercase tracking-wider">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Notes -->
                            <div class="space-y-3">
                                <label
                                    class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Methodological
                                    Metadata & Deviations</label>
                                <textarea wire:model="notes" rows="5"
                                    placeholder="Declare methodological changes, data quality warnings, or contextual qualifications..."
                                    class="w-full bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-2xl p-8 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all"></textarea>
                                @error('notes') <span
                                    class="text-red-500 text-[10px] font-bold mt-2 block ml-1 uppercase tracking-wider">{{ $message }}</span>
                                @enderror
                            </div>

                            <div
                                class="pt-10 flex items-center justify-between border-t border-gray-100 dark:border-gray-800">
                                <div class="flex items-center gap-3">
                                    <div class="w-1.5 h-1.5 rounded-full bg-indigo-600 animate-ping"></div>
                                    <span
                                        class="text-[9px] font-black text-gray-400 uppercase tracking-widest italic leading-relaxed max-w-[240px]">
                                        Legal acknowledgment: data committed is subject to institutional verification.
                                    </span>
                                </div>
                                <button type="submit"
                                    class="px-12 py-5 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl shadow-2xl shadow-indigo-500/40 transition-all hover:scale-105 active:scale-[0.98] text-[11px] uppercase tracking-widest">
                                    Commit Observation →
                                </button>
                            </div>
                        @else
                            <div
                                class="py-24 text-center glass-card border-dashed border-2 border-gray-100 dark:border-gray-800 group transition-all duration-500 hover:border-indigo-500/30">
                                <div
                                    class="text-6xl mb-6 group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-500 opacity-20">
                                    📫</div>
                                <p
                                    class="text-[12px] font-black text-gray-400 uppercase tracking-[0.2em] max-w-[280px] mx-auto leading-relaxed">
                                    Please select a delegated indicator to initialize data entry protocol.</p>
                            </div>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Guidance & Support Sidebar -->
            <div class="space-y-8 animate-in fade-in slide-in-from-right-6 duration-700 delay-300 fill-mode-both">
                <div
                    class="relative overflow-hidden bg-indigo-600 rounded-[2.5rem] p-10 text-white shadow-2xl shadow-indigo-500/30 group">
                    <div
                        class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform">
                    </div>
                    <h3 class="text-xl font-black mb-6 flex items-center gap-3">
                        <span class="p-2 bg-white/20 rounded-xl">🛡️</span> Data Integrity
                    </h3>
                    <ul class="space-y-6 text-[11px] font-bold text-indigo-100/90 tracking-wide leading-relaxed">
                        <li class="flex gap-4">
                            <span class="text-indigo-300">01</span>
                            <span>Verify calculated result against primary institutional records.</span>
                        </li>
                        <li class="flex gap-4 border-t border-white/10 pt-4">
                            <span class="text-indigo-300">02</span>
                            <span>Provide formal citation for inter-ministerial verification.</span>
                        </li>
                        <li class="flex gap-4 border-t border-white/10 pt-4">
                            <span class="text-indigo-300">03</span>
                            <span>Historical records are locked post-submission for framework stability.</span>
                        </li>
                    </ul>
                </div>

                <div
                    class="glass-card p-10 border-amber-50/50 dark:border-gray-800/50 bg-amber-50/5 dark:bg-amber-950/5">
                    <h3 class="text-lg font-black text-gray-900 dark:text-gray-100 uppercase tracking-tighter mb-4">
                        Technical Liaison</h3>
                    <p class="text-[12px] text-gray-500 leading-relaxed mb-8 font-medium">
                        If your institutional reporting scope requires expansion or clarification, please initiate a
                        formal request with the National Statistics Directorate.
                    </p>
                    <a href="mailto:support@sdg.gov.tl"
                        class="inline-flex items-center gap-2 text-[10px] font-black text-indigo-600 uppercase tracking-widest hover:underline group">
                        Contact Technical Support
                        <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>

                <div class="p-8 border-2 border-dashed border-gray-100 dark:border-gray-800 rounded-3xl opacity-50">
                    <p
                        class="text-[9px] font-black text-gray-400 uppercase tracking-widest leading-relaxed text-center">
                        Authorized personnel only. All transactions are logged for governance auditing purposes.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>