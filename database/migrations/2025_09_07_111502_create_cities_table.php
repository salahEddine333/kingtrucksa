<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bayan_id');
            $table->string('ar_name');
            $table->string('en_name');
            $table->string('country_code', 2);
            $table->timestamps();

            // Add indexes for better performance
            $table->index('country_code');
            $table->index(['ar_name', 'country_code']);
            $table->index(['en_name', 'country_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
