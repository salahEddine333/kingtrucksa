<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TermsPolicy extends Model
{
    use HasFactory;

    protected $fillable = [
        'version',
        'content',
        'is_active',
        'effective_date',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'effective_date' => 'date',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderByDesc('version');
    }

    public static function getActive()
    {
        return static::where('is_active', true)->first();
    }

    public static function getLatestVersion()
    {
        return static::orderByDesc('version')->first()?->version ?? 0;
    }

    public static function createNewVersion($content, $makeActive = true)
    {
        if ($makeActive) {
            static::where('is_active', true)->update(['is_active' => false]);
        }

        return static::create([
            'version' => static::getLatestVersion() + 1,
            'content' => $content,
            'is_active' => $makeActive,
            'effective_date' => now()->toDateString(),
        ]);
    }
}
