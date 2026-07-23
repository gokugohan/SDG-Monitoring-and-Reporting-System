<aside
    class="fixed inset-y-0 left-0 z-50 flex flex-col border-r border-gray-200 bg-white transition-all duration-300 ease-in-out dark:border-gray-800 dark:bg-gray-900"
    :class="[sidebarExpanded ? 'w-[290px]' : 'w-[90px]', mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0']">

    <div class="flex h-16 items-center gap-2.5 border-b border-gray-200 px-6 dark:border-gray-800" :class="!sidebarExpanded && 'lg:justify-center lg:px-0'">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-success-500">
            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
        </span>
        <span x-show="sidebarExpanded" class="whitespace-nowrap text-lg font-semibold tracking-tight text-gray-900 dark:text-white">SDG <span class="text-success-500">Contributor</span></span>
    </div>

    <div class="no-scrollbar flex-1 space-y-6 overflow-y-auto px-4 py-6">
        <!-- Reporting -->
        <div>
            <h2 class="mb-2 px-2 text-xs font-medium uppercase tracking-wide text-gray-400" :class="!sidebarExpanded && 'lg:text-center'">
                <span x-show="sidebarExpanded">Reporting</span>
                <span x-show="!sidebarExpanded" class="hidden lg:inline">&bull;&bull;&bull;</span>
            </h2>
            <nav class="space-y-1">
                <x-dashboard-nav-link :href="route('contributor.dashboard')" :active="request()->routeIs('contributor.dashboard')">
                    <x-slot name="icon"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V8.99998C3.25 10.2426 4.25736 11.25 5.5 11.25H9C10.2426 11.25 11.25 10.2426 11.25 8.99998V5.5C11.25 4.25736 10.2426 3.25 9 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H9C9.41421 4.75 9.75 5.08579 9.75 5.5V8.99998C9.75 9.41419 9.41421 9.74998 9 9.74998H5.5C5.08579 9.74998 4.75 9.41419 4.75 8.99998V5.5ZM5.5 12.75C4.25736 12.75 3.25 13.7574 3.25 15V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H9C10.2426 20.75 11.25 19.7427 11.25 18.5V15C11.25 13.7574 10.2426 12.75 9 12.75H5.5ZM4.75 15C4.75 14.5858 5.08579 14.25 5.5 14.25H9C9.41421 14.25 9.75 14.5858 9.75 15V18.5C9.75 18.9142 9.41421 19.25 9 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V15ZM12.75 5.5C12.75 4.25736 13.7574 3.25 15 3.25H18.5C19.7426 3.25 20.75 4.25736 20.75 5.5V8.99998C20.75 10.2426 19.7426 11.25 18.5 11.25H15C13.7574 11.25 12.75 10.2426 12.75 8.99998V5.5ZM15 4.75C14.5858 4.75 14.25 5.08579 14.25 5.5V8.99998C14.25 9.41419 14.5858 9.74998 15 9.74998H18.5C18.9142 9.74998 19.25 9.41419 19.25 8.99998V5.5C19.25 5.08579 18.9142 4.75 18.5 4.75H15ZM15 12.75C13.7574 12.75 12.75 13.7574 12.75 15V18.5C12.75 19.7426 13.7574 20.75 15 20.75H18.5C19.7426 20.75 20.75 19.7427 20.75 18.5V15C20.75 13.7574 19.7426 12.75 18.5 12.75H15ZM14.25 15C14.25 14.5858 14.5858 14.25 15 14.25H18.5C18.9142 14.25 19.25 14.5858 19.25 15V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H15C14.5858 19.25 14.25 18.9142 14.25 18.5V15Z" fill="currentColor"/></svg></x-slot>
                    My Overview
                </x-dashboard-nav-link>
                <x-dashboard-nav-link :href="route('contributor.data-entry')" :active="request()->routeIs('contributor.data-entry')">
                    <x-slot name="icon"><svg class="w-5 h-5" fill="none" viewBox="0 0 21 21"><path fill-rule="evenodd" clip-rule="evenodd" d="M17.0911 3.53206C16.2124 2.65338 14.7878 2.65338 13.9091 3.53206L5.6074 11.8337C5.29899 12.1421 5.08687 12.5335 4.99684 12.9603L4.26177 16.445C4.20943 16.6931 4.286 16.9508 4.46529 17.1301C4.64458 17.3094 4.90232 17.3859 5.15042 17.3336L8.63507 16.5985C9.06184 16.5085 9.45324 16.2964 9.76165 15.988L18.0633 7.68631C18.942 6.80763 18.942 5.38301 18.0633 4.50433L17.0911 3.53206ZM14.9697 4.59272C15.2626 4.29982 15.7375 4.29982 16.0304 4.59272L17.0027 5.56499C17.2956 5.85788 17.2956 6.33276 17.0027 6.62565L16.1043 7.52402L14.0714 5.49109L14.9697 4.59272ZM13.0107 6.55175L6.66806 12.8944C6.56526 12.9972 6.49455 13.1277 6.46454 13.2699L5.96704 15.6283L8.32547 15.1308C8.46772 15.1008 8.59819 15.0301 8.70099 14.9273L15.0436 8.58468L13.0107 6.55175Z" fill="currentColor"/></svg></x-slot>
                    Data Entry
                </x-dashboard-nav-link>
                <x-dashboard-nav-link :href="route('contributor.submissions')" :active="request()->routeIs('contributor.submissions')">
                    <x-slot name="icon"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M19.5 19.75C19.5 20.9926 18.4926 22 17.25 22H6.75C5.50736 22 4.5 20.9926 4.5 19.75V9.62105C4.5 9.02455 4.73686 8.45247 5.15851 8.03055L10.5262 2.65951C10.9482 2.23725 11.5207 2 12.1177 2H17.25C18.4926 2 19.5 3.00736 19.5 4.25V19.75ZM17.25 20.5C17.6642 20.5 18 20.1642 18 19.75V4.25C18 3.83579 17.6642 3.5 17.25 3.5H12.248L12.2509 7.49913C12.2518 8.7424 11.2442 9.75073 10.0009 9.75073H6V19.75C6 20.1642 6.33579 20.5 6.75 20.5H17.25ZM7.05913 8.25073L10.7488 4.55876L10.7509 7.5002C10.7512 7.91462 10.4153 8.25073 10.0009 8.25073H7.05913ZM8.25 14.5C8.25 14.0858 8.58579 13.75 9 13.75H15C15.4142 13.75 15.75 14.0858 15.75 14.5C15.75 14.9142 15.4142 15.25 15 15.25H9C8.58579 15.25 8.25 14.9142 8.25 14.5ZM8.25 17.5C8.25 17.0858 8.58579 16.75 9 16.75H12C12.4142 16.75 12.75 17.0858 12.75 17.5C12.75 17.9142 12.4142 18.25 12 18.25H9C8.58579 18.25 8.25 17.9142 8.25 17.5Z" fill="currentColor"/></svg></x-slot>
                    Submissions
                </x-dashboard-nav-link>
            </nav>
        </div>

        <!-- Help -->
        <div x-show="sidebarExpanded" class="px-2">
            <div class="rounded-lg bg-gray-50 p-3 dark:bg-white/5">
                <p class="mb-1 text-xs font-medium text-gray-600 dark:text-gray-300">Support</p>
                <p class="text-xs leading-relaxed text-gray-400">Need indicator re-assignment? Contact the National Statistics Bureau.</p>
            </div>
        </div>
    </div>

    <div x-show="sidebarExpanded" class="border-t border-gray-200 p-4 dark:border-gray-800">
        <div class="mb-1 text-xs text-gray-400">Organization</div>
        <div class="truncate text-sm font-medium text-gray-900 dark:text-white">{{ Auth::user()->organization->name ?? 'External Agency' }}</div>
    </div>
</aside>
