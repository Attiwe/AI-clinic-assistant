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
        Schema::table('appointments', function (Blueprint $table) {
            $driver = Schema::getConnection()->getDriverName();

            if ($driver === 'sqlite') {
                $table->string('active_slot_unique')
                    ->virtualAs("CASE WHEN status IN ('scheduled', 'confirmed') AND deleted_at IS NULL THEN doctor_id || '_' || appointment_date || '_' || appointment_time ELSE NULL END")
                    ->nullable();
            } else {
                $table->string('active_slot_unique')
                    ->stored()
                    ->virtualAs("CASE WHEN status IN ('scheduled', 'confirmed') AND deleted_at IS NULL THEN CONCAT(doctor_id, '_', appointment_date, '_', appointment_time) ELSE NULL END")
                    ->nullable();
            }

            $table->unique('active_slot_unique', 'uq_active_doctor_slot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $driver = Schema::getConnection()->getDriverName();
            if ($driver !== 'sqlite') {
                $table->dropUnique('uq_active_doctor_slot');
                $table->dropColumn('active_slot_unique');
            } else {
                $table->dropColumn('active_slot_unique');
            }
        });
    }
};
