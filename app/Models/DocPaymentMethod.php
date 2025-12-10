<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocPaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_arabic',
        'name_english',
    ];

    public function transportDocuments2()
    {
        return $this->hasMany(TransportDocument2::class);
    }
}
