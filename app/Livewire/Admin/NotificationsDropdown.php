<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Notification;

class NotificationsDropdown extends Component
{
    public $notifications = [];
    public $unreadCount = 0;
    
    public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        $userId = auth()->id();
        
        // Get UNREAD notifications for current admin user only
        $this->notifications = Notification::query()
            ->where('user_id', $userId)
            ->where('is_read', false)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->toArray();
        
        // Count unread notifications for current user only
        $this->unreadCount = Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    public function markAllRead()
    {
        $userId = auth()->id();
        Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
        $this->loadNotifications();
    }

    public function markAsRead($notificationId)
    {
        $notification = Notification::find($notificationId);
        if ($notification) {
            $notification->markAsRead();
        }
        $this->loadNotifications();
    }

    public function deleteNotification($notificationId)
    {
        Notification::find($notificationId)?->delete();
        $this->loadNotifications();
    }

    public function render()
    {
        return view('livewire.admin.notifications-dropdown');
    }
}
