<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'bayan_id',
        'ar_name',
        'en_name',
        'country_code',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope to filter cities by country code
     */
    public function scopeByCountry($query, string $countryCode)
    {
        return $query->where('country_code', $countryCode);
    }

    /**
     * Scope to search cities by name (Arabic or English)
     */
    public function scopeSearchByName($query, string $name)
    {
        return $query->where('ar_name', 'like', "%{$name}%")
                    ->orWhere('en_name', 'like', "%{$name}%");
    }

    /**
     * Get cities grouped by country
     */
    public static function getByCountries()
    {
        return self::select('country_code', 'ar_name', 'en_name', 'id', 'bayan_id')
                   ->orderBy('country_code')
                   ->orderBy('en_name')
                   ->get()
                   ->groupBy('country_code');
    }
}