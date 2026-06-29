<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        // Automatically resolve and cancel older duplicate active appointments to ensure migration succeeds
        if ($driver === 'mysql') {
            DB::statement("
                UPDATE appointments a1
                JOIN appointments a2 ON a1.doctor_id = a2.doctor_id 
                    AND a1.appointment_date = a2.appointment_date 
                    AND a1.appointment_time = a2.appointment_time
                SET a1.status = 'cancelled', a1.updated_at = NOW()
                WHERE a1.id < a2.id 
                    AND a1.status IN ('scheduled', 'confirmed') 
                    AND a2.status IN ('scheduled', 'confirmed')
                    AND a1.deleted_at IS NULL
                    AND a2.deleted_at IS NULL
            ");
        } elseif ($driver === 'sqlite') {
            DB::statement("
                UPDATE appointments 
                SET status = 'cancelled', updated_at = datetime('now')
                WHERE id IN (
                    SELECT a1.id FROM appointments a1
                    JOIN appointments a2 ON a1.doctor_id = a2.doctor_id 
                        AND a1.appointment_date = a2.appointment_date 
                        AND a1.appointment_time = a2.appointment_time
                    WHERE a1.id < a2.id 
                        AND a1.status IN ('scheduled', 'confirmed') 
                        AND a2.status IN ('scheduled', 'confirmed')
                        AND a1.deleted_at IS NULL
                        AND a2.deleted_at IS NULL
                )
            ");
        }

        // Add the column as a standard nullable string column
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('active_slot_unique')->nullable();
        });

        // Populate existing active appointments to prevent index collision
        if ($driver === 'mysql') {
            DB::statement("
                UPDATE appointments 
                SET active_slot_unique = CONCAT(doctor_id, '_', appointment_date, '_', SUBSTRING(appointment_time, 1, 5))
                WHERE status IN ('scheduled', 'confirmed') AND deleted_at IS NULL
            ");
        } else {
            DB::statement("
                UPDATE appointments 
                SET active_slot_unique = doctor_id || '_' || appointment_date || '_' || substr(appointment_time, 1, 5)
                WHERE status IN ('scheduled', 'confirmed') AND deleted_at IS NULL
            ");
        }

        // Create the UNIQUE index
        Schema::table('appointments', function (Blueprint $table) {
            $table->unique('active_slot_unique', 'uq_active_doctor_slot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropUnique('uq_active_doctor_slot');
            $table->dropColumn('active_slot_unique');
        });
    }
};
