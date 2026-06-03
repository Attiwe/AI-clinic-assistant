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
        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('scheduled_at');
            $table->dateTime('sent_at')->nullable();
            $table->text('message_sent')->nullable();
            $table->text('patient_reply')->nullable();
            $table->dateTime('reply_received_at')->nullable();
            $table->enum('status', [
                'pending',
                'sent',
                'replied',
                'escalated',
                'missed',
            ])->default('pending');
            $table->enum('risk_level', [
                'normal',
                'warning',
                'critical',
            ])->default('normal');
            $table->text('ai_analysis')->nullable();
            $table->boolean('requires_doctor_review')->default(false);
            $table->dateTime('doctor_reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['doctor_id', 'status']);
            $table->index(['doctor_id', 'risk_level']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('follow_ups');
    }
};
