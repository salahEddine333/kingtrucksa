<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
      # Create setting translations table

      1. New Tables
        - `setting_translations`
          - `id` (primary key)
          - `setting_id` (foreign key to settings)
          - `locale` (language code)
          - `label` (translated label)
          - `description` (translated description)
          - `value` (translated value for text settings)

      2. Security
        - Foreign key constraint to settings table
        - Unique constraint on setting_id + locale combination

      3. Purpose
        - Support multilingual settings
        - Allow admin to manage content in multiple languages
    */

    public function up(): void
    {
        Schema::create('setting_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('setting_id')->constrained()->onDelete('cascade');
            $table->string('locale', 2);
            $table->string('label');
            $table->text('description')->nullable();
            $table->json('value')->nullable();
            $table->timestamps();

            $table->unique(['setting_id', 'locale']);
            $table->index('locale');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setting_translations');
    }
};
