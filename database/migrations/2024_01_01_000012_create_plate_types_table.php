<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('plate_types', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('name_ar', 1000);
            $table->string('name_en', 1000);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('plate_types');
    }
};
