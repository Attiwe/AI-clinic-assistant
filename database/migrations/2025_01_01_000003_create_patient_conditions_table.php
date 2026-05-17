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
        Schema::create('patient_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['chronic_disease', 'allergy', 'medication', 'surgery']);
            $table->string('value');
            $table->timestamps();

            $table->index(['patient_id', 'type']);
        });

        // Add full-text index for searching conditions (MySQL only)
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE patient_conditions ADD FULLTEXT INDEX patient_conditions_value_fulltext (value)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_conditions');
    }
};
