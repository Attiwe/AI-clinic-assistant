<?php

namespace App\Models;

use App\Enums\ServiceRequestFileType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class ServiceRequestFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'service_request_id',
        'uploaded_by_type',
        'uploaded_by_id',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'file_type',
        'description',
        'is_final_report',
        'metadata',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'file_type' => ServiceRequestFileType::class,
            'file_size' => 'integer',
            'is_final_report' => 'boolean',
            'metadata' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ServiceRequestFile $file) {
            if (empty($file->uuid)) {
                $file->uuid = (string) Str::uuid();
            }
        });
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    /**
     * Generate a signed URL for downloading the file.
     */
    public function getSignedDownloadUrl(int $ttlMinutes = 30): string
    {
        return URL::temporarySignedRoute(
            'service-requests.files.signed-download',
            now()->addMinutes($ttlMinutes),
            ['file' => $this->uuid]
        );
    }

    public function getFileSizeForHumansAttribute(): string
    {
        $bytes = $this->file_size;

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1).' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1).' KB';
        }

        return $bytes.' B';
    }

    public function getFileTypeLabelAttribute(): string
    {
        return $this->file_type->label();
    }

    public function getFileTypeIconAttribute(): string
    {
        return $this->file_type->icon();
    }
}
