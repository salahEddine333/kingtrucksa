<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('item_units', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('name_arabic', 50);
            $table->string('name_english', 50);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('item_units');
    }
};
