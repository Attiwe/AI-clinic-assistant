<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

use App\Notifications\Channels\DoctorDatabaseChannel;

class DoctorAlertNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected string $title,
        protected string $body,
        protected string $priority = 'normal',
        protected array $data = []
    ) {}

    public function via(object $notifiable): array
    {
        return [DoctorDatabaseChannel::class];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'priority' => $this->priority,
            'data' => $this->data,
        ];
    }

    // In a real app, you could also add 'mail' or 'slack' channels here
}
