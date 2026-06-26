<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Database\Factories\FollowUpFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FollowUp extends Model
{
    /** @use HasFactory<FollowUpFactory> */
    use BelongsToDoctor, HasFactory, SoftDeletes;

    protected $fillable = [
        'appointment_id',
        'patient_id',
        'doctor_id',
        'branch_id',
        'type',
        'scheduled_at',
        'sent_at',
        'message_sent',
        'patient_reply',
        'reply_received_at',
        'status',
        'risk_level',
        'ai_analysis',
        'requires_doctor_review',
        'portal_chat_enabled',
        'doctor_reviewed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'sent_at' => 'datetime',
            'reply_received_at' => 'datetime',
            'doctor_reviewed_at' => 'datetime',
            'requires_doctor_review' => 'boolean',
            'portal_chat_enabled' => 'boolean',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class)->withTrashed();
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class)->withTrashed();
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function aiConversations(): HasMany
    {
        return $this->hasMany(AiConversation::class);
    }

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeNeedsReview(Builder $query): Builder
    {
        return $query->where('requires_doctor_review', true)
            ->whereNull('doctor_reviewed_at');
    }

    public function scopeCritical(Builder $query): Builder
    {
        return $query->where('risk_level', 'critical');
    }

    public function scopeDueToday(Builder $query): Builder
    {
        return $query->where('status', 'pending')
            ->whereDate('scheduled_at', '<=', now());
    }

    public function scopeActiveForPortal(Builder $query): Builder
    {
        return $query->whereIn('status', ['pending', 'sent', 'replied'])
            ->where('portal_chat_enabled', true);
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    public function isExpired(): bool
    {
        $durationDays = $this->doctor->follow_up_duration_days ?? 7;

        return $this->scheduled_at && $this->scheduled_at->addDays($durationDays)->isPast();
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'قيد الانتظار',
            'sent' => 'تم الإرسال',
            'replied' => 'تم الرد',
            'escalated' => 'تم التصعيد',
            'missed' => 'فائت',
            default => $this->status,
        };
    }

    public function getRiskLabelAttribute(): string
    {
        return match ($this->risk_level) {
            'normal' => 'طبيعي',
            'warning' => 'تحذير',
            'critical' => 'حرج',
            default => $this->risk_level,
        };
    }
}
