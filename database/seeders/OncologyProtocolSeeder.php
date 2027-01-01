<?php

namespace Database\Seeders;

use App\Enums\Oncology\TreatmentModality;
use App\Models\OncologyProtocol;
use Illuminate\Database\Seeder;

class OncologyProtocolSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'code' => 'REF-AC-T',
                'name' => 'AC-T (قالب مرجعي — سرطان الثدي)',
                'cancer_type' => 'سرطان الثدي',
                'modality' => TreatmentModality::Chemotherapy->value,
                'cycle_length_days' => 21,
                'default_total_cycles' => 8,
                'regimen_drugs' => [
                    ['name' => 'Doxorubicin', 'route' => 'IV', 'schedule_days' => 'Cycles 1-4 (Day 1)', 'notes' => 'الجرعة يحددها الطبيب المعالج فقط'],
                    ['name' => 'Cyclophosphamide', 'route' => 'IV', 'schedule_days' => 'Cycles 1-4 (Day 1)', 'notes' => 'الجرعة يحددها الطبيب المعالج فقط'],
                    ['name' => 'Paclitaxel', 'route' => 'IV', 'schedule_days' => 'Cycles 5-8', 'notes' => 'الجرعة يحددها الطبيب المعالج فقط'],
                ],
                'reference_source' => 'NCCN Breast Cancer Clinical Practice Guideline (Reference Template)',
                'notes' => 'قالب هيكلي قابل للتخصيص — لا يتضمن جرعات محسوبة تلقائياً؛ تُسجَّل الجرعات بواسطة طبيب الأورام فقط.',
            ],
            [
                'code' => 'REF-FOLFOX',
                'name' => 'FOLFOX (قالب مرجعي — أورام القولون والمستقيم)',
                'cancer_type' => 'سرطان القولون والمستقيم',
                'modality' => TreatmentModality::Chemotherapy->value,
                'cycle_length_days' => 14,
                'default_total_cycles' => 12,
                'regimen_drugs' => [
                    ['name' => 'Oxaliplatin', 'route' => 'IV', 'schedule_days' => 'Day 1', 'notes' => 'الجرعة يحددها الطبيب المعالج فقط'],
                    ['name' => 'Leucovorin', 'route' => 'IV', 'schedule_days' => 'Day 1', 'notes' => 'الجرعة يحددها الطبيب المعالج فقط'],
                    ['name' => 'Fluorouracil (5-FU)', 'route' => 'IV', 'schedule_days' => 'Day 1-2', 'notes' => 'الجرعة يحددها الطبيب المعالج فقط'],
                ],
                'reference_source' => 'NCCN Colon/Rectal Cancer Guideline (Reference Template)',
                'notes' => 'قالب هيكلي قابل للتخصيص بواسطة الطبيب.',
            ],
            [
                'code' => 'REF-R-CHOP',
                'name' => 'R-CHOP (قالب مرجعي — الليمفوما)',
                'cancer_type' => 'ليمفوما اللاهودجكين',
                'modality' => TreatmentModality::Combined->value,
                'cycle_length_days' => 21,
                'default_total_cycles' => 6,
                'regimen_drugs' => [
                    ['name' => 'Rituximab', 'route' => 'IV', 'schedule_days' => 'Day 1', 'notes' => 'الجرعة يحددها الطبيب المعالج فقط'],
                    ['name' => 'Cyclophosphamide', 'route' => 'IV', 'schedule_days' => 'Day 1', 'notes' => 'الجرعة يحددها الطبيب المعالج فقط'],
                    ['name' => 'Doxorubicin', 'route' => 'IV', 'schedule_days' => 'Day 1', 'notes' => 'الجرعة يحددها الطبيب المعالج فقط'],
                    ['name' => 'Vincristine', 'route' => 'IV', 'schedule_days' => 'Day 1', 'notes' => 'الجرعة يحددها الطبيب المعالج فقط'],
                    ['name' => 'Prednisone', 'route' => 'PO', 'schedule_days' => 'Days 1-5', 'notes' => 'الجرعة يحددها الطبيب المعالج فقط'],
                ],
                'reference_source' => 'NCCN B-Cell Lymphomas Guideline (Reference Template)',
                'notes' => 'قالب هيكلي قابل للتخصيص بواسطة الطبيب.',
            ],
            [
                'code' => 'REF-IO-PD1',
                'name' => 'علاج مناعي مضاد لـ PD-1 (قالب مرجعي)',
                'cancer_type' => 'متعدد الأنواع حسب المؤشرات الجزيئية',
                'modality' => TreatmentModality::Immunotherapy->value,
                'cycle_length_days' => 21,
                'default_total_cycles' => null,
                'regimen_drugs' => [
                    ['name' => 'Anti-PD-1 / Anti-PD-L1 Agent', 'route' => 'IV', 'schedule_days' => 'Day 1', 'notes' => 'يحدد الطبيب الدواء والجرعة وفق المؤشرات الجزيئية'],
                ],
                'reference_source' => 'NCCN / ESMO Immunotherapy Reference Template',
                'notes' => 'يتطلب مراجعة المؤشرات المناعية (PD-L1/MSI/TMB) بواسطة طبيب الأورام.',
            ],
            [
                'code' => 'REF-RT-EBRT',
                'name' => 'علاج إشعاعي خارجي (EBRT — قالب مرجعي)',
                'cancer_type' => 'متعدد الأنواع',
                'modality' => TreatmentModality::Radiotherapy->value,
                'cycle_length_days' => 1,
                'default_total_cycles' => null,
                'regimen_drugs' => [],
                'reference_source' => 'Institutional Radiation Oncology Protocol Template',
                'notes' => 'يحدد طبيب العلاج الإشعاعي الموقع والجرعة الكلية (Gy) وعدد الجلسات.',
            ],
        ];

        foreach ($templates as $template) {
            OncologyProtocol::updateOrCreate(
                ['doctor_id' => null, 'code' => $template['code']],
                array_merge($template, ['doctor_id' => null, 'is_active' => true])
            );
        }
    }
}
