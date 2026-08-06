<?php

namespace App\Console\Commands;

use Database\Seeders\PatientSeeder;
use Illuminate\Console\Command;

class SeedPatientsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:patients {--count=600 : عدد المرضى المراد إنشاؤهم}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'توليد داتا تجريبية للمرضى (الافتراضي 600 مريض) بأسماء وتلفونات وأعمار وبيانات طبية واقعية';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $count = (int) $this->option('count');
        if ($count <= 0) {
            $count = 600;
        }

        $this->info("جاري بدء إنشاء {$count} مريض بحسابات وبيانات طبية شائعة...");

        $seeder = new PatientSeeder;
        $seeder->count = $count;
        $seeder->setCommand($this);
        $seeder->run();

        $this->info("تم الانتهاء بنجاح! تم إنشاء {$count} مريض.");

        return Command::SUCCESS;
    }
}
