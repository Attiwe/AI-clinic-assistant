<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsappQuota extends Model
{
    use BelongsToDoctor;

    protected $fillable = [
        'doctor_id',
        'year',
        'month',
        'messages_sent',
        'monthly_limit',
        'warning_sent',
        'limit_reached_sent',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'messages_sent' => 'integer',
            'monthly_limit' => 'integer',
            'warning_sent' => 'boolean',
            'limit_reached_sent' => 'boolean',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    /**
     * Get the number of remaining messages in the free quota.
     */
    public function remaining(): int
    {
        return max(0, $this->monthly_limit - $this->messages_sent);
    }

    /**
     * Check if the monthly free quota is exhausted.
     */
    public function isExhausted(): bool
    {
        return $this->messages_sent >= $this->monthly_limit;
    }

    /**
     * Check if we are near the quota limit (100 or fewer remaining).
     */
    public function isNearLimit(): bool
    {
        return $this->remaining() <= 100 && ! $this->isExhausted();
    }

    /**
     * Get usage percentage (0-100).
     */
    public function usagePercentage(): float
    {
        if ($this->monthly_limit === 0) {
            return 100.0;
        }

        return round(($this->messages_sent / $this->monthly_limit) * 100, 1);
    }
}
