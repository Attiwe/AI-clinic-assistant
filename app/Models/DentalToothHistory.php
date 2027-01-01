<?php

namespace App\Models;

use App\Enums\ToothCondition;
use App\Enums\TreatmentStatus;
use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Model;

class DentalToothHistory extends Model
{
    use BelongsToDoctor;

    protected $fillable = [
        'patient_id', 'doctor_id', 'branch_id', 'staff_member_id', 'tooth_number',
        'action', 'condition', 'surface', 'treatment_plan', 'treatment_status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'condition' => ToothCondition::class,
            'treatment_status' => TreatmentStatus::class,
        ];
    }

    public static function record(DentalTooth $tooth, string $action): self
    {
        return self::create(array_merge(
            $tooth->only(['patient_id', 'doctor_id', 'branch_id', 'tooth_number', 'condition', 'surface', 'treatment_plan', 'treatment_status', 'notes']),
            ['action' => $action, 'staff_member_id' => auth('staff')->id()],
        ));
    }
}
