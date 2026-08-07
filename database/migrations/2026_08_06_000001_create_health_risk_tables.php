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
        Schema::create('health_risk_rules', function (Blueprint $table) {
            $table->id();
            $table->string('rule_code', 50)->unique();
            $table->string('condition_type', 50); // DrugInteraction, AgeConditionFlag, ChronicConditionFlag, DrugChronicInteraction
            $table->json('trigger_conditions');
            $table->text('finding_text_ar');
            $table->text('recommended_action_ar');
            $table->string('severity_level', 20)->default('medium'); // low, medium, high
            $table->text('source_reference');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('patient_risk_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('generated_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->json('raw_findings');
            $table->text('formatted_message_ar')->nullable();
            $table->text('edited_message_ar')->nullable();
            $table->string('status', 30)->default('draft');
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->string('sent_channel', 30)->nullable();
            $table->boolean('content_safety_flagged')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('patient_portal_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('risk_report_id')->nullable()->constrained('patient_risk_reports')->nullOnDelete();
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_portal_messages');
        Schema::dropIfExists('patient_risk_reports');
        Schema::dropIfExists('health_risk_rules');
    }
};
