<div>
    <div class="py-12 px-6 lg:px-10">
        <div class="max-w-7xl mx-auto">
            <div
                class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6 animate-in fade-in slide-in-from-top-4 duration-700">
                <div>
                    <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight">
                        Strategic <span class="text-indigo-600">Partners</span>
                    </h2>
                    <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                        Organization Registry & Data Governance
                    </p>
                </div>
                <a href="{{ route('admin.organizations.create') }}" wire:navigate
                    class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-indigo-500/20 transition-all hover:-translate-y-0.5 active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    Register Organization
                </a>
            </div>

            <div
                class="glass-card mb-10 p-8 animate-in fade-in slide-in-from-top-6 duration-700 delay-100 fill-mode-both border-indigo-50/50 dark:border-gray-800/50">
                <div class="flex-1 max-w-xl">
                    <label
                        class="block text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 mb-2 ml-1">Search
                        Directory</label>
                    <div class="relative group">
                        <input type="text" wire:model.live="search" placeholder="Search by name or type..."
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
                                    Entity Identification</th>
                                <th class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Sector / Type</th>
                                <th class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Metric Coverage</th>
                                <th class="px-6 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em]">
                                    Participation</th>
                                <th
                                    class="px-8 py-6 text-[9px] font-black uppercase text-gray-400 tracking-[0.25em] text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-800/50">
                            @forelse($organizations as $org)
                                <tr class="group hover:bg-slate-50/30 dark:hover:bg-gray-800/30 transition-all duration-500 animate-in fade-in slide-in-from-bottom-2 duration-700"
                                    style="animation-delay: {{ $loop->index * 40 }}ms; animation-fill-mode: both;">
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-10 h-10 rounded-2xl bg-indigo-50 dark:bg-indigo-950/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-black text-xs group-hover:scale-110 transition-transform shadow-sm">
                                                {{ substr($org->name, 0, 2) }}
                                            </div>
                                            <div>
                                                <h4
                                                    class="text-sm font-black text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 transition-colors tracking-tight leading-tight">
                                                    {{ $org->name }}
                                                </h4>
                                                <p
                                                    class="text-[9px] font-bold text-gray-400 mt-1 uppercase tracking-widest line-clamp-1 opacity-60">
                                                    {{ $org->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-6 whitespace-nowrap">
                                        <div
                                            class="inline-flex items-center px-4 py-1.5 rounded-xl border border-white/50 dark:border-gray-700 text-[10px] font-black uppercase tracking-widest shadow-lg shadow-gray-200/20 dark:shadow-none bg-white/50 dark:bg-gray-800/50 text-blue-600 dark:text-blue-400">
                                            {{ $org->type }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-6 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                        <div class="flex items-baseline gap-1">
                                            <span class="text-xs font-black">{{ $org->indicators_count }}</span>
                                            <span
                                                class="text-[8px] font-bold text-gray-400 uppercase tracking-widest">Indicators</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-6 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                        <div class="flex items-baseline gap-1">
                                            <span class="text-xs font-black">{{ $org->data_points_count }}</span>
                                            <span
                                                class="text-[8px] font-bold text-gray-400 uppercase tracking-widest">Submissions</span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6 text-right whitespace-nowrap">
                                        <div
                                            class="flex justify-end items-center gap-2 opacity-40 group-hover:opacity-100 transition-opacity">
                                            <a href="{{ route('admin.organizations.edit', $org->id) }}" wire:navigate
                                                class="p-2.5 bg-indigo-50 text-indigo-600 dark:bg-indigo-950/30 dark:text-indigo-400 rounded-xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm"
                                                title="Edit Partner">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <button wire:click="confirmDelete({{ $org->id }})"
                                                class="p-2.5 bg-red-50 text-red-600 dark:bg-red-950/30 dark:text-red-400 rounded-xl hover:bg-red-600 hover:text-white transition-all shadow-sm"
                                                title="Remove Organization">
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
                                        No organization records established
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-8 py-6 bg-gray-50/30 dark:bg-gray-800/20 border-t border-gray-100 dark:border-gray-800">
                    {{ $organizations->links() }}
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
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full shadow-2xl">
            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Confirm Removal?</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6 font-medium">Are you sure you want to remove this
                organization? Associated users and data sources will be affected.</p>
            <div class="flex justify-end space-x-3">
                <button wire:click="$set('showDeleteModal', false)"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-md font-bold">Cancel</button>
                <button wire:click="deleteOrganization"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md font-bold">Remove
                    Organization</button>
            </div>
        </div>
    </div>
@endif
</div>