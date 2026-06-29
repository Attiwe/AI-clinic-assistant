<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Carbon\Carbon;
use Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    /** @use HasFactory<AppointmentFactory> */
    use BelongsToDoctor, HasFactory, SoftDeletes;

    protected static function booted(): void
    {
        static::saving(function (Appointment $appointment) {
            if ($appointment->deleted_at !== null || ! in_array($appointment->status, ['scheduled', 'confirmed'])) {
                $appointment->active_slot_unique = null;
            } else {
                $dateStr = $appointment->appointment_date instanceof Carbon
                    ? $appointment->appointment_date->toDateString()
                    : (string) $appointment->appointment_date;

                $timeStr = $appointment->appointment_time;
                if ($timeStr) {
                    $timeStr = date('H:i', strtotime($timeStr));
                }

                $appointment->active_slot_unique = "{$appointment->doctor_id}_{$dateStr}_{$timeStr}";
            }
        });
    }

    protected $fillable = [
        'doctor_id',
        'branch_id',
        'patient_id',
        'appointment_date',
        'appointment_time',
        'status',
        'type',
        'notes',
        'doctor_notes',
        'diagnosis',
        'extra_data',
        'chief_complaint',
        'fee',
        'paid_amount',
        'payment_method',
        'payment_status',
        'reminder_sent_day_before',
        'reminder_sent_hour_before',
        'reminder_sent_at',
        'cancelled_at',
        'cancellation_reason',
        'rescheduled_from',
        'booking_source',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'cancelled_at' => 'datetime',
            'reminder_sent_day_before' => 'boolean',
            'reminder_sent_hour_before' => 'boolean',
            'reminder_sent_at' => 'datetime',
            'extra_data' => 'array',
            'fee' => 'decimal:2',
            'paid_amount' => 'decimal:2',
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

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function followUp(): HasOne
    {
        return $this->hasOne(FollowUp::class);
    }

    public function radiologies(): HasMany
    {
        return $this->hasMany(Radiology::class);
    }

    public function physioSession(): HasOne
    {
        return $this->hasOne(PhysioSession::class);
    }

    public function rescheduledFrom(): BelongsTo
    {
        return $this->belongsTo(self::class, 'rescheduled_from');
    }

    public function transactions(): MorphMany
    {
        return $this->morphMany(Transaction::class, 'reference');
    }

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    public function scopeForDate(Builder $query, string $date): Builder
    {
        return $query->where('appointment_date', $date);
    }

    public function scopeUpcoming(Builder $query, int $days = 7): Builder
    {
        return $query->where('appointment_date', '>=', now()->toDateString())
            ->where('appointment_date', '<=', now()->addDays($days)->toDateString())
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time');
    }

    public function scopeMissed(Builder $query): Builder
    {
        return $query->where('status', 'missed');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['cancelled', 'missed']);
    }

    public function scopePaid(Builder $query): Builder
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopeUnpaid(Builder $query): Builder
    {
        return $query->whereIn('payment_status', ['unpaid', 'partial']);
    }

    /**
     * Check if a conflicting appointment exists.
     * Pass $branchId to scope the check to a specific branch (branch-isolated calendars).
     */
    public static function hasConflict(int $doctorId, string $date, string $time, ?int $excludeId = null, ?int $branchId = null): bool
    {
        $query = static::withoutGlobalScopes()
            ->where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $date)
            ->where('appointment_time', $time)
            ->whereNotIn('status', ['cancelled', 'missed']);

        // Scope conflict check to the active branch if provided
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'scheduled' => 'مجدول',
            'confirmed' => 'مؤكد',
            'completed' => 'مكتمل',
            'cancelled' => 'ملغي',
            'missed' => 'فائت',
            'rescheduled' => 'مُعاد جدولته',
            default => $this->status,
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'first_visit' => 'زيارة أولى',
            'follow_up' => 'متابعة',
            'emergency' => 'طوارئ',
            'routine_check' => 'كشف دوري',
            default => $this->type,
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'paid' => 'مدفوع',
            'partial' => 'مدفوع جزئياً',
            'unpaid' => 'غير مدفوع',
            'waived' => 'معفى',
            default => $this->payment_status ?? 'غير مدفوع',
        };
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'cash' => 'نقداً',
            'card' => 'بطاقة ائتمان',
            'bank_transfer' => 'تحويل بنكي',
            'mobile_wallet' => 'محفظة إلكترونية',
            default => $this->payment_method ?: '—',
        };
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, (float) ($this->fee ?? 0) - (float) ($this->paid_amount ?? 0));
    }

    /**
     * Get a secure, tamper-proof share token for the digital prescription.
     */
    public function getShareTokenAttribute(): string
    {
        return substr(hash_hmac('sha256', (string) $this->id, config('app.key')), 0, 32);
    }
}
