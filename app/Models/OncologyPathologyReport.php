<?php

namespace App\Models;

use App\Enums\Oncology\PathologyReportType;
use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class OncologyPathologyReport extends Model
{
    use BelongsToDoctor, HasFactory, SoftDeletes;

    protected $fillable = [
        'doctor_id',
        'patient_id',
        'branch_id',
        'oncology_profile_id',
        'report_type',
        'title',
        'specimen_site',
        'lab_name',
        'pathologist_name',
        'accession_number',
        'specimen_date',
        'report_date',
        'summary',
        'findings',
        'ihc_markers',
        'molecular_markers',
        'doctor_interpretation',
        'file_path',
        'original_file_name',
        'file_mime_type',
        'file_size',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'report_type' => PathologyReportType::class,
            'specimen_date' => 'date',
            'report_date' => 'date',
            'ihc_markers' => 'array',
            'molecular_markers' => 'array',
            'file_size' => 'integer',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(OncologyProfile::class, 'oncology_profile_id');
    }

    public function hasFile(): bool
    {
        return ! empty($this->file_path) && Storage::disk('local')->exists($this->file_path);
    }

    public function getIsImageAttribute(): bool
    {
        return str_starts_with((string) $this->file_mime_type, 'image/');
    }

    public function getFormattedFileSizeAttribute(): ?string
    {
        if (! $this->file_size) {
            return null;
        }
        if ($this->file_size < 1024) {
            return $this->file_size.' B';
        }
        if ($this->file_size < 1048576) {
            return round($this->file_size / 1024, 1).' KB';
        }

        return round($this->file_size / 1048576, 1).' MB';
    }
}
