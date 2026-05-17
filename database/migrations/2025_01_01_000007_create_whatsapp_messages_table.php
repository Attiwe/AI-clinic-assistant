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
        Schema::create('whatsapp_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('direction', ['inbound', 'outbound']);
            $table->enum('message_type', ['text', 'template', 'interactive'])->default('text');
            $table->string('message_id')->nullable()->comment('WhatsApp message ID');
            $table->text('content')->nullable();
            $table->string('template_name')->nullable();
            $table->enum('status', ['sent', 'delivered', 'read', 'failed'])->default('sent');
            $table->boolean('is_ai_reply')->default(false);
            $table->string('ai_model_used')->nullable();
            $table->string('conversation_id')->nullable();
            $table->timestamps();

            $table->index(['doctor_id', 'patient_id']);
            $table->index('message_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_messages');
    }
};
