<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_id',
        'status',
        'start_date',
        'end_date',
        'billing_cycle',
        'amount_paid',
        'payment_method',
        'transaction_id',
        'meta_data',
        'documents_used',
        'documents_remaining',
        'features_data',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'meta_data' => 'array',
        'features_data' => 'array',
        'documents_used' => 'integer',
        'documents_remaining' => 'integer',
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function canCreateDocument(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        if ($this->end_date && $this->end_date < now()) {
            return false;
        }

        if ($this->plan->n_docs > 0 && $this->documents_remaining <= 0) {
            return false;
        }

        return true;
    }

    public function getRemainingDocuments(): int
    {
        if ($this->plan->n_docs <= 0) {
            return -1;
        }

        return $this->documents_remaining;
    }

    public function consumeDocument(): bool
    {
        if (!$this->canCreateDocument()) {
            return false;
        }

        $this->increment('documents_used');

        if ($this->plan->n_docs > 0) {
            $this->decrement('documents_remaining');
        }

        return true;
    }

    public function getDocumentUsagePercentage(): float
    {
        if ($this->plan->n_docs <= 0) {
            return 0;
        }

        return ($this->documents_used / $this->plan->n_docs) * 100;
    }

    public function isExpired(): bool
    {
        if ($this->status !== 'active') {
            return true;
        }

        if ($this->end_date && $this->end_date < now()) {
            return true;
        }

        return false;
    }

    public function getDaysRemaining(): ?int
    {
        if (!$this->end_date) {
            return null;
        }

        if ($this->isExpired()) {
            return 0;
        }

        return now()->diffInDays($this->end_date, false);
    }
}
