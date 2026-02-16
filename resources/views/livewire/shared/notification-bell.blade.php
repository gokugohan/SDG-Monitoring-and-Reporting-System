<div class="relative" x-data="{ open: false }" @click.away="open = false">
    <!-- Bell Button -->
    <button @click="open = !open" class="relative p-2 text-gray-400 hover:text-gray-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        @if($unreadCount > 0)
            <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-red-500 text-white text-[8px] font-black rounded-full flex items-center justify-center">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown -->
    <div x-show="open" x-transition
        class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-gray-800 z-50 overflow-hidden">
        <!-- Header -->
        <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
            <h3 class="text-xs font-black uppercase tracking-widest text-gray-900 dark:text-gray-100">Notifications</h3>
            @if($unreadCount > 0)
                <button wire:click="markAllAsRead" class="text-[9px] font-bold text-indigo-600 hover:text-indigo-800 uppercase tracking-widest">
                    Mark all read
                </button>
            @endif
        </div>

        <!-- Notification List -->
        <div class="max-h-80 overflow-y-auto no-scrollbar">
            @forelse($notifications as $notification)
                <div class="px-4 py-3 border-b border-gray-50 dark:border-gray-800 hover:bg-gray-50/50 dark:hover:bg-gray-800/50 transition-colors
                    {{ $notification->read_at ? 'opacity-60' : '' }}">
                    <div class="flex items-start gap-3">
                        <!-- Icon -->
                        <div class="mt-0.5">
                            @php
                                $type = $notification->data['type'] ?? '';
                                $icon = match($type) {
                                    'data_submitted' => '📥',
                                    'data_approved' => '✅',
                                    'data_rejected' => '❌',
                                    'missing_data_reminder' => '⚠️',
                                    default => '🔔',
                                };
                            @endphp
                            <span class="text-sm">{{ $icon }}</span>
                        </div>
                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <p class="text-[11px] font-bold text-gray-700 dark:text-gray-300 leading-relaxed">
                                {{ $notification->data['message'] ?? 'New notification' }}
                            </p>
                            <p class="text-[9px] text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                        <!-- Mark as read -->
                        @if(!$notification->read_at)
                            <button wire:click="markAsRead('{{ $notification->id }}')" class="mt-1">
                                <span class="w-2 h-2 bg-indigo-500 rounded-full block"></span>
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center text-sm text-gray-400 font-bold">
                    No notifications yet.
                </div>
            @endforelse
        </div>

        <!-- Footer -->
        <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-800">
            <a href="{{ route('notifications') }}" wire:navigate
                class="text-[10px] font-black text-indigo-600 hover:text-indigo-800 uppercase tracking-widest">
                View All Notifications
            </a>
        </div>
    </div>
</div>
