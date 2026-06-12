<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class OrthodonticPhoto extends Model
{
    use BelongsToDoctor, HasFactory;

    protected $fillable = [
        'orthodontic_case_id',
        'doctor_id',
        'photo_path',
        'photo_type',
        'description',
        'taken_at',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'taken_at' => 'date',
        ];
    }

    // Relationships
    public function case(): BelongsTo
    {
        return $this->belongsTo(OrthodonticCase::class, 'orthodontic_case_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    // Accessors
    public function getPhotoUrlAttribute(): string
    {
        return Storage::url($this->photo_path);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->photo_type) {
            'before' => 'قبل العلاج',
            'after' => 'بعد العلاج',
            'progress' => 'متابعة مرحلية',
            'xray' => 'صورة أشعة',
            default => $this->photo_type,
        };
    }
}
