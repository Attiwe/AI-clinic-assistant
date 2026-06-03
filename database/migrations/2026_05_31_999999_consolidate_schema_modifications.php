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
        // 1. users table modifications
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'doctor_phone')) {
                $table->string('doctor_phone', 20)->nullable()->after('phone');
            }
            if (! Schema::hasColumn('users', 'reminder_minutes_before')) {
                $table->integer('reminder_minutes_before')->default(120)->after('is_active');
            }
            if (! Schema::hasColumn('users', 'default_pharmacy_ids')) {
                $table->json('default_pharmacy_ids')->nullable()->after('reminder_minutes_before');
            }
        });

        // 2. patients table modifications
        Schema::table('patients', function (Blueprint $table) {
            if (! Schema::hasColumn('patients', 'whatsapp_lid')) {
                $table->string('whatsapp_lid')->nullable()->after('phone');
            }
            if (! Schema::hasColumn('patients', 'archive_reason')) {
                $table->string('archive_reason')->nullable()->after('is_flagged');
            }
            if (! Schema::hasColumn('patients', 'birth_date')) {
                $table->date('birth_date')->nullable()->after('archive_reason');
            }
            if (! Schema::hasColumn('patients', 'patient_import_id')) {
                $table->foreignId('patient_import_id')->nullable()->after('birth_date')->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('patients', 'branch_id')) {
                $table->foreignId('branch_id')->nullable()->after('doctor_id')->constrained()->nullOnDelete();
            }
        });

        // 3. appointments table modifications
        Schema::table('appointments', function (Blueprint $table) {
            if (! Schema::hasColumn('appointments', 'reminder_sent_at')) {
                $table->timestamp('reminder_sent_at')->nullable()->after('reminder_sent_hour_before');
            }
            if (! Schema::hasColumn('appointments', 'branch_id')) {
                $table->foreignId('branch_id')->nullable()->after('doctor_id')->constrained()->nullOnDelete();
            }
        });

        // 4. prescriptions table modifications
        Schema::table('prescriptions', function (Blueprint $table) {
            if (! Schema::hasColumn('prescriptions', 'branch_id')) {
                $table->foreignId('branch_id')->nullable()->after('doctor_id')->constrained()->nullOnDelete();
            }
        });

        // 5. follow_ups table modifications
        Schema::table('follow_ups', function (Blueprint $table) {
            if (! Schema::hasColumn('follow_ups', 'branch_id')) {
                $table->foreignId('branch_id')->nullable()->after('doctor_id')->constrained()->nullOnDelete();
            }
        });

        // 6. whatsapp_messages table modifications
        Schema::table('whatsapp_messages', function (Blueprint $table) {
            if (! Schema::hasColumn('whatsapp_messages', 'branch_id')) {
                $table->foreignId('branch_id')->nullable()->after('doctor_id')->constrained()->nullOnDelete();
            }
        });

        // 7. ai_conversations table modifications
        Schema::table('ai_conversations', function (Blueprint $table) {
            if (! Schema::hasColumn('ai_conversations', 'branch_id')) {
                $table->foreignId('branch_id')->nullable()->after('doctor_id')->constrained()->nullOnDelete();
            }
        });

        // 8. doctor_notifications table modifications
        Schema::table('doctor_notifications', function (Blueprint $table) {
            if (! Schema::hasColumn('doctor_notifications', 'branch_id')) {
                $table->foreignId('branch_id')->nullable()->after('doctor_id')->constrained()->nullOnDelete();
            }
        });

        // 9. ai_summaries table modifications
        Schema::table('ai_summaries', function (Blueprint $table) {
            if (! Schema::hasColumn('ai_summaries', 'risk_factors')) {
                $table->json('risk_factors')->nullable()->after('summary');
            }
            if (! Schema::hasColumn('ai_summaries', 'contraindicated_medications')) {
                $table->json('contraindicated_medications')->nullable()->after('risk_factors');
            }
            if (! Schema::hasColumn('ai_summaries', 'warnings')) {
                $table->json('warnings')->nullable()->after('contraindicated_medications');
            }
            if (! Schema::hasColumn('ai_summaries', 'recommendations')) {
                $table->text('recommendations')->nullable()->after('warnings');
            }
            if (! Schema::hasColumn('ai_summaries', 'branch_id')) {
                $table->foreignId('branch_id')->nullable()->after('doctor_id')->constrained()->nullOnDelete();
            }
        });

        // 10. pharmacies table modifications
        Schema::table('pharmacies', function (Blueprint $table) {
            if (! Schema::hasColumn('pharmacies', 'doctor_id')) {
                $table->foreignId('doctor_id')->nullable()->after('id')->constrained('users')->cascadeOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pharmacies', function (Blueprint $table) {
            if (Schema::hasColumn('pharmacies', 'doctor_id')) {
                $table->dropForeign(['doctor_id']);
                $table->dropColumn('doctor_id');
            }
        });

        Schema::table('ai_summaries', function (Blueprint $table) {
            if (Schema::hasColumn('ai_summaries', 'branch_id')) {
                $table->dropForeign(['branch_id']);
                $table->dropColumn('branch_id');
            }
            if (Schema::hasColumn('ai_summaries', 'recommendations')) {
                $table->dropColumn('recommendations');
            }
            if (Schema::hasColumn('ai_summaries', 'warnings')) {
                $table->dropColumn('warnings');
            }
            if (Schema::hasColumn('ai_summaries', 'contraindicated_medications')) {
                $table->dropColumn('contraindicated_medications');
            }
            if (Schema::hasColumn('ai_summaries', 'risk_factors')) {
                $table->dropColumn('risk_factors');
            }
        });

        Schema::table('doctor_notifications', function (Blueprint $table) {
            if (Schema::hasColumn('doctor_notifications', 'branch_id')) {
                $table->dropForeign(['branch_id']);
                $table->dropColumn('branch_id');
            }
        });

        Schema::table('ai_conversations', function (Blueprint $table) {
            if (Schema::hasColumn('ai_conversations', 'branch_id')) {
                $table->dropForeign(['branch_id']);
                $table->dropColumn('branch_id');
            }
        });

        Schema::table('whatsapp_messages', function (Blueprint $table) {
            if (Schema::hasColumn('whatsapp_messages', 'branch_id')) {
                $table->dropForeign(['branch_id']);
                $table->dropColumn('branch_id');
            }
        });

        Schema::table('follow_ups', function (Blueprint $table) {
            if (Schema::hasColumn('follow_ups', 'branch_id')) {
                $table->dropForeign(['branch_id']);
                $table->dropColumn('branch_id');
            }
        });

        Schema::table('prescriptions', function (Blueprint $table) {
            if (Schema::hasColumn('prescriptions', 'branch_id')) {
                $table->dropForeign(['branch_id']);
                $table->dropColumn('branch_id');
            }
        });

        Schema::table('appointments', function (Blueprint $table) {
            if (Schema::hasColumn('appointments', 'branch_id')) {
                $table->dropForeign(['branch_id']);
                $table->dropColumn('branch_id');
            }
            if (Schema::hasColumn('appointments', 'reminder_sent_at')) {
                $table->dropColumn('reminder_sent_at');
            }
        });

        Schema::table('patients', function (Blueprint $table) {
            if (Schema::hasColumn('patients', 'branch_id')) {
                $table->dropForeign(['branch_id']);
                $table->dropColumn('branch_id');
            }
            if (Schema::hasColumn('patients', 'patient_import_id')) {
                $table->dropForeign(['patient_import_id']);
                $table->dropColumn('patient_import_id');
            }
            if (Schema::hasColumn('patients', 'birth_date')) {
                $table->dropColumn('birth_date');
            }
            if (Schema::hasColumn('patients', 'archive_reason')) {
                $table->dropColumn('archive_reason');
            }
            if (Schema::hasColumn('patients', 'whatsapp_lid')) {
                $table->dropColumn('whatsapp_lid');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'default_pharmacy_ids')) {
                $table->dropColumn('default_pharmacy_ids');
            }
            if (Schema::hasColumn('users', 'reminder_minutes_before')) {
                $table->dropColumn('reminder_minutes_before');
            }
            if (Schema::hasColumn('users', 'doctor_phone')) {
                $table->dropColumn('doctor_phone');
            }
        });
    }
};
