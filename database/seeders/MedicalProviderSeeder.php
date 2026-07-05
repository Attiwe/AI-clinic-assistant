<?php

namespace Database\Seeders;

use App\Enums\ProviderType;
use App\Models\MedicalProvider;
use App\Models\ProviderServiceCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MedicalProviderSeeder extends Seeder
{
    public function run(): void
    {
        // Create a test Radiology Center
        $radio = MedicalProvider::updateOrCreate(
            ['email' => 'radiology@example.com'],
            [
                'name' => 'مركز النيل للأشعة',
                'name_en' => 'Nile Radiology Center',
                'type' => ProviderType::RadiologyCenter,
                'password' => Hash::make('password'),
                'phone' => '01001234567',
                'address' => 'شارع قصر العيني، القاهرة',
                'city' => 'القاهرة',
                'license_number' => 'LIC-111111',
                'is_active' => true,
                'is_verified' => true,
                'verified_at' => now(),
            ]
        );

        // Add services to catalog
        $radioServices = [
            ['code' => 'XRAY-CHEST', 'name' => 'أشعة سينية على الصدر', 'name_en' => 'Chest X-Ray', 'category' => 'X-Ray', 'price' => 200, 'turnaround_hours' => 2],
            ['code' => 'MRI-BRAIN', 'name' => 'أشعة رنين مغناطيسي على المخ', 'name_en' => 'Brain MRI', 'category' => 'MRI', 'price' => 1200, 'turnaround_hours' => 24],
            ['code' => 'CT-ABDOMEN', 'name' => 'أشعة مقطعية على البطن والحوض', 'name_en' => 'CT Abdomen & Pelvis', 'category' => 'CT Scan', 'price' => 800, 'turnaround_hours' => 12],
        ];

        foreach ($radioServices as $srv) {
            ProviderServiceCatalog::updateOrCreate(
                ['provider_id' => $radio->id, 'code' => $srv['code']],
                array_merge($srv, ['is_active' => true])
            );
        }

        // Create a test Laboratory
        $lab = MedicalProvider::updateOrCreate(
            ['email' => 'lab@example.com'],
            [
                'name' => 'معامل البرج للتحاليل',
                'name_en' => 'Al Borg Laboratories',
                'type' => ProviderType::Laboratory,
                'password' => Hash::make('password'),
                'phone' => '01119876543',
                'address' => 'شارع التحرير، الدقي، الجيزة',
                'city' => 'الجيزة',
                'license_number' => 'LIC-222222',
                'is_active' => true,
                'is_verified' => true,
                'verified_at' => now(),
            ]
        );

        $labServices = [
            ['code' => 'LAB-CBC', 'name' => 'صورة دم كاملة', 'name_en' => 'Complete Blood Count (CBC)', 'category' => 'تحاليل دم', 'price' => 150, 'turnaround_hours' => 4],
            ['code' => 'LAB-FBS', 'name' => 'سكر عشوائي في الدم', 'name_en' => 'Random Blood Sugar (RBS)', 'category' => 'تحاليل كيمياء', 'price' => 50, 'turnaround_hours' => 2],
            ['code' => 'LAB-LIPID', 'name' => 'دهنيات كاملة في الدم', 'name_en' => 'Lipid Profile', 'category' => 'تحاليل كيمياء', 'price' => 300, 'turnaround_hours' => 6],
        ];

        foreach ($labServices as $srv) {
            ProviderServiceCatalog::updateOrCreate(
                ['provider_id' => $lab->id, 'code' => $srv['code']],
                array_merge($srv, ['is_active' => true])
            );
        }
    }
}
