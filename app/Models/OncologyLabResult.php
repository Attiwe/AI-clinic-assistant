<?php

namespace App\Models;

use App\Enums\Oncology\LabFlag;
use App\Enums\Oncology\LabPanelCategory;
use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OncologyLabResult extends Model
{
    use BelongsToDoctor, HasFactory;

    protected $fillable = [
        'doctor_id',
        'patient_id',
        'branch_id',
        'treatment_cycle_id',
        'radiology_id',
        'threshold_id',
        'panel_category',
        'test_code',
        'test_name',
        'value_numeric',
        'unit',
        'test_date',
        'lab_name',
        'lab_ref_min',
        'lab_ref_max',
        'flag',
        'alert_message',
        'threshold_reference',
        'requires_doctor_review',
        'reviewed_at',
        'reviewed_by_name',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'panel_category' => LabPanelCategory::class,
            'flag' => LabFlag::class,
            'value_numeric' => 'decimal:4',
            'lab_ref_min' => 'decimal:4',
            'lab_ref_max' => 'decimal:4',
            'test_date' => 'date',
            'requires_doctor_review' => 'boolean',
            'reviewed_at' => 'datetime',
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

    public function treatmentCycle(): BelongsTo
    {
        return $this->belongsTo(OncologyTreatmentCycle::class, 'treatment_cycle_id');
    }

    public function radiology(): BelongsTo
    {
        return $this->belongsTo(Radiology::class);
    }

    public function threshold(): BelongsTo
    {
        return $this->belongsTo(OncologyClinicalThreshold::class, 'threshold_id');
    }
}
