<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waybills', function (Blueprint $table) {
            $table->id();
            $table->integer('bayan_waybill_id')->nullable();
            $table->foreignId('trip_id')->constrained('trips')->cascadeOnDelete();

            // Sender information
            $table->string('sender_name', 500);
            $table->string('sender_phone', 20);
            $table->string('sender_country_code', 5);
            $table->foreignId('sender_city_id')->constrained('cities');
            $table->text('sender_address');
            $table->text('sender_notes')->nullable();

            // Recipient information
            $table->string('recipient_name', 500);
            $table->string('recipient_phone', 20);
            $table->string('recipient_country_code', 5);
            $table->foreignId('recipient_city_id')->constrained('cities');
            $table->text('recipient_address');
            $table->text('recipient_notes')->nullable();

            // Waybill details
            $table->boolean('deliver_to_client')->default(true);
            $table->decimal('fare', 10, 2);
            $table->boolean('tradable')->default(true);
            $table->text('extra_charges')->nullable();
            $table->foreignId('payment_method_id')->constrained('doc_payment_methods');
            $table->text('payment_comment')->nullable();
            $table->boolean('paid_by_sender')->default(true);

            // Locations
            $table->string('receiving_country_code', 5);
            $table->foreignId('receiving_city_id')->constrained('cities');
            $table->text('receiving_address');
            $table->string('delivery_country_code', 5);
            $table->foreignId('delivery_city_id')->constrained('cities');
            $table->text('delivery_address');

            $table->enum('status', ['active', 'delivered', 'cancelled'])->default('active');
            $table->date('actual_delivery_date')->nullable();
            $table->foreignId('cancel_status_id')->nullable()->constrained('cancel_statuses');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waybills');
    }
};
