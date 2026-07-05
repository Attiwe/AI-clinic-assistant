<?php

namespace App\Models;

use App\Enums\ProviderType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class MedicalProvider extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'uuid',
        'doctor_id',
        'branch_id',
        'name',
        'name_en',
        'type',
        'email',
        'password',
        'phone',
        'address',
        'city',
        'logo',
        'license_number',
        'description',
        'services',
        'working_hours',
        'settings',
        'is_active',
        'is_verified',
        'verified_at',
        'contact_person',
        'contact_phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'type' => ProviderType::class,
            'services' => 'array',
            'working_hours' => 'array',
            'settings' => 'array',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (MedicalProvider $provider) {
            if (empty($provider->uuid)) {
                $provider->uuid = (string) Str::uuid();
            }
        });

        static::addGlobalScope('doctor', function (Builder $query) {
            if (auth()->check() && auth()->user() instanceof Doctor) {
                $query->where(function ($q) {
                    $q->whereNull('medical_providers.doctor_id')
                        ->orWhere('medical_providers.doctor_id', auth()->id());
                });
            }
        });

        static::addGlobalScope('branch', function (Builder $query) {
            if (auth()->check() && auth()->user() instanceof Doctor) {
                $branchId = current_branch_id();
                if ($branchId) {
                    $query->where(function ($q) use ($branchId) {
                        $q->whereNull('medical_providers.branch_id')
                            ->orWhere('medical_providers.branch_id', $branchId);
                    });
                }
            }
        });
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function serviceCatalog(): HasMany
    {
        return $this->hasMany(ProviderServiceCatalog::class, 'provider_id');
    }

    public function serviceRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class, 'provider_id');
    }

    public function favoritedByDoctors(): BelongsToMany
    {
        return $this->belongsToMany(Doctor::class, 'doctor_provider_favorites', 'provider_id', 'doctor_id')
            ->withPivot('notes')
            ->withTimestamps();
    }

    // ──────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('is_verified', true);
    }

    public function scopeByType(Builder $query, ProviderType $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeByCity(Builder $query, string $city): Builder
    {
        return $query->where('city', $city);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'LIKE', "%{$term}%")
                ->orWhere('name_en', 'LIKE', "%{$term}%")
                ->orWhere('phone', 'LIKE', "%{$term}%")
                ->orWhere('city', 'LIKE', "%{$term}%");
        });
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    public function getTypeLabelAttribute(): string
    {
        return $this->type->label();
    }

    public function getTypeIconAttribute(): string
    {
        return $this->type->icon();
    }

    public function isActiveAndVerified(): bool
    {
        return $this->is_active && $this->is_verified;
    }
}
