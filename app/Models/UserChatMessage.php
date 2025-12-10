<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserChatMessage extends Model
{
    protected $fillable = [
        'user_chat_session_id',
        'user_id',
        'message_text',
        'message_type',
        'language_code'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function userChatSession(): BelongsTo
    {
        return $this->belongsTo(UserChatSession::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isUserMessage(): bool
    {
        return $this->message_type === 'user';
    }

    public function isBotMessage(): bool
    {
        return $this->message_type === 'bot';
    }
}
