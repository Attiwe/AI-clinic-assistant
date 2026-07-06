<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class ServiceProvider extends Authenticatable
{
    use BelongsToDoctor, HasFactory, Notifiable;

    protected $fillable = [
        'doctor_id',
        'provider_type_id',
        'name',
        'email',
        'password',
        'phone',
        'address',
        'logo',
        'license_number',
        'details',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'details' => 'array',
            'is_active' => 'boolean',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function providerType(): BelongsTo
    {
        return $this->belongsTo(ProviderType::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(ServiceProviderUser::class);
    }

    public function medicalRequests(): HasMany
    {
        return $this->hasMany(MedicalRequest::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(ServiceProviderNotification::class);
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    public function unreadNotificationsCount(): int
    {
        return $this->notifications()->unread()->count();
    }

    /**
     * Scope a query to only include active service providers.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
