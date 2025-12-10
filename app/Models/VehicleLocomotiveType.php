<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleLocomotiveType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_en',
        'name_ar',
        'name_hi',
        'name_fa',
        'name_ur',
        'category_en',
        'category_ar',
        'category_hi',
        'category_fa',
        'category_ur',
    ];

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'vehicle_locomotive_type_id');
    }

    public function getNameAttribute()
    {
        $locale = app()->getLocale();
        $field = "name_" . $locale;

        if (in_array($locale, ['en', 'ar', 'hi', 'fa', 'ur'])) {
            return $this->attributes[$field] ?? $this->name_ar ?? 'N/A';
        }

        return $this->name_ar ?? 'N/A';
    }

    public function getCategoryAttribute()
    {
        $locale = app()->getLocale();
        $field = "category_" . $locale;

        if (in_array($locale, ['en', 'ar', 'hi', 'fa', 'ur'])) {
            return $this->attributes[$field] ?? $this->category_ar ?? 'N/A';
        }

        return $this->name_en ?? 'N/A';
    }
}
