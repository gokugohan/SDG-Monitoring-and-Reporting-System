<div class="py-12 px-6 lg:px-10">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="mb-12 animate-in fade-in slide-in-from-top-4 duration-700">
            <h2 class="text-4xl font-black text-gray-900 dark:text-gray-100 tracking-tight leading-tight">
                Strategic <span class="text-indigo-600">Reporting</span> Center
            </h2>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                Operational Intelligence & Institutional Data Governance
            </p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            <div
                class="glass-card p-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-100 fill-mode-both border-indigo-50/50 dark:border-gray-800/50 group hover:scale-[1.02] transition-transform">
                <div class="flex items-center gap-4 mb-6">
                    <div
                        class="p-3 bg-indigo-50 dark:bg-indigo-950/30 rounded-2xl text-indigo-600 dark:text-indigo-400 group-hover:rotate-12 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Reporting Scope</span>
                </div>
                <div class="text-5xl font-black text-gray-900 dark:text-gray-100 leading-none mb-2 tracking-tighter">
                    {{ $stats['assigned_indicators'] }}
                </div>
                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Delegated Strategic Indicators
                </p>
            </div>

            <div
                class="glass-card p-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-200 fill-mode-both border-red-50/50 dark:border-gray-800/50 group hover:scale-[1.02] transition-transform">
                <div class="flex items-center gap-4 mb-6">
                    <div
                        class="p-3 bg-red-50 dark:bg-red-950/30 rounded-2xl text-red-600 dark:text-red-400 group-hover:rotate-12 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Critical Gaps</span>
                </div>
                <div class="text-5xl font-black text-red-600 leading-none mb-2 tracking-tighter">
                    {{ $stats['missing_data'] }}
                </div>
                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Pending Submissions Cycle</p>
            </div>

            <div
                class="relative overflow-hidden p-8 bg-indigo-600 rounded-3xl shadow-2xl shadow-indigo-500/30 group animate-in fade-in slide-in-from-bottom-6 duration-700 delay-300 fill-mode-both hover:scale-[1.02] transition-transform">
                <div
                    class="absolute -right-8 -bottom-8 w-48 h-48 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform">
                </div>
                <div class="relative z-10 flex flex-col h-full justify-between">
                    <div>
                        <h3 class="text-2xl font-black text-white leading-tight mb-2 tracking-tighter">Ready to report?
                        </h3>
                        <p class="text-xs text-indigo-100 font-bold opacity-80 mb-6 uppercase tracking-widest">Execute
                            next data entry cycle</p>
                    </div>
                    <a href="{{ route('contributor.data-entry') }}" wire:navigate
                        class="inline-flex items-center justify-center bg-white text-indigo-600 px-8 py-4 rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-gray-50 transition-all shadow-xl active:scale-95">
                        Initialize submission →
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Assigned Indicators Table -->
            <div
                class="lg:col-span-2 space-y-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-400 fill-mode-both">
                <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-4">
                    <h3 class="text-lg font-black text-gray-900 dark:text-gray-100 uppercase tracking-tighter">
                        Institutional Reporting Queue</h3>
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 animate-pulse"></span>
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Real-time
                            sync</span>
                    </div>
                </div>

                <div class="glass-card overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-800">
                        <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                            <tr>
                                <th
                                    class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">
                                    Strategic Indicator</th>
                                <th
                                    class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">
                                    Latest Measurement</th>
                                <th
                                    class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">
                                    Governance Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 pb-20">
                            @foreach($assignedIndicators as $indicator)
                                <tr class="hover:bg-white/40 dark:hover:bg-gray-900/40 transition-all group">
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-4">
                                            <div class="relative">
                                                <img src="{{ asset('assets/images/sdgs/sdg-' . $indicator->sdg->number . '.png') }}"
                                                    alt="SDG {{ $indicator->sdg->number }}"
                                                    class="w-12 h-12 rounded-xl shadow-lg group-hover:scale-110 transition-transform duration-500">
                                                <div
                                                    class="absolute -top-1 -right-1 w-4 h-4 bg-indigo-600 text-white text-[8px] font-black flex items-center justify-center rounded-lg shadow-lg">
                                                    {{ $indicator->sdg->number }}
                                                </div>
                                            </div>
                                            <div>
                                                <div
                                                    class="text-sm font-black text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 transition-colors">
                                                    {{ $indicator->code }}
                                                </div>
                                                <div
                                                    class="text-[10px] text-gray-500 font-bold max-w-[280px] truncate uppercase tracking-tight opacity-70 mt-0.5">
                                                    {{ $indicator->title }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6 whitespace-nowrap">
                                        @if($indicator->dataPoints->first())
                                            <div class="flex flex-col">
                                                <span class="text-xl font-black text-gray-900 dark:text-white tracking-tighter">
                                                    {{ number_format($indicator->dataPoints->first()->value, 2) }}
                                                </span>
                                                <span
                                                    class="text-[9px] font-black text-gray-400 uppercase tracking-widest mt-0.5">
                                                    Verified Cycle: FY {{ $indicator->dataPoints->first()->year }}
                                                </span>
                                            </div>
                                        @else
                                            <div class="flex items-center gap-2 text-red-500/60">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                </svg>
                                                <span class="text-[10px] font-black uppercase tracking-widest">Null
                                                    Reference</span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-8 py-6 whitespace-nowrap">
                                        {!! $indicator->status->badge_html !!}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Activity Feed -->
            <div
                class="lg:col-span-1 space-y-8 animate-in fade-in slide-in-from-right-6 duration-700 delay-500 fill-mode-both">
                <h3
                    class="text-lg font-black text-gray-900 dark:text-gray-100 uppercase tracking-tighter border-b border-gray-100 dark:border-gray-800 pb-4">
                    Institutional Audit</h3>

                <div class="space-y-4">
                    @forelse($recentSubmissions as $submission)
                        <div
                            class="glass-card p-6 border-indigo-50/30 dark:border-gray-800/50 hover:border-indigo-500/30 transition-all group">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 rounded-xl bg-gray-50 dark:bg-gray-950 flex items-center justify-center text-lg shadow-inner group-hover:scale-110 transition-transform">
                                    📜
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-start mb-1">
                                        <span class="text-[9px] font-black text-indigo-600 uppercase tracking-widest">FY
                                            {{ $submission->year }} Cycle</span>
                                        <span
                                            class="text-[9px] font-bold text-gray-400 italic">{{ $submission->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="text-sm font-black text-gray-900 dark:text-gray-100 leading-tight">
                                        {{ $submission->indicator->code }} Value Committed: <span
                                            class="text-indigo-600">{{ number_format($submission->value, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div
                            class="bg-gray-50/50 dark:bg-gray-900/50 p-12 rounded-3xl border-2 border-dashed border-gray-100 dark:border-gray-800 text-center">
                            <div class="text-4xl mb-4 opacity-20">📂</div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest leading-relaxed">No
                                data transactions recorded in this cycle.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Policy Card -->
                <div
                    class="glass-card p-8 border-amber-50/50 dark:border-gray-800/50 bg-amber-50/10 dark:bg-amber-950/5">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="p-1.5 bg-amber-50 dark:bg-amber-950/30 rounded-lg text-amber-600 dark:text-amber-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h4 class="text-[10px] font-black text-amber-800 dark:text-amber-400 uppercase tracking-widest">
                            Internal Protocol</h4>
                    </div>
                    <p class="text-[11px] text-amber-700/80 dark:text-amber-500/80 leading-relaxed font-bold italic">
                        Submissions are legally binding under the National Statistics Framework. Consistency with
                        previous methodology is mandatory for longitudinal accuracy.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>