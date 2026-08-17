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
        Schema::table('patient_portal_messages', function (Blueprint $table) {
            $table->string('source', 50)->default('manual')->after('risk_report_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patient_portal_messages', function (Blueprint $table) {
            $table->dropColumn('source');
        });
    }
};
