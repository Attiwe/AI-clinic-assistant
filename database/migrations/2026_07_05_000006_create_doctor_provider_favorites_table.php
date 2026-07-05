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
        Schema::create('doctor_provider_favorites', function (Blueprint $table) {
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('provider_id')->constrained('medical_providers')->cascadeOnDelete();
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->primary(['doctor_id', 'provider_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_provider_favorites');
    }
};
