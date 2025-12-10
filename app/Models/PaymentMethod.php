<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentMethod extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'description',
        'icon',
        'fee_percentage',
        'fee_fixed',
        'supported_currencies',
        'configuration',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'fee_percentage' => 'decimal:2',
        'fee_fixed' => 'decimal:2',
        'supported_currencies' => 'array',
        'configuration' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(PaymentMethodTranslation::class);
    }

    public function translation(): HasOne
    {
        return $this->hasOne(PaymentMethodTranslation::class)
            ->where('locale', app()->getLocale());
    }

    public function calculateFee(float $amount): float
    {
        return ($amount * ($this->fee_percentage / 100)) + $this->fee_fixed;
    }

    public function calculateTotalWithFee(float $amount): float
    {
        return $amount + $this->calculateFee($amount);
    }

    public function supportsCurrency(string $currency): bool
    {
        return in_array($currency, $this->supported_currencies ?? []);
    }
}
