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
        Schema::table('patient_medical_info', function (Blueprint $table) {
            // General health lifestyle fields
            $table->string('smoking_status')->nullable()->after('family_medical_history'); // never | former | current
            $table->string('exercise_frequency')->nullable()->after('smoking_status');     // none | light | moderate | active
            $table->boolean('alcohol_use')->nullable()->after('exercise_frequency');

            // 🦷 Dental specialty fields
            $table->json('dental_history')->nullable()->after('alcohol_use');
            // e.g. ["سن مخلوع", "حشوات", "تقويم سابق", "تاج أو جسر"]

            // 🏋️ Physiotherapy specialty fields
            $table->text('physio_chief_complaint')->nullable()->after('dental_history');
            $table->date('physio_injury_date')->nullable()->after('physio_chief_complaint');
            $table->text('physio_previous_treatments')->nullable()->after('physio_injury_date');

            // 🥗 Nutrition specialty fields
            $table->string('nutrition_goal')->nullable()->after('physio_previous_treatments');
            // e.g. lose_weight | gain_muscle | maintain | therapeutic
            $table->json('nutrition_dietary_restrictions')->nullable()->after('nutrition_goal');
            // e.g. ["نباتي", "صيام متقطع", "كيتو"]
            $table->json('nutrition_food_allergies')->nullable()->after('nutrition_dietary_restrictions');
            // e.g. ["لاكتوز", "جلوتين", "مكسرات"]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patient_medical_info', function (Blueprint $table) {
            $table->dropColumn([
                'smoking_status',
                'exercise_frequency',
                'alcohol_use',
                'dental_history',
                'physio_chief_complaint',
                'physio_injury_date',
                'physio_previous_treatments',
                'nutrition_goal',
                'nutrition_dietary_restrictions',
                'nutrition_food_allergies',
            ]);
        });
    }
};
