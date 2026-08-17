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
        Schema::table('radiology_files', function (Blueprint $table) {
            if (! Schema::hasColumn('radiology_files', 'extra_data')) {
                $table->json('extra_data')->nullable()->after('file_size');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('radiology_files', function (Blueprint $table) {
            if (Schema::hasColumn('radiology_files', 'extra_data')) {
                $table->dropColumn('extra_data');
            }
        });
    }
};
