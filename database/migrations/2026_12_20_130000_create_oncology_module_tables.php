<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Oncology Patient Profile & Staging
        Schema::create('oncology_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();

            $table->string('cancer_type');
            $table->string('primary_site');
            $table->string('icd_o_code', 32)->nullable();
            $table->string('histological_type')->nullable();
            $table->string('tumor_grade', 64)->nullable();
            $table->string('laterality', 32)->nullable(); // right, left, bilateral, midline, na

            $table->string('staging_system', 64)->default('TNM'); // TNM, FIGO, Ann Arbor, Binet, Rai, Other
            $table->string('stage_type', 32)->nullable(); // clinical, pathologic, post_neoadjuvant
            $table->string('tnm_t', 32)->nullable();
            $table->string('tnm_n', 32)->nullable();
            $table->string('tnm_m', 32)->nullable();
            $table->string('overall_stage', 64)->nullable();
            $table->string('staging_reference')->nullable(); // e.g., AJCC 8th Edition

            $table->date('diagnosis_date')->nullable();
            $table->date('staging_date')->nullable();
            $table->text('clinical_history')->nullable();
            $table->boolean('has_metastasis')->default(false);
            $table->json('metastasis_sites')->nullable();
            $table->text('metastasis_notes')->nullable();
            $table->unsignedTinyInteger('ecog_score')->nullable(); // 0-5
            $table->string('treatment_intent', 32)->nullable();
            $table->string('disease_status', 64)->default('active'); // active, remission, progression, recurrence, surveillance, palliative
            $table->json('staging_history')->nullable(); // longitudinal staging changes

            $table->timestamps();
            $table->softDeletes();

            $table->index(['doctor_id', 'patient_id'], 'onc_profiles_doc_pat_idx');
            $table->index(['doctor_id', 'branch_id', 'disease_status'], 'onc_profiles_tenant_status_idx');
            $table->index('cancer_type', 'onc_profiles_cancer_idx');
        });

        // 2. Biopsies, Histopathology, IHC, Molecular & Genetic Reports
        Schema::create('oncology_pathology_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('oncology_profile_id')->nullable()->constrained('oncology_profiles')->nullOnDelete();

            $table->string('report_type', 32); // biopsy, histopathology, ihc, molecular, genetic, cytology
            $table->string('title');
            $table->string('specimen_site')->nullable();
            $table->string('lab_name')->nullable();
            $table->string('pathologist_name')->nullable();
            $table->string('accession_number', 100)->nullable();
            $table->date('specimen_date')->nullable();
            $table->date('report_date');
            $table->text('summary')->nullable();
            $table->text('findings')->nullable();
            $table->json('ihc_markers')->nullable(); // [{marker, result, intensity, percentage, notes}]
            $table->json('molecular_markers')->nullable(); // [{marker, status, variant, method, notes}]
            $table->text('doctor_interpretation')->nullable();

            // Protected private file attachment (stored on local disk = storage/app/private)
            $table->string('file_path')->nullable();
            $table->string('original_file_name')->nullable();
            $table->string('file_mime_type', 120)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['doctor_id', 'patient_id', 'report_date'], 'onc_path_doc_pat_date_idx');
            $table->index(['oncology_profile_id', 'report_type'], 'onc_path_profile_type_idx');
        });

        // 3. Configurable Oncology Protocols Library (No hardcoded clinical regimens)
        Schema::create('oncology_protocols', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->nullable()->constrained('users')->cascadeOnDelete(); // null = global reference template
            $table->string('code', 64)->nullable();
            $table->string('name');
            $table->string('cancer_type')->nullable();
            $table->string('modality', 32); // chemotherapy, immunotherapy, targeted_therapy, radiotherapy, hormonal, combined, supportive
            $table->unsignedSmallInteger('cycle_length_days')->nullable();
            $table->unsignedSmallInteger('default_total_cycles')->nullable();
            $table->json('regimen_drugs')->nullable(); // [{name, route, schedule_days, notes}] - no auto-calculated patient doses
            $table->string('reference_source')->nullable(); // e.g., NCCN / ESMO / institutional guideline
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['doctor_id', 'is_active']);
            $table->index('modality');
        });

        // 4. Treatment Plans (Chemo, Immunotherapy, Targeted, Radiotherapy, Hormonal)
        Schema::create('oncology_treatment_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('oncology_profile_id')->nullable()->constrained('oncology_profiles')->nullOnDelete();
            $table->foreignId('protocol_id')->nullable()->constrained('oncology_protocols')->nullOnDelete();

            $table->string('plan_name');
            $table->string('modality', 32);
            $table->string('intent', 32)->nullable();
            $table->string('line_of_therapy', 64)->nullable(); // 1st line, 2nd line, maintenance, etc.
            $table->string('status', 32)->default('planned'); // planned, active, on_hold, completed, discontinued

            $table->date('start_date')->nullable();
            $table->date('expected_end_date')->nullable();
            $table->date('actual_end_date')->nullable();
            $table->unsignedSmallInteger('total_cycles')->nullable();
            $table->unsignedSmallInteger('cycle_length_days')->nullable();

            // Recorded strictly by the treating physician (never AI-calculated)
            $table->json('prescribed_drugs')->nullable(); // [{name, dose, unit, route, schedule, notes}]
            $table->decimal('reference_weight_kg', 6, 2)->nullable();
            $table->decimal('reference_bsa_m2', 5, 3)->nullable();

            // Radiotherapy-specific fields
            $table->string('radiotherapy_site')->nullable();
            $table->decimal('radiotherapy_total_dose_gy', 7, 2)->nullable();
            $table->unsignedSmallInteger('radiotherapy_fractions')->nullable();
            $table->decimal('radiotherapy_daily_dose_gy', 6, 2)->nullable();
            $table->string('radiotherapy_technique', 100)->nullable(); // IMRT, VMAT, 3D-CRT, SBRT, etc.

            $table->string('response_status', 32)->nullable(); // CR, PR, SD, PD, NE
            $table->text('response_notes')->nullable();
            $table->string('discontinuation_reason')->nullable();
            $table->text('clinical_notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['doctor_id', 'patient_id', 'status'], 'onc_plans_doc_pat_status_idx');
            $table->index(['doctor_id', 'branch_id', 'modality'], 'onc_plans_tenant_mod_idx');
        });

        // 5. Individual Treatment Cycles & Sessions
        Schema::create('oncology_treatment_cycles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('treatment_plan_id')->constrained('oncology_treatment_plans')->cascadeOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->nullOnDelete();

            $table->unsignedSmallInteger('cycle_number');
            $table->unsignedSmallInteger('session_number')->default(1);
            $table->date('scheduled_date');
            $table->date('actual_date')->nullable();
            $table->string('status', 32)->default('scheduled'); // scheduled, in_progress, completed, delayed, cancelled, skipped
            $table->unsignedSmallInteger('delay_days')->nullable();
            $table->text('delay_reason')->nullable();

            $table->json('administered_drugs')->nullable(); // [{name, dose, unit, route, notes}]
            $table->unsignedSmallInteger('radiotherapy_fraction_number')->nullable();
            $table->decimal('radiotherapy_dose_given_gy', 6, 2)->nullable();
            $table->text('pre_treatment_assessment')->nullable();
            $table->text('clinical_notes')->nullable();
            $table->string('completed_by_name')->nullable();

            $table->timestamps();

            $table->index(['treatment_plan_id', 'cycle_number', 'session_number'], 'onc_cycles_plan_num_idx');
            $table->index(['doctor_id', 'branch_id', 'status', 'scheduled_date'], 'onc_cycles_tenant_status_idx');
        });

        // 6. Configurable Clinical Lab Thresholds (Doctor-editable, referenced)
        Schema::create('oncology_clinical_thresholds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->nullable()->constrained('users')->cascadeOnDelete(); // null = global reference default
            $table->string('panel_category', 32); // cbc, liver, renal, electrolytes, tumor_markers, other
            $table->string('test_code', 64);
            $table->string('test_name_ar');
            $table->string('test_name_en')->nullable();
            $table->string('unit', 32)->nullable();

            $table->decimal('normal_min', 12, 4)->nullable();
            $table->decimal('normal_max', 12, 4)->nullable();
            $table->decimal('warning_min', 12, 4)->nullable();
            $table->decimal('warning_max', 12, 4)->nullable();
            $table->decimal('critical_min', 12, 4)->nullable();
            $table->decimal('critical_max', 12, 4)->nullable();

            $table->string('reference_source'); // e.g., CTCAE v5.0 / Institutional Lab Reference
            $table->text('alert_message_low_ar')->nullable();
            $table->text('alert_message_high_ar')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['doctor_id', 'test_code']);
            $table->index(['panel_category', 'is_active']);
        });

        // 7. Longitudinal Oncology Lab Results
        Schema::create('oncology_lab_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('treatment_cycle_id')->nullable()->constrained('oncology_treatment_cycles')->nullOnDelete();
            $table->foreignId('radiology_id')->nullable()->constrained('radiologies')->nullOnDelete();
            $table->foreignId('threshold_id')->nullable()->constrained('oncology_clinical_thresholds')->nullOnDelete();

            $table->string('panel_category', 32); // cbc, liver, renal, electrolytes, tumor_markers, other
            $table->string('test_code', 64);
            $table->string('test_name');
            $table->decimal('value_numeric', 14, 4);
            $table->string('unit', 32)->nullable();
            $table->date('test_date');
            $table->string('lab_name')->nullable();
            $table->decimal('lab_ref_min', 12, 4)->nullable();
            $table->decimal('lab_ref_max', 12, 4)->nullable();

            $table->string('flag', 32)->default('normal'); // normal, low, high, warning_low, warning_high, critical_low, critical_high
            $table->text('alert_message')->nullable();
            $table->string('threshold_reference')->nullable();
            $table->boolean('requires_doctor_review')->default(false);
            $table->timestamp('reviewed_at')->nullable();
            $table->string('reviewed_by_name')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['doctor_id', 'patient_id', 'test_code', 'test_date'], 'onc_labs_patient_code_date_idx');
            $table->index(['doctor_id', 'branch_id', 'requires_doctor_review'], 'onc_labs_review_idx');
        });

        // 8. Oncology Imaging Response Assessments (Extends existing radiologies table!)
        Schema::create('oncology_imaging_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('radiology_id')->constrained('radiologies')->cascadeOnDelete();
            $table->foreignId('previous_radiology_id')->nullable()->constrained('radiologies')->nullOnDelete();
            $table->foreignId('treatment_plan_id')->nullable()->constrained('oncology_treatment_plans')->nullOnDelete();

            $table->string('assessment_system', 32)->default('recist_1_1'); // recist_1_1, deauville, irecist, lugano, clinical, other
            $table->string('recist_category', 16)->nullable(); // CR, PR, SD, PD, NE
            $table->unsignedTinyInteger('deauville_score')->nullable(); // 1-5
            $table->decimal('target_lesions_sum_mm', 8, 2)->nullable();
            $table->decimal('baseline_sum_mm', 8, 2)->nullable();
            $table->decimal('percent_change', 7, 2)->nullable();
            $table->boolean('new_lesions_detected')->default(false);

            $table->text('original_report_summary')->nullable();
            $table->text('doctor_interpretation')->nullable();
            $table->text('comparison_notes')->nullable();
            $table->date('assessed_at');

            $table->timestamps();

            $table->unique('radiology_id');
            $table->index(['doctor_id', 'patient_id', 'assessed_at'], 'onc_img_assess_patient_idx');
        });

        // 9. Adverse Events Monitoring (CTCAE)
        Schema::create('oncology_adverse_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('treatment_plan_id')->nullable()->constrained('oncology_treatment_plans')->nullOnDelete();
            $table->foreignId('treatment_cycle_id')->nullable()->constrained('oncology_treatment_cycles')->nullOnDelete();

            $table->string('event_term');
            $table->string('category', 100)->nullable(); // Hematologic, Gastrointestinal, Neurologic, etc.
            $table->string('ctcae_version', 16)->default('5.0');
            $table->unsignedTinyInteger('ctcae_grade')->nullable(); // 1-5
            $table->string('severity_label', 64)->nullable();
            $table->date('onset_date');
            $table->date('resolution_date')->nullable();
            $table->string('outcome', 32)->default('ongoing'); // ongoing, resolving, resolved, sequelae, fatal
            $table->string('causality', 32)->nullable(); // unrelated, unlikely, possible, probable, definite
            $table->string('action_taken', 32)->default('none'); // none, supportive_care, dose_delay, dose_reduction, discontinued, hospitalized
            $table->boolean('is_serious')->default(false);
            $table->text('description')->nullable();
            $table->text('management_notes')->nullable();
            $table->json('progression_history')->nullable(); // [{date, grade, outcome, note, recorded_by}]

            $table->timestamps();
            $table->softDeletes();

            $table->index(['doctor_id', 'patient_id', 'onset_date'], 'onc_ae_patient_date_idx');
            $table->index(['doctor_id', 'branch_id', 'ctcae_grade', 'outcome'], 'onc_ae_grade_outcome_idx');
        });

        // 10. Oncology AI Insights (Traceable, Safety-Validated, Physician-Reviewed)
        Schema::create('oncology_ai_insights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();

            $table->string('insight_type', 48); // history_summary, lab_trends, treatment_timeline, imaging_comparison, full_review
            $table->longText('content');
            $table->json('clinical_alerts')->nullable();
            $table->json('missing_information')->nullable();
            $table->json('sources')->nullable(); // [{type, id, date, label}]
            $table->boolean('safety_passed')->default(true);
            $table->json('safety_flags')->nullable();
            $table->boolean('requires_physician_review')->default(true);
            $table->string('generation_mode', 32)->default('structured_deterministic'); // llm_assisted, structured_deterministic
            $table->string('model_used', 120)->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('reviewed_by_name')->nullable();

            $table->timestamps();

            $table->index(['doctor_id', 'patient_id', 'insight_type'], 'onc_ai_patient_type_idx');
        });

        // 11. Immutable Clinical Audit Logs
        Schema::create('oncology_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('patient_id')->nullable()->constrained('patients')->nullOnDelete();
            $table->string('actor_type', 64);
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('actor_name')->nullable();
            $table->string('action', 48); // created, updated, deleted, reviewed, file_uploaded, file_viewed, file_downloaded, ai_generated
            $table->string('auditable_type', 120);
            $table->unsignedBigInteger('auditable_id');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['doctor_id', 'patient_id', 'created_at'], 'onc_audit_patient_idx');
            $table->index(['auditable_type', 'auditable_id'], 'onc_audit_entity_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oncology_audit_logs');
        Schema::dropIfExists('oncology_ai_insights');
        Schema::dropIfExists('oncology_adverse_events');
        Schema::dropIfExists('oncology_imaging_assessments');
        Schema::dropIfExists('oncology_lab_results');
        Schema::dropIfExists('oncology_clinical_thresholds');
        Schema::dropIfExists('oncology_treatment_cycles');
        Schema::dropIfExists('oncology_treatment_plans');
        Schema::dropIfExists('oncology_protocols');
        Schema::dropIfExists('oncology_pathology_reports');
        Schema::dropIfExists('oncology_profiles');
    }
};
