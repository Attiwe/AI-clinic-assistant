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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('online_booking_enabled')->default(true)->after('booking_slug');
            $table->string('clinic_working_hours_text')->nullable()->after('online_booking_enabled');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->string('referred_by_doctor')->nullable()->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['online_booking_enabled', 'clinic_working_hours_text']);
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn('referred_by_doctor');
        });
    }
};
