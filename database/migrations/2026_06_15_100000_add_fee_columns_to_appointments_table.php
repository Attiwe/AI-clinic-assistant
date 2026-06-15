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
        Schema::table('appointments', function (Blueprint $table) {
            $table->decimal('fee', 10, 2)->nullable()->after('extra_data');
            $table->decimal('paid_amount', 10, 2)->nullable()->after('fee');
            $table->string('payment_method', 50)->nullable()->after('paid_amount');
            $table->string('payment_status', 50)->default('unpaid')->after('payment_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['fee', 'paid_amount', 'payment_method', 'payment_status']);
        });
    }
};
