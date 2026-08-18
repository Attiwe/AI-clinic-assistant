<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientNotificationPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'web_push_enabled',
        'whatsapp_reminders_enabled',
        'quiet_hours_start',
        'quiet_hours_end',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'web_push_enabled' => 'boolean',
            'whatsapp_reminders_enabled' => 'boolean',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class)->withTrashed();
    }
}
