<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('predictive_risk_assessments');

        Schema::create('predictive_risk_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('status')->default('active'); // active, superseded, dismissed
            $table->json('risk_findings')->nullable();
            $table->json('biomarker_trends')->nullable();
            $table->string('data_snapshot_hash')->nullable();
            $table->string('engine_version')->default('1.0');
            $table->string('ai_model_used')->nullable();
            $table->boolean('requires_physician_review')->default(true);
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'doctor_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predictive_risk_assessments');
    }
};
