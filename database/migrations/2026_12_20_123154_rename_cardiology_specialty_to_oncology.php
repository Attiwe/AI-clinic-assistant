<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'specialty')) {
            DB::table('users')
                ->where('specialty', 'cardiology')
                ->update(['specialty' => 'oncology']);
        }

        if (Schema::hasTable('branches') && Schema::hasColumn('branches', 'specialty')) {
            DB::table('branches')
                ->where('specialty', 'cardiology')
                ->update(['specialty' => 'oncology']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'specialty')) {
            DB::table('users')
                ->where('specialty', 'oncology')
                ->update(['specialty' => 'cardiology']);
        }

        if (Schema::hasTable('branches') && Schema::hasColumn('branches', 'specialty')) {
            DB::table('branches')
                ->where('specialty', 'oncology')
                ->update(['specialty' => 'cardiology']);
        }
    }
};
