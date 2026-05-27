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
            $table->json('contraindicated_medications')->nullable()->after('risk_factors');
            $table->json('warnings')->nullable()->after('contraindicated_medications');
            $table->text('recommendations')->nullable()->after('warnings');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ai_summaries', function (Blueprint $table) {
            $table->dropColumn(['contraindicated_medications', 'warnings', 'recommendations']);
        });
    }
};
