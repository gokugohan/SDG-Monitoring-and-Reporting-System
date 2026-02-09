<div class="py-12 px-6 lg:px-10">
    <div
        class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10 animate-in fade-in slide-in-from-top-4 duration-700">
        <div>
            <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight">
                Institutional <span class="text-indigo-600">Custodian Registry</span>
            </h2>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                Metric Authority & Data Source Governance Registry
            </p>
        </div>
        <a href="{{ route('admin.indicator-data-sources.create') }}" wire:navigate
            class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-indigo-500/20 transition-all hover:scale-105 active:scale-95">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
            </svg>
            Register Source
        </a>
    </div>

    @if (session()->has('message'))
        <div
            class="mb-8 glass-card p-4 border-emerald-500/20 bg-emerald-500/5 animate-in fade-in slide-in-from-right-4 duration-500">
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                <p class="text-xs font-black text-emerald-600 uppercase tracking-widest">{{ session('message') }}</p>
            </div>
        </div>
    @endif

    <div class="glass-card mb-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-100 fill-mode-both">
        <div class="p-6 border-b border-gray-100 dark:border-gray-800">
            <div class="relative max-w-md">
                <input type="text" wire:model.live="search" placeholder="Search metric or organization..."
                    class="w-full h-12 bg-gray-50 dark:bg-gray-900 border-none rounded-xl px-12 text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 transition-all">
                <svg class="absolute left-4 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="text-[10px] font-black uppercase tracking-widest text-gray-400 border-b border-gray-50 dark:border-gray-800">
                        <th class="px-8 py-5">Indicator Metrics</th>
                        <th class="px-8 py-5">Custodian Organization</th>
                        <th class="px-8 py-5 text-center">Status</th>
                        <th class="px-8 py-5">Internal Notes</th>
                        <th class="px-8 py-5 text-right">Operations</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                    @forelse($sources as $source)
                        <tr class="group hover:bg-gray-50/50 dark:hover:bg-gray-900/50 transition-colors">
                            <td class="px-8 py-5">
                                <div class="flex flex-col">
                                    <span
                                        class="text-sm font-black text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 transition-colors">
                                        {{ $source->indicator->title }}
                                    </span>
                                    <span
                                        class="text-[10px] font-black text-gray-400 uppercase tracking-tighter mt-0.5">{{ $source->indicator->code }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-xs font-black text-gray-400 uppercase">
                                        {{ substr($source->organization->name, 0, 1) }}
                                    </div>
                                    <span
                                        class="text-xs font-bold text-gray-600 dark:text-gray-300">{{ $source->organization->name }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-center">
                                @if($source->preferred_source)
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg bg-indigo-50 dark:bg-indigo-950/30 text-[9px] font-black text-indigo-600 uppercase tracking-widest border border-indigo-100/50">
                                        Primary
                                    </span>
                                @else
                                    <span
                                        class="text-[9px] font-black text-gray-400 uppercase tracking-widest opacity-40">Contributor</span>
                                @endif
                            </td>
                            <td class="px-8 py-5">
                                <span class="text-[10px] font-medium text-gray-500 dark:text-gray-400 line-clamp-1 italic">
                                    {{ $source->notes ?: 'No technical provisions defined.' }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.indicator-data-sources.edit', $source->id) }}" wire:navigate
                                        class="p-2 bg-white dark:bg-gray-800 rounded-lg border border-gray-100 dark:border-gray-700 text-gray-400 hover:text-indigo-600 hover:border-indigo-100 transition-all shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <button wire:click="confirmDelete({{ $source->id }})"
                                        class="p-2 bg-white dark:bg-gray-800 rounded-lg border border-gray-100 dark:border-gray-700 text-gray-400 hover:text-red-600 hover:border-red-100 transition-all shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <div class="max-w-xs mx-auto">
                                    <p class="text-xs font-black uppercase tracking-[0.2em] text-gray-400">Governance Void
                                    </p>
                                    <p class="text-[10px] text-gray-500 mt-2">No institutional custodians have been
                                        associated with indicator metrics yet.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-8 py-6 border-t border-gray-50 dark:border-gray-800">
            {{ $sources->links() }}
        </div>
    </div>

    <!-- Delete Modal -->
    @if($showDeleteModal)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-gray-950/60 backdrop-blur-sm animate-in fade-in duration-300">
            <div
                class="glass-card max-w-md w-full p-8 shadow-2xl border-red-500/20 transition-all transform animate-in zoom-in-95 duration-300">
                <div
                    class="w-16 h-16 bg-red-50 dark:bg-red-950/30 rounded-2xl flex items-center justify-center text-red-600 mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="text-xl font-black text-gray-900 dark:text-gray-100 tracking-tight mb-2">Sever Association?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed mb-8">
                    Severing the link between this indicator and the organization will remove their authority to report data
                    for this metric. This action is irreversible.
                </p>
                <div class="flex gap-4">
                    <button wire:click="$set('showDeleteModal', false)"
                        class="flex-1 px-6 py-4 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">
                        Cancel
                    </button>
                    <button wire:click="deleteSource"
                        class="flex-1 px-6 py-4 bg-red-600 hover:bg-red-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-red-500/20 transition-all">
                        Confirm Severance
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>