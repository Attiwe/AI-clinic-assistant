<?php

namespace App\Models;

use App\Enums\MedicalRequestStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalRequestStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'medical_request_status_history';

    public $timestamps = false; // We use created_at only

    protected $fillable = [
        'medical_request_id',
        'from_status',
        'to_status',
        'changed_by_type',
        'changed_by_id',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'from_status' => MedicalRequestStatus::class,
            'to_status' => MedicalRequestStatus::class,
            'created_at' => 'datetime',
        ];
    }

    public function medicalRequest(): BelongsTo
    {
        return $this->belongsTo(MedicalRequest::class);
    }

    /**
     * Get the descriptive text of who changed the status.
     */
    public function getActorNameAttribute(): string
    {
        if ($this->changed_by_type === 'doctor') {
            $doctor = Doctor::find($this->changed_by_id);

            return $doctor ? $doctor->name : 'الطبيب';
        }

        if ($this->changed_by_type === 'service_provider') {
            $provider = ServiceProvider::find($this->changed_by_id);

            return $provider ? $provider->name : 'المركز';
        }

        return 'النظام';
    }
}
