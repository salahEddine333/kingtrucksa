<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_locomotive_types', function (Blueprint $table) {
            $table->id();
            $table->string('name_en')->nullable();
            $table->string('name_ar')->nullable();
            $table->string('name_hi')->nullable();
            $table->string('name_fa')->nullable();
            $table->string('name_ur')->nullable();
            $table->string('category_en')->nullable();
            $table->string('category_ar')->nullable();
            $table->string('category_hi')->nullable();
            $table->string('category_fa')->nullable();
            $table->string('category_ur')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_locomotive_types');
    }
};
