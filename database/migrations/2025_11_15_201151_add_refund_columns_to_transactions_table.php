<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('transactions')) {
            Schema::table('transactions', function (Blueprint $table) {
                if (!Schema::hasColumn('transactions', 'refund_amount')) {
                    $table->decimal('refund_amount', 10, 2)->nullable()->default(0);
                }

                if (!Schema::hasColumn('transactions', 'refunded_at')) {
                    $table->timestamp('refunded_at')->nullable();
                }

                if (!Schema::hasColumn('transactions', 'refund_reason')) {
                    $table->text('refund_reason')->nullable();
                }

                if (!Schema::hasColumn('transactions', 'original_transaction_id')) {
                    $table->string('original_transaction_id')->nullable();
                    $table->index('original_transaction_id');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('transactions')) {
            Schema::table('transactions', function (Blueprint $table) {
                $columnsToRemove = [];

                if (Schema::hasColumn('transactions', 'refund_amount')) {
                    $columnsToRemove[] = 'refund_amount';
                }

                if (Schema::hasColumn('transactions', 'refunded_at')) {
                    $columnsToRemove[] = 'refunded_at';
                }

                if (Schema::hasColumn('transactions', 'refund_reason')) {
                    $columnsToRemove[] = 'refund_reason';
                }

                if (Schema::hasColumn('transactions', 'original_transaction_id')) {
                    $table->dropIndex(['original_transaction_id']);
                    $columnsToRemove[] = 'original_transaction_id';
                }

                if (!empty($columnsToRemove)) {
                    $table->dropColumn($columnsToRemove);
                }
            });
        }
    }
};
