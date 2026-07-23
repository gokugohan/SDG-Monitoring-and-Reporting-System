<div>
    <div>
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-xl font-semibold text-gray-900 dark:text-white">
                    {{ __('Notifications') }}
                </h1>
                <p class="text-sm text-gray-400 mt-1">
                    {{ $unreadCount }} {{ __('unread') }}
                </p>
            </div>
            @if($unreadCount > 0)
                <button wire:click="markAllAsRead" type="button"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-brand-500 px-3 py-2 text-sm font-medium text-white hover:bg-brand-600 transition-colors">
                    {{ __('Mark all read') }}
                </button>
            @endif
        </div>

        <!-- Filter Tabs -->
        <div class="flex gap-2 mb-6">
            @foreach(['all' => __('All'), 'unread' => __('Unread'), 'read' => __('Read')] as $key => $label)
                <button wire:click="$set('filter', '{{ $key }}')" type="button"
                    class="cursor-pointer rounded-lg px-4 py-2 text-sm font-medium transition-colors
                        {{ $filter === $key ? 'bg-brand-500 text-white' : 'bg-white dark:bg-white/5 text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-white/10' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <!-- Notifications -->
        <div class="space-y-2">
            @forelse($notifications as $notification)
                <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 p-4 flex items-start gap-3 {{ $notification->read_at ? 'opacity-60' : '' }}">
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
                    <span class="w-2 h-2 rounded-full mt-1.5 shrink-0 {{ $colorClass }}"></span>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ $notification->data['message'] ?? __('Notification') }}
                        </p>
                        @if(isset($notification->data['rejection_reason']))
                            <p class="text-xs text-error-600 dark:text-error-400 mt-1">{{ __('Reason:') }} {{ $notification->data['rejection_reason'] }}</p>
                        @endif
                        <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    @if(!$notification->read_at)
                        <button wire:click="markAsRead('{{ $notification->id }}')" type="button"
                            class="shrink-0 cursor-pointer px-3 py-1.5 bg-gray-100 dark:bg-white/5 text-gray-600 dark:text-gray-300 rounded-lg text-xs font-medium hover:bg-gray-200 dark:hover:bg-white/10 transition-colors">
                            {{ __('Mark read') }}
                        </button>
                    @endif
                </div>
            @empty
                <div class="text-center py-12 text-sm text-gray-400">{{ __('No notifications found.') }}</div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    </div>
</div>
