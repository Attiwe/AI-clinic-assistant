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
        'referred_by_doctor',
        'extra_data',
        'last_visit_date',
        'is_flagged',
        'flag_reason',
        'archive_reason',
        'birth_date',
        'patient_import_id',
        'portal_token',
        'portal_token_expires_at',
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
            'portal_token_expires_at' => 'datetime',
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
        return $this->hasMany(Appointment::class)
            ->orderByRaw("CASE WHEN appointment_date = CURRENT_DATE AND status IN ('scheduled', 'confirmed') THEN 0 ELSE 1 END ASC")
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc');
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

    public function medicalRequests(): HasMany
    {
        return $this->hasMany(MedicalRequest::class);
    }

    public function aiConversations(): HasMany
    {
        return $this->hasMany(AiConversation::class);
    }

    public function riskReports(): HasMany
    {
        return $this->hasMany(PatientRiskReport::class)->latest();
    }

    public function predictiveRiskAssessments(): HasMany
    {
        return $this->hasMany(PredictiveRiskAssessment::class)->latest();
    }

    public function portalMessages(): HasMany
    {
        return $this->hasMany(PatientPortalMessage::class)->latest();
    }

    public function autoFollowUpReminders(): HasMany
    {
        return $this->hasMany(AutoFollowUpReminder::class)->latest();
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

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function medicationSchedules(): HasMany
    {
        return $this->hasMany(MedicationSchedule::class);
    }

    public function pushSubscriptions(): HasMany
    {
        return $this->hasMany(PatientPushSubscription::class);
    }

    public function notificationPreference(): HasOne
    {
        return $this->hasOne(PatientNotificationPreference::class);
    }

    // ──────────────────────────────────────────
    // Oncology Module Relationships
    // ──────────────────────────────────────────

    /** Unreviewed lab alerts plus unreviewed urgent symptom reports. */
    public function openOncologyAlertsCount(): int
    {
        return $this->oncologyLabResults()->where('requires_doctor_review', true)->whereNull('reviewed_at')->count()
            + OncologySymptomReport::where('doctor_id', $this->doctor_id)->where('patient_id', $this->id)
                ->where('is_urgent', true)->whereNull('reviewed_at')->count();
    }

    public function oncologyProfile(): HasOne
    {
        return $this->hasOne(OncologyProfile::class)->latestOfMany();
    }

    public function oncologyProfiles(): HasMany
    {
        return $this->hasMany(OncologyProfile::class)->latest();
    }

    public function oncologyPathologyReports(): HasMany
    {
        return $this->hasMany(OncologyPathologyReport::class)->latest('report_date');
    }

    public function oncologyTreatmentPlans(): HasMany
    {
        return $this->hasMany(OncologyTreatmentPlan::class)->latest('start_date');
    }

    public function oncologyTreatmentCycles(): HasMany
    {
        return $this->hasMany(OncologyTreatmentCycle::class)->orderBy('scheduled_date');
    }

    public function oncologyLabResults(): HasMany
    {
        return $this->hasMany(OncologyLabResult::class)->latest('test_date');
    }

    public function oncologyImagingAssessments(): HasMany
    {
        return $this->hasMany(OncologyImagingAssessment::class)->latest('assessed_at');
    }

    public function oncologyAdverseEvents(): HasMany
    {
        return $this->hasMany(OncologyAdverseEvent::class)->latest('onset_date');
    }

    public function oncologyAiInsights(): HasMany
    {
        return $this->hasMany(OncologyAiInsight::class)->latest();
    }

    /**
     * Get adherence summary data for this patient.
     *
     * @return array{overall_percentage: ?float, warning: bool, threshold: float, total_doses: int, taken_doses: int, skipped_doses: int}
     */
    public function getMedicationAdherenceSummaryAttribute(): array
    {
        $threshold = config('medication.adherence_warning_threshold', 80.0);

        $doses = MedicationDoseLog::whereHas('medicationSchedule', function ($query) {
            $query->where('patient_id', $this->id);
        })
            ->where('scheduled_at', '<=', now())
            ->whereIn('status', ['taken', 'skipped', 'sent'])
            ->get();

        if ($doses->isEmpty()) {
            return [
                'overall_percentage' => null,
                'warning' => false,
                'threshold' => $threshold,
                'total_doses' => 0,
                'taken_doses' => 0,
                'skipped_doses' => 0,
            ];
        }

        $taken = $doses->where('status', 'taken')->count();
        $skipped = $doses->where('status', 'skipped')->count();
        $percentage = round(($taken / $doses->count()) * 100, 1);

        return [
            'overall_percentage' => $percentage,
            'warning' => $percentage < $threshold,
            'threshold' => $threshold,
            'total_doses' => $doses->count(),
            'taken_doses' => $taken,
            'skipped_doses' => $skipped,
        ];
    }

    /**
     * Get total amount paid by this patient across all transactions.
     */
    public function getTotalPaidAttribute(): float
    {
        return (float) $this->transactions()->income()->sum('amount');
    }

    /**
     * Get outstanding balance for this patient (unpaid appointment fees).
     */
    public function getOutstandingBalanceAttribute(): float
    {
        return (float) $this->appointments()
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->where('status', 'completed')
            ->selectRaw('COALESCE(SUM(fee - COALESCE(paid_amount, 0)), 0) as balance')
            ->value('balance');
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
     * Get all chronic diseases combined from medical info and conditions relation.
     *
     * @return array<int, string>
     */
    public function getAllChronicDiseasesAttribute(): array
    {
        $chronicDiseases = $this->medicalInfo?->chronic_diseases ?? [];
        if ($this->conditions) {
            $chronicDiseases = array_merge($chronicDiseases, $this->conditions->where('type', 'chronic_disease')->pluck('value')->toArray());
        }

        return array_unique(array_filter(array_map('trim', $chronicDiseases)));
    }

    /**
     * Get all allergies combined from medical info and conditions relation.
     *
     * @return array<int, string>
     */
    public function getAllAllergiesAttribute(): array
    {
        $allergies = $this->medicalInfo?->allergies ?? [];
        if ($this->conditions) {
            $allergies = array_merge($allergies, $this->conditions->where('type', 'allergy')->pluck('value')->toArray());
        }

        return array_unique(array_filter(array_map('trim', $allergies)));
    }

    /**
     * Get all medications combined from medical info, conditions relation, and prescriptions relation.
     *
     * @return array<int, string>
     */
    public function getAllMedicationsAttribute(): array
    {
        $medications = $this->medicalInfo?->current_medications ?? [];

        if ($this->relationLoaded('conditions')) {
            $medsFromConditions = $this->conditions->where('type', 'medication')->pluck('value')->toArray();
            $medications = array_merge($medications, $medsFromConditions);
        } elseif ($this->conditions()->exists()) {
            $medsFromConditions = $this->conditions()->where('type', 'medication')->pluck('value')->toArray();
            $medications = array_merge($medications, $medsFromConditions);
        }

        if ($this->relationLoaded('prescriptions')) {
            $medsFromPrescriptions = $this->prescriptions->pluck('medication_name')->toArray();
            $medications = array_merge($medications, $medsFromPrescriptions);
        } elseif ($this->prescriptions()->exists()) {
            $medsFromPrescriptions = $this->prescriptions()->pluck('medication_name')->toArray();
            $medications = array_merge($medications, $medsFromPrescriptions);
        }

        return array_values(array_unique(array_filter(array_map('trim', $medications))));
    }

    /**
     * Generate smart alert badges based on medical data.
     *
     * WARNING: Make sure to eager-load the 'appointments' relationship before accessing
     * this attribute to avoid N+1 query performance issues.
     *
     * @return array<int, array{level: string, icon: string, message: string, title: string}>
     */
    public function getSmartAlertsAttribute(): array
    {
        $alerts = [];

        // 🚨 Critical: emergency appointment today or upcoming
        $hasEmergency = $this->appointments->contains(function ($apt) {
            return in_array($apt->status, ['scheduled', 'confirmed']) &&
                $apt->type === 'emergency' &&
                $apt->appointment_date &&
                $apt->appointment_date->format('Y-m-d') >= today()->toDateString();
        });

        if ($hasEmergency) {
            $alerts[] = [
                'level' => 'critical',
                'icon' => '🚨',
                'title' => 'حالة طوارئ',
                'message' => 'حالة طوارئ — المريض لديه حجز طوارئ نشط اليوم أو قريباً',
            ];
        }

        $chronicDiseases = $this->all_chronic_diseases;
        $allergies = $this->all_allergies;

        // 🔴 Critical: diabetes + heart disease + dangerous drug allergies
        $criticalDiseases = ['السكر', 'السكري', 'أمراض القلب', 'قصور القلب', 'diabetes', 'heart disease'];
        $dangerousAllergies = ['بنسلين', 'penicillin', 'أسبرين', 'aspirin'];

        $hasCriticalDisease = ! empty(array_intersect(
            array_map(fn ($val) => mb_strtolower((string) $val), $chronicDiseases),
            array_map(fn ($val) => mb_strtolower((string) $val), $criticalDiseases)
        ));
        $hasDangerousAllergy = ! empty(array_intersect(
            array_map(fn ($val) => mb_strtolower((string) $val), $allergies),
            array_map(fn ($val) => mb_strtolower((string) $val), $dangerousAllergies)
        ));

        if ($hasCriticalDisease && $hasDangerousAllergy) {
            $alerts[] = [
                'level' => 'critical',
                'icon' => '🔴',
                'title' => 'خطورة عالية',
                'message' => 'مريض عالي الخطورة — أمراض مزمنة + حساسية أدوية خطيرة',
            ];
        }

        // 🟡 Warning: hypertension + chronic conditions
        $warningDiseases = ['ضغط الدم', 'hypertension', 'الضغط', 'الربو', 'asthma'];
        $hasWarningDisease = ! empty(array_intersect(
            array_map(fn ($val) => mb_strtolower((string) $val), $chronicDiseases),
            array_map(fn ($val) => mb_strtolower((string) $val), $warningDiseases)
        ));

        if ($hasWarningDisease && ! $hasCriticalDisease) {
            $alerts[] = [
                'level' => 'warning',
                'icon' => '🟡',
                'title' => 'حالات مزمنة',
                'message' => 'يحتاج متابعة — حالات مزمنة',
            ];
        }

        // 🟡 Warning: 3+ missed appointments
        $missedCount = $this->appointments->where('status', 'missed')->count();
        if ($missedCount >= 3) {
            $alerts[] = [
                'level' => 'warning',
                'icon' => '🟡',
                'title' => "فاته {$missedCount} مواعيد",
                'message' => "فاته {$missedCount} مواعيد — يحتاج متابعة",
            ];
        }

        // 🔵 Info: routine follow-up needed
        $lastVisit = $this->last_visit_date;
        if ($lastVisit && $lastVisit->diffInDays(now()) > 30) {
            $alerts[] = [
                'level' => 'info',
                'icon' => '🔵',
                'title' => 'متابعة روتينية',
                'message' => 'مطلوب متابعة روتينية — آخر زيارة أكثر من شهر',
            ];
        }

        return $alerts;
    }

    /**
     * Check if the patient has any upcoming scheduled or confirmed appointment.
     */
    public function hasUpcomingAppointment(): bool
    {
        if ($this->relationLoaded('appointments')) {
            return $this->appointments->contains(function ($apt) {
                return in_array($apt->status, ['scheduled', 'confirmed']) &&
                    $apt->appointment_date &&
                    $apt->appointment_date->toDateString() >= today()->toDateString();
            });
        }

        return $this->appointments()
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->where('appointment_date', '>=', today()->toDateString())
            ->exists();
    }

    /**
     * Determine if patient needs follow-up and return the trigger reason if applicable.
     */
    public function determineFollowUpNeed(): ?string
    {
        if ($this->hasUpcomingAppointment()) {
            return null;
        }

        if ($this->is_flagged) {
            return 'flagged_patient';
        }

        $missedCount = $this->appointments->where('status', 'missed')->count();
        if ($missedCount >= 3) {
            return 'missed_appointments';
        }

        $chronicDiseases = $this->all_chronic_diseases;
        if (! empty($chronicDiseases)) {
            return 'chronic_conditions';
        }

        $lastVisit = $this->last_visit_date;
        if ($lastVisit && $lastVisit->diffInDays(now()) >= 30) {
            return 'inactive_30_days';
        }

        $lastApt = $this->appointments->sortByDesc('appointment_date')->first();
        if ($lastApt && $lastApt->appointment_date && $lastApt->appointment_date->diffInDays(now()) >= 30) {
            return 'inactive_30_days';
        }

        return null;
    }
}
