<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waybill_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('waybill_id')->constrained('waybills')->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained('item_units');
            $table->boolean('valid')->default(true);
            $table->integer('quantity');
            $table->decimal('price', 10, 2)->nullable();
            $table->foreignId('good_type_id')->constrained('good_types');
            $table->decimal('weight', 8, 2);
            $table->string('dimensions', 100);
            $table->string('dangerous_code', 10)->nullable();
            $table->string('item_number', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waybill_items');
    }
};
