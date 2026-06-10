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
        Schema::create('nutrition_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('session_number')->default(1);
            $table->date('session_date');

            // Body Measurements
            $table->decimal('weight', 5, 2)->nullable(); // in kg
            $table->decimal('height', 5, 2)->nullable(); // in cm
            $table->decimal('bmi', 4, 2)->nullable();
            $table->decimal('body_fat_percentage', 4, 2)->nullable();
            $table->decimal('muscle_mass', 5, 2)->nullable();
            $table->decimal('water_percentage', 4, 2)->nullable();
            $table->unsignedTinyInteger('visceral_fat')->nullable();
            $table->decimal('waist_circumference', 5, 2)->nullable();
            $table->decimal('hip_circumference', 5, 2)->nullable();

            // Dietary & Macronutrients Targets
            $table->unsignedInteger('calories')->nullable();
            $table->unsignedInteger('carbs_grams')->nullable();
            $table->unsignedInteger('protein_grams')->nullable();
            $table->unsignedInteger('fat_grams')->nullable();

            // Detailed Diet Meal Plan
            $table->text('meal_breakfast')->nullable();
            $table->text('meal_snack1')->nullable();
            $table->text('meal_lunch')->nullable();
            $table->text('meal_snack2')->nullable();
            $table->text('meal_dinner')->nullable();
            $table->text('diet_notes')->nullable();

            // Progress Notes & Goals
            $table->text('progress_notes')->nullable();
            $table->text('goals')->nullable();
            $table->text('notes')->nullable();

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
        Schema::dropIfExists('nutrition_sessions');
    }
};
