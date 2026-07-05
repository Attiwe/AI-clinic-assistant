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
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('request_number')->unique();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('provider_id')->constrained('medical_providers')->cascadeOnDelete();
            $table->foreignId('catalog_item_id')->nullable()->constrained('provider_service_catalog')->nullOnDelete();
            $table->string('type');
            $table->string('category')->nullable();
            $table->string('title');
            $table->text('clinical_indication')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('notes')->nullable();
            $table->string('urgency')->default('routine');
            $table->string('status')->default('draft');
            $table->unsignedInteger('priority')->default(0);
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('sample_collected_at')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('rejected_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->dateTime('expires_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->text('provider_notes')->nullable();
            $table->text('provider_report')->nullable();
            $table->text('result_summary')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['doctor_id', 'status']);
            $table->index(['provider_id', 'status']);
            $table->index('patient_id');
            $table->index('request_number');
            $table->index(['type', 'status']);
            $table->index(['urgency', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};
