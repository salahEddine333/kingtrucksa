<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cancel_statuses', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('name_ar', 300);
            $table->string('name_en', 300);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cancel_statuses');
    }
};
