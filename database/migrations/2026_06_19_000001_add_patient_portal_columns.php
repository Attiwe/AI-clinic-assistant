<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ── patients: portal token ──
        Schema::table('patients', function (Blueprint $table) {
            $table->string('portal_token', 64)->nullable()->unique()->after('patient_import_id');
            $table->timestamp('portal_token_expires_at')->nullable()->after('portal_token');
        });

        // ── radiologies: patient upload tracking + doctor note ──
        Schema::table('radiologies', function (Blueprint $table) {
            $table->enum('uploaded_by', ['doctor', 'patient'])->default('doctor')->after('status');
            $table->text('doctor_note')->nullable()->after('uploaded_by');
        });

        // ── ai_conversations: portal chat + escalation ──
        Schema::table('ai_conversations', function (Blueprint $table) {
            $table->timestamp('escalated_at')->nullable()->after('escalation_reason');
            $table->foreignId('follow_up_id')->nullable()->after('escalated_at')
                ->constrained('follow_ups')->nullOnDelete();
            $table->boolean('doctor_replied')->default(false)->after('follow_up_id');
        });

        // Expand the context enum to include patient_portal
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE ai_conversations MODIFY COLUMN context ENUM('booking','faq','follow_up','general','patient_portal') DEFAULT 'general'");
        }

        // ── follow_ups: portal type + chat control ──
        Schema::table('follow_ups', function (Blueprint $table) {
            $table->string('type', 30)->default('standard')->after('doctor_id');
            $table->boolean('portal_chat_enabled')->default(true)->after('requires_doctor_review');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('follow_ups', function (Blueprint $table) {
            $table->dropColumn(['type', 'portal_chat_enabled']);
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE ai_conversations MODIFY COLUMN context ENUM('booking','faq','follow_up','general') DEFAULT 'general'");
        }

        Schema::table('ai_conversations', function (Blueprint $table) {
            $table->dropForeign(['follow_up_id']);
            $table->dropColumn(['escalated_at', 'follow_up_id', 'doctor_replied']);
        });

        Schema::table('radiologies', function (Blueprint $table) {
            $table->dropColumn(['uploaded_by', 'doctor_note']);
        });

        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['portal_token', 'portal_token_expires_at']);
        });
    }
};
