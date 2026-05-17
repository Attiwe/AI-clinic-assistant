<?php

namespace App\Notifications\Channels;

use App\Models\DoctorNotification;
use Illuminate\Notifications\Notification;

class DoctorDatabaseChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        $data = $notification->toDatabase($notifiable);

        DoctorNotification::create([
            'doctor_id' => $notifiable->id,
            'type' => get_class($notification),
            'title' => $data['title'],
            'body' => $data['body'],
            'priority' => $data['priority'] ?? 'normal',
            'data' => $data['data'] ?? [],
        ]);
    }
}
