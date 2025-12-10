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
        Schema::create('user_chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_chat_session_id')->constrained('user_chat_sessions')->onDelete('cascade');
            $table->unsignedBigInteger('user_id');
            $table->text('message_text');
            $table->enum('message_type', ['user', 'bot'])->default('user');
            $table->string('language_code')->default('en');
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            // Indexes
            $table->index('user_id');
            $table->index('message_type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_chat_messages');
    }
};
