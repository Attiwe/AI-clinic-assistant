<?php

namespace App\Models;

use App\Enums\Oncology\TreatmentModality;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OncologyProtocol extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'code',
        'name',
        'cancer_type',
        'modality',
        'cycle_length_days',
        'default_total_cycles',
        'regimen_drugs',
        'reference_source',
        'notes',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'modality' => TreatmentModality::class,
            'cycle_length_days' => 'integer',
            'default_total_cycles' => 'integer',
            'regimen_drugs' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function treatmentPlans(): HasMany
    {
        return $this->hasMany(OncologyTreatmentPlan::class, 'protocol_id');
    }

    public function scopeVisibleToDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where(function (Builder $q) use ($doctorId) {
            $q->whereNull('doctor_id')->orWhere('doctor_id', $doctorId);
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function isGlobalTemplate(): bool
    {
        return $this->doctor_id === null;
    }
}
