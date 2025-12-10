<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaybillItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'waybill_id',
        'unit_id',
        'valid',
        'quantity',
        'price',
        'good_type_id',
        'weight',
        'dimensions',
        'dangerous_code',
        'item_number',
    ];

    protected $casts = [
        'valid' => 'boolean',
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'weight' => 'decimal:2',
    ];

    // Relationships
    public function waybill()
    {
        return $this->belongsTo(Waybill::class);
    }

    public function unit()
    {
        return $this->belongsTo(ItemUnit::class, 'unit_id');
    }

    public function goodType()
    {
        return $this->belongsTo(GoodType::class);
    }
}
