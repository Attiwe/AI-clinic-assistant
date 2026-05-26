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
            if (Schema::hasColumn('users', 'reminder_hours_before')) {
                $table->dropColumn('reminder_hours_before');
            }
            $table->integer('reminder_minutes_before')->default(120)->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('reminder_minutes_before');
            $table->integer('reminder_hours_before')->default(2)->after('is_active');
        });
    }
};
