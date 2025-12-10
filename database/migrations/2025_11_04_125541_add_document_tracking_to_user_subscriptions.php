<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_subscriptions', function (Blueprint $table) {
            if (!Schema::hasColumn('user_subscriptions', 'documents_used')) {
                $table->integer('documents_used')->default(0)->after('transaction_id');
            }

            if (!Schema::hasColumn('user_subscriptions', 'documents_remaining')) {
                $table->integer('documents_remaining')->default(0)->after('documents_used');
            }

            if (!Schema::hasColumn('user_subscriptions', 'features_data')) {
                $table->json('features_data')->nullable()->after('documents_remaining');
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_subscriptions', function (Blueprint $table) {
            if (Schema::hasColumn('user_subscriptions', 'documents_used')) {
                $table->dropColumn('documents_used');
            }

            if (Schema::hasColumn('user_subscriptions', 'documents_remaining')) {
                $table->dropColumn('documents_remaining');
            }

            if (Schema::hasColumn('user_subscriptions', 'features_data')) {
                $table->dropColumn('features_data');
            }
        });
    }
};
