<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class TransactionItem extends Model
{
    protected $fillable = [
        'transaction_id',
        'itemable_type',
        'itemable_id',
        'name',
        'description',
        'unit_price',
        'quantity',
        'subtotal',
        'tax_amount',
        'total',
        'meta_data',
    ];

    protected $casts = [
        'meta_data' => 'array',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function itemable(): MorphTo
    {
        return $this->morphTo();
    }
}
