<?php

namespace App\Models;

use App\Enums\DoseStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicationDoseLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'medication_schedule_id',
        'scheduled_at',
        'status',
        'actioned_at',
        'snooze_until',
        'skip_reason',
        'notification_channel',
        'unique_key',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'actioned_at' => 'datetime',
            'snooze_until' => 'datetime',
            'status' => DoseStatus::class,
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function medicationSchedule(): BelongsTo
    {
        return $this->belongsTo(MedicationSchedule::class, 'medication_schedule_id')->withTrashed();
    }

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    /**
     * Scope to doses that are due for notification right now.
     */
    public function scopeDueForNotification(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            // Standard pending dose whose scheduled time has arrived
            $q->where('status', DoseStatus::Pending)
                ->where('scheduled_at', '<=', now())
                ->whereNull('snooze_until');
        })->orWhere(function (Builder $q) {
            // Snoozed dose whose snooze time has arrived
            $q->where('status', DoseStatus::Snoozed)
                ->where('snooze_until', '<=', now());
        });
    }

    /**
     * Scope for a specific patient.
     */
    public function scopeForPatient(Builder $query, int $patientId): Builder
    {
        return $query->whereHas('medicationSchedule', function (Builder $q) use ($patientId) {
            $q->where('patient_id', $patientId);
        });
    }

    // ──────────────────────────────────────────
    // Action Methods
    // ──────────────────────────────────────────

    /**
     * Mark dose as taken by the patient.
     */
    public function markAsTaken(): bool
    {
        return $this->update([
            'status' => DoseStatus::Taken,
            'actioned_at' => now(),
            'snooze_until' => null,
        ]);
    }

    /**
     * Snooze dose for a specific number of minutes.
     */
    public function snooze(int $minutes = 10): bool
    {
        return $this->update([
            'status' => DoseStatus::Snoozed,
            'snooze_until' => now()->addMinutes($minutes),
            'actioned_at' => now(),
        ]);
    }

    /**
     * Skip this dose with optional reason.
     */
    public function skip(?string $reason = null): bool
    {
        return $this->update([
            'status' => DoseStatus::Skipped,
            'skip_reason' => $reason,
            'actioned_at' => now(),
            'snooze_until' => null,
        ]);
    }
}
