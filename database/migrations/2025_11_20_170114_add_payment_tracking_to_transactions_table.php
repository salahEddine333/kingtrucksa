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
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'payment_source_type')) {
                $table->string('payment_source_type', 100)->nullable()->after('payment_status');
            }
            if (!Schema::hasColumn('transactions', 'payment_gateway_status')) {
                $table->string('payment_gateway_status', 100)->nullable()->after('payment_source_type');
            }
            if (!Schema::hasColumn('transactions', 'is_payment_verified')) {
                $table->boolean('is_payment_verified')->default(false)->after('payment_gateway_status');
            }
            if (!Schema::hasColumn('transactions', 'last_status_check_at')) {
                $table->timestamp('last_status_check_at')->nullable()->after('is_payment_verified');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumnIfExists('payment_source_type');
            $table->dropColumnIfExists('payment_gateway_status');
            $table->dropColumnIfExists('is_payment_verified');
            $table->dropColumnIfExists('last_status_check_at');
        });
    }
};
