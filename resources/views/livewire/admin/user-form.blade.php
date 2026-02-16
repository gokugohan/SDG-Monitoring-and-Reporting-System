<div class="py-12 px-6 lg:px-10">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('admin.users.index') }}" wire:navigate
                class="text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition inline-flex items-center gap-1.5 mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Users
            </a>
            <h2 class="text-xl font-semibold text-gray-950 dark:text-white">
                {{ $isEdit ? 'Edit' : 'Create' }} User
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Manage user profile, role, and credentials.
            </p>
        </div>

        <form wire:submit.prevent="save" class="space-y-8">
            <!-- Profile Section -->
            <div class="glass-card p-8">
                <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-6">
                    <h3 class="text-sm font-medium text-gray-950 dark:text-white">Profile</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Name</label>
                        <input type="text" wire:model="name" placeholder="Full name"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                        @error('name') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <input type="email" wire:model="email" placeholder="user@domain.com"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition {{ $isEdit ? 'opacity-50 grayscale pointer-events-none' : '' }}">
                        @error('email') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Access Section -->
            <div class="glass-card p-8">
                <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-6">
                    <h3 class="text-sm font-medium text-gray-950 dark:text-white">Access</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Role -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Role</label>
                        <select wire:model="role"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                            <option value="viewer">Viewer</option>
                            <option value="contributor">Contributor</option>
                            <option value="admin">Administrator</option>
                        </select>
                        @error('role') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Organization -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Organization</label>
                        <select wire:model="organization_id"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                            <option value="">None</option>
                            @foreach($organizations as $org)
                                <option value="{{ $org->id }}">{{ $org->name }}</option>
                            @endforeach
                        </select>
                        @error('organization_id') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Password Section -->
            <div class="glass-card p-8">
                <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-6">
                    <h3 class="text-sm font-medium text-gray-950 dark:text-white">Password</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">{{ $isEdit ? 'New Password' : 'Password' }}</label>
                        <input type="password" wire:model="password" placeholder="Enter password"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                        @if($isEdit)
                            <span class="text-xs text-gray-400 mt-1 inline-block">Leave blank to keep current password</span>
                        @endif
                        @error('password') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Confirm Password</label>
                        <input type="password" wire:model="password_confirmation" placeholder="Confirm password"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="flex items-center justify-end gap-3 pt-6">
                <a href="{{ route('admin.users.index') }}" wire:navigate
                    class="rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 transition">Cancel</a>
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition">
                    {{ $isEdit ? 'Save' : 'Create' }}
                </button>
            </div>
        </form>
    </div>
</div>