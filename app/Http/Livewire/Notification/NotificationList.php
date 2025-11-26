<?php

namespace App\Http\Livewire\Notification;

use Livewire\Component;
use App\Models\Notification;

class NotificationList extends Component
{
    public function markAsReadAndRedirect($notificationId)
    {
        $notification = Notification::findOrFail($notificationId);
        $notification->update(['is_read' => true]);

        return redirect()->route('application.versions.view', ['application' => $notification->application_id]);
    }

    public function toggleReadStatus($notificationId)
    {
        $notification = Notification::findOrFail($notificationId);
        $notification->update(['is_read' => !$notification->is_read]);
    }

    public function clearAllNotifications()
    {
        Notification::where('user_id', auth()->id())->delete();
    }

    public function render()
    {
        $notifications = Notification::where('user_id', auth()->id())->latest()->get();

        return view('livewire.notification.notification-list', [
            'notifications' => $notifications,
        ]);
    }
}
