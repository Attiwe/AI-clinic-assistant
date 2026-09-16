<?php

namespace App\Services;

use App\Models\Patient;
use Illuminate\Support\Facades\Log;

class PatientRagService
{
    public function __construct(
        protected ChromaService $chromaService,
        protected OpenAiEmbeddingService $embeddingService,
        protected AiContextBuilderService $contextBuilder,
    ) {}

    /**
     * فهرسة بيانات المريض الطبية في Chroma DB كـ chunks منفصلة.
     * كل chunk يحمل metadata تحتوي على patient_id و chunk_type.
     */
    public function indexPatientData(Patient $patient): bool
    {
        $collectionId = $this->getCollectionId();

        if (! $collectionId) {
            Log::error('RAG Indexing failed: Could not get Chroma collection.');

            return false;
        }

        // حذف الـ vectors القديمة أولاً لتجنب التكرار
        $this->chromaService->deleteByPatientId($collectionId, $patient->id);

        // بناء الـ chunks من بيانات المريض
        $chunks = $this->buildChunks($patient);

        if (empty($chunks)) {
            Log::info("RAG: No data to index for patient #{$patient->id}");

            return true;
        }

        // تحويل النصوص لـ vectors دفعة واحدة (أسرع وأوفر)
        $texts = array_column($chunks, 'text');
        $vectors = $this->embeddingService->getEmbeddings($texts);

        if (empty($vectors) || count($vectors) !== count($chunks)) {
            Log::error("RAG Indexing failed: Embedding mismatch for patient #{$patient->id}");

            return false;
        }

        // تجهيز البيانات للإدخال الجماعي
        $ids = [];
        $documents = [];
        $metadatas = [];

        foreach ($chunks as $index => $chunk) {
            $ids[] = "patient_{$patient->id}_{$chunk['type']}_{$index}";
            $documents[] = $chunk['text'];
            $metadatas[] = [
                'patient_id' => $patient->id,
                'chunk_type' => $chunk['type'],
                'source_date' => $chunk['date'] ?? now()->toDateString(),
            ];
        }

        $result = $this->chromaService->addDocuments($collectionId, $ids, $vectors, $documents, $metadatas);

        if ($result) {
            Log::info('RAG: Indexed '.count($chunks)." chunks for patient #{$patient->id}");
        }

        return $result;
    }

    /**
     * استرجاع السياق الطبي المناسب لسؤال المريض من Chroma DB.
     * يرجع نص مُجمّع جاهز للتضمين في الـ prompt.
     */
    public function retrieveContext(string $query, int $patientId, int $nResults = 5): string
    {
        $collectionId = $this->getCollectionId();

        if (! $collectionId) {
            return '';
        }

        // تحويل سؤال المريض إلى vector
        $queryVector = $this->embeddingService->getEmbedding($query);

        if (empty($queryVector)) {
            Log::warning("RAG: Failed to embed query for patient #{$patientId}");

            return '';
        }

        // البحث في Chroma مع فلترة صارمة بـ patient_id
        $results = $this->chromaService->queryCollection($collectionId, $queryVector, $patientId, $nResults);

        return $this->formatRetrievedContext($results);
    }

    /**
     * إعادة فهرسة بيانات المريض (حذف + إعادة إدخال).
     */
    public function reindexPatient(Patient $patient): bool
    {
        return $this->indexPatientData($patient);
    }

    /**
     * التحقق من جاهزية نظام RAG.
     */
    public function isAvailable(): bool
    {
        if (! config('chroma.rag_enabled', false)) {
            return false;
        }

        return $this->chromaService->healthCheck();
    }

