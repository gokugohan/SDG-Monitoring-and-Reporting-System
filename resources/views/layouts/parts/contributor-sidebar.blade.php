<aside class="w-60 bg-gray-900 text-white flex flex-col z-40">
    <div class="h-14 flex items-center px-6 border-b border-gray-800">
        <span class="text-base font-semibold tracking-tight">SDG <span class="text-emerald-400">Contributor</span></span>
    </div>

    <div class="flex-1 overflow-y-auto py-6 px-3 space-y-6 no-scrollbar">
        <!-- Reporting -->
        <div>
            <h3 class="px-3 text-xs font-medium text-gray-500 uppercase mb-2">Reporting</h3>
            <nav class="space-y-0.5">
                <x-dashboard-nav-link :href="route('contributor.dashboard')" :active="request()->routeIs('contributor.dashboard')">
                    <x-slot name="icon"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg></x-slot>
                    My Overview
                </x-dashboard-nav-link>
                <x-dashboard-nav-link :href="route('contributor.data-entry')" :active="request()->routeIs('contributor.data-entry')">
                    <x-slot name="icon"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg></x-slot>
                    Data Entry
                </x-dashboard-nav-link>
                <x-dashboard-nav-link :href="route('contributor.submissions')" :active="request()->routeIs('contributor.submissions')">
                    <x-slot name="icon"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25"/></svg></x-slot>
                    Submissions
                </x-dashboard-nav-link>
            </nav>
        </div>

        <!-- Help -->
        <div class="px-3">
            <div class="bg-gray-800 rounded-lg p-3">
                <p class="text-xs font-medium text-gray-400 mb-1">Support</p>
                <p class="text-xs text-gray-500 leading-relaxed">Need indicator re-assignment? Contact the National Statistics Bureau.</p>
            </div>
        </div>
    </div>

    <div class="p-4 border-t border-gray-800">
        <div class="text-xs text-gray-500 mb-1">Organization</div>
        <div class="text-sm font-medium text-white truncate">{{ Auth::user()->organization->name ?? 'External Agency' }}</div>
    </div>
</aside>
