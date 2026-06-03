<?php

namespace App\Listeners;

use App\Events\DoctorRegistered;
use App\Models\Admin;
use App\Notifications\NewDoctorRegistrationNotification;

class NotifyAdminOfNewDoctor
{
    public function handle(DoctorRegistered $event): void
    {
        $admins = Admin::all();

        foreach ($admins as $admin) {
            $admin->notify(new NewDoctorRegistrationNotification($event->doctor));
        }
    }
}
