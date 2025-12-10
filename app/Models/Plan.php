<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'features',
        'n_docs',
        'max_drivers',
        'max_vehicles',
        'is_free',
        'monthly_price',
        'annual_price',
        'lifetime_price',
        'discount_percentage',
        'validity_days',
        'price_per_document',
        'is_enterprise',
        'recommended',
        'is_active',
        'taxes_ids',
        'sort_order',
    ];

    protected $casts = [
        'is_free' => 'boolean',
        'features' => 'array',
        'n_docs' => 'integer',
        'max_drivers' => 'integer',
        'max_vehicles' => 'integer',
        'monthly_price' => 'decimal:2',
        'annual_price' => 'decimal:2',
        'lifetime_price' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'price_per_document' => 'decimal:2',
        'is_enterprise' => 'boolean',
        'recommended' => 'boolean',
        'is_active' => 'boolean',
        'taxes_ids' => 'array',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(PlanTranslation::class);
    }

    public function translation(): HasOne
    {
        return $this->hasOne(PlanTranslation::class)
            ->where('locale', app()->getLocale());
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(UserSubscription::class, 'plan_id');
    }

    // Accessor for formatted prices
    public function getMonthlyPriceAttribute($value)
    {
        return $value ? number_format($value, 2) : null;
    }

    public function getAnnualPriceAttribute($value)
    {
        return $value ? number_format($value, 2) : null;
    }

    public function getLifetimePriceAttribute($value)
    {
        return $value ? number_format($value, 2) : null;
    }

    public function getPricePerDocumentAttribute($value)
    {
        return $value ? number_format($value, 2) : null;
    }

    // Helper methods for pricing calculations
    public function getMonthlyPricePerMonth(): float
    {
        return (float) $this->monthly_price;
    }

    public function getAnnualPricePerMonth(): float
    {
        if (!$this->annual_price) {
            return 0;
        }
        return (float) $this->annual_price / 12;
    }

    public function getAnnualSavingsPercentage(): int
    {
        if (!$this->monthly_price || $this->monthly_price <= 0 || !$this->annual_price) {
            return 0;
        }

        $monthlyTotal = (float) $this->monthly_price * 12;
        $annualTotal = (float) $this->annual_price;

        return round((($monthlyTotal - $annualTotal) / $monthlyTotal) * 100);
    }

    // Helper method to get original price before discount
    public function getOriginalPriceAttribute()
    {
        if ($this->discount_percentage && $this->lifetime_price) {
            return $this->lifetime_price / (1 - ($this->discount_percentage / 100));
        }
        return $this->lifetime_price;
    }

    public function activeSubscriptions()
    {
        return $this->subscriptions()->where('status', 'active');
    }

    public function taxes()
    {
        return $this->taxes_ids ?? [];
    }

    // Scope for enterprise plans
    public function scopeEnterprise($query)
    {
        return $query->where('is_enterprise', true);
    }

    // Scope for regular plans
    public function scopeRegular($query)
    {
        return $query->where('is_enterprise', false);
    }

    // Scope for active plans
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
