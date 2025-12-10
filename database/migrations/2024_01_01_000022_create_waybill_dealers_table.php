<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waybill_dealers', function (Blueprint $table) {
            $table->id('dealer_code');

            $table->string('dealer_name', 1000);
            $table->integer('dealer_type');
            $table->string('notes.txt', 1000)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waybill_dealers');
    }
};
