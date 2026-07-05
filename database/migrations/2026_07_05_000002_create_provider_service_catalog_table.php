<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('provider_service_catalog', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('medical_providers')->cascadeOnDelete();
            $table->string('code');
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->string('category')->index();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->string('currency', 10)->default('EGP');
            $table->unsignedInteger('turnaround_hours')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['provider_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provider_service_catalog');
    }
};
