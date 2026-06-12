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
        Schema::create('orthodontic_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('brace_type', 50); // metal, ceramic, clear_aligners
            $table->string('status', 50)->default('active'); // active, completed, paused, cancelled
            $table->date('start_date');
            $table->unsignedInteger('estimated_duration_months');
            $table->decimal('total_amount', 10, 2);
            $table->decimal('paid_amount', 10, 2)->default(0.00);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('doctor_id');
            $table->index('patient_id');
            $table->index('status');
            $table->index('branch_id');
        });

        Schema::create('orthodontic_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orthodontic_case_id')->constrained('orthodontic_cases')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->nullOnDelete();
            $table->date('session_date');
            $table->unsignedInteger('session_number');
            $table->text('adjustments_made')->nullable();
            $table->text('doctor_notes')->nullable();
            $table->date('next_appointment_date')->nullable();
            $table->timestamps();

            $table->index('orthodontic_case_id');
            $table->index('doctor_id');
            $table->index('session_date');
        });

        Schema::create('orthodontic_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orthodontic_case_id')->constrained('orthodontic_cases')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->decimal('amount', 10, 2);
            $table->date('payment_date')->nullable();
            $table->date('due_date')->nullable();
            $table->string('payment_method', 50)->default('cash'); // cash, card, bank_transfer
            $table->string('status', 50)->default('paid'); // paid, pending
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('orthodontic_case_id');
            $table->index('doctor_id');
            $table->index('status');
            $table->index('due_date');
        });

        Schema::create('orthodontic_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orthodontic_case_id')->constrained('orthodontic_cases')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->string('photo_path');
            $table->string('photo_type', 50); // before, after, progress, xray
            $table->text('description')->nullable();
            $table->date('taken_at');
            $table->timestamps();

            $table->index('orthodontic_case_id');
            $table->index('doctor_id');
            $table->index('photo_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orthodontic_photos');
        Schema::dropIfExists('orthodontic_payments');
        Schema::dropIfExists('orthodontic_sessions');
        Schema::dropIfExists('orthodontic_cases');
    }
};
