<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'bayan_trip_id', 'received_date', 'expected_delivery_date',
        'actual_delivery_date', 'notes', 'status', 'vehicle_id',
        'driver_id', 'extra_driver_id', 'user_id'
    ];

    protected $casts = [
        'received_date' => 'date',
        'expected_delivery_date' => 'date',
        'actual_delivery_date' => 'date',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function extraDriver()
    {
        return $this->belongsTo(Driver::class, 'extra_driver_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function waybills()
    {
        return $this->hasMany(Waybill::class);
    }
}
