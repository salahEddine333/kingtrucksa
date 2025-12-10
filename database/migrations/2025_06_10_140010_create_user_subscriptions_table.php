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
        if (!Schema::hasTable('user_subscriptions')) {
            Schema::create('user_subscriptions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('plan_id')->constrained()->onDelete('cascade');
                $table->enum('status', ['active', 'expired', 'cancelled', 'pending', 'upgraded', 'failed'])->default('pending');
                $table->timestamp('start_date');
                $table->timestamp('end_date')->nullable();
                $table->enum('billing_cycle', ['monthly', 'annual', 'lifetime']);
                $table->decimal('amount_paid', 10, 2);
                $table->string('payment_method')->nullable();
                $table->string('transaction_id')->nullable();
                $table->json('meta_data')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'status']);
                $table->index(['status', 'end_date']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_subscriptions');
    }
};
