<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Waybill extends Model
{
    use HasFactory;

    protected $fillable = [
        'bayan_waybill_id',
        'trip_id',
        'sender_name',
        'sender_phone',
        'sender_country_code',
        'recipient_country_code',
        'sender_city_id',
        'sender_address',
        'sender_notes',
        'recipient_name',
        'recipient_phone',
        'recipient_city_id',
        'recipient_address',
        'recipient_notes',
        'quantity',
        'weight',
        'good_type_id',
        'dimensions',
        'price',
        'item_number',
        'dangerous_code',
        'fare',
        'payment_method_id',
        'receiving_country_code',
        'paid_by_sender',
        'tradable',
        'extra_charges',
        'payment_comment',
        'receiving_city_id',
        'receiving_address',
        'delivery_country_code',
        'delivery_city_id',
        'delivery_address',
        'status',
        'actual_delivery_date',
        'cancel_reason_id',
        'cancel_status_id',
        'deliver_to_client',
    ];

    protected $casts = [
        'paid_by_sender' => 'boolean',
        'tradable' => 'boolean',
        'weight' => 'decimal:2',
        'price' => 'decimal:2',
        'fare' => 'decimal:2',
        'actual_delivery_date' => 'date',
    ];

    // Relationships
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function senderCity()
    {
        return $this->belongsTo(City::class, 'sender_city_id');
    }

    public function recipientCity()
    {
        return $this->belongsTo(City::class, 'recipient_city_id');
    }

    public function receivingCity()
    {
        return $this->belongsTo(City::class, 'receiving_city_id');
    }

    public function deliveryCity()
    {
        return $this->belongsTo(City::class, 'delivery_city_id');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(DocPaymentMethod::class);
    }

    public function cancelStatus()
    {
        return $this->belongsTo(CancelStatus::class, 'cancel_status_id');
    }

    public function items()
    {
        return $this->hasMany(WaybillItem::class);
    }

    public function cancelReason()
    {
        return $this->belongsTo(CancelStatus::class, 'cancel_reason_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        $labels = [
            'active' => 'نشطة',
            'completed' => 'مكتملة',
            'cancelled' => 'ملغية',
            'pending' => 'قيد الانتظار'
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'active' => 'green',
            'completed' => 'blue',
            'cancelled' => 'red',
            'pending' => 'yellow'
        ];

        return $colors[$this->status] ?? 'gray';
    }
}
