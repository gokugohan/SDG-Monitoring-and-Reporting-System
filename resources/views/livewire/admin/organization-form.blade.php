<div class="py-12 px-6 lg:px-10">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('admin.organizations.index') }}" wire:navigate
                class="text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition inline-flex items-center gap-1.5 mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Organizations
            </a>
            <h2 class="text-xl font-semibold text-gray-950 dark:text-white">
                {{ $isEdit ? 'Edit' : 'Create' }} Organization
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Manage organization profile and contact information.
            </p>
        </div>

        <form wire:submit.prevent="save" class="space-y-8">
            <!-- Details Section -->
            <div class="glass-card p-8">
                <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-6">
                    <h3 class="text-sm font-medium text-gray-950 dark:text-white">Details</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Name -->
                    <div class="md:col-span-2 space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Name</label>
                        <input type="text" wire:model="name"
                            placeholder="Organization name"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                        @error('name') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Type -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Type</label>
                        <select wire:model="type"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                            <option value="Government">Government / Ministry</option>
                            <option value="International Organization">International Organization</option>
                            <option value="NGO">Non-Governmental (NGO)</option>
                            <option value="Private Sector">Private Sector Entity</option>
                            <option value="Academic">Academic/Research</option>
                        </select>
                        @error('type') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Contact Section -->
            <div class="glass-card p-8">
                <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-6">
                    <h3 class="text-sm font-medium text-gray-950 dark:text-white">Contact</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Email -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <input type="email" wire:model="email" placeholder="official@domain.ext"
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                        @error('email') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Phone</label>
                        <input type="text" wire:model="phone" placeholder="+670..."
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                        @error('phone') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Website -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Website</label>
                        <input type="text" wire:model="website" placeholder="https://..."
                            class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
                        @error('website') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Address -->
                <div class="space-y-1.5 mt-6">
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Address</label>
                    <textarea wire:model="address" rows="3" placeholder="Physical address..."
                        class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 p-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition"></textarea>
                    @error('address') <span class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="flex items-center justify-end gap-3 pt-6">
                <a href="{{ route('admin.organizations.index') }}" wire:navigate
                    class="rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 transition">Cancel</a>
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition">
                    {{ $isEdit ? 'Save' : 'Create' }}
                </button>
            </div>
        </form>
    </div>
</div>