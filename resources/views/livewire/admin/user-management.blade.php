<div>
    <div class="py-12 px-6 lg:px-10">
        <div class="max-w-7xl mx-auto">
            <div
                class="flex flex-col md:flex-row justify-between items-end mb-12 gap-8 animate-in fade-in slide-in-from-top-4 duration-700">
                <div>
                    <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight leading-tight">
                        Human <span class="text-indigo-600">Infrastructure</span>
                    </h2>
                    <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                        System Access Control & Personnel Directory
                    </p>
                </div>
                <a href="{{ route('admin.users.create') }}" wire:navigate
                    class="inline-flex items-center gap-2 px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-indigo-500/20 transition-all hover:-translate-y-0.5 active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    Enroll New Specialist
                </a>
            </div>

            <!-- Management Tools -->
            <div
                class="glass-card mb-10 p-8 animate-in fade-in slide-in-from-top-6 duration-700 delay-100 fill-mode-both border-gray-100/50 dark:border-gray-800/50">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="md:col-span-3 space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 ml-1">Identity
                            Filter</label>
                        <div class="relative group">
                            <input type="text" wire:model.live="search"
                                placeholder="Search by name, email, or credentials..."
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
                            class="block text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 ml-1">Security
                            Role</label>
                        <select wire:model.live="filterRole"
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-black focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="">All Classification Levels</option>
                            <option value="admin">Executive Admins</option>
                            <option value="contributor">Strategic Contributors</option>
                            <option value="viewer">Authorized Viewers</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Flash Messaging -->
            @foreach (['error', 'message'] as $type)
                @if (session()->has($type))
                    <div
                        class="mb-8 p-4 {{ $type === 'error' ? 'bg-red-50 dark:bg-red-950/30 border-red-100 dark:border-red-900/50 text-red-700 dark:text-red-400' : 'bg-emerald-50 dark:bg-emerald-950/30 border-emerald-100 dark:border-emerald-900/50 text-emerald-700 dark:text-emerald-400' }} border rounded-2xl animate-in zoom-in duration-500">
                        <div class="flex items-center gap-3">
                            <div
                                class="p-2 {{ $type === 'error' ? 'bg-red-100 dark:bg-red-800/50' : 'bg-emerald-100 dark:bg-emerald-800/50' }} rounded-lg">
                                <span class="text-xs">{{ $type === 'error' ? '🚨' : '✅' }}</span>
                            </div>
                            <span class="text-[10px] font-black uppercase tracking-widest">{{ session($type) }}</span>
                        </div>
                    </div>
                @endif
            @endforeach

            <!-- Directory Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($users as $user)
                    <div class="glass-card p-6 group transition-all duration-500 hover:-translate-y-2 animate-in fade-in slide-in-from-bottom-4 duration-700 shadow-lg hover:shadow-2xl border-l-[6px] {{ $user->role === 'admin' ? 'border-l-red-500' : ($user->role === 'contributor' ? 'border-l-indigo-600' : 'border-l-emerald-500') }}"
                        style="animation-delay: {{ $loop->index * 40 }}ms; animation-fill-mode: both;">
                        <div class="flex justify-between items-start mb-6">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 flex items-center justify-center text-lg font-black text-gray-400 shadow-sm group-hover:scale-110 transition-transform duration-500">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div class="flex flex-col">
                                    <h4
                                        class="text-sm font-black text-gray-900 dark:text-gray-100 tracking-tight leading-none group-hover:text-indigo-600 transition-colors">
                                        {{ $user->name }}
                                    </h4>
                                    <span
                                        class="text-[9px] font-bold text-gray-400 uppercase tracking-[0.15em] mt-1.5 opacity-60">{{ $user->email }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-8">
                            <div
                                class="px-3 py-1.5 rounded-xl border border-white/50 dark:border-gray-700 text-[8px] font-black uppercase tracking-widest shadow-sm bg-white/40 dark:bg-gray-800/40 {{ $user->role === 'admin' ? 'text-red-600' : ($user->role === 'contributor' ? 'text-indigo-600' : 'text-emerald-600') }}">
                                {{ $user->role }} Authority
                            </div>
                            @if($user->organization)
                                <div
                                    class="px-3 py-1.5 rounded-xl border border-dashed border-gray-200 dark:border-gray-700 text-[8px] font-black uppercase tracking-widest text-gray-400 dark:text-gray-500">
                                    {{ $user->organization->name }}
                                </div>
                            @endif
                        </div>

                        <div
                            class="flex justify-between items-center pt-5 border-t border-gray-100 dark:border-gray-800 opacity-60 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.users.edit', $user->id) }}" wire:navigate
                                class="text-[9px] font-black uppercase tracking-widest text-indigo-600 hover:text-indigo-700 transition-colors px-4 py-2 bg-indigo-50 dark:bg-indigo-950/30 rounded-lg">
                                Configure Profile
                            </a>

                            @if($user->id !== auth()->id())
                                <button wire:click="confirmDelete({{ $user->id }})"
                                    class="p-2 text-red-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-950/30 rounded-lg transition-all"
                                    title="Revoke Credentials">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-24 text-center glass-card border-dashed">
                        <div class="flex flex-col items-center">
                            <div class="p-6 bg-gray-50 dark:bg-gray-800 rounded-full mb-6 text-2xl">👤</div>
                            <h3 class="text-xs font-black uppercase tracking-[0.2em] text-gray-400">Zero personnel localized
                            </h3>
                            <p class="text-[10px] text-gray-500 mt-2 font-medium">Verify your synchronization or search
                                parameters</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>

<!-- Delete Confirmation Modal -->
@if($showDeleteModal)
    <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white dark:bg-gray-800 rounded-3xl p-8 max-w-sm w-full shadow-2xl scale-in transform transition-all">
            <div
                class="w-16 h-16 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-6">
                🚨
            </div>
            <h3 class="text-2xl font-black text-gray-900 dark:text-gray-100 mb-2 text-center">Revoke Access?</h3>
            <p class="text-sm text-gray-500 text-center mb-8 leading-relaxed font-medium">This will permanently remove
                the user from the system. They will no longer be able to submit or manage data.</p>
            <div class="grid grid-cols-2 gap-4">
                <button wire:click="$set('showDeleteModal', false)"
                    class="px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-2xl font-black text-xs transition active:scale-95">Cancel</button>
                <button wire:click="deleteUser"
                    class="px-4 py-3 bg-red-600 hover:bg-red-700 text-white rounded-2xl font-black text-xs transition active:scale-95">Yes,
                    Remove</button>
            </div>
        </div>
    </div>
@endif
</div>