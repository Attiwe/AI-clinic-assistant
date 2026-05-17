<?php

namespace App\Events;

use App\Models\Patient;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PatientFlagged
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Patient $patient)
    {
    }
}
