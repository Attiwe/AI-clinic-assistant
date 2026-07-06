<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MedicalRequestAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'medical_request_id',
        'uploaded_by_type',
        'uploaded_by_id',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'category',
        'notes',
    ];

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function medicalRequest(): BelongsTo
    {
        return $this->belongsTo(MedicalRequest::class);
    }

    // ──────────────────────────────────────────
    // Accessors & Helpers
    // ──────────────────────────────────────────

    public function getIsImageAttribute(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    public function getIsPdfAttribute(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes < 1024) {
            return $bytes.' B';
        }
        if ($bytes < 1048576) {
            return round($bytes / 1024, 1).' KB';
        }

        return round($bytes / 1048576, 1).' MB';
    }

    public function existsOnDisk(): bool
    {
        return Storage::disk('local')->exists($this->file_path);
    }
}
