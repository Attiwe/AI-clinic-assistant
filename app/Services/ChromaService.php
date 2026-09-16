<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChromaService
{
    protected string $baseUrl;

    public function __construct()
    {
        $host = config('chroma.host', 'http://localhost');
        $port = config('chroma.port', 8000);

        // استخدام مسار الـ v2 الخاص بـ Chroma DB
        $this->baseUrl = "{$host}:{$port}/api/v2";
    }

    /**
     * الحصول على معرّف الـ Collection أو إنشاؤه تلقائياً
     */
    public function getOrCreateCollection(string $name): ?string
    {
        try {
            $response = Http::retry(3, 100) // إعادة المحاولة تلقائياً في حال تعثر الشبكة
                ->post("{$this->baseUrl}/collections", [
                    'name' => $name,
                    'get_or_create' => true,
                ]);

            if ($response->successful()) {
                return $response->json('id');
            }
        } catch (\Exception $e) {
            Log::error('ChromaDB Error (getOrCreateCollection): '.$e->getMessage());
        }

        return null;
    }

    /**
     * إضافة البيانات الطبية مع الـ Vector والـ Metadata
     */
    public function addDocument(string $collectionId, string $id, array $vector, string $document, array $metadata): bool
    {
        try {
            $response = Http::post("{$this->baseUrl}/collections/{$collectionId}/add", [
                'ids' => [$id],
                'embeddings' => [$vector],
                'documents' => [$document],
                'metadatas' => [$metadata],
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ChromaDB Error (addDocument): '.$e->getMessage());

            return false;
        }
    }

    /**
     * إضافة مجموعة من الوثائق دفعة واحدة (Batch Upsert)
     *
     * @param  array<int, string>  $ids
     * @param  array<int, array<int, float>>  $vectors
     * @param  array<int, string>  $documents
     * @param  array<int, array<string, mixed>>  $metadatas
     */
    public function addDocuments(string $collectionId, array $ids, array $vectors, array $documents, array $metadatas): bool
    {
        try {
            $response = Http::post("{$this->baseUrl}/collections/{$collectionId}/add", [
                'ids' => $ids,
                'embeddings' => $vectors,
                'documents' => $documents,
                'metadatas' => $metadatas,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ChromaDB Error (addDocuments): '.$e->getMessage());

            return false;
        }
    }

    /**
     * البحث عن التشابه (Similarity Search) مع فلترة دقيقة لحساب المريض [31]
     */
    public function queryCollection(string $collectionId, array $queryVector, int $patientId, int $nResults = 5): array
    {
        try {
            $response = Http::post("{$this->baseUrl}/collections/{$collectionId}/query", [
                'query_embeddings' => [$queryVector],
                'n_results' => $nResults,
                'where' => [
                    'patient_id' => $patientId, // تصفية صارمة لمنع تسريب أي تقارير لمرضى آخرين! [51، 80]
                ],
            ]);

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            Log::error('ChromaDB Error (queryCollection): '.$e->getMessage());
        }

        return [];
    }

    /**
     * حذف جميع vectors الخاصة بمريض معين (لإعادة الفهرسة)
     */
    public function deleteByPatientId(string $collectionId, int $patientId): bool
    {
        try {
            $response = Http::post("{$this->baseUrl}/collections/{$collectionId}/delete", [
                'where' => [
                    'patient_id' => $patientId,
                ],
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('ChromaDB Error (deleteByPatientId): '.$e->getMessage());

            return false;
        }
    }

    /**
     * التحقق من اتصال Chroma DB
     */
    public function healthCheck(): bool
    {
        try {
            $host = config('chroma.host', 'http://localhost');
            $port = config('chroma.port', 8000);

            $response = Http::connectTimeout(3)
                ->timeout(5)
                ->get("{$host}:{$port}/api/v2/heartbeat");

            return $response->successful();
        } catch (\Exception $e) {
            Log::warning('ChromaDB health check failed: '.$e->getMessage());

            return false;
        }
    }
}
