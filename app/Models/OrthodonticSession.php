<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrthodonticSession extends Model
{
    use BelongsToDoctor, HasFactory;

    protected $fillable = [
        'orthodontic_case_id',
        'doctor_id',
        'branch_id',
        'appointment_id',
        'session_date',
        'session_number',
        'adjustments_made',
        'doctor_notes',
        'next_appointment_date',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'session_number' => 'integer',
            'next_appointment_date' => 'date',
        ];
    }

    // Relationships
    public function case(): BelongsTo
    {
        return $this->belongsTo(OrthodonticCase::class, 'orthodontic_case_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class)->withTrashed();
    }
}
