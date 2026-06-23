<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiConversation extends Model
{
    use BelongsToDoctor;

    protected $fillable = [
        'doctor_id', 'branch_id', 'patient_id', 'session_id', 'context',
        'messages', 'resolved', 'escalated_to_human',
        'escalation_reason', 'escalated_at', 'follow_up_id',
        'doctor_replied', 'started_at', 'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'messages' => 'array',
            'resolved' => 'boolean',
            'escalated_to_human' => 'boolean',
            'doctor_replied' => 'boolean',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'escalated_at' => 'datetime',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function followUp(): BelongsTo
    {
        return $this->belongsTo(FollowUp::class);
    }
}
