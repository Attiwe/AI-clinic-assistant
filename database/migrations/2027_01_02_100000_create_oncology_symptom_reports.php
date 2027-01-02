<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('oncology_symptom_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->decimal('temperature', 4, 1)->nullable();
            $table->unsignedSmallInteger('vomiting_count')->default(0);
            $table->unsignedSmallInteger('diarrhea_count')->default(0);
            $table->json('warning_signs')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_urgent')->default(false);
            $table->timestamp('reviewed_at')->nullable();
            $table->string('reviewed_by_name')->nullable();
            $table->timestamps();
        });

        Schema::table('oncology_profiles', function (Blueprint $table) {
            $table->decimal('prior_doxorubicin_mg_m2', 7, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('oncology_symptom_reports');
        Schema::table('oncology_profiles', fn (Blueprint $table) => $table->dropColumn('prior_doxorubicin_mg_m2'));
    }
};
