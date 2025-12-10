<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label',
        'description',
        'options',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'value' => 'array',
        'options' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(SettingTranslation::class);
    }

    public function translation(): HasOne
    {
        return $this->hasOne(SettingTranslation::class)
            ->where('locale', app()->getLocale());
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByGroup($query, $group)
    {
        return $query->where('group', $group);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('label');
    }

    public function getValue($locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        
        // For translatable content, get from translations
        if (in_array($this->type, ['text', 'textarea']) && $this->translations->isNotEmpty()) {
            $translation = $this->translations->where('locale', $locale)->first();
            return $translation ? $translation->value : $this->value;
        }

        // For non-translatable content, return direct value
        return is_array($this->value) ? $this->value[0] ?? '' : $this->value;
    }

    public function getLabel($locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        $translation = $this->translations->where('locale', $locale)->first();
        return $translation ? $translation->label : $this->label;
    }

    public function getDescription($locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        $translation = $this->translations->where('locale', $locale)->first();
        return $translation ? $translation->description : $this->description;
    }

    // Static helper methods
    public static function get($key, $default = null, $locale = null)
    {
        $setting = static::where('key', $key)->where('is_active', true)->first();
        
        if (!$setting) {
            return $default;
        }

        return $setting->getValue($locale);
    }

    public static function getByGroup($group, $locale = null)
    {
        return static::byGroup($group)
            ->active()
            ->ordered()
            ->get()
            ->mapWithKeys(function ($setting) use ($locale) {
                return [$setting->key => $setting->getValue($locale)];
            });
    }
}