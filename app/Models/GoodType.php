<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoodType extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'bayan_id',
        'name_english',
        'name_arabic',
        'name_en',
        'name_ar',
        'name_hi',
        'name_fa',
        'name_ur',
        'parent_id',
    ];

    public function parent()
    {
        return $this->belongsTo(GoodType::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(GoodType::class, 'parent_id');
    }

    public function transportDocuments2()
    {
        return $this->hasMany(TransportDocument2::class, 'waybill_items_id');
    }

    public function getName()
    {
        $locale = app()->getLocale();

        return match ($locale) {
            'ar' => $this->name_ar ?? $this->name_arabic ?? $this->name_en ?? $this->name_english ?? 'N/A',
            'hi' => $this->name_hi ?? $this->name_en ?? $this->name_english ?? 'N/A',
            'fa' => $this->name_fa ?? $this->name_en ?? $this->name_english ?? 'N/A',
            'ur' => $this->name_ur ?? $this->name_en ?? $this->name_english ?? 'N/A',
            default => $this->name_en ?? $this->name_english ?? 'N/A',
        };
    }
}
