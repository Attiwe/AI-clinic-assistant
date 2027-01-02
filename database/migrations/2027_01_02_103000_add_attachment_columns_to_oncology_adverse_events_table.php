<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('oncology_adverse_events', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('progression_history');
            $table->string('original_file_name')->nullable()->after('file_path');
            $table->string('file_mime_type', 120)->nullable()->after('original_file_name');
            $table->unsignedBigInteger('file_size')->nullable()->after('file_mime_type');
        });
    }

    public function down(): void
    {
        Schema::table('oncology_adverse_events', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'original_file_name', 'file_mime_type', 'file_size']);
        });
    }
};
