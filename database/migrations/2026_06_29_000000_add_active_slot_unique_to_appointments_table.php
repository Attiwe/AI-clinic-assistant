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

        // 1. Safely drop existing index and column if they exist (prevents Duplicate Column errors)
        if ($driver === 'mysql') {
            try {
                DB::statement('ALTER TABLE appointments DROP INDEX uq_active_doctor_slot');
            } catch (Throwable $e) {
                // Ignore if index doesn't exist
            }
            try {
                DB::statement('ALTER TABLE appointments DROP COLUMN active_slot_unique');
            } catch (Throwable $e) {
                // Ignore if column doesn't exist
            }
        } else {
            if (Schema::hasColumn('appointments', 'active_slot_unique')) {
                try {
                    Schema::table('appointments', function (Blueprint $table) {
                        $table->dropColumn('active_slot_unique');
                    });
                } catch (Throwable $e) {
                    // Ignore if dropping fails
                }
            }
        }

        // 2. Automatically resolve and cancel older duplicate active appointments to ensure migration succeeds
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

        // 3. Add the column as virtual generated and create unique index
        Schema::table('appointments', function (Blueprint $table) use ($driver) {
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
                try {
                    $table->dropUnique('uq_active_doctor_slot');
                } catch (Exception $e) {
                }
                $table->dropColumn('active_slot_unique');
            } else {
                $table->dropColumn('active_slot_unique');
            }
        });
    }
};
