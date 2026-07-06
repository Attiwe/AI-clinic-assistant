<?php

namespace App\Models;

use App\Enums\ProviderType as ProviderTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProviderType extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'name_en',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'slug' => ProviderTypeEnum::class,
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function serviceProviders(): HasMany
    {
        return $this->hasMany(ServiceProvider::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
