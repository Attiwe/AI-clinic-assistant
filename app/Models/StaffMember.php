<?php

namespace App\Models;

use Database\Factories\StaffMemberFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class StaffMember extends Authenticatable
{
    /** @use HasFactory<StaffMemberFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'doctor_id',
        'branch_id',
        'name',
        'email',
        'password',
        'phone',
        'job_title',
        'permissions',
        'is_active',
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
            'permissions' => 'array',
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

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    // ──────────────────────────────────────────
    // Permission Helpers
    // ──────────────────────────────────────────

    /**
     * Check if this staff member has a specific permission.
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions ?? []);
    }

    /**
     * Check if this staff member has any of the given permissions.
     *
     * @param  list<string>  $permissions
     */
    public function hasAnyPermission(array $permissions): bool
    {
        $staffPermissions = $this->permissions ?? [];

        foreach ($permissions as $permission) {
            if (in_array($permission, $staffPermissions)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Grant additional permissions to this staff member.
     *
     * @param  list<string>  $permissions
     */
    public function grantPermissions(array $permissions): void
    {
        $current = $this->permissions ?? [];
        $this->permissions = array_values(array_unique(array_merge($current, $permissions)));
        $this->save();
    }

    /**
     * Revoke permissions from this staff member.
     *
     * @param  list<string>  $permissions
     */
    public function revokePermissions(array $permissions): void
    {
        $current = $this->permissions ?? [];
        $this->permissions = array_values(array_diff($current, $permissions));
        $this->save();
    }

    /**
     * Replace all permissions with the given set.
     *
     * @param  list<string>  $permissions
     */
    public function syncPermissions(array $permissions): void
    {
        $this->permissions = array_values(array_unique($permissions));
        $this->save();
    }

    // ──────────────────────────────────────────
    // Fallback/Delegate Helpers for Layout Compat
    // ──────────────────────────────────────────

    /**
     * Check if the staff's doctor has a specific feature enabled.
     */
    public function hasFeature(string $feature): bool
    {
        return $this->doctor ? $this->doctor->hasFeature($feature) : false;
    }

    /**
     * Get the unread followups count for the staff's doctor.
     */
    public function unreadFollowupsCount(): int
    {
        return $this->doctor ? $this->doctor->unreadFollowupsCount() : 0;
    }

    /**
     * Get the unread notifications count for the staff.
     */
    public function unreadNotificationsCount(): int
    {
        return 0;
    }

    /**
     * Check if the staff's doctor is on trial.
     */
    public function isOnTrial(): bool
    {
        return $this->doctor ? $this->doctor->isOnTrial() : false;
    }

    /**
     * Get the remaining trial days for the staff's doctor.
     */
    public function trialDaysRemaining(): int
    {
        return $this->doctor ? $this->doctor->trialDaysRemaining() : 0;
    }
}
