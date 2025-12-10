<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
      # Create terms and policies table for managing website terms and policy versions

      1. New Tables
        - `terms_policies`
          - `id` (primary key)
          - `version` (integer, version number for this terms & policy document)
          - `content` (text, the full content of terms and policies)
          - `is_active` (boolean, whether this version is the active one)
          - `effective_date` (date, when this version becomes effective)
          - `created_at` and `updated_at` timestamps

      2. Details
        - Each version stores a complete snapshot of the terms and policies
        - Only one version can be active at a time
        - Versions are immutable once created to maintain compliance history
        - Tracks when each version was added to the system

      3. Initial Data
        - Table will be populated with initial content via seeder
    */

    public function up(): void
    {
        Schema::create('terms_policies', function (Blueprint $table) {
            $table->id();
            $table->integer('version')->unique();
            $table->longText('content');
            $table->boolean('is_active')->default(false);
            $table->date('effective_date')->nullable();
            $table->timestamps();

            $table->index('is_active');
            $table->index('effective_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('terms_policies');
    }
};
