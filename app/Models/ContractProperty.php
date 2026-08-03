<?php

namespace App\Models;

use Carbon\Carbon;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractProperty extends Model
{
   protected $table = 'contract_property';

    protected $fillable = [
        'contract_id',
        'property_id',
        'term_amount',
        'term_amount_tzs',
        'total_amount',
        'total_amount_tzs',
        'monthly_service_charge',
        'monthly_service_charge_tzs',
        'security_deposit',
        'security_deposit_tzs',
        
    ];


    public $timestamps = false; 

    public function property()
    {
        return $this->belongsTo('App\Models\Property');
    }
    public function contract()
    {
        return $this->belongsTo('App\Models\Contract');
    }


}
