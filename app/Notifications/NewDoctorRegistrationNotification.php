<?php

namespace App\Notifications;

use App\Models\Doctor;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewDoctorRegistrationNotification extends Notification
{
    use Queueable;

    public function __construct(public Doctor $doctor) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'doctor_id' => $this->doctor->id,
            'doctor_name' => $this->doctor->name,
            'doctor_email' => $this->doctor->email,
            'doctor_specialty' => $this->doctor->specialty,
            'clinic_name' => $this->doctor->clinic_name,
            'registered_at' => $this->doctor->created_at->toISOString(),
        ];
    }
}
