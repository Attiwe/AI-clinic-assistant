<?php

namespace App\Services;

use App\Enums\ProviderType;
use App\Models\MedicalProvider;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class MedicalProviderService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function createProvider(array $data): MedicalProvider
    {
        return MedicalProvider::create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateProvider(MedicalProvider $provider, array $data): MedicalProvider
    {
        $provider->update($data);

        return $provider->fresh();
    }

    public function searchProviders(
        ?string $type = null,
        ?string $city = null,
        ?string $query = null,
        int $perPage = 15,
    ): LengthAwarePaginator {
        $builder = MedicalProvider::active()->verified();

        if ($type) {
            $providerType = ProviderType::tryFrom($type);
            if ($providerType) {
                $builder->byType($providerType);
            }
        }

        if ($city) {
            $builder->byCity($city);
        }

        if ($query) {
            $builder->search($query);
        }

        return $builder->latest()->paginate($perPage);
    }

    public function getProviderCatalog(MedicalProvider $provider, ?string $category = null): Collection
    {
        $query = $provider->serviceCatalog()->active();

        if ($category) {
            $query->byCategory($category);
        }

        return $query->orderBy('name')->get();
    }

    public function verifyProvider(MedicalProvider $provider): MedicalProvider
    {
        $provider->update([
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        return $provider->fresh();
    }

    public function suspendProvider(MedicalProvider $provider): MedicalProvider
    {
        $provider->update([
            'is_active' => false,
        ]);

        return $provider->fresh();
    }
}
