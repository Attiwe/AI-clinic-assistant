<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Doctor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * BackfillBranchesSeeder
 *
 * Run after the `create_branches_table` and `add_branch_id_to_data_tables`
 * migrations to:
 *  1. Create the first Branch for every existing doctor using their current clinic data.
 *  2. Backfill `branch_id` on all existing data records.
 *
 * Safe to run multiple times — skips doctors who already have branches.
 */
class BackfillBranchesSeeder extends Seeder
{
    /**
     * Tables that need branch_id backfilled.
     *
     * @var array<int, string>
     */
    private array $tables = [
        'patients',
        'appointments',
        'prescriptions',
        'follow_ups',
        'whatsapp_messages',
        'ai_summaries',
        'ai_conversations',
        'doctor_notifications',
    ];

    public function run(): void
    {
        Doctor::withoutGlobalScopes()->chunk(50, function ($doctors) {
            foreach ($doctors as $doctor) {
                // Skip doctors who already have branches (idempotent)
                if ($doctor->branches()->count() > 0) {
                    continue;
                }

                // Create first branch from existing clinic data on users table
                $branch = Branch::create([
                    'doctor_id' => $doctor->id,
                    'name' => $doctor->clinic_name ?? ($doctor->name.'\'s Clinic'),
                    'address' => $doctor->clinic_address,
                    'phone' => $doctor->doctor_phone ?? $doctor->phone,
                    'logo' => $doctor->clinic_logo,
                    'specialty' => $doctor->specialty,
                    'working_hours' => $doctor->working_hours,
                    'is_active' => true,
                    'is_default' => true,
                ]);

                $this->command->info("Created branch [{$branch->id}] for doctor [{$doctor->id}] — {$doctor->name}");

                // Backfill branch_id on all related tables
                foreach ($this->tables as $table) {
                    if (DB::getSchemaBuilder()->hasColumn($table, 'branch_id') &&
                        DB::getSchemaBuilder()->hasColumn($table, 'doctor_id')) {
                        DB::table($table)
                            ->where('doctor_id', $doctor->id)
                            ->whereNull('branch_id')
                            ->update(['branch_id' => $branch->id]);
                    }
                }
            }
        });

        $this->command->info('✅ BackfillBranchesSeeder completed.');
    }
}
