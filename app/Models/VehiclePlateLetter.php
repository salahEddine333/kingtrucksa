<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehiclePlateLetter extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
    ];

    public $timestamps = false;
}
