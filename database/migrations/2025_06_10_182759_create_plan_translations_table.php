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
        if (!Schema::hasTable('plan_translations')) {
            Schema::create('plan_translations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('plan_id')->constrained()->onDelete('cascade');
                $table->string('locale', 2);
                $table->string('name');
                $table->text('description')->nullable();
                $table->json('features')->nullable();
                $table->timestamps();

                $table->unique(['plan_id', 'locale']);
                $table->index(['locale', 'plan_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_translations');
    }
};
