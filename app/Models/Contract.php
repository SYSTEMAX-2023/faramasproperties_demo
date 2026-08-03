<?php

namespace App\Models;

use Carbon\Carbon;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'name',
        'description',
        'tenant_id',
        'account_id',
        'language',
        'sc_account_id',
        'propetry_category_id',
        'rental_type',
        'lease_type_id',
        'property_id',
        'property_currency',
        'terms',
        'usd_ex_rate',
        'years',
        'months',
        'days',
        'parking_spaces',
        'people_no',
        'security_deposit',
        'security_deposit_tzs',
        'created_by',
        'approved_by',
        'verified_by',
        'approved_at',
        'verified_at',
        'start_date',
        'end_date',
        'term_amount',
        'term_amount_tzs',
        'day_amount',
        'total_amount',
        'total_amount_tzs',
        'monthly_service_charge',
        'monthly_service_charge_tzs',
        'vat',
        'invoice_currency',
        'contract_currency',
        'service_charge_inclusive',
        'wht_inclusive',
        'status',
        'handle_over_status',
        'agreement_url',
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
                'source' => ['name', 'property_id']
            ],
        ];
    }

    public function property()
    {
        return $this->belongsTo('App\Models\Property');
    }
    public function account()
    {
        return $this->belongsTo('App\Models\Account');
    }

    public function tenant()
    {
        return $this->belongsTo('App\Models\Tenant');
    }

    public function property_category()
    {
        return $this->belongsTo('App\Models\PropertyCategory');
    }

    public function lease_type()
    {
        return $this->belongsTo('App\Models\LeaseType');
    }

    public function payment_schedules()
    {
        return $this->hasMany('App\Models\PaymentSchedule');
    }

    public function scopeRental($query)
    {
        return $query->where('rental_type', '!=', 1);
    }
    public function scopeNormal($query)
    {
        return $query->where('rental_type', 1);
    }
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
    public function scopeOccupied($query)
    {
        return $query->where('status', '!=', 1)->orWhere('end_date', '<', Carbon::now());
    }

    public function invoices()
    {
        return $this->hasManyThrough('App\Models\Invoice', 'App\Models\PaymentSchedule');
    }

    public function structure()
    {
        return $this->hasOneThrough('App\Models\Structure', 'App\Models\Property');
    }
}
