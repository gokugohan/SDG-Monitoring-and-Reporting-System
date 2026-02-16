<?php

namespace App\Livewire\Shared;

use Livewire\Component;
use Livewire\WithPagination;

class NotificationsList extends Component
{
    use WithPagination;

    public $filter = 'all';

    public function markAsRead(string $id): void
    {
        auth()->user()->notifications()->where('id', $id)->first()?->markAsRead();
    }

    public function markAllAsRead(): void
    {
        auth()->user()->unreadNotifications->markAsRead();
    }

    public function render()
    {
        $user = auth()->user();

        $query = $user->notifications();
        if ($this->filter === 'unread') {
            $query = $user->unreadNotifications();
        } elseif ($this->filter === 'read') {
            $query = $user->readNotifications();
        }

        return view('livewire.shared.notifications-list', [
            'notifications' => $query->latest()->paginate(20),
            'unreadCount' => $user->unreadNotifications()->count(),
        ])->layout('layouts.dashboard');
    }
}
