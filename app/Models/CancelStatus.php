<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CancelStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
        'name_en',
    ];

    protected $casts = [];

    // Relationships
    public function waybills()
    {
        return $this->hasMany(Waybill::class, 'cancel_reason_id');
    }
}
