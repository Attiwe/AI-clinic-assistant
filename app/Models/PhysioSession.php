<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhysioSession extends Model
{
    use BelongsToDoctor;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'branch_id',
        'appointment_id',
        'session_number',
        'pain_scale',
        'range_of_motion',
        'techniques_used',
        'exercises_prescribed',
        'patient_progress',
        'goals',
        'notes',
        'session_date',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'pain_scale' => 'integer',
            'session_number' => 'integer',
            'range_of_motion' => 'array',
            'techniques_used' => 'array',
            'exercises_prescribed' => 'array',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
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

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    public function scopeForPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeOrderedBySession(Builder $query): Builder
    {
        return $query->orderBy('session_number');
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    /**
     * Return pain scale label in Arabic.
     */
    public function getPainLabelAttribute(): string
    {
        return match (true) {
            $this->pain_scale === null => '—',
            $this->pain_scale === 0 => '0 — لا ألم',
            $this->pain_scale <= 3 => "{$this->pain_scale} — ألم خفيف",
            $this->pain_scale <= 6 => "{$this->pain_scale} — ألم متوسط",
            $this->pain_scale <= 8 => "{$this->pain_scale} — ألم شديد",
            default => "{$this->pain_scale} — ألم حاد جداً",
        };
    }

    /**
     * Return pain scale CSS color class.
     */
    public function getPainColorAttribute(): string
    {
        return match (true) {
            $this->pain_scale === null => 'text-gray-400',
            $this->pain_scale <= 3 => 'text-green-600',
            $this->pain_scale <= 6 => 'text-amber-600',
            default => 'text-red-600',
        };
    }
}
