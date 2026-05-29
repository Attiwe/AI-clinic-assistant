<?php

namespace App\Events;

use App\Models\Prescription;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PrescriptionSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $id;

    public $medication_name;

    public $dosage;

    public $frequency;

    public $patient_name;

    public $patient_phone;

    public $doctor_name;

    public $prescription_date;

    public $pharmacy_id;

    /**
     * Create a new event instance.
     */
    public function __construct(Prescription $prescription, int $pharmacyId)
    {
        $this->id = $prescription->id;
        $this->medication_name = $prescription->medication_name;
        $this->dosage = $prescription->dosage;
        $this->frequency = $prescription->frequency;
        $this->patient_name = $prescription->patient->name;
        $this->patient_phone = $prescription->patient->phone;
        $this->doctor_name = $prescription->doctor->name;
        $this->prescription_date = $prescription->prescription_date->format('Y-m-d');
        $this->pharmacy_id = $pharmacyId;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('pharmacy.'.$this->pharmacy_id),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'prescription.sent';
    }
}
