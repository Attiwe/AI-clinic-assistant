<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pharmacy extends Authenticatable
{
    use BelongsToDoctor, HasFactory, Notifiable;

    protected $fillable = [
        'doctor_id',
        'branch_id',
        'name',
        'email',
        'password',
        'address',
        'phone',
        'details',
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
            'details' => 'array',
        ];
    }

    /**
     * Get the prescriptions sent to this pharmacy.
     */
    public function prescriptions(): BelongsToMany
    {
        return $this->belongsToMany(Prescription::class, 'prescription_pharmacy')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(PharmacyNotification::class, 'pharmacy_id');
    }

    public function unreadNotificationsCount(): int
    {
        return $this->notifications()->unread()->count();
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}
