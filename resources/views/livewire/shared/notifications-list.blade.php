<div class="py-12 px-6 lg:px-10">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight">
                    All <span class="text-indigo-600">Notifications</span>
                </h2>
                <p class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 mt-2">
                    {{ $unreadCount }} unread
                </p>
            </div>
            @if($unreadCount > 0)
                <button wire:click="markAllAsRead"
                    class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-700 transition-all">
                    Mark All Read
                </button>
            @endif
        </div>

        <!-- Filter Tabs -->
        <div class="flex gap-2 mb-8">
            @foreach(['all' => 'All', 'unread' => 'Unread', 'read' => 'Read'] as $key => $label)
                <button wire:click="$set('filter', '{{ $key }}')"
                    class="px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all
                        {{ $filter === $key ? 'bg-indigo-600 text-white shadow-lg' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <!-- Notifications -->
        <div class="space-y-3">
            @forelse($notifications as $notification)
                <div class="glass-card p-5 flex items-start gap-4 {{ $notification->read_at ? 'opacity-60' : '' }}">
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
                    <span class="text-xl">{{ $icon }}</span>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-700 dark:text-gray-300">
                            {{ $notification->data['message'] ?? 'Notification' }}
                        </p>
                        @if(isset($notification->data['rejection_reason']))
                            <p class="text-xs text-red-500 mt-1">Reason: {{ $notification->data['rejection_reason'] }}</p>
                        @endif
                        <p class="text-[10px] text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    @if(!$notification->read_at)
                        <button wire:click="markAsRead('{{ $notification->id }}')"
                            class="px-3 py-1 bg-gray-100 text-gray-500 rounded-lg text-[9px] font-black uppercase hover:bg-gray-200 transition-all">
                            Mark Read
                        </button>
                    @endif
                </div>
            @empty
                <div class="text-center py-12 text-gray-400 font-bold">No notifications found.</div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    </div>
</div>
