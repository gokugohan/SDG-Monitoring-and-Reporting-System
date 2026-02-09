<div class="py-12 px-6 lg:px-10">
    <div class="max-w-4xl mx-auto">
        <div class="mb-10 animate-in fade-in slide-in-from-top-4 duration-700">
            <a href="{{ route('admin.users.index') }}" wire:navigate
                class="inline-flex items-center text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-indigo-600 transition-all mb-4">
                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Personnel
            </a>
            <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight">
                {{ $isEdit ? 'Update' : 'Authorize' }} <span class="text-indigo-600">User Registry</span>
            </h2>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                System Credentials & Security Clearance Registry
            </p>
        </div>

        <form wire:submit.prevent="save" class="space-y-8">
            <!-- Profile Identification Section -->
            <div
                class="glass-card p-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-100 fill-mode-both border-indigo-50/50 dark:border-gray-800/50">
                <div class="flex items-center gap-3 mb-8 border-b border-gray-100 dark:border-gray-800 pb-4">
                    <div class="p-2 bg-indigo-50 dark:bg-indigo-950/30 rounded-lg text-indigo-600 dark:text-indigo-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-900 dark:text-gray-100">Identity
                        Profile</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Name -->
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Legal
                            Nomenclature</label>
                        <input type="text" wire:model="name" placeholder="Full name of staff member"
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                        @error('name') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Synchronized
                            Email address</label>
                        <input type="email" wire:model="email" placeholder="official@domain.gov"
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all {{ $isEdit ? 'opacity-50 grayscale pointer-events-none' : '' }}">
                        @error('email') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Access Privileges Section -->
            <div
                class="glass-card p-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-200 fill-mode-both border-amber-50/50 dark:border-gray-800/50">
                <div class="flex items-center gap-3 mb-8 border-b border-gray-100 dark:border-gray-800 pb-4">
                    <div class="p-2 bg-amber-50 dark:bg-amber-950/30 rounded-lg text-amber-600 dark:text-amber-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-900 dark:text-gray-100">Access
                        Privileges</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Role -->
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Security
                            Classification</label>
                        <select wire:model="role"
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-black focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="viewer">Public Viewer (Standard Access)</option>
                            <option value="contributor">Strategic Contributor (Data Input)</option>
                            <option value="admin">System Administrator (Full Authority)</option>
                        </select>
                        @error('role') <span class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Organization -->
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Institutional
                            Affiliation</label>
                        <select wire:model="organization_id"
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="">External / Independent Consultant</option>
                            @foreach($organizations as $org)
                                <option value="{{ $org->id }}">{{ $org->name }}</option>
                            @endforeach
                        </select>
                        @error('organization_id') <span
                        class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Security Credentials Section -->
            <div
                class="glass-card p-8 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-300 fill-mode-both border-red-50/50 dark:border-gray-800/50">
                <div class="flex items-center gap-3 mb-8 border-b border-gray-100 dark:border-gray-800 pb-4">
                    <div class="p-2 bg-red-50 dark:bg-red-950/30 rounded-lg text-red-600 dark:text-red-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-900 dark:text-gray-100">
                        {{ $isEdit ? 'Re-authorize' : 'Verify' }} Credentials
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">{{ $isEdit ? 'Change System Password' : 'Primary Access Key' }}</label>
                        <input type="password" wire:model="password" placeholder="Complex alphanumeric string"
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                        @if($isEdit)
                            <span class="text-[9px] text-gray-400 font-bold mt-1.5 inline-block opacity-70 italic">* Remain
                                blank to retain existing cryptographic hash</span>
                        @endif
                        @error('password') <span
                        class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Confirm
                            Access Key</label>
                        <input type="password" wire:model="password_confirmation" placeholder="Verify credential input"
                            class="w-full h-12 bg-white/50 dark:bg-gray-900/50 border-gray-100 dark:border-gray-800 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div
                class="flex items-center justify-between gap-4 pt-8 animate-in fade-in slide-in-from-bottom-4 duration-700 delay-400 fill-mode-both">
                <p
                    class="text-[10px] font-bold text-gray-400 uppercase tracking-widest max-w-xs leading-relaxed italic opacity-60">
                    System access implies adherence to data governance policies and institutional security protocols.
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('admin.users.index') }}" wire:navigate
                        class="px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">Cancel</a>
                    <button type="submit"
                        class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-indigo-500/20 transition-all hover:scale-105 active:scale-95">
                        {{ $isEdit ? 'Authorize Updates' : 'Commit Credentials' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>