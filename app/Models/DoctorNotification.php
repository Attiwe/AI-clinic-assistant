<?php

namespace App\Models;

use App\Traits\BelongsToDoctor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorNotification extends Model
{
    use BelongsToDoctor;

    protected $table = 'doctor_notifications';

    protected $fillable = [
        'doctor_id', 'branch_id', 'type', 'title', 'body',
        'data', 'unique_notification_key', 'priority', 'read_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'read_at' => 'datetime',
        ];
    }

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::saved(function (DoctorNotification $notification) {
            $notification->doctor?->clearUnreadNotificationsCache();
        });

        static::deleted(function (DoctorNotification $notification) {
            $notification->doctor?->clearUnreadNotificationsCache();
        });
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function scopeCritical($query)
    {
        return $query->where('priority', 'critical');
    }
}
