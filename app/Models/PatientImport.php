<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientImport extends Model
{
    use BelongsToDoctor;

    protected $fillable = [
        'batch_uuid',
        'doctor_id',
        'original_filename',
        'stored_filepath',
        'file_size_bytes',
        'total_rows',
        'imported_count',
        'skipped_count',
        'failed_count',
        'duplicate_count',
        'status',
        'column_mapping',
        'errors_log',
        'summary',
        'started_at',
        'completed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'column_mapping' => 'array',
            'errors_log' => 'array',
            'summary' => 'array',
            'started_at' => 'datetime',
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

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function getSuccessRateAttribute(): float
    {
        if ($this->total_rows === 0) {
            return 0;
        }

        return round(($this->imported_count / $this->total_rows) * 100, 1);
    }

    /**
     * @return array<string, string>
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'pending' => ['label' => 'قيد الانتظار', 'color' => 'amber', 'icon' => '⏳'],
            'processing' => ['label' => 'جاري المعالجة', 'color' => 'blue', 'icon' => '⚙️'],
            'completed' => ['label' => 'مكتمل', 'color' => 'emerald', 'icon' => '✅'],
            'failed' => ['label' => 'فشل', 'color' => 'rose', 'icon' => '❌'],
            default => ['label' => $this->status, 'color' => 'gray', 'icon' => '❓'],
        };
    }
}
