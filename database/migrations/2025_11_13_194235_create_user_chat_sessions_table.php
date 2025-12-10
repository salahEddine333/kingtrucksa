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
        Schema::create('user_chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->text('title')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps(); // creates created_at and updated_at

            // Indexes
            $table->index('user_id');
            $table->index('created_at');
            $table->index('deleted_at');

            // Foreign key constraint (optional - remove if you don't want constraints)
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_chat_sessions');
    }
};
