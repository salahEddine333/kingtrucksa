<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 1000);
            $table->string('id_number', 12)->nullable();
            $table->integer('version_number');
            $table->string('driver_phone', 100);
            $table->string('driver_note', 1000)->nullable();
            $table->string('driver_city', 1000)->nullable();
            $table->integer('document_number')->default(0);
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
