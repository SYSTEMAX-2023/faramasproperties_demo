<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ElectricityToken extends Model
{
    // Disable automatic timestamps
    public $timestamps = false;

    protected $fillable = [
        'token',
        'unit',
        'property_id',
        'amount',
        'currency',
        'status',
    ];
    
    // App\Models\ElectricityToken.php
    public function property()
    {
        return $this->belongsTo(\App\Models\Property::class, 'property_id');
    }

}
