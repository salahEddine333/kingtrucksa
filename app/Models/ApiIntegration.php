<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiIntegration extends Model
{
    use HasFactory;

    protected $fillable = [
        'app_id',
        'app_key',
        'client_id',
        'client_name',
        'client_time_from',
        'client_time_to',
    ];

    protected $casts = [
        'client_time_from' => 'datetime:H:i:s',
        'client_time_to' => 'datetime:H:i:s',
    ];

    /**
     * Check if the API integration is active for the current time
     */
    public function isActiveNow()
    {
        $currentTime = now()->format('H:i:s');
        return $currentTime >= $this->client_time_from && $currentTime <= $this->client_time_to;
    }

    /**
     * Get the active API integration for current time
     */
    public static function getActive()
    {
        $currentTime = now()->format('H:i:s');

        return static::where('client_time_from', '<=', $currentTime)
            ->where('client_time_to', '>=', $currentTime)
            ->first();
    }
}
