<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
     * Add transaction_id column to transactions table
     *
     * Purpose:
     * - Stores the payment gateway's transaction/payment ID (UUID from Moyasar, tran_ref from PayTabs, etc.)
     * - Enables fast lookups during payment callbacks from any gateway
     * - Replaces using metadata in payment_details JSON for finding transactions
     *
     * Data Type:
     * - VARCHAR(255) to accommodate various ID formats:
     *   - Moyasar: UUID (e.g., 73862dd7-8fa1-483d-81f3-2da0eb6f99ba)
     *   - PayTabs: numeric reference (e.g., 1234567890)
     *   - Paymob: numeric order ID
     *   - Tap: transaction reference
     *
     * - UNIQUE + NULLABLE: Allows multiple transactions without gateway ID (new/pending transactions)
     *   but prevents duplicate gateway IDs (prevents processing same payment twice)
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'transaction_id')) {
                $table->string('transaction_id', 255)->nullable()->unique()->after('order_id');
                $table->index('transaction_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropUnique(['transaction_id']);
            $table->dropIndex(['transaction_id']);
            $table->dropColumnIfExists('transaction_id');
        });
    }
};
