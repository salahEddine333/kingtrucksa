<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportDocument2 extends Model
{
    use HasFactory;

    protected $table = 'transport_documents2';

    protected $fillable = [
        'transport_documents_id',
        'waybill_sender_id',
        'sender_waybill',
        'country_code_s',
        'regions_id_s',
        'city_ids',
        'address_s',
        'dealer_phone_s',
        'waybill_receiver_id',
        'receiver_waybill',
        'country_code_r',
        'regions_id_r',
        'city_idr',
        'address_r',
        'dealer_phone_r',
        'deliver_to_client',
        'fare',
        'tradable',
        'extra_charges',
        'payment_method_id',
        'payment_comment',
        'paid_by_sender',
        'waybill_items_id',
        'quantity',
        'price',
        'weight',
        'dimensions',
        'valid',
        'waybill_id',
        'status_id',
        'unit_id',
    ];

    protected $casts = [
        'deliver_to_client' => 'boolean',
        'tradable' => 'boolean',
        'paid_by_sender' => 'boolean',
        'valid' => 'boolean',
        'fare' => 'float',
        'quantity' => 'float',
        'price' => 'float',
        'weight' => 'float',
    ];

    public function transport_documents1()
    {
        return $this->belongsTo(TransportDocument1::class, 'transport_documents_id', 'transport_documents_id');
    }

    public function senderDealer()
    {
        return $this->belongsTo(WaybillDealer::class, 'waybill_sender_id', 'dealer_code');
    }

    public function receiverDealer()
    {
        return $this->belongsTo(WaybillDealer::class, 'waybill_receiver_id', 'dealer_code');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function goodType()
    {
        return $this->belongsTo(GoodType::class, 'waybill_items_id');
    }

    public function unit()
    {
        return $this->belongsTo(ItemUnit::class, 'unit_id');
    }
}
