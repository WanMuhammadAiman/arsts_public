<?php

namespace App\Http\Livewire\Notification;

use Livewire\Component;
use App\Models\Notification;

class NotificationToast extends Component
{
    public function render()
    {
        $newNotifications = Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->where('is_announced', false)
            ->get();

        if ($newNotifications->count() > 0) {
            foreach ($newNotifications as $notification) {
                $notification->is_announced = true;
                $notification->save();
            }

            $this->dispatch('new-notification');
        }

        return view('livewire.notification.notification-toast');
    }
}
