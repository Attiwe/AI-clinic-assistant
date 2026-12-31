<?php

namespace App\Models;

use App\Enums\RadiologyStatus;
use App\Enums\RadiologyType;
use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Radiology extends Model
{
    use BelongsToDoctor, HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'branch_id',
        'appointment_id',
        'service_provider_id',
        'medical_request_id',
        'type',
        'title',
        'body_part',
        'radiology_date',
        'result',
        'notes',
        'status',
        'uploaded_by',
        'doctor_note',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'radiology_date' => 'date',
            'type' => RadiologyType::class,
            'status' => RadiologyStatus::class,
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

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(RadiologyFile::class);
    }

    public function serviceProvider(): BelongsTo
    {
        return $this->belongsTo(ServiceProvider::class);
    }

    public function medicalRequest(): BelongsTo
    {
        return $this->belongsTo(MedicalRequest::class);
    }

    public function oncologyAssessment(): HasOne
    {
        return $this->hasOne(OncologyImagingAssessment::class, 'radiology_id');
    }

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    public function scopeForPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeByType(Builder $query, RadiologyType $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeAbnormal(Builder $query): Builder
    {
        return $query->where('status', RadiologyStatus::Abnormal);
    }

    // ──────────────────────────────────────────
    // Accessors
    // ──────────────────────────────────────────

    public function getTypeLabelAttribute(): string
    {
        return $this->type->label();
    }

    public function getTypeIconAttribute(): string
    {
        return $this->type->icon();
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status->label();
    }

    public function getStatusColorAttribute(): string
    {
        return $this->status->color();
    }
}
