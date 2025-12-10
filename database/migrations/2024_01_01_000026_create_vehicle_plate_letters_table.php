<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('vehicle_plate_letters', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar', 1);
        });
    }

    public function down()
    {
        Schema::dropIfExists('vehicle_plate_letters');
    }
};
