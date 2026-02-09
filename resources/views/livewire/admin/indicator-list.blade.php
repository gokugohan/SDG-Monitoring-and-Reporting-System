<div>
    <div class="py-12 px-6 lg:px-10">
        <div class="max-w-7xl mx-auto">
            <div
                class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6 animate-in fade-in slide-in-from-top-4 duration-700">
                <div>
                    <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight">
                        Indicators <span class="text-indigo-600">Management</span>
                    </h2>
                    <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                        System-wide tracking and metric configuration
                    </p>
                </div>
                <a href="{{ route('admin.indicators.create') }}" wire:navigate
                    class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-indigo-500/20 transition-all hover:-translate-y-0.5 active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    Create New Indicator
                </a>
            </div>

            <!-- Filters Area -->
            <div
                class="glass-card mb-10 p-8 animate-in fade-in slide-in-from-top-6 duration-700 delay-100 fill-mode-both border-indigo-50/50 dark:border-gray-800/50">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 ml-1">Search
                            Keywords</label>
                        <div class="relative group">
                            <input type="text" wire:model.live="search" placeholder="Code or title..."
                                class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all pl-11">
                            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 group-focus-within:text-indigo-500 transition-colors"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 ml-1">Specific
                            SDG</label>
                        <select wire:model.live="filterSdg"
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="">All Global Goals</option>
                            @foreach($sdgs as $sdg)
                                <option value="{{ $sdg->id }}">SDG {{ $sdg->number }}: {{ $sdg->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 ml-1">Dimensions</label>
                        <select wire:model.live="filterCategory"
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 ml-1">Current
                            Status</label>
                        <select wire:model.live="filterStatus"
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="">Full Lifecycle</option>
                            @foreach($statuses as $stat)
                                <option value="{{ $stat->id }}">{{ $stat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Table Container -->
            <div
                class="glass-card overflow-hidden animate-in fade-in slide-in-from-bottom-8 duration-1000 delay-200 fill-mode-both">
                <div class="overflow-x-auto no-scrollbar">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-gray-50/30 dark:bg-gray-800/20 backdrop-blur-md border-b border-gray-100 dark:border-gray-800">
                                <th class="px-8 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Registry Code</th>
                                <th class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Indicator Identification</th>
                                <th class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    SDG Context</th>
                                <th class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Performance Tier</th>
                                <th
                                    class="px-8 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em] text-right">
                                    Management Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-800/50">
                            @forelse($indicators as $indicator)
                                <tr class="group hover:bg-indigo-50/30 dark:hover:bg-indigo-950/10 transition-all duration-500 animate-in fade-in slide-in-from-bottom-2 duration-700"
                                    style="animation-delay: {{ $loop->index * 30 }}ms; animation-fill-mode: both;">
                                    <td class="px-8 py-6 whitespace-nowrap">
                                        <span
                                            class="px-3 py-1.5 bg-white dark:bg-gray-800 border border-indigo-100 dark:border-indigo-900/50 rounded-lg text-xs font-black text-indigo-600 dark:text-indigo-400 shadow-sm group-hover:shadow-indigo-500/10 transition-all">
                                            {{ $indicator->code }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-6 max-w-md">
                                        <h4
                                            class="text-sm font-black text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 transition-colors tracking-tight leading-tight">
                                            {{ $indicator->title }}
                                        </h4>
                                        <div class="flex items-center gap-2 mt-1.5">
                                            <span
                                                class="text-[9px] font-black uppercase tracking-widest text-gray-400 opacity-60">{{ $indicator->category->name ?? 'Uncategorized' }}</span>
                                            <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                            <span
                                                class="text-[9px] font-black uppercase tracking-widest text-indigo-500/60">ID
                                                #{{ $indicator->id }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-6 whitespace-nowrap">
                                        <div class="flex items-center gap-4">
                                            <div class="relative">
                                                <div
                                                    class="absolute -inset-1 bg-white dark:bg-gray-700 rounded-lg blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity">
                                                </div>
                                                <img src="{{ asset('assets/images/sdgs/sdg-' . $indicator->sdg->number . '.png') }}"
                                                    alt="SDG {{ $indicator->sdg->number }}"
                                                    class="relative w-10 h-10 rounded-xl shadow-sm group-hover:scale-110 transition-transform">
                                            </div>
                                            <div class="flex flex-col">
                                                <span
                                                    class="text-[10px] font-black text-gray-900 dark:text-gray-100 leading-none">Goal
                                                    {{ $indicator->sdg->number }}</span>
                                                <span
                                                    class="text-[9px] font-bold text-gray-400 uppercase mt-1 tracking-wider line-clamp-1 max-w-[120px]">{{ $indicator->sdg->title }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-6 whitespace-nowrap">
                                        <div
                                            class="inline-flex items-center px-4 py-1.5 rounded-xl border border-white/50 dark:border-gray-700 text-[10px] font-black uppercase tracking-widest shadow-lg shadow-gray-200/20 dark:shadow-none bg-white/50 dark:bg-gray-800/50">
                                            {!! $indicator->status->badge_html ?? '<span class="text-gray-400">N/A</span>' !!}
                                        </div>
                                    </td>
                                    <td class="px-8 py-6 text-right whitespace-nowrap">
                                        <div
                                            class="flex justify-end items-center gap-2 opacity-40 group-hover:opacity-100 transition-opacity">
                                            <a href="{{ route('admin.indicators.data-points', $indicator->id) }}"
                                                wire:navigate
                                                class="p-2.5 bg-emerald-50 text-emerald-600 dark:bg-emerald-950/30 dark:text-emerald-400 rounded-xl hover:bg-emerald-600 hover:text-white transition-all shadow-sm"
                                                title="Manage Data Points">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('admin.indicators.edit', $indicator->id) }}" wire:navigate
                                                class="p-2.5 bg-indigo-50 text-indigo-600 dark:bg-indigo-950/30 dark:text-indigo-400 rounded-xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm"
                                                title="Edit Master Record">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <button wire:click="confirmDelete({{ $indicator->id }})"
                                                class="p-2.5 bg-red-50 text-red-600 dark:bg-red-950/30 dark:text-red-400 rounded-xl hover:bg-red-600 hover:text-white transition-all shadow-sm"
                                                title="Delete Indicator">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-20 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="p-5 bg-gray-50 dark:bg-gray-800 rounded-3xl mb-4">
                                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                        d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.183.394l-1.158.908a2 2 0 00-.595 2.239l.75 2.251A2 2 0 005.759 22h12.482a2 2 0 001.892-1.311l.75-2.251a2 2 0 00-.595-2.239l-1.158-.908z" />
                                                </svg>
                                            </div>
                                            <span class="text-xs font-black uppercase tracking-widest text-gray-400">No
                                                registry records found</span>
                                            <p class="text-[10px] text-gray-500 mt-1">Try adjusting your filtration
                                                parameters</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-8 py-6 bg-gray-50/50 dark:bg-gray-800/20 border-t border-gray-100 dark:border-gray-800">
                    {{ $indicators->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    @if($showDeleteModal)
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full shadow-2xl">
                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Delete Indicator?</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-6 font-medium">Are you sure you want to permanently
                    delete this indicator? This will also delete all associated data points.</p>
                <div class="flex justify-end space-x-3">
                    <button wire:click="$set('showDeleteModal', false)"
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-md">Cancel</button>
                    <button wire:click="deleteIndicator"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md">Delete Indicator</button>
                </div>
            </div>
        </div>
    @endif
</div>