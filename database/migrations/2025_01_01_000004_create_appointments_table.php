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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->enum('status', [
                'scheduled',
                'confirmed',
                'completed',
                'cancelled',
                'missed',
                'rescheduled',
            ])->default('scheduled');
            $table->enum('type', [
                'first_visit',
                'follow_up',
                'emergency',
                'routine_check',
            ])->default('first_visit');
            $table->text('notes')->nullable();
            $table->text('doctor_notes')->nullable();
            $table->text('diagnosis')->nullable();
            $table->string('chief_complaint')->nullable();
            $table->boolean('reminder_sent_day_before')->default(false);
            $table->boolean('reminder_sent_hour_before')->default(false);
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->foreignId('rescheduled_from')->nullable()->constrained('appointments')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['doctor_id', 'appointment_date']);
            $table->index(['doctor_id', 'status']);
            $table->index(['patient_id', 'appointment_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
