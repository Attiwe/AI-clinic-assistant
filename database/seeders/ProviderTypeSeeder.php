<?php

namespace Database\Seeders;

use App\Enums\ProviderType as ProviderTypeEnum;
use App\Models\ProviderType;
use Illuminate\Database\Seeder;

class ProviderTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'slug' => ProviderTypeEnum::Radiology->value,
                'name' => ProviderTypeEnum::Radiology->label(),
                'name_en' => ProviderTypeEnum::Radiology->labelEn(),
                'icon' => ProviderTypeEnum::Radiology->icon(),
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => ProviderTypeEnum::Laboratory->value,
                'name' => ProviderTypeEnum::Laboratory->label(),
                'name_en' => ProviderTypeEnum::Laboratory->labelEn(),
                'icon' => ProviderTypeEnum::Laboratory->icon(),
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => ProviderTypeEnum::Physiotherapy->value,
                'name' => ProviderTypeEnum::Physiotherapy->label(),
                'name_en' => ProviderTypeEnum::Physiotherapy->labelEn(),
                'icon' => ProviderTypeEnum::Physiotherapy->icon(),
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => ProviderTypeEnum::Other->value,
                'name' => ProviderTypeEnum::Other->label(),
                'name_en' => ProviderTypeEnum::Other->labelEn(),
                'icon' => ProviderTypeEnum::Other->icon(),
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($types as $type) {
            ProviderType::updateOrCreate(
                ['slug' => $type['slug']],
                $type
            );
        }
    }
}
