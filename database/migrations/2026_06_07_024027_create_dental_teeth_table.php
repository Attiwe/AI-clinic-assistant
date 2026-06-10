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
        Schema::create('dental_teeth', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedTinyInteger('tooth_number'); // 1-32
            $table->string('surface')->nullable(); // buccal, lingual, mesial, distal, occlusal, all
            $table->string('condition')->default('healthy'); // ToothCondition enum value
            $table->string('treatment_plan')->nullable();
            $table->string('treatment_status')->nullable(); // TreatmentStatus enum value
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['patient_id', 'tooth_number']);
            $table->index(['doctor_id', 'patient_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dental_teeth');
    }
};
