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
        Schema::create('physio_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('session_number')->default(1);
            $table->unsignedTinyInteger('pain_scale')->nullable(); // 0-10
            $table->json('range_of_motion')->nullable(); // { "shoulder_flex": 90, "knee_ext": 5 }
            $table->json('techniques_used')->nullable(); // ["TENS", "Ultrasound", "Manual Therapy"]
            $table->json('exercises_prescribed')->nullable(); // [{ "name": "Quad sets", "reps": 10, "sets": 3 }]
            $table->text('patient_progress')->nullable();
            $table->text('goals')->nullable();
            $table->text('notes')->nullable();
            $table->date('session_date');
            $table->timestamps();

            $table->index(['patient_id', 'session_date']);
            $table->index(['doctor_id', 'patient_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('physio_sessions');
    }
};
