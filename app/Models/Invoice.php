<?php

namespace App\Models;
use App\Scopes\InvoiceVoidScope;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    use Sluggable;

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new InvoiceVoidScope);
    }

    protected $fillable = [
        'name',
        'description',
        'tenant_id',
        'service_bill_id',
        'contract_id',
        'discount',
        'discount_tzs',
        'payment_schedule_id',
        'invoice_category_id',
        'created_by',
        'approved_by',
        'approved_at',
        'void',
        'slug',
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
                'source' => 'description',
            ],
        ];
    }

    public function invoice_items(){
        return $this->hasMany('App\Models\InvoiceItem');
    }
    public function payments(){
        return $this->hasMany('App\Models\Payment');
    }

    public function tenant(){
        return $this->belongsTo('App\Models\Tenant');
    }

    public function invoice_category(){
        return $this->belongsTo('App\Models\InvoiceCategory');
    }

    public function payment_schedule(){
        return $this->belongsTo('App\Models\PaymentSchedule');
    }

    public function service_bill(){
        return $this->belongsTo('App\Models\ServiceBill');
    }

    public function contract(){
        return $this->belongsTo('App\Models\Contract');
    }

}
