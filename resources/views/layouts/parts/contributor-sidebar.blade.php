<aside class="w-64 bg-indigo-900 text-white flex flex-col z-40">
    <div class="h-16 flex items-center px-8 border-b border-indigo-800">
        <span class="text-lg font-black tracking-tighter uppercase">SDG <span
                class="text-emerald-400">Contributor</span></span>
    </div>

    <div class="flex-1 overflow-y-auto py-8 px-4 space-y-8 no-scrollbar">
        <!-- Reporting Section -->
        <div>
            <h3 class="px-4 text-[10px] font-black uppercase text-indigo-300 tracking-widest mb-4">Reporting Suite</h3>
            <nav class="space-y-1">
                <x-dashboard-nav-link :href="route('contributor.dashboard')"
                    :active="request()->routeIs('contributor.dashboard')">
                    <x-slot name="icon">🏠</x-slot>
                    My Overview
                </x-dashboard-nav-link>
                <x-dashboard-nav-link :href="route('contributor.data-entry')"
                    :active="request()->routeIs('contributor.data-entry')">
                    <x-slot name="icon">📝</x-slot>
                    Data Entry
                </x-dashboard-nav-link>
            </nav>
        </div>

        <!-- Help Section -->
        <div class="px-4">
            <div class="bg-white/5 rounded-2xl p-4 border border-white/10">
                <span class="text-[10px] font-black uppercase text-indigo-300 block mb-2">Support</span>
                <p class="text-[11px] text-indigo-100 leading-relaxed font-medium">Need indicator re-assignment? Contact
                    the National Statistics Bureau.</p>
            </div>
        </div>
    </div>

    <div class="p-6 border-t border-indigo-800">
        <div class="text-[9px] font-black uppercase text-indigo-400 tracking-widest mb-2">Organization</div>
        <div class="text-xs font-black text-white truncate">{{ Auth::user()->organization->name ?? 'External Agency' }}
        </div>
    </div>
</aside>