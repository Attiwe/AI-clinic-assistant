<?php

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

DB::statement('SET FOREIGN_KEY_CHECKS=0');

$tables = ['patients', 'appointments', 'prescriptions', 'follow_ups', 'whatsapp_messages', 'ai_summaries', 'ai_conversations', 'notifications'];
foreach ($tables as $table) {
    if (Schema::hasColumn($table, 'branch_id')) {
        // Drop any FK constraint pointing to branches first
        try {
            DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `1`");
        } catch (Exception $e) {
            // FK may have a different name or not exist
        }
        // Drop the column
        DB::statement("ALTER TABLE `{$table}` DROP COLUMN `branch_id`");
        echo "Dropped branch_id from {$table}\n";
    }
}

// Also delete migration record for the failed one so we can re-run
DB::table('migrations')->where('migration', 'like', '%add_branch_id%')->delete();
DB::table('migrations')->where('migration', 'like', '%create_branches%')->delete();
Schema::dropIfExists('branches');
echo "Cleaned up. Ready to migrate fresh.\n";

DB::statement('SET FOREIGN_KEY_CHECKS=1');
