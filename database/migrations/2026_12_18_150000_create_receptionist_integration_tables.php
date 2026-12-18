<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receptionist_integration_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 100);
            $table->char('token_hash', 64)->unique();
            $table->json('abilities');
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
            $table->index(['doctor_id', 'revoked_at']);
        });

        Schema::create('receptionist_idempotency_keys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->string('idempotency_key', 128);
            $table->char('request_hash', 64);
            $table->json('response');
            $table->timestamps();
            $table->unique(['doctor_id', 'idempotency_key'], 'receptionist_idempotency_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receptionist_idempotency_keys');
        Schema::dropIfExists('receptionist_integration_tokens');
    }
};
