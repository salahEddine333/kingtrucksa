<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('multi_ai_chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('user_chat_session_id')->nullable()->constrained('user_chat_sessions')->onDelete('cascade');
            $table->enum('ai_website', ['deepseek', 'gemini', 'qwen'])->default('deepseek');
            $table->integer('external_chat_id')->nullable();
            $table->string('external_chat_url')->nullable();
            $table->string('title')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('metadata')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('ai_website');
            $table->index('is_active');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('multi_ai_chat_sessions');
    }
};
