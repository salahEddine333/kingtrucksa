<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentWebhookEvent extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'payment_id',
        'event_type',
        'event_data',
        'transaction_id',
        'processed',
        'processed_at',
        'error_message',
        'retry_count',
        'last_retry_at',
    ];

    protected $casts = [
        'event_data' => 'array',
        'processed' => 'boolean',
        'processed_at' => 'datetime',
        'last_retry_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function isProcessed(): bool
    {
        return $this->processed;
    }

    public function markAsProcessed(): void
    {
        $this->update([
            'processed' => true,
            'processed_at' => now(),
            'error_message' => null,
        ]);
    }

    public function markAsFailed(string $errorMessage): void
    {
        $this->increment('retry_count');
        $this->update([
            'error_message' => $errorMessage,
            'last_retry_at' => now(),
        ]);
    }

    public function canRetry(): bool
    {
        return !$this->processed && $this->retry_count < 5;
    }
}
