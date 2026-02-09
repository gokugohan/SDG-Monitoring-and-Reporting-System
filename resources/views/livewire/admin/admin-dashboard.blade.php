<div class="py-12 px-6 lg:px-10">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="mb-10 animate-in fade-in slide-in-from-top-4 duration-700">
            <h2 class="text-4xl font-black text-gray-900 dark:text-gray-100 tracking-tight leading-tight">
                Executive <span class="text-indigo-600">Command</span> Center
            </h2>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                National SDG Monitoring & Institutional Performance Oversight
            </p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-12">
            <div
                class="glass-card p-6 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-100 fill-mode-both border-blue-50/50 dark:border-gray-800/50 group hover:scale-105 transition-transform">
                <div class="text-[9px] font-black text-blue-600 uppercase tracking-widest mb-2 opacity-70">Total SDGs
                </div>
                <div class="text-3xl font-black text-gray-900 dark:text-white tracking-tighter">
                    {{ $stats['total_sdgs'] }}</div>
            </div>

            <div
                class="glass-card p-6 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-150 fill-mode-both border-emerald-50/50 dark:border-gray-800/50 group hover:scale-105 transition-transform">
                <div class="text-[9px] font-black text-emerald-600 uppercase tracking-widest mb-2 opacity-70">Indicators
                </div>
                <div class="text-3xl font-black text-gray-900 dark:text-white tracking-tighter">
                    {{ $stats['total_indicators'] }}</div>
            </div>

            <div
                class="glass-card p-6 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-200 fill-mode-both border-purple-50/50 dark:border-gray-800/50 group hover:scale-105 transition-transform">
                <div class="text-[9px] font-black text-purple-600 uppercase tracking-widest mb-2 opacity-70">
                    Measurements</div>
                <div class="text-3xl font-black text-gray-900 dark:text-white tracking-tighter">
                    {{ $stats['total_data_points'] }}</div>
            </div>

            <div
                class="glass-card p-6 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-250 fill-mode-both border-amber-50/50 dark:border-gray-800/50 group hover:scale-105 transition-transform">
                <div class="text-[9px] font-black text-amber-600 uppercase tracking-widest mb-2 opacity-70">Institutions
                </div>
                <div class="text-3xl font-black text-gray-900 dark:text-white tracking-tighter">
                    {{ $stats['total_organizations'] }}</div>
            </div>

            <div
                class="glass-card p-6 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-300 fill-mode-both border-red-50/50 dark:border-gray-800/50 group hover:scale-105 transition-transform">
                <div class="text-[9px] font-black text-red-600 uppercase tracking-widest mb-2 opacity-70">System Users
                </div>
                <div class="text-3xl font-black text-gray-900 dark:text-white tracking-tighter">
                    {{ $stats['total_users'] }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <!-- Recent Data Points -->
            <div class="space-y-6 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-400 fill-mode-both">
                <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-4">
                    <h3 class="text-lg font-black text-gray-900 dark:text-gray-100 uppercase tracking-tighter">Strategic
                        Submissions Flow</h3>
                    <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Live Audit Feed</span>
                </div>

                <div class="glass-card overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-800">
                        <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                            <tr>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                    Indicator</th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                    Year</th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                    Value</th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                    Contributor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($recentDataPoints as $dp)
                                <tr class="hover:bg-white/40 dark:hover:bg-gray-900/40 transition-all group">
                                    <td class="px-6 py-5">
                                        <div class="text-sm font-black text-indigo-600">{{ $dp->indicator->code }}</div>
                                    </td>
                                    <td class="px-6 py-5 text-xs font-bold text-gray-500">{{ $dp->year }}</td>
                                    <td class="px-6 py-5 text-sm font-black text-gray-900 dark:text-gray-100">
                                        {{ number_format($dp->value, 2) }}</td>
                                    <td class="px-6 py-5">
                                        <div
                                            class="text-[10px] font-black text-gray-400 uppercase tracking-tight truncate max-w-[140px]">
                                            {{ $dp->organization->name ?? 'SYSTEM' }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <p
                                            class="text-[10px] font-black text-gray-400 uppercase tracking-widest leading-relaxed">
                                            No strategic measurements recorded in the current cycle.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Missing Data Alerts -->
            <div class="space-y-6 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-500 fill-mode-both">
                <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-4">
                    <h3 class="text-lg font-black text-red-600 dark:text-red-400 uppercase tracking-tighter">Governance
                        Critical Gaps</h3>
                    <span class="text-[9px] font-black text-red-500 uppercase tracking-widest animate-pulse">Action
                        Required</span>
                </div>

                <div class="space-y-4">
                    @forelse ($indicatorsMissingData as $indicator)
                        <div
                            class="glass-card p-5 border-red-50/50 dark:border-gray-800/50 hover:border-red-500/30 transition-all group">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-xs font-black shadow-lg transition-transform group-hover:rotate-12"
                                        style="background-color: {{ $indicator->sdg->color_code }}">
                                        {{ $indicator->sdg->number }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-black text-gray-900 dark:text-gray-100">
                                            {{ $indicator->code }}</div>
                                        <div
                                            class="text-[10px] font-bold text-gray-500 uppercase tracking-tight opacity-70">
                                            {{ Str::limit($indicator->title, 45) }}</div>
                                    </div>
                                </div>
                                <a href="{{ route('admin.indicators.data-points', $indicator->id) }}"
                                    class="p-2 bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-400 rounded-lg hover:bg-red-600 hover:text-white transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div
                            class="py-12 text-center glass-card border-dashed border-2 border-emerald-100/50 dark:border-emerald-800/50">
                            <div class="text-4xl mb-4 opacity-20">🎯</div>
                            <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest leading-relaxed">All
                                strategic indicators are satisfied for this cycle.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>