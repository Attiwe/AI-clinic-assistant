<?php

namespace App\Models;

use App\Enums\ServiceRequestStatus;
use App\Enums\ServiceRequestUrgency;
use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ServiceRequest extends Model
{
    use BelongsToDoctor, HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'request_number',
        'doctor_id',
        'branch_id',
        'patient_id',
        'appointment_id',
        'provider_id',
        'catalog_item_id',
        'type',
        'category',
        'title',
        'clinical_indication',
        'diagnosis',
        'notes',
        'urgency',
        'status',
        'priority',
        'scheduled_at',
        'sample_collected_at',
        'started_at',
        'completed_at',
        'rejected_at',
        'cancelled_at',
        'expires_at',
        'rejection_reason',
        'cancellation_reason',
        'provider_notes',
        'provider_report',
        'result_summary',
        'metadata',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ServiceRequestStatus::class,
            'urgency' => ServiceRequestUrgency::class,
            'metadata' => 'array',
            'priority' => 'integer',
            'scheduled_at' => 'datetime',
            'sample_collected_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'rejected_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ServiceRequest $request) {
            if (empty($request->uuid)) {
                $request->uuid = (string) Str::uuid();
            }

            if (empty($request->request_number)) {
                $request->request_number = self::generateRequestNumber();
            }

            if ($request->urgency instanceof ServiceRequestUrgency) {
                $request->priority = $request->urgency->priority();
            }
        });
    }

    /**
     * Generate a unique human-readable request number.
     */
    public static function generateRequestNumber(): string
    {
        $prefix = 'SR';
        $year = now()->format('Y');
        $latest = self::withoutGlobalScopes()
            ->where('request_number', 'LIKE', "{$prefix}-{$year}-%")
            ->orderByDesc('id')
            ->value('request_number');

        if ($latest) {
            $lastNumber = (int) Str::afterLast($latest, '-');
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return sprintf('%s-%s-%05d', $prefix, $year, $nextNumber);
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
        return $this->belongsTo(Patient::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(MedicalProvider::class, 'provider_id');
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function catalogItem(): BelongsTo
    {
        return $this->belongsTo(ProviderServiceCatalog::class, 'catalog_item_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(ServiceRequestFile::class);
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(ServiceRequestStatusHistory::class)->orderBy('created_at');
    }

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    public function scopeForProvider(Builder $query, int $providerId): Builder
    {
        return $query->withoutGlobalScopes()->where('provider_id', $providerId);
    }

    public function scopeByStatus(Builder $query, ServiceRequestStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeByUrgency(Builder $query, ServiceRequestUrgency $urgency): Builder
    {
        return $query->where('urgency', $urgency);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNotIn('status', [
            ServiceRequestStatus::Completed->value,
            ServiceRequestStatus::Rejected->value,
            ServiceRequestStatus::Cancelled->value,
            ServiceRequestStatus::Expired->value,
        ]);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->whereIn('status', [
            ServiceRequestStatus::Sent->value,
            ServiceRequestStatus::PendingAcceptance->value,
        ]);
    }

    public function scopeForPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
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

    public function getUrgencyLabelAttribute(): string
    {
        return $this->urgency->label();
    }

    public function getUrgencyColorAttribute(): string
    {
        return $this->urgency->color();
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    public function canTransitionTo(ServiceRequestStatus $newStatus): bool
    {
        return $this->status->canTransitionTo($newStatus);
    }

    public function isDraft(): bool
    {
        return $this->status === ServiceRequestStatus::Draft;
    }

    public function isCompleted(): bool
    {
        return $this->status === ServiceRequestStatus::Completed;
    }

    public function isTerminal(): bool
    {
        return $this->status->isTerminal();
    }

    public function hasFinalReport(): bool
    {
        return $this->files()->where('is_final_report', true)->exists();
    }
}
