<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('multi_ai_generated_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('multi_ai_chat_session_id')->nullable()->constrained('multi_ai_chat_sessions')->onDelete('set null');
            $table->enum('ai_website', ['gemini', 'qwen']);
            $table->text('prompt');
            $table->string('filename')->nullable();
            $table->string('file_path')->nullable();
            $table->text('response_text')->nullable();
            $table->integer('image_id_from_api')->nullable();
            $table->integer('file_size')->nullable();
            $table->string('mime_type')->nullable();
            $table->text('metadata')->nullable();
            $table->timestamp('downloaded_at')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('ai_website');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('multi_ai_generated_images');
    }
};