    /**
     * بناء الـ chunks الذكية من بيانات المريض.
     * كل chunk تمثل نوع بيانات مختلف لتحسين دقة الاسترجاع.
     *
     * @return array<int, array{type: string, text: string, date?: string}>
     */
    protected function buildChunks(Patient $patient): array
    {
        $patient->load([
            'medicalInfo',
            'conditions',
            'prescriptions',
            'radiologies',
            'appointments' => fn ($q) => $q->withoutGlobalScopes()
                ->where('patient_id', $patient->id)
                ->latest('appointment_date')->take(15),
        ]);

        $chunks = [];
        $medicalInfo = $patient->medicalInfo;

        // === Chunk 1: البيانات الأساسية والأمراض المزمنة ===
        $basicLines = [];
        $basicLines[] = "الاسم: {$patient->name}";
        $basicLines[] = 'العمر: '.($patient->computed_age ?? 'غير محدد');
        $basicLines[] = 'الجنس: '.($patient->gender ?? 'غير محدد');
        $basicLines[] = 'فصيلة الدم: '.($patient->blood_type ?? 'غير محدد');

        $chronicDiseases = $patient->all_chronic_diseases;
        if (! empty($chronicDiseases)) {
            $basicLines[] = 'الأمراض المزمنة: '.implode('، ', $chronicDiseases);
        }

        if (! empty($basicLines)) {
            $chunks[] = ['type' => 'basic_info', 'text' => implode("\n", $basicLines)];
        }

        // === Chunk 2: الحساسيات ===
        $allergies = $patient->all_allergies;
        if (! empty($allergies)) {
            $chunks[] = [
                'type' => 'allergies',
                'text' => 'الحساسيات الموثقة للمريض: '.implode('، ', $allergies),
            ];
        }

        // === Chunk 3: الأدوية الحالية ===
        if (! empty($medicalInfo?->current_medications)) {
            $chunks[] = [
                'type' => 'current_medications',
                'text' => 'الأدوية الحالية: '.implode('، ', $medicalInfo->current_medications),
            ];
        }

        // === Chunk 4: العمليات السابقة ===
        if (! empty($medicalInfo?->previous_surgeries)) {
            $chunks[] = [
                'type' => 'surgeries',
                'text' => 'العمليات السابقة: '.implode('، ', $medicalInfo->previous_surgeries),
            ];
        }

        // === Chunks 5+: الروشتات (كل روشتة chunk مستقلة) ===
        $prescriptions = $patient->prescriptions->take(15);
        foreach ($prescriptions as $index => $rx) {
            $rxText = "وصفة طبية: {$rx->medication_name}";
            $rxText .= " | جرعة: {$rx->dosage}";
            $rxText .= " | {$rx->frequency}";
            if ($rx->duration) {
                $rxText .= " | مدة: {$rx->duration}";
            }
            if ($rx->instructions) {
                $rxText .= " | تعليمات: {$rx->instructions}";
            }
            $date = $rx->prescription_date?->format('Y-m-d') ?? '';

            $chunks[] = [
                'type' => 'prescription',
                'text' => $rxText,
                'date' => $date,
            ];
        }

        // === Chunks: الأشعة والتحاليل ===
        $radiologies = $patient->radiologies->take(10);
        foreach ($radiologies as $rad) {
            $radText = "تقرير {$rad->type_label}: {$rad->title}";
            if ($rad->result) {
                $radText .= " | النتيجة: {$rad->result}";
            }
            if ($rad->notes) {
                $radText .= " | ملاحظات: {$rad->notes}";
            }
            if ($rad->doctor_note) {
                $radText .= " | ملاحظة الطبيب: {$rad->doctor_note}";
            }
            $date = $rad->radiology_date?->format('Y-m-d') ?? '';

            $chunks[] = [
                'type' => 'radiology',
                'text' => $radText,
                'date' => $date,
            ];
        }

        // === Chunks: المواعيد والتشخيصات ===
        $appointments = $patient->appointments->take(10);
        foreach ($appointments as $apt) {
            $aptText = 'زيارة طبية';
            $date = $apt->appointment_date?->format('Y-m-d') ?? '';
            if ($date) {
                $aptText .= " بتاريخ {$date}";
            }
            $typeLabel = $apt->type_label ?? $apt->type;
            if ($typeLabel) {
                $aptText .= " ({$typeLabel})";
            }
            if ($apt->chief_complaint) {
                $aptText .= " | الشكوى: {$apt->chief_complaint}";
            }
            if ($apt->diagnosis) {
                $aptText .= " | التشخيص: {$apt->diagnosis}";
            }
            if ($apt->doctor_notes) {
                $aptText .= " | ملاحظات الطبيب: {$apt->doctor_notes}";
            }

            $chunks[] = [
                'type' => 'appointment',
                'text' => $aptText,
                'date' => $date,
            ];
        }

        // === Chunk: الحالات المرضية (Conditions) ===
        $conditions = $patient->conditions;
        if ($conditions->isNotEmpty()) {
            $condText = $conditions->map(fn ($c) => "{$c->type}: {$c->value}")->implode('، ');
            $chunks[] = [
                'type' => 'conditions',
                'text' => 'الحالات المرضية المسجلة: '.$condText,
            ];
        }

        return $chunks;
    }

    /**
     * تنسيق نتائج البحث من Chroma إلى نص مقروء للـ prompt.
     */
    protected function formatRetrievedContext(array $results): string
    {
        if (empty($results) || empty($results['documents'][0] ?? [])) {
            return '';
        }

        $documents = $results['documents'][0];
        $metadatas = $results['metadatas'][0] ?? [];

        $contextLines = [];
        foreach ($documents as $index => $doc) {
            $meta = $metadatas[$index] ?? [];
            $type = $meta['chunk_type'] ?? 'unknown';
            $date = $meta['source_date'] ?? '';

            $label = match ($type) {
                'basic_info' => '📋 البيانات الأساسية',
                'allergies' => '⚠️ الحساسيات',
                'current_medications' => '💊 الأدوية الحالية',
                'surgeries' => '🔪 العمليات السابقة',
                'prescription' => '📝 وصفة طبية',
                'radiology' => '🔬 تقرير أشعة/تحليل',
                'appointment' => '🩺 زيارة طبية',
                'conditions' => '🏥 الحالات المرضية',
                default => '📄 بيانات طبية',
            };

            $contextLines[] = "[{$label}]".($date ? " ({$date})" : '');
            $contextLines[] = $doc;
            $contextLines[] = '';
        }

        return implode("\n", $contextLines);
    }

    /**
     * الحصول على معرّف الـ Collection من Chroma.
     */
    protected function getCollectionId(): ?string
    {
        $collectionName = config('chroma.collection_name', 'patient_medical_records');

        return $this->chromaService->getOrCreateCollection($collectionName);
    }
}
