<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportDocument1 extends Model
{
    use HasFactory;

    protected $table = 'transport_documents1';
    protected $primaryKey = 'transport_documents_id';

    protected $fillable = [
        'doc_date',
        'received_date',
        'expected_delivery_date',
        'trip_id',
        'notes',
        'branches_id',
        'doc_cost',
        'cars_data_id',
        'main_drivers_id',
        'extra_drivers_id',
    ];

    protected $casts = [
        'doc_date' => 'datetime',
        'received_date' => 'datetime',
        'expected_delivery_date' => 'datetime',
        'doc_cost' => 'float',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'cars_data_id', 'id');
    }

    public function mainDriver()
    {
        return $this->belongsTo(Driver::class, 'main_drivers_id');
    }

    public function extraDriver()
    {
        return $this->belongsTo(Driver::class, 'extra_drivers_id');
    }

    public function transportDocuments2()
    {
        return $this->hasMany(TransportDocument2::class, 'transport_documents_id', 'transport_documents_id');
    }
}
