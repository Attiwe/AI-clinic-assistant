<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceProviderNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_provider_id',
        'type',
        'title',
        'body',
        'data',
        'unique_notification_key',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'read_at' => 'datetime',
        ];
    }

    public function serviceProvider(): BelongsTo
    {
        return $this->belongsTo(ServiceProvider::class);
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }
}
