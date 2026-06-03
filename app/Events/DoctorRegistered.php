<?php

namespace App\Events;

use App\Models\Doctor;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DoctorRegistered
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Doctor $doctor) {}
}
