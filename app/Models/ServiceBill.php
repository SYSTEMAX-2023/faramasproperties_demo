<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceBill extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'name',
        'description',
        'structure_id',
        'floor_id',
        'property_id',
        'invoice_id',
        'tenant_id',
        'service_bill_category_id',
        'metre_no',
        'token',
        'units',
        'unit_price',
        'cost',
        'unit_price_tzs',
        'cost_tzs',
        'verified_at',
        'verified_by',
        'created_by',
        'slug'
      ];


    /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name',
            ],
        ];
    }
    public function service_bill_category() {
        return $this->belongsTo('App\Models\ServiceBillCategory');
      }

      public function structure(){
        return $this->belongsTo('App\Models\Structure');
    }

    public function floor(){
        return $this->belongsTo('App\Models\Floor');
    }

    public function property(){
        return $this->belongsTo('App\Models\Property');
    }

    public function tenant(){
        return $this->belongsTo('App\Models\Tenant');
    }


    public function scopePending($query){
        return $query->whereNull('invoice_id')->where('status',1);
    }


    public function invoice_item(){
        return $this->hasOne('App\Models\InvoiceItem');
    }
}


