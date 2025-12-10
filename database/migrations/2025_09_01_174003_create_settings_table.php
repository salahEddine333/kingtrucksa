<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
      # Create settings table for website configuration

      1. New Tables
        - `settings`
          - `id` (primary key)
          - `key` (unique setting identifier)
          - `value` (setting value as JSON)
          - `type` (setting type: text, textarea, number, boolean, etc.)
          - `group` (setting group for organization)
          - `is_active` (boolean for enabling/disabling settings)
          - `created_at` and `updated_at` timestamps

      2. Security
        - No RLS needed as this is a Laravel application
        - Unique constraint on key field

      3. Initial Data
        - Seed with default website settings
    */

    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value');
            $table->string('type')->default('text'); // text, textarea, number, boolean, select, file
            $table->string('group')->default('general'); // general, contact, social, appearance, etc.
            $table->string('label');
            $table->text('description')->nullable();
            $table->json('options')->nullable(); // For select type settings
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['group', 'sort_order']);
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
