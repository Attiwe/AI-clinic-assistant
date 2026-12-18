<?php

namespace App\Models;

use App\Enums\ApprovalStatus;
use App\Enums\SpecialtyType;
use App\Services\SubscriptionLimitService;
use App\Traits\HasWorkingHours;
use Database\Factories\DoctorFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;

class Doctor extends Authenticatable
{
    /** @use HasFactory<DoctorFactory> */
    use HasFactory, HasWorkingHours, Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'doctor_phone',
        'clinic_name',
        'clinic_address',
        'clinic_logo',
        'specialty',
        'working_hours',
        'subscription_plan',
        'subscription_ends_at',
        'whatsapp_phone_number_id',
        'whatsapp_access_token',
        'openai_api_key',
        'is_active',
        'approval_status',
        'approved_at',
        'rejected_at',
        'rejection_reason',
        'reminder_minutes_before',
        'default_pharmacy_ids',
        'default_service_provider_ids',
        'pharmacy_enabled',
        'pharmacy_requested',
        'billing_cycle',
        'appointment_duration_minutes',
        'follow_up_duration_days',
        'booking_slug',
        'online_booking_enabled',
        'clinic_working_hours_text',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'whatsapp_access_token',
        'openai_api_key',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'working_hours' => 'array',
            'subscription_ends_at' => 'datetime',
            'whatsapp_access_token' => 'encrypted',
            'openai_api_key' => 'encrypted',
            'is_active' => 'boolean',
            'online_booking_enabled' => 'boolean',
            'approval_status' => ApprovalStatus::class,
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'reminder_minutes_before' => 'integer',
            'default_pharmacy_ids' => 'array',
            'default_service_provider_ids' => 'array',
            'pharmacy_enabled' => 'boolean',
            'pharmacy_requested' => 'boolean',
            'appointment_duration_minutes' => 'integer',
            'follow_up_duration_days' => 'integer',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    /**
     * Get the doctor's specialty as an enum instance.
     */
    public function specialtyType(): ?SpecialtyType
    {
        return SpecialtyType::tryFrom($this->specialty);
    }

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

    /**
     * Get the currently active branch from the session.
     */
    public function currentBranch(): ?Branch
    {
        return current_branch() ?? $this->defaultBranch();
    }

    /**
     * Get this doctor's default branch.
     */
    public function defaultBranch(): ?Branch
    {
        return $this->branches()->where('is_default', true)->first()
            ?? $this->branches()->first();
    }

