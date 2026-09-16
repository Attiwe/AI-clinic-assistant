<?php

namespace App\Console\Commands;

use App\Models\Patient;
use App\Services\PatientRagService;
use Illuminate\Console\Command;

class IndexPatientDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rag:index-patient
                            {patient_id? : معرّف المريض (اختياري)}
                            {--all : فهرسة جميع المرضى}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'فهرسة بيانات المرضى الطبية في Chroma DB للاستخدام مع RAG';

    /**
     * Execute the console command.
     */
    public function handle(PatientRagService $ragService): int
    {
        // التحقق من اتصال Chroma DB
        if (! $ragService->isAvailable()) {
            $this->error('❌ Chroma DB غير متاح أو RAG معطّل. تأكد من تشغيل Chroma وتفعيل RAG_ENABLED=true');

            return self::FAILURE;
        }

        $patientId = $this->argument('patient_id');
        $indexAll = $this->option('all');

        if (! $patientId && ! $indexAll) {
            $this->error('يجب تحديد patient_id أو استخدام --all');

            return self::FAILURE;
        }

        if ($patientId) {
            return $this->indexSinglePatient($ragService, (int) $patientId);
        }

        return $this->indexAllPatients($ragService);
    }

    /**
     * فهرسة مريض واحد.
     */
    private function indexSinglePatient(PatientRagService $ragService, int $patientId): int
    {
        $patient = Patient::withoutGlobalScopes()->find($patientId);

        if (! $patient) {
            $this->error("❌ المريض #{$patientId} غير موجود.");

            return self::FAILURE;
        }

        $this->info("⏳ جاري فهرسة بيانات المريض: {$patient->name} (#{$patient->id})...");

        $result = $ragService->indexPatientData($patient);

        if ($result) {
            $this->info("✅ تمت الفهرسة بنجاح للمريض: {$patient->name}");

            return self::SUCCESS;
        }

        $this->error("❌ فشلت الفهرسة للمريض: {$patient->name}");

        return self::FAILURE;
    }

    /**
     * فهرسة جميع المرضى.
     */
    private function indexAllPatients(PatientRagService $ragService): int
    {
        $totalPatients = Patient::withoutGlobalScopes()->count();

        if ($totalPatients === 0) {
            $this->warn('⚠️ لا يوجد مرضى في قاعدة البيانات.');

            return self::SUCCESS;
        }

        $this->info("⏳ جاري فهرسة {$totalPatients} مريض...");
        $bar = $this->output->createProgressBar($totalPatients);
        $bar->start();

        $successCount = 0;
        $failCount = 0;

        Patient::withoutGlobalScopes()
            ->chunk(50, function ($patients) use ($ragService, &$successCount, &$failCount, $bar) {
                foreach ($patients as $patient) {
                    try {
                        $result = $ragService->indexPatientData($patient);

                        if ($result) {
                            $successCount++;
                        } else {
                            $failCount++;
                        }
                    } catch (\Exception $e) {
                        $failCount++;
                        $this->newLine();
                        $this->warn("⚠️ فشل فهرسة المريض #{$patient->id}: {$e->getMessage()}");
                    }

                    $bar->advance();
                }
            });

        $bar->finish();
        $this->newLine(2);

        $this->info("✅ تمت الفهرسة: {$successCount} نجح | {$failCount} فشل");

        return $failCount > 0 ? self::FAILURE : self::SUCCESS;
    }
}
