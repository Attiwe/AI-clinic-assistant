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
        Schema::create('medical_requests', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('radiology_id')->nullable()->constrained('radiologies')->nullOnDelete();
            $table->foreignId('service_provider_id')->constrained('service_providers')->cascadeOnDelete();
            $table->foreignId('provider_type_id')->constrained('provider_types')->cascadeOnDelete();
            $table->string('request_type', 50); // e.g. 'radiology', 'lab_test'
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('body_part', 100)->nullable();
            $table->text('clinical_info')->nullable();
            $table->string('priority', 20)->default('normal'); // normal, urgent, emergency
            $table->string('status', 50)->default('pending'); // pending, received, under_review, in_progress, completed, rejected, cancelled
            $table->text('result_summary')->nullable();
            $table->text('center_notes')->nullable();
            $table->text('doctor_notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['service_provider_id', 'status']);
            $table->index(['doctor_id', 'status']);
            $table->index(['patient_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_requests');
    }
};
