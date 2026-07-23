<div>
    <div>
        <div>
            <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-950 dark:text-white">
                        Users
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Manage user accounts and access roles
                    </p>
                </div>
                <a href="{{ route('console.users.create') }}" wire:navigate
                    class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-brand-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    Add User
                </a>
            </div>

            <!-- Filters -->
            <div class="glass-card mb-8 p-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-3 space-y-1">
                        <label class="text-xs font-medium text-gray-700 dark:text-gray-300">Search</label>
                        <div class="relative">
                            <input type="text" wire:model.live="search"
                                placeholder="Search by name or email..."
                                class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 pl-10 pr-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-medium text-gray-700 dark:text-gray-300">Role</label>
                        <select wire:model.live="filterRole"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                            <option value="">All Roles</option>
                            <option value="admin">Admin</option>
                            <option value="contributor">Contributor</option>
                            <option value="viewer">Viewer</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Sort -->
            <div class="mb-6 flex items-center gap-2">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Sort by:</span>
                @foreach(['name' => 'Name', 'email' => 'Email', 'role' => 'Role', 'created_at' => 'Joined'] as $field => $label)
                    <button wire:click="sortBy('{{ $field }}')" type="button"
                        class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-medium transition
                            {{ $sortField === $field ? 'bg-brand-50 dark:bg-brand-950/30 text-brand-700 dark:text-brand-400' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                        {{ $label }}
                        @if($sortField === $field)
                            <svg class="h-3 w-3 {{ $sortDirection === 'desc' ? 'rotate-180' : '' }} transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 01.7.29l3 3a1 1 0 01-1.4 1.42L10 5.42 7.7 7.7a1 1 0 01-1.4-1.42l3-3A1 1 0 0110 3z" clip-rule="evenodd" />
                            </svg>
                        @endif
                    </button>
                @endforeach
            </div>

            <!-- Flash Messages -->
            @foreach (['error', 'message'] as $type)
                @if (session()->has($type))
                    <div class="mb-6 rounded-lg border {{ $type === 'error' ? 'border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400' : 'border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400' }} px-4 py-3 text-sm">
                        {{ session($type) }}
                    </div>
                @endif
            @endforeach

            <!-- User Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($users as $user)
                    <div class="glass-card p-5 border-l-4 {{ $user->role === 'admin' ? 'border-l-red-500' : ($user->role === 'contributor' ? 'border-l-brand-600' : 'border-l-emerald-500') }}">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 flex items-center justify-center text-sm font-medium text-gray-500 dark:text-gray-400">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div class="flex flex-col">
                                    <a href="{{ route('console.users.show', $user->id) }}" wire:navigate
                                        class="text-sm font-medium text-gray-900 dark:text-gray-100 hover:text-brand-600 dark:hover:text-brand-400 transition">
                                        {{ $user->name }}
                                    </a>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $user->email }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $user->role === 'admin' ? 'bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400 ring-red-600/20' : ($user->role === 'contributor' ? 'bg-brand-50 dark:bg-brand-950/30 text-brand-700 dark:text-brand-400 ring-brand-600/20' : 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 ring-emerald-600/20') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                            @if($user->organization)
                                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium text-gray-600 dark:text-gray-400 ring-1 ring-inset ring-gray-200 dark:ring-gray-700">
                                    {{ $user->organization->name }}
                                </span>
                            @endif
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-gray-100 dark:border-gray-800">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('console.users.show', $user->id) }}" wire:navigate
                                    class="text-sm font-medium text-gray-600 hover:text-brand-600 dark:text-gray-400 dark:hover:text-brand-400 transition">
                                    View
                                </a>
                                <a href="{{ route('console.users.edit', $user->id) }}" wire:navigate
                                    class="text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300 transition">
                                    Edit
                                </a>
                            </div>

                            @if($user->id !== auth()->id())
                                <button wire:click="confirmDelete({{ $user->id }})"
                                    class="p-1.5 text-gray-400 hover:text-red-600 dark:hover:text-red-400 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition"
                                    title="Delete user">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full glass-card px-4 py-16 text-center text-sm text-gray-500 dark:text-gray-400">
                        No users found.
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $users->links() }}
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    @if($showDeleteModal)
        <div class="fixed inset-0 bg-gray-950/25 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-xl max-w-sm w-full">
                <div class="px-6 pt-6 pb-4">
                    <div class="w-12 h-12 bg-red-50 dark:bg-red-950/30 rounded-lg flex items-center justify-center text-red-600 mx-auto mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-1 text-center">Delete User?</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center leading-relaxed">
                        This will permanently remove the user from the system. They will no longer be able to submit or manage data.
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-3 px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 rounded-b-xl">
                    <button wire:click="$set('showDeleteModal', false)"
                        class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        Cancel
                    </button>
                    <button wire:click="deleteUser"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-sm font-medium text-white rounded-lg shadow-sm transition">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
