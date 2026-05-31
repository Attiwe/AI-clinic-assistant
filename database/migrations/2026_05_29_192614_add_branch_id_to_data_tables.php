<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tables that require branch_id for data isolation.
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

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (! Schema::hasColumn($tableName, 'branch_id')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->unsignedBigInteger('branch_id')->nullable()->after('doctor_id');

                    $table->foreign('branch_id', "fk_{$tableName}_branch_id")
                        ->references('id')
                        ->on('branches')
                        ->nullOnDelete();

                    $table->index('branch_id', "idx_{$tableName}_branch_id");
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasColumn($tableName, 'branch_id')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->dropForeign("fk_{$tableName}_branch_id");
                    $table->dropIndex("idx_{$tableName}_branch_id");
                    $table->dropColumn('branch_id');
                });
            }
        }
    }
};
