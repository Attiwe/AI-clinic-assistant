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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('patient_id')->nullable()->constrained('patients')->nullOnDelete();
            $table->enum('type', ['income', 'expense', 'refund']);
            $table->string('category', 100);
            $table->decimal('amount', 10, 2);
            $table->string('payment_method', 50)->default('cash');
            $table->nullableMorphs('reference');
            $table->text('description')->nullable();
            $table->date('transaction_date');
            $table->timestamps();

            $table->index(['doctor_id', 'transaction_date']);
            $table->index(['doctor_id', 'type', 'category']);
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('category', 100);
            $table->decimal('amount', 10, 2);
            $table->text('description')->nullable();
            $table->date('expense_date');
            $table->boolean('recurring')->default(false);
            $table->string('recurring_period', 50)->nullable();
            $table->string('receipt_path')->nullable();
            $table->timestamps();

            $table->index(['doctor_id', 'expense_date']);
            $table->index(['doctor_id', 'category']);
        });

        Schema::create('daily_cash_registers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->date('register_date');
            $table->decimal('opening_balance', 10, 2)->default(0);
            $table->decimal('total_income', 10, 2)->default(0);
            $table->decimal('total_expenses', 10, 2)->default(0);
            $table->decimal('closing_balance', 10, 2)->default(0);
            $table->decimal('cash_in_hand', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->boolean('is_closed')->default(false);
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->unique(['doctor_id', 'branch_id', 'register_date']);
            $table->index(['doctor_id', 'register_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_cash_registers');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('transactions');
    }
};
