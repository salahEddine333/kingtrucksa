<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MultiAIChatSession extends Model
{
    protected $table = 'multi_ai_chat_sessions';
    protected $fillable = [
        'user_id',
        'user_chat_session_id',
        'ai_website',
        'external_chat_id',
        'external_chat_url',
        'title',
        'is_active',
        'metadata',
        'last_synced_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'metadata' => 'json',
        'last_synced_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function userChatSession(): BelongsTo
    {
        return $this->belongsTo(UserChatSession::class);
    }

    public function generatedImages(): HasMany
    {
        return $this->hasMany(MultiAIGeneratedImage::class);
    }

    public function scopeByWebsite($query, string $website)
    {
        return $query->where('ai_website', $website);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function getWebsiteDisplayName(): string
    {
        return match($this->ai_website) {
            'deepseek' => 'DeepSeek',
            'gemini' => 'Google Gemini',
            'qwen' => 'Qwen AI',
            default => 'Unknown',
        };
    }
}
