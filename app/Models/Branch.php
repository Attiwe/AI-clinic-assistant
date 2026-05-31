<?php

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\BranchFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    /** @use HasFactory<BranchFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'doctor_id',
        'name',
        'address',
        'phone',
        'logo',
        'specialty',
        'working_hours',
        'is_active',
        'is_default',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'working_hours' => 'array',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function patients(): HasMany
    {
        return $this->hasMany(Patient::class);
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

    public function whatsappMessages(): HasMany
    {
        return $this->hasMany(WhatsappMessage::class);
    }

    public function aiSummaries(): HasMany
    {
        return $this->hasMany(AiSummary::class);
    }

    // ──────────────────────────────────────────
    // Working Hours Helpers
    // ──────────────────────────────────────────

    /**
     * Check if this branch is currently open.
     */
    public function isOpenNow(): bool
    {
        $todayHours = $this->getTodayHours();

        if (! $todayHours || ! ($todayHours['is_open'] ?? false)) {
            return false;
        }

        $now = Carbon::now();
        $open = Carbon::parse($todayHours['open']);
        $close = Carbon::parse($todayHours['close']);

        return $now->between($open, $close);
    }

    /**
     * Get today's working hours for this branch.
     *
     * @return array{open: string|null, close: string|null, is_open: bool}|null
     */
    public function getTodayHours(): ?array
    {
        if (! $this->working_hours) {
            return null;
        }

        $dayName = strtolower(Carbon::now()->format('l'));

        return $this->working_hours[$dayName] ?? null;
    }
}
