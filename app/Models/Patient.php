<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Patient extends Model
{
    use BelongsToDoctor, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'doctor_id',
        'branch_id',
        'name',
        'phone',
        'whatsapp_lid',
        'age',
        'gender',
        'blood_type',
        'national_id',
        'address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'notes',
        'extra_data',
        'last_visit_date',
        'is_flagged',
        'flag_reason',
        'archive_reason',
        'birth_date',
        'patient_import_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_visit_date' => 'date',
            'birth_date' => 'date',
            'is_flagged' => 'boolean',
            'extra_data' => 'array',
        ];
    }

    /**
     * Get computed age from birth_date, falling back to stored age column.
     */
    public function getComputedAgeAttribute(): ?int
    {
        if ($this->birth_date) {
            return (int) $this->birth_date->diffInYears(now());
        }

        return $this->age;
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function import(): BelongsTo
    {
        return $this->belongsTo(PatientImport::class, 'patient_import_id');
    }

    public function medicalInfo(): HasOne
    {
        return $this->hasOne(PatientMedicalInfo::class);
    }

    public function conditions(): HasMany
    {
        return $this->hasMany(PatientCondition::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class);
    }

    public function aiSummaries(): HasMany
    {
        return $this->hasMany(AiSummary::class);
    }

    public function whatsappMessages(): HasMany
    {
        return $this->hasMany(WhatsappMessage::class);
    }

    public function radiologies(): HasMany
    {
        return $this->hasMany(Radiology::class);
    }

    public function dentalTeeth(): HasMany
    {
        return $this->hasMany(DentalTooth::class);
    }

    public function physioSessions(): HasMany
    {
        return $this->hasMany(PhysioSession::class)->orderBy('session_number');
    }

    public function nutritionSessions(): HasMany
    {
        return $this->hasMany(NutritionSession::class)->orderBy('session_number');
    }

    public function orthodonticCases(): HasMany
    {
        return $this->hasMany(OrthodonticCase::class);
    }

    public function orthodonticSessions(): HasMany
    {
        return $this->hasMany(OrthodonticSession::class)->orderBy('session_number');
    }

    public function orthodonticPayments(): HasMany
    {
        return $this->hasMany(OrthodonticPayment::class);
    }

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    public function scopeFlagged(Builder $query): Builder
    {
        return $query->where('is_flagged', true);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'LIKE', "%{$term}%")
                ->orWhere('phone', 'LIKE', "%{$term}%")
                ->orWhereHas('conditions', function (Builder $cq) use ($term) {
                    if ($cq->getConnection()->getDriverName() === 'mysql') {
                        $cq->whereRaw('MATCH(value) AGAINST(? IN BOOLEAN MODE)', [$term.'*']);
                    } else {
                        $cq->where('value', 'LIKE', "%{$term}%");
                    }
                });
        });
    }

    // ──────────────────────────────────────────
    // Computed Attributes
    // ──────────────────────────────────────────

    /**
     * Generate smart alert badges based on medical data.
     *
     * @return array<int, array{level: string, icon: string, message: string}>
     */
    public function getSmartAlertsAttribute(): array
    {
        $alerts = [];
        $medicalInfo = $this->medicalInfo;

        if (! $medicalInfo) {
            return $alerts;
        }

        $chronicDiseases = $medicalInfo->chronic_diseases ?? [];
        $allergies = $medicalInfo->allergies ?? [];

        // 🔴 Critical: diabetes + heart disease + dangerous drug allergies
        $criticalDiseases = ['السكر', 'السكري', 'أمراض القلب', 'قصور القلب', 'diabetes', 'heart disease'];
        $dangerousAllergies = ['بنسلين', 'penicillin', 'أسبرين', 'aspirin'];

        $hasCriticalDisease = ! empty(array_intersect(
            array_map('mb_strtolower', $chronicDiseases),
            array_map('mb_strtolower', $criticalDiseases)
        ));
        $hasDangerousAllergy = ! empty(array_intersect(
            array_map('mb_strtolower', $allergies),
            array_map('mb_strtolower', $dangerousAllergies)
        ));

        if ($hasCriticalDisease && $hasDangerousAllergy) {
            $alerts[] = [
                'level' => 'critical',
                'icon' => '🔴',
                'message' => 'مريض عالي الخطورة — أمراض مزمنة + حساسية أدوية خطيرة',
            ];
        }

        // 🟡 Warning: hypertension + chronic conditions
        $warningDiseases = ['ضغط الدم', 'hypertension', 'الضغط', 'الربو', 'asthma'];
        $hasWarningDisease = ! empty(array_intersect(
            array_map('mb_strtolower', $chronicDiseases),
            array_map('mb_strtolower', $warningDiseases)
        ));

        if ($hasWarningDisease && ! $hasCriticalDisease) {
            $alerts[] = [
                'level' => 'warning',
                'icon' => '🟡',
                'message' => 'يحتاج متابعة — حالات مزمنة',
            ];
        }

        // 🟡 Warning: 3+ missed appointments
        $missedCount = $this->appointments()->where('status', 'missed')->count();
        if ($missedCount >= 3) {
            $alerts[] = [
                'level' => 'warning',
                'icon' => '🟡',
                'message' => "فاته {$missedCount} مواعيد — يحتاج متابعة",
            ];
        }

        // 🔵 Info: routine follow-up needed
        $lastVisit = $this->last_visit_date;
        if ($lastVisit && $lastVisit->diffInDays(now()) > 30) {
            $alerts[] = [
                'level' => 'info',
                'icon' => '🔵',
                'message' => 'مطلوب متابعة روتينية — آخر زيارة أكثر من شهر',
            ];
        }

        return $alerts;
    }
}
