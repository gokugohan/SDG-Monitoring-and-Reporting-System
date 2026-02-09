<aside class="w-64 bg-gray-900 text-white flex flex-col z-40">
    <div class="h-16 flex items-center px-8 border-b border-gray-800">
        <span class="text-lg font-black tracking-tighter uppercase">SDG <span
                class="text-indigo-500">Admin</span></span>
    </div>

    <div class="flex-1 overflow-y-auto py-8 px-4 space-y-8 no-scrollbar">
        <!-- Data Management Section -->
        <div>
            <h3 class="px-4 text-[10px] font-black uppercase text-gray-500 tracking-widest mb-4 italic">Data Management
                Suite</h3>
            <nav class="space-y-1">
                <x-dashboard-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    <x-slot name="icon">📊</x-slot>
                    Executive Dashboard
                </x-dashboard-nav-link>
                <x-dashboard-nav-link :href="route('admin.sdgs.index')" :active="request()->routeIs('admin.sdgs.*')">
                    <x-slot name="icon">🎯</x-slot>
                    SDG Registry
                </x-dashboard-nav-link>
                <x-dashboard-nav-link :href="route('admin.indicators.index')"
                    :active="request()->routeIs('admin.indicators.*')">
                    <x-slot name="icon">📈</x-slot>
                    Indicator Registry
                </x-dashboard-nav-link>
            </nav>
        </div>

        <!-- Infrastructure & Institutional Support -->
        <div>
            <h3 class="px-4 text-[10px] font-black uppercase text-gray-500 tracking-widest mb-4 italic">Institutional
                Registry</h3>
            <nav class="space-y-1">
                <x-dashboard-nav-link :href="route('admin.organizations.index')"
                    :active="request()->routeIs('admin.organizations.*')">
                    <x-slot name="icon">🏢</x-slot>
                    Organization Central
                </x-dashboard-nav-link>
                <x-dashboard-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    <x-slot name="icon">👥</x-slot>
                    User Directory
                </x-dashboard-nav-link>
                <x-dashboard-nav-link :href="route('admin.indicator-categories.index')"
                    :active="request()->routeIs('admin.indicator-categories.*')">
                    <x-slot name="icon">📁</x-slot>
                    Category Registry
                </x-dashboard-nav-link>
                <x-dashboard-nav-link :href="route('admin.indicator-statuses.index')"
                    :active="request()->routeIs('admin.indicator-statuses.*')">
                    <x-slot name="icon">🔄</x-slot>
                    Lifecycle States
                </x-dashboard-nav-link>
                <x-dashboard-nav-link :href="route('admin.municipalities.index')"
                    :active="request()->routeIs('admin.municipalities.*')">
                    <x-slot name="icon">🗺️</x-slot>
                    Spatial Domain
                </x-dashboard-nav-link>
                <x-dashboard-nav-link :href="route('admin.indicator-data-sources.index')"
                    :active="request()->routeIs('admin.indicator-data-sources.*')">
                    <x-slot name="icon">🤝</x-slot>
                    Institutional Custody
                </x-dashboard-nav-link>
            </nav>
        </div>
    </div>

    <div class="p-4 border-t border-gray-800">
        <div class="bg-indigo-600/10 border border-indigo-500/20 rounded-2xl p-4">
            <p class="text-[10px] font-bold text-indigo-400 uppercase leading-relaxed text-center italic">
                System Administrator Node
            </p>
        </div>
    </div>
</aside>