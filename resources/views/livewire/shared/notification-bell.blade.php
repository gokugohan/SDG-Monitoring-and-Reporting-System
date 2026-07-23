<div class="relative" x-data="{ open: false }" @click.away="open = false">
    <!-- Bell Button -->
    <button @click="open = !open" type="button" class="relative flex h-10 w-10 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-200 transition-colors cursor-pointer" aria-label="{{ __('Notifications') }}">
        <svg class="w-5 h-5" viewBox="0 0 20 20">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.75 2.29248C10.75 1.87827 10.4143 1.54248 10 1.54248C9.58583 1.54248 9.25004 1.87827 9.25004 2.29248V2.83613C6.08266 3.20733 3.62504 5.9004 3.62504 9.16748V14.4591H3.33337C2.91916 14.4591 2.58337 14.7949 2.58337 15.2091C2.58337 15.6234 2.91916 15.9591 3.33337 15.9591H4.37504H15.625H16.6667C17.0809 15.9591 17.4167 15.6234 17.4167 15.2091C17.4167 14.7949 17.0809 14.4591 16.6667 14.4591H16.375V9.16748C16.375 5.9004 13.9174 3.20733 10.75 2.83613V2.29248ZM14.875 14.4591V9.16748C14.875 6.47509 12.6924 4.29248 10 4.29248C7.30765 4.29248 5.12504 6.47509 5.12504 9.16748V14.4591H14.875ZM8.00004 17.7085C8.00004 18.1228 8.33583 18.4585 8.75004 18.4585H11.25C11.6643 18.4585 12 18.1228 12 17.7085C12 17.2943 11.6643 16.9585 11.25 16.9585H8.75004C8.33583 16.9585 8.00004 17.2943 8.00004 17.7085Z" fill="currentColor"/>
        </svg>
        @if($unreadCount > 0)
            <span class="absolute top-1 right-1 w-4 h-4 bg-error-500 text-white text-[10px] font-semibold rounded-full flex items-center justify-center ring-2 ring-white dark:ring-gray-900">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown -->
    <div x-show="open" x-cloak x-transition
        class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-900 rounded-xl shadow-lg border border-gray-200 dark:border-gray-800 z-50 overflow-hidden">
        <!-- Header -->
        <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('Notifications') }}</h3>
            @if($unreadCount > 0)
                <button wire:click="markAllAsRead" type="button" class="text-xs font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400 transition-colors cursor-pointer">
                    {{ __('Mark all read') }}
                </button>
            @endif
        </div>

        <!-- Notification List -->
        <div class="max-h-80 overflow-y-auto no-scrollbar">
            @forelse($notifications as $notification)
                <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors
                    {{ $notification->read_at ? 'opacity-60' : '' }}">
                    <div class="flex items-start gap-3">
                        <!-- Icon -->
                        <div class="mt-0.5">
                            @php
                                $type = $notification->data['type'] ?? '';
                                $colorClass = match($type) {
                                    'data_submitted' => 'bg-blue-light-500',
                                    'data_approved' => 'bg-success-500',
                                    'data_rejected' => 'bg-error-500',
                                    'missing_data_reminder' => 'bg-warning-500',
                                    default => 'bg-gray-400',
                                };
                            @endphp
                            <span class="w-2 h-2 rounded-full {{ $colorClass }}"></span>
                        </div>
                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-300 leading-relaxed">
                                {{ $notification->data['message'] ?? __('New notification') }}
                            </p>
                            <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                        <!-- Mark as read -->
                        @if(!$notification->read_at)
                            <button wire:click="markAsRead('{{ $notification->id }}')" type="button" class="mt-1 cursor-pointer" aria-label="{{ __('Mark as read') }}">
                                <span class="w-2 h-2 bg-brand-500 rounded-full block"></span>
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center text-sm text-gray-400">
                    {{ __('No notifications yet.') }}
                </div>
            @endforelse
        </div>

        <!-- Footer -->
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-800">
            <a href="{{ route('notifications') }}" wire:navigate
                class="text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400 transition-colors cursor-pointer">
                {{ __('View all notifications') }}
            </a>
        </div>
    </div>
</div>
