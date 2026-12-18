<?php

namespace App\Models;

use App\Enums\MedicalRequestPriority;
use App\Enums\MedicalRequestStatus;
use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class MedicalRequest extends Model
{
    use BelongsToDoctor, HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'doctor_id',
        'patient_id',
        'branch_id',
        'appointment_id',
        'radiology_id',
        'service_provider_id',
        'provider_type_id',
        'request_type',
        'title',
        'description',
        'body_part',
        'clinical_info',
        'priority',
        'status',
        'result_summary',
        'center_notes',
        'doctor_notes',
        'details',
        'completed_at',
    ];

    protected static function booted(): void
    {
        // Auto-generate UUID on creation
        static::creating(function (MedicalRequest $request) {
            if (empty($request->uuid)) {
                $request->uuid = (string) Str::uuid();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'priority' => MedicalRequestPriority::class,
            'status' => MedicalRequestStatus::class,
            'details' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class)->withTrashed();
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class)->withTrashed();
    }

    public function radiology(): BelongsTo
    {
        return $this->belongsTo(Radiology::class);
    }

    public function serviceProvider(): BelongsTo
    {
        return $this->belongsTo(ServiceProvider::class);
    }

    public function providerType(): BelongsTo
    {
        return $this->belongsTo(ProviderType::class);
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(MedicalRequestStatusHistory::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(MedicalRequestAttachment::class);
    }

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    public function scopeForPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeForServiceProvider(Builder $query, int $serviceProviderId): Builder
    {
        return $query->where('service_provider_id', $serviceProviderId);
    }

    public function scopeByStatus(Builder $query, string|MedicalRequestStatus $status): Builder
    {
        return $query->where('status', $status instanceof MedicalRequestStatus ? $status->value : $status);
    }

    public function scopeByPriority(Builder $query, string|MedicalRequestPriority $priority): Builder
    {
        return $query->where('priority', $priority instanceof MedicalRequestPriority ? $priority->value : $priority);
    }

    // ──────────────────────────────────────────
    // Accessors
    // ──────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return $this->status->label();
    }

    public function getStatusColorAttribute(): string
    {
        return $this->status->color();
    }

    public function getStatusIconAttribute(): string
    {
        return $this->status->icon();
    }

    public function getPriorityLabelAttribute(): string
    {
        return $this->priority->label();
    }

    public function getPriorityColorAttribute(): string
    {
        return $this->priority->color();
    }

    /**
     * Return human-readable type-specific request details.
     *
     * @return array<string, string>
     */
    public function formattedDetails(): array
    {
        $details = $this->details ?? [];
        if ($details === []) {
            return [];
        }

        $labels = [
            'radiology_modality' => [
                'label' => 'نوع الأشعة',
                'values' => [
                    'xray' => 'أشعة عادية (X-Ray)',
                    'ct_scan' => 'أشعة مقطعية (CT Scan)',
                    'mri' => 'رنين مغناطيسي (MRI)',
                    'ultrasound' => 'موجات صوتية / سونار (Ultrasound)',
                    'other' => 'أشعة أخرى',
                ],
            ],
            'contrast_required' => [
                'label' => 'استخدام الصبغة',
                'values' => [
                    'without_contrast' => 'بدون صبغة',
                    'with_contrast' => 'بصبغة',
                ],
            ],
            'sample_type' => [
                'label' => 'نوع العينة',
                'values' => [
                    'blood' => 'دم (Blood)',
                    'urine' => 'بول (Urine)',
                    'stool' => 'براز (Stool)',
                    'swab' => 'مسحة (Swab)',
                    'sputum' => 'بصاق (Sputum)',
                    'other' => 'عينة أخرى',
                ],
            ],
            'fasting_required' => [
                'label' => 'التحضير / الصيام',
                'values' => [
                    'none' => 'لا يشترط الصيام',
                    '6_hours' => 'صيام 6 ساعات',
                    '8_12_hours' => 'صيام 8 - 12 ساعة',
                ],
            ],
        ];

        $formatted = [];
        foreach ($labels as $key => $config) {
            if (! empty($details[$key])) {
                $formatted[$config['label']] = $config['values'][$details[$key]] ?? (string) $details[$key];
            }
        }

        return $formatted;
    }
}
