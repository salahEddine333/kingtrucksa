<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('plate_number', 1000);
            $table->string('plate_right_letter', 1);
            $table->string('plate_middle_letter', 1);
            $table->string('plate_left_letter', 1);
            $table->foreignId('plate_type_id')->constrained('plate_types')->onDelete('cascade');
            $table->string('vehicle_type')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->foreignId('driver_id')->constrained('drivers')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
