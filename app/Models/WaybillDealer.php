<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaybillDealer extends Model
{
    use HasFactory;

    protected $table = 'waybill_dealers';
    protected $primaryKey = 'dealer_code';

    protected $fillable = [
        'create_date',
        'dealer_name',
        'dealer_type',
        'notes',
    ];

    protected $casts = [
        'create_date' => 'datetime',
    ];

    public function locations()
    {
        return $this->hasMany(WaybillDealerLocation::class, 'dealer_code', 'dealer_code');
    }

    public function sentWaybills()
    {
        return $this->hasMany(TransportDocument2::class, 'waybill_sender_id', 'dealer_code');
    }

    public function receivedWaybills()
    {
        return $this->hasMany(TransportDocument2::class, 'waybill_receiver_id', 'dealer_code');
    }
}