    public function patients(): HasMany
    {
        return $this->hasMany(Patient::class, 'doctor_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class, 'doctor_id');
    }

    public function autoFollowUpReminders(): HasMany
    {
        return $this->hasMany(AutoFollowUpReminder::class, 'doctor_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(DoctorNotification::class, 'doctor_id');
    }

    public function whatsappMessages(): HasMany
    {
        return $this->hasMany(WhatsappMessage::class, 'doctor_id');
    }

    public function aiSummaries(): HasMany
    {
        return $this->hasMany(AiSummary::class, 'doctor_id');
    }

    public function aiConversations(): HasMany
    {
        return $this->hasMany(AiConversation::class, 'doctor_id');
    }

    public function integrationTokens(): HasMany
    {
        return $this->hasMany(ReceptionistIntegrationToken::class, 'doctor_id');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'doctor_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'doctor_id');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'doctor_id');
    }

    public function cashRegisters(): HasMany
    {
        return $this->hasMany(DailyCashRegister::class, 'doctor_id');
    }

    public function serviceProviders(): HasMany
    {
        return $this->hasMany(ServiceProvider::class, 'doctor_id');
    }

    public function medicalRequests(): HasMany
    {
        return $this->hasMany(MedicalRequest::class, 'doctor_id');
    }

    public function staffMembers(): HasMany
    {
        return $this->hasMany(StaffMember::class, 'doctor_id');
    }

    // ──────────────────────────────────────────
    // Subscription Helpers
    // ──────────────────────────────────────────

    public function isTrial(): bool
    {
        return $this->subscription_plan === 'trial';
    }

    public function isOnTrial(): bool
    {
        return $this->isTrial();
    }

    public function isBasic(): bool
    {
        return $this->subscription_plan === 'basic';
    }

    public function isStarter(): bool
    {
        return $this->isBasic();
    }

    public function isPro(): bool
    {
        return in_array($this->subscription_plan, ['pro', 'clinic']);
    }

    public function hasFeature(string $feature): bool
    {
        if (! $this->hasActiveSubscription()) {
            return false;
        }

        $plan = $this->subscription_plan ?? 'trial';
        $features = config("subscriptions.plans.{$plan}.features", []);

        if (! in_array($feature, $features)) {
            return false;
        }

        // For pharmacy-related features, also respect the pharmacy_enabled flag on the doctor (unless on trial)
        if ($plan !== 'trial' && in_array($feature, ['pharmacy', 'clinic_pharmacy', 'sales', 'external_pharmacy_connection'])) {
            return (bool) $this->pharmacy_enabled;
        }

        return true;
    }

    public function maxBranches(): ?int
    {
        $plan = $this->subscription_plan ?? 'trial';

        return config("subscriptions.plans.{$plan}.max_branches");
    }

    public function maxPharmacies(): ?int
    {
        return app(SubscriptionLimitService::class)->maxPharmacies($this);
    }

    public function maxMedicalCenters(): ?int
    {
        return app(SubscriptionLimitService::class)->maxMedicalCenters($this);
    }

    /**
     * @deprecated Use maxMedicalCenters instead
     */
    public function maxServiceProviders(): ?int
    {
        return $this->maxMedicalCenters();
    }

    public function isSubscriptionActive(): bool
    {
        if ($this->isOnTrial()) {
            $endsAt = $this->subscription_ends_at ?? $this->created_at->addDays(14);

            return $endsAt->isFuture();
        }

        return $this->subscription_ends_at && $this->subscription_ends_at->isFuture();
    }

    public function hasActiveSubscription(): bool
    {
        return $this->is_active && $this->isApproved() && $this->isSubscriptionActive();
    }

    public function trialDaysRemaining(): int
    {
        if (! $this->isOnTrial()) {
            return 0;
        }

        $endsAt = $this->subscription_ends_at ?? $this->created_at->addDays(14);

        return max(0, (int) now()->diffInDays($endsAt, false));
    }

    // ──────────────────────────────────────────
    // Approval Helpers
    // ──────────────────────────────────────────

    public function isPending(): bool
    {
        return $this->approval_status === ApprovalStatus::Pending;
    }

    public function isApproved(): bool
    {
        return $this->approval_status === ApprovalStatus::Approved;
    }

    public function isRejected(): bool
    {
        return $this->approval_status === ApprovalStatus::Rejected;
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopePending($query)
    {
        return $query->where('approval_status', ApprovalStatus::Pending);
    }

    /**
     * Get the doctor's appointment duration in minutes.
     */
    public function appointmentDurationMinutes(): int
    {
        return $this->appointment_duration_minutes ?? 25;
    }

    /**
     * Check if the doctor is using the WhatsApp Business Cloud API sandbox phone ID.
     */
    public function isWhatsappSandbox(): bool
    {
        return $this->whatsapp_phone_number_id === '1088746080990893';
    }

    /**
     * Get unread notifications count for topbar badge.
     */
    public function unreadNotificationsCount(): int
    {
        return Cache::remember(
            "doctor:{$this->id}:unread_notifications_count",
            now()->addHour(),
            fn () => $this->notifications()->whereNull('read_at')->count()
        );
    }

    /**
     * Get the count of follow-ups that require doctor review.
     */
    public function unreadFollowupsCount(): int
    {
        return $this->followUps()->where('requires_doctor_review', true)->count();
    }

    /**
     * Clear unread notifications count cache.
     */
    public function clearUnreadNotificationsCache(): void
    {
        Cache::forget("doctor:{$this->id}:unread_notifications_count");
    }
}
