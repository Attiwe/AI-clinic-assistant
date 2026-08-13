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
        Schema::table('ai_summaries', function (Blueprint $table) {
            $table->text('executive_summary')->nullable()->after('summary');
            $table->text('patient_overview')->nullable()->after('executive_summary');
            $table->json('radiology_analysis')->nullable()->after('patient_overview');
            $table->json('medications_analysis')->nullable()->after('radiology_analysis');
            $table->text('follow_up_plan')->nullable()->after('recommendations');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ai_summaries', function (Blueprint $table) {
            $table->dropColumn([
                'executive_summary',
                'patient_overview',
                'radiology_analysis',
                'medications_analysis',
                'follow_up_plan',
            ]);
        });
    }
};
