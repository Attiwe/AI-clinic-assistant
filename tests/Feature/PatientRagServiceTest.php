<?php

use App\Models\Patient;
use App\Services\AiContextBuilderService;
use App\Services\ChromaService;
use App\Services\OpenAiEmbeddingService;
use App\Services\PatientRagService;

beforeEach(function () {
    $this->chromaService = Mockery::mock(ChromaService::class);
    $this->embeddingService = Mockery::mock(OpenAiEmbeddingService::class);
    $this->contextBuilder = app(AiContextBuilderService::class);

    $this->ragService = new PatientRagService(
        $this->chromaService,
        $this->embeddingService,
        $this->contextBuilder,
    );
});

it('reports unavailable when RAG is disabled', function () {
    config(['chroma.rag_enabled' => false]);

    expect($this->ragService->isAvailable())->toBeFalse();
});

it('reports unavailable when Chroma health check fails', function () {
    config(['chroma.rag_enabled' => true]);

    $this->chromaService
        ->shouldReceive('healthCheck')
        ->once()
        ->andReturn(false);

    expect($this->ragService->isAvailable())->toBeFalse();
});

it('reports available when RAG is enabled and Chroma is healthy', function () {
    config(['chroma.rag_enabled' => true]);

    $this->chromaService
        ->shouldReceive('healthCheck')
        ->once()
        ->andReturn(true);

    expect($this->ragService->isAvailable())->toBeTrue();
});

it('indexes patient data into Chroma', function () {
    $patient = Mockery::mock(Patient::class)->makePartial();
    $patient->id = 999;
    $patient->name = 'أحمد محمد';
    $patient->gender = 'male';
    $patient->blood_type = 'A+';
    $patient->shouldReceive('getAttribute')->with('computed_age')->andReturn(30);
    $patient->shouldReceive('getAttribute')->with('all_chronic_diseases')->andReturn(['سكر']);
    $patient->shouldReceive('getAttribute')->with('all_allergies')->andReturn(['بنسلين']);
    $patient->shouldReceive('getAttribute')->with('medicalInfo')->andReturn(null);
    $patient->shouldReceive('getAttribute')->with('conditions')->andReturn(collect());
    $patient->shouldReceive('getAttribute')->with('prescriptions')->andReturn(collect());
    $patient->shouldReceive('getAttribute')->with('radiologies')->andReturn(collect());
    $patient->shouldReceive('getAttribute')->with('appointments')->andReturn(collect());
    $patient->shouldReceive('load')->once()->andReturnSelf();

    $collectionId = 'test-collection-id';

    $this->chromaService
        ->shouldReceive('getOrCreateCollection')
        ->once()
        ->andReturn($collectionId);

    $this->chromaService
        ->shouldReceive('deleteByPatientId')
        ->once()
        ->with($collectionId, $patient->id)
        ->andReturn(true);

    // The embedding service should receive the texts and return vectors
    $this->embeddingService
        ->shouldReceive('getEmbeddings')
        ->once()
        ->andReturnUsing(function ($texts) {
            // Return a fake vector for each text
            return array_map(fn () => array_fill(0, 1536, 0.1), $texts);
        });

    $this->chromaService
        ->shouldReceive('addDocuments')
        ->once()
        ->andReturn(true);

    $result = $this->ragService->indexPatientData($patient);

    expect($result)->toBeTrue();
});

it('returns empty context when collection is unavailable', function () {
    $this->chromaService
        ->shouldReceive('getOrCreateCollection')
        ->once()
        ->andReturn(null);

    $result = $this->ragService->retrieveContext('ما هي أدويتي؟', 1);

    expect($result)->toBe('');
});

it('retrieves and formats context from Chroma', function () {
    $collectionId = 'test-collection-id';
    $patientId = 1;
    $queryVector = array_fill(0, 1536, 0.1);

    $this->chromaService
        ->shouldReceive('getOrCreateCollection')
        ->once()
        ->andReturn($collectionId);

    $this->embeddingService
        ->shouldReceive('getEmbedding')
        ->once()
        ->with('ما هي أدويتي؟')
        ->andReturn($queryVector);

    $this->chromaService
        ->shouldReceive('queryCollection')
        ->once()
        ->with($collectionId, $queryVector, $patientId, 5)
        ->andReturn([
            'documents' => [['الأدوية الحالية: باراسيتامول، أوميبرازول']],
            'metadatas' => [[['chunk_type' => 'current_medications', 'source_date' => '2025-01-01']]],
        ]);

    $result = $this->ragService->retrieveContext('ما هي أدويتي؟', $patientId);

    expect($result)
        ->toContain('الأدوية الحالية')
        ->toContain('باراسيتامول')
        ->toContain('أوميبرازول');
});

it('returns false when indexing fails due to no collection', function () {
    $patient = Mockery::mock(Patient::class)->makePartial();
    $patient->id = 888;
    $patient->name = 'سارة أحمد';

    $this->chromaService
        ->shouldReceive('getOrCreateCollection')
        ->once()
        ->andReturn(null);

    $result = $this->ragService->indexPatientData($patient);

    expect($result)->toBeFalse();
});
