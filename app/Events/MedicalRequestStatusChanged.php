<?php

namespace App\Events;

use App\Models\MedicalRequest;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MedicalRequestStatusChanged implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $id;

    public $patient_name;

    public $title;

    public $status;

    public $status_label;

    public $status_color;

    public $status_icon;

    public $doctor_id;

    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct(MedicalRequest $medicalRequest, ?string $message = null)
    {
        $this->id = $medicalRequest->id;
        $this->patient_name = $medicalRequest->patient->name;
        $this->title = $medicalRequest->title;
        $this->status = $medicalRequest->status->value;
        $this->status_label = $medicalRequest->status->label();
        $this->status_color = $medicalRequest->status->color();
        $this->status_icon = $medicalRequest->status->icon();
        $this->doctor_id = $medicalRequest->doctor_id;
        $this->message = $message;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('doctor.'.$this->doctor_id),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'medical-request.status-changed';
    }
}
