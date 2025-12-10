<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('plan_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('payment_method_id')->nullable()->constrained()->onDelete('set null');
            $table->string('order_id')->unique(); // Internal order ID
            $table->decimal('amount', 10, 2);
            $table->decimal('fee_amount', 10, 2)->default(0);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->string('currency', 3);
            $table->string('status'); // pending, processing, completed, failed, refunded
            $table->string('payment_status'); // pending, authorized, captured, failed, refunded
            $table->string('billing_cycle')->nullable(); // monthly, annual, lifetime
            $table->json('billing_details')->nullable();
            $table->json('payment_details')->nullable(); // Payment gateway response
            $table->json('meta_data')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status']);
            $table->index(['order_id']);
            $table->index('payment_status');
            $table->index('created_at');
        });

        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('transaction_id')->constrained()->onDelete('cascade');
            $table->morphs('itemable'); // For different types of purchases (plan, feature, etc)
            $table->string('name');
            $table->longText('description')->nullable();
            $table->decimal('unit_price', 10, 2);
            $table->integer('quantity');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->json('meta_data')->nullable();
            $table->timestamps();

            $table->index(['transaction_id', 'itemable_type', 'itemable_id']);
        });

        Schema::create('payment_gateway_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('transaction_id')->nullable()->constrained()->onDelete('set null');
            $table->string('provider'); // paymob, stripe, etc
            $table->string('event_type');
            $table->string('status');
            $table->json('request_data')->nullable();
            $table->json('response_data')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index(['provider', 'event_type']);
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('payment_gateway_logs');
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('transactions');
    }
};
