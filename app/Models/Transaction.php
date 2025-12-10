<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Transaction extends Model
{
    use SoftDeletes, HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'user_id',
        'plan_id',
        'payment_method_id',
        'order_id',
        'transaction_id',
        'amount',
        'fee_amount',
        'tax_amount',
        'total_amount',
        'currency',
        'status',
        'payment_status',
        'payment_source_type',
        'payment_gateway_status',
        'is_payment_verified',
        'last_status_check_at',
        'billing_cycle',
        'billing_details',
        'payment_details',
        'meta_data',
        'paid_at',
        'expires_at',
        'refund_amount',
        'refunded_at',
        'refund_reason',
        'original_transaction_id',
    ];

    protected $casts = [
        'billing_details' => 'array',
        'payment_details' => 'array',
        'meta_data' => 'array',
        'paid_at' => 'datetime',
        'expires_at' => 'datetime',
        'refunded_at' => 'datetime',
        'last_status_check_at' => 'datetime',
        'is_payment_verified' => 'boolean',
        'fee_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';
    const STATUS_REFUNDED = 'refunded';

    const PAYMENT_STATUS_PENDING = 'pending';
    const PAYMENT_STATUS_AUTHORIZED = 'authorized';
    const PAYMENT_STATUS_CAPTURED = 'captured';
    const PAYMENT_STATUS_FAILED = 'failed';
    const PAYMENT_STATUS_REFUNDED = 'refunded';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PaymentGatewayLog::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(PaymentStatusHistory::class);
    }

    public function webhookEvents(): HasMany
    {
        return $this->hasMany(PaymentWebhookEvent::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isFailed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }

    public function isRefunded(): bool
    {
        return $this->status === self::STATUS_REFUNDED;
    }

    public function markAsCompleted(): void
    {
        $this->update([
            'status' => self::STATUS_COMPLETED,
            'payment_status' => self::PAYMENT_STATUS_CAPTURED,
            'paid_at' => now(),
        ]);
    }

    public function markAsFailed(): void
    {
        $this->update([
            'status' => self::STATUS_FAILED,
            'payment_status' => self::PAYMENT_STATUS_FAILED,
        ]);
    }

    public function markAsRefunded(): void
    {
        $this->update([
            'status' => self::STATUS_REFUNDED,
            'payment_status' => self::PAYMENT_STATUS_REFUNDED,
        ]);
    }

    public function canBeRefunded(): bool
    {
        return $this->status === self::STATUS_COMPLETED && !$this->isRefunded();
    }

    public function getRefundableAmount(): float
    {
        if (!$this->canBeRefunded()) {
            return 0;
        }

        $refundedAmount = $this->refund_amount ?? 0;
        return max(0, $this->total_amount - $refundedAmount);
    }

    public function hasBeenRefunded(): bool
    {
        return $this->refund_amount > 0 && $this->refunded_at !== null;
    }

    public function scopeRefunded($query)
    {
        return $query->where('status', self::STATUS_REFUNDED);
    }

    public function scopeWithRefunds($query)
    {
        return $query->whereNotNull('refunded_at');
    }
}
