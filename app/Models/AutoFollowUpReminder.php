<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AutoFollowUpReminder extends Model
{
    use BelongsToDoctor, HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'trigger_reason',
        'portal_message_id',
        'whatsapp_sent',
        'whatsapp_message_id',
        'next_eligible_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'whatsapp_sent' => 'boolean',
            'next_eligible_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class)->withTrashed();
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function portalMessage(): BelongsTo
    {
        return $this->belongsTo(PatientPortalMessage::class, 'portal_message_id');
    }

    public function whatsappMessage(): BelongsTo
    {
        return $this->belongsTo(WhatsappMessage::class, 'whatsapp_message_id');
    }

    public function scopeForPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }
}
