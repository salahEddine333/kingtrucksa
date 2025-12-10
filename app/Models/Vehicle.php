<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'plate_number',
        'plate_right_letter',
        'plate_middle_letter',
        'plate_left_letter',
        'plate_type_id',
        'vehicle_type',
        'vehicle_model',
        'driver_id',
        'vehicle_locomotive_type_id',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function plateType()
    {
        return $this->belongsTo(PlateType::class);
    }

    public function getCompanyAttribute()
    {
        return $this->driver?->user?->user_type === 'company' ? $this->driver->user : null;
    }

    public function getFullPlateNumberAttribute()
    {
        return $this->plate_number . ' ' . $this->plate_right_letter . ' ' . $this->plate_middle_letter . ' ' . $this->plate_left_letter;
    }
}
