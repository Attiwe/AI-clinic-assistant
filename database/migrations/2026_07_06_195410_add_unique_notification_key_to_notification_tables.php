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
        Schema::table('service_provider_notifications', function (Blueprint $table) {
            $table->string('unique_notification_key')->nullable()->after('data');
            $table->unique('unique_notification_key', 'sp_notifications_unique_key');
        });

        Schema::table('doctor_notifications', function (Blueprint $table) {
            $table->string('unique_notification_key')->nullable()->after('data');
            $table->unique('unique_notification_key', 'doctor_notifications_unique_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_provider_notifications', function (Blueprint $table) {
            $table->dropUnique('sp_notifications_unique_key');
            $table->dropColumn('unique_notification_key');
        });

        Schema::table('doctor_notifications', function (Blueprint $table) {
            $table->dropUnique('doctor_notifications_unique_key');
            $table->dropColumn('unique_notification_key');
        });
    }
};
