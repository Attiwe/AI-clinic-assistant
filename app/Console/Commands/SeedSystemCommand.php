<?php

namespace App\Console\Commands;

use Database\Seeders\ComprehensiveSystemSeeder;
use Illuminate\Console\Command;

class SeedSystemCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:system';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'توليد بيانات وهمية متكاملة لكافة أقسام النظام (مرضى، مواعيد، روشتات، صيدلية، مالية، إغلاق خزينة، أشعة، تخصصات)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('جاري بدء إنشاء البيانات وهمية لكافة أقسام العيادة والنظام...');

        $seeder = new ComprehensiveSystemSeeder;
        $seeder->setCommand($this);
        $seeder->run();

        $this->info('تم الانتهاء بنجاح! أصبح النظام يحتوي على داتا وهمية كاملة جاهزة للتصفح والعرض.');

        return Command::SUCCESS;
    }
}
