<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsappMessage extends Model
{
    use BelongsToDoctor;

    protected $fillable = [
        'doctor_id', 'branch_id', 'patient_id', 'direction', 'message_type',
        'message_id', 'content', 'template_name', 'status',
        'is_ai_reply', 'ai_model_used', 'conversation_id',
    ];

    protected function casts(): array
    {
        return ['is_ai_reply' => 'boolean'];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
