<div>
    <div class="py-12 px-6 lg:px-10">
        <div class="max-w-7xl mx-auto">
            <div
                class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6 animate-in fade-in slide-in-from-top-4 duration-700">
                <div>
                    <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight">
                        SDG <span class="text-indigo-600">Framework</span>
                    </h2>
                    <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                        Comprehensive Goal Architecture & Metadata
                    </p>
                </div>
                <a href="{{ route('admin.sdgs.create') }}" wire:navigate
                    class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-indigo-500/20 transition-all hover:-translate-y-0.5 active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    Create New SDG
                </a>
            </div>

            @if (session()->has('message'))
                <div
                    class="mb-8 p-4 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-100 dark:border-emerald-900/50 rounded-2xl animate-in zoom-in duration-500">
                    <div class="flex items-center gap-3">
                        <div
                            class="p-2 bg-emerald-100 dark:bg-emerald-800 rounded-lg text-emerald-600 dark:text-emerald-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span
                            class="text-xs font-black uppercase tracking-widest text-emerald-700 dark:text-emerald-300">{{ session('message') }}</span>
                    </div>
                </div>
            @endif

            <div
                class="glass-card mb-10 p-8 animate-in fade-in slide-in-from-top-6 duration-700 delay-100 fill-mode-both border-indigo-50/50 dark:border-gray-800/50">
                <div class="flex-1 max-w-xl">
                    <label
                        class="block text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 mb-2 ml-1">Search
                        the Framework</label>
                    <div class="relative group">
                        <input type="text" wire:model.live="search" placeholder="Search by number or title..."
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all pl-11">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 group-focus-within:text-indigo-500 transition-colors"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div
                class="glass-card overflow-hidden animate-in fade-in slide-in-from-bottom-8 duration-1000 delay-200 fill-mode-both">
                <div class="overflow-x-auto no-scrollbar">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-gray-50/30 dark:bg-gray-800/20 backdrop-blur-md border-b border-gray-100 dark:border-gray-800">
                                <th class="px-8 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Sequence</th>
                                <th class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Goal Definition</th>
                                <th class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Metric Density</th>
                                <th class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Branding</th>
                                <th
                                    class="px-8 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em] text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-800/50">
                            @forelse ($sdgs as $sdg)
                                <tr class="group hover:bg-slate-50/30 dark:hover:bg-gray-800/30 transition-all duration-500 animate-in fade-in slide-in-from-bottom-2 duration-700"
                                    style="animation-delay: {{ $loop->index * 40 }}ms; animation-fill-mode: both;">
                                    <td class="px-8 py-6 whitespace-nowrap">
                                        <div
                                            class="w-10 h-10 rounded-xl bg-gray-900 flex items-center justify-center text-white text-md font-black shadow-lg shadow-gray-200/50 dark:shadow-none">
                                            {{ $sdg->number }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-6 max-w-md">
                                        <h4
                                            class="text-sm font-black text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 transition-colors tracking-tight leading-tight">
                                            {{ $sdg->title }}
                                        </h4>
                                        <p
                                            class="text-[10px] font-bold text-gray-400 mt-1 uppercase tracking-widest line-clamp-1 opacity-60">
                                            Global Goal Architecture</p>
                                    </td>
                                    <td class="px-6 py-6 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="flex -space-x-2">
                                                @for($i = 0; $i < min($sdg->indicators_count, 3); $i++)
                                                    <div
                                                        class="w-6 h-6 rounded-full border-2 border-white dark:border-gray-900 bg-gray-100">
                                                    </div>
                                                @endfor
                                            </div>
                                            <span
                                                class="text-xs font-black text-gray-600 dark:text-gray-400">{{ $sdg->indicators_count }}
                                                <span
                                                    class="text-[9px] font-bold text-gray-400 uppercase tracking-widest ml-1">Indicators</span></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-6 whitespace-nowrap">
                                        <div class="flex gap-3">


                                            <img src="{{ asset('assets/images/sdgs/sdg-' . $sdg->number . '.png') }}"
                                                alt="SDG {{ $sdg->number }}"
                                                class="relative w-10 h-10 rounded-xl shadow-sm group-hover:scale-110 transition-transform">
                                            <div class="flex items-center flex-col gap-3">
                                                <div class="w-12 h-3 rounded-full shadow-inner-light"
                                                    style="background-color: {{ $sdg->color_code }}"></div>
                                                <span
                                                    class="text-[10px] font-black uppercase tracking-widest text-gray-400">{{ $sdg->color_code }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6 text-right whitespace-nowrap">
                                        <div
                                            class="flex justify-end items-center gap-2 opacity-40 group-hover:opacity-100 transition-opacity">
                                            <a href="{{ route('admin.sdgs.edit', $sdg->id) }}" wire:navigate
                                                class="p-2.5 bg-indigo-50 text-indigo-600 dark:bg-indigo-950/30 dark:text-indigo-400 rounded-xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm"
                                                title="Edit Configuration">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <button wire:click="confirmDelete({{ $sdg->id }})"
                                                class="p-2.5 bg-red-50 text-red-600 dark:bg-red-950/30 dark:text-red-400 rounded-xl hover:bg-red-600 hover:text-white transition-all shadow-sm"
                                                title="Remove Goal">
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
                                    <td colspan="5"
                                        class="px-8 py-20 text-center text-gray-500 font-bold italic tracking-wider">
                                        No Framework records localized
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-8 py-6 bg-gray-50/30 dark:bg-gray-800/20 border-t border-gray-100 dark:border-gray-800">
                    {{ $sdgs->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>

<!-- Delete Confirmation Modal -->
@if($showDeleteModal)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Confirm Deletion</h3>
            <p class="text-gray-600 dark:text-gray-400 mb-6">Are you sure you want to delete this SDG? This action
                cannot be undone.</p>
            <div class="flex justify-end space-x-3">
                <button wire:click="$set('showDeleteModal', false)"
                    class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg">Cancel</button>
                <button wire:click="deleteSdg"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg">Delete</button>
            </div>
        </div>
    </div>
@endif
</div>