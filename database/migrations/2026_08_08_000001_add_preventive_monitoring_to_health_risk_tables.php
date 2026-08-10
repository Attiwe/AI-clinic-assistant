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
        Schema::table('health_risk_rules', function (Blueprint $table) {
            $table->string('risk_type', 30)->default('safety')->after('condition_type'); // safety, preventive_monitoring
            $table->string('risk_category', 50)->nullable()->after('risk_type'); // e.g., cardiovascular, renal, metabolic
            $table->string('rule_version', 10)->default('1.0')->after('rule_code');
            $table->text('potential_risk_ar')->nullable()->after('finding_text_ar');
            $table->text('monitoring_action_ar')->nullable()->after('recommended_action_ar');
            $table->integer('monitoring_interval')->nullable()->after('monitoring_action_ar');
            $table->string('monitoring_interval_unit', 20)->nullable()->after('monitoring_interval'); // days, weeks, months, years
            $table->string('time_horizon', 50)->nullable()->after('monitoring_interval_unit'); // e.g., 6 months, 1-3 years
            $table->string('evidence_strength', 20)->default('moderate')->after('time_horizon'); // weak, moderate, strong
            $table->string('verification_status', 20)->default('draft')->after('evidence_strength'); // draft, reviewed, approved
        });

        Schema::table('patient_risk_reports', function (Blueprint $table) {
            $table->string('rule_version', 20)->nullable()->after('raw_findings');
            $table->string('prompt_version', 20)->default('v1.0')->after('rule_version');
            $table->string('ai_model_used', 100)->nullable()->after('prompt_version');
            $table->timestamp('generated_at')->nullable()->after('ai_model_used');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patient_risk_reports', function (Blueprint $table) {
            $table->dropColumn(['rule_version', 'prompt_version', 'ai_model_used', 'generated_at']);
        });

        Schema::table('health_risk_rules', function (Blueprint $table) {
            $table->dropColumn([
                'risk_type',
                'risk_category',
                'rule_version',
                'potential_risk_ar',
                'monitoring_action_ar',
                'monitoring_interval',
                'monitoring_interval_unit',
                'time_horizon',
                'evidence_strength',
                'verification_status',
            ]);
        });
    }
};
