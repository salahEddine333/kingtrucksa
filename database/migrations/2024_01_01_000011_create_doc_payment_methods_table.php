<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doc_payment_methods', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('name_arabic', 200);
            $table->string('name_english', 200);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doc_payment_methods');
    }
};
