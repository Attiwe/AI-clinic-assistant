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
        // 1. Add service_provider_id and medical_request_id to radiologies
        Schema::table('radiologies', function (Blueprint $table) {
            $table->foreignId('service_provider_id')->nullable()->after('appointment_id')->constrained('service_providers')->nullOnDelete();
            $table->foreignId('medical_request_id')->nullable()->after('service_provider_id')->constrained('medical_requests')->nullOnDelete();
        });

        // 2. Add default_service_provider_ids to users (doctors)
        Schema::table('users', function (Blueprint $table) {
            $table->json('default_service_provider_ids')->nullable()->after('default_pharmacy_ids');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'default_service_provider_ids')) {
                $table->dropColumn('default_service_provider_ids');
            }
        });

        Schema::table('radiologies', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('service_provider_id');
            $table->dropForeign(['medical_request_id']);
            $table->dropColumn('medical_request_id');
        });
    }
};
