<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAiEmbeddingService
{
    protected string $apiKey;

    protected string $model;

    public function __construct()
    {
        $this->apiKey = config('chroma.openai_api_key');
        $this->model = config('chroma.embedding_model', 'text-embedding-3-small');
    }

    /**
     * تحويل النص إلى متجه رقمي (Vector)
     */
    public function getEmbedding(string $text): array
    {
        try {
            $response = Http::withToken($this->apiKey)
                ->post('https://api.openai.com/v1/embeddings', [
                    'model' => $this->model,
                    'input' => $text,
                ]);

            if ($response->successful()) {
                return $response->json('data.0.embedding');
            }
        } catch (\Exception $e) {
            Log::error('OpenAI Embedding Error: '.$e->getMessage());
        }

        return [];
    }

    /**
     * تحويل عدة نصوص إلى متجهات دفعة واحدة (Batch Embedding)
     *
     * @param  array<int, string>  $texts
     * @return array<int, array<int, float>>
     */
    public function getEmbeddings(array $texts): array
    {
        if (empty($texts)) {
            return [];
        }

        try {
            $response = Http::withToken($this->apiKey)
                ->post('https://api.openai.com/v1/embeddings', [
                    'model' => $this->model,
                    'input' => $texts,
                ]);

            if ($response->successful()) {
                return collect($response->json('data'))
                    ->sortBy('index')
                    ->pluck('embedding')
                    ->toArray();
            }
        } catch (\Exception $e) {
            Log::error('OpenAI Batch Embedding Error: '.$e->getMessage());
        }

        return [];
    }
}
