<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MultiAIGeneratedImage extends Model
{
    protected $fillable = [
        'user_id',
        'multi_ai_chat_session_id',
        'ai_website',
        'prompt',
        'filename',
        'file_path',
        'response_text',
        'image_id_from_api',
        'file_size',
        'mime_type',
        'metadata',
        'downloaded_at',
    ];

    protected $casts = [
        'metadata' => 'json',
        'downloaded_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function multiAIChatSession(): BelongsTo
    {
        return $this->belongsTo(MultiAIChatSession::class);
    }

    public function scopeByWebsite($query, string $website)
    {
        return $query->where('ai_website', $website);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeDownloaded($query)
    {
        return $query->whereNotNull('downloaded_at');
    }

    public function getWebsiteDisplayName(): string
    {
        return match($this->ai_website) {
            'gemini' => 'Google Gemini',
            'qwen' => 'Qwen AI',
            default => 'Unknown',
        };
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            if ($model->file_path && file_exists(storage_path('app/' . $model->file_path))) {
                unlink(storage_path('app/' . $model->file_path));
            }
        });
    }
}
