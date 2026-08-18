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
        // 1. Medication Schedules
        Schema::create('medication_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('prescription_id')->nullable()->constrained('prescriptions')->nullOnDelete();
            $table->string('medication_name');
            $table->string('dosage')->nullable();
            $table->text('instructions')->nullable();
            $table->string('frequency_type', 30)->default('daily'); // daily, specific_days, every_n_hours, as_needed
            $table->json('dose_times')->nullable(); // ["08:00", "20:00"]
            $table->json('specific_days')->nullable(); // ["sun", "mon", "wed"]
            $table->unsignedSmallInteger('interval_hours')->nullable(); // e.g. 8 for every 8 hours
            $table->string('timezone', 64)->default('Africa/Cairo');
            $table->date('starts_at');
            $table->date('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('auto_remind')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'is_active']);
            $table->index(['doctor_id', 'is_active']);
        });

        // 2. Medication Dose Logs
        Schema::create('medication_dose_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medication_schedule_id')->constrained('medication_schedules')->cascadeOnDelete();
            $table->dateTime('scheduled_at');
            $table->string('status', 20)->default('pending'); // pending, sent, taken, snoozed, skipped
            $table->dateTime('actioned_at')->nullable();
            $table->dateTime('snooze_until')->nullable();
            $table->string('skip_reason')->nullable();
            $table->string('notification_channel', 30)->nullable(); // web_push, whatsapp, both
            $table->string('unique_key', 128)->unique();
            $table->timestamps();

            $table->index(['status', 'scheduled_at']);
            $table->index(['medication_schedule_id', 'status']);
        });

        // 3. Patient Push Subscriptions (Web Push VAPID)
        Schema::create('patient_push_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->text('endpoint');
            $table->text('public_key');
            $table->text('auth_token');
            $table->string('content_encoding', 32)->default('aes128gcm');
            $table->string('user_agent', 255)->nullable();
            $table->dateTime('expires_at')->nullable();
            $table->timestamps();

            $table->index('patient_id');
        });

        // 4. Patient Notification Preferences
        Schema::create('patient_notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->unique()->constrained('patients')->cascadeOnDelete();
            $table->boolean('web_push_enabled')->default(true);
            $table->boolean('whatsapp_reminders_enabled')->default(false);
            $table->time('quiet_hours_start')->nullable();
            $table->time('quiet_hours_end')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_notification_preferences');
        Schema::dropIfExists('patient_push_subscriptions');
        Schema::dropIfExists('medication_dose_logs');
        Schema::dropIfExists('medication_schedules');
    }
};
