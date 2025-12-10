<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waybill_dealer_locations', function (Blueprint $table) {
            $table->id('dealer_location_code');
            $table->string('dealer_phone', 100);
            $table->string('address', 1000)->nullable();
            $table->string('branch_notes', 1000)->nullable();
            $table->foreignId('code');
            $table->foreignId('region_id')->nullable()->constrained('regions')->nullOnDelete();
            $table->foreignId('city_id')->nullable()->constrained('cities')->nullOnDelete();
            $table->foreignId('country_code_id')->constrained('country_codes')->cascadeOnDelete();
            $table->foreignId('dealer_code')->constrained('waybill_dealers', 'dealer_code')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waybill_dealer_locations');
    }
};
