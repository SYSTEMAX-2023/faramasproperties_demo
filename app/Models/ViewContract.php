<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ViewContract extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'name',
        'description',
        'tenant_id',
        'propetry_category_id',
        'rental_type',
        'lease_type_id',
        'property_id',
        'terms',
        'months',
        'days',
        'people_no',
        'created_by',
        'approved_by',
        'verified_by',
        'approved_at',
        'verified_at',
        'start_date',
        'end_date',
        'term_amount',
        'day_amount',
        'total_amount',
        'monthly_service_charge',
        'status',
        'slug',
        'handle_over_status',
        'occupied'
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

    public function property() {
        return $this->belongsTo('App\Models\Property');
    }

    public function tenant() {
        return $this->belongsTo('App\Models\Tenant');
    }

    public function property_category() {
        return $this->belongsTo('App\Models\PropertyCategory');
      }

      public function lease_type() {
        return $this->belongsTo('App\Models\LeaseType');
      }

      public function payment_schedules() {
        return $this->hasMany('App\Models\PaymentSchedule');
      }

      public function scopeRental($query){
        return $query->where('rental_type', '!=', 1);
    }
    public function scopeNormal($query){
        return $query->where('rental_type', 1);
    }
    public function scopeActive($query){
        return $query->where('status', 1);
    }

    public function invoices() {
        return $this->hasManyThrough('App\Models\Invoice','App\Models\PaymentSchedule');
    }

}


