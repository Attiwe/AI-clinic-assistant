<?php

namespace App\Events;

use App\Models\MedicalRequest;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MedicalRequestCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $id;

    public $patient_name;

    public $patient_phone;

    public $doctor_name;

    public $title;

    public $request_type;

    public $priority;

    public $created_at;

    public $service_provider_id;

    /**
     * Create a new event instance.
     */
    public function __construct(MedicalRequest $medicalRequest)
    {
        $this->id = $medicalRequest->id;
        $this->patient_name = $medicalRequest->patient->name;
        $this->patient_phone = $medicalRequest->patient->phone;
        $this->doctor_name = $medicalRequest->doctor->name;
        $this->title = $medicalRequest->title;
        $this->request_type = $medicalRequest->request_type;
        $this->priority = $medicalRequest->priority->value;
        $this->created_at = $medicalRequest->created_at->format('Y-m-d H:i');
        $this->service_provider_id = $medicalRequest->service_provider_id;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('service-provider.'.$this->service_provider_id),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'medical-request.created';
    }
}
