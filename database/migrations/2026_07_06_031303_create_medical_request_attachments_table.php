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
        Schema::create('medical_request_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medical_request_id')->constrained('medical_requests')->cascadeOnDelete();
            $table->string('uploaded_by_type', 50); // doctor, service_provider
            $table->unsignedBigInteger('uploaded_by_id');
            $table->string('file_path', 500);
            $table->string('original_name');
            $table->string('mime_type');
            $table->unsignedInteger('file_size');
            $table->string('category', 50)->default('result'); // result, report, image, additional
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['medical_request_id', 'category'], 'mr_attachments_req_cat_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_request_attachments');
    }
};
