<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Chroma DB Connection
    |--------------------------------------------------------------------------
    |
    | Configuration for the Chroma vector database used for RAG
    | (Retrieval-Augmented Generation) in the patient portal chat.
    |
    */

    'host' => env('CHROMA_HOST', 'http://localhost'),

    'port' => env('CHROMA_PORT', 8000),

    'collection_name' => env('CHROMA_COLLECTION_NAME', 'patient_medical_records'),

    /*
    |--------------------------------------------------------------------------
    | RAG Toggle
    |--------------------------------------------------------------------------
    |
    | When disabled, the patient portal chat falls back to the original
    | AiContextBuilderService (MySQL-only context).
    |
    */

    'rag_enabled' => env('RAG_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | OpenAI Embedding
    |--------------------------------------------------------------------------
    |
    | The API key used specifically for generating text embeddings.
    | This calls OpenAI directly (not through OpenRouter).
    |
    */

    'openai_api_key' => env('OPENAI_API_KEY'),

    'embedding_model' => env('CHROMA_EMBEDDING_MODEL', 'text-embedding-3-small'),

];
