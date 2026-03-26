<?php

namespace App\Livewire\Partials;

use Livewire\Component;

class NotificationBell extends Component
{
    public function markAllRead(): void
    {
        request()->user()->unreadNotifications->markAsRead();
    }

    public function markRead(string $id): void
    {
        request()->user()->notifications()->where('id', $id)->update(['read_at' => now()]);
    }

    public function render()
    {
        $notifications = request()->user()->notifications()->latest()->limit(10)->get();
        $unreadCount   = request()->user()->unreadNotifications()->count();

        return view('livewire.partials.notification-bell', compact('notifications', 'unreadCount'));
    }
}
