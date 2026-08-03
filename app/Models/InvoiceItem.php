<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'invoice_id',
        'payment_schedule_id',
        'invoice_item_category_id',
        'service_bill_id',
        'contract_id',
        'slug',
        'item_name',
        'quantity',
        'unit_amount',
        'subtotal',
        'wht',
        'vat',
        'discount',
        'total_amount',
        'unit_amount_tzs',
        'currency',
        'subtotal_tzs',
        'wht_tzs',
        'vat_tzs',
        'discount_tzs',
        'total_amount_tzs'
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

    public function invoice_item_categories() {
        return $this->hasMany('App\Models\InvoiceItemCategory');
      }

      public function invoice() {
          return $this->belongsTo('App\Models\Invoice');
      }

      public function service_bill() {
          return $this->belongsTo('App\Models\ServiceBill');
      }

      public function payment_schedule() {
          return $this->belongsTo('App\Models\PaymentSchedule');
      }

      public function contract() {
          return $this->belongsTo('App\Models\Contract');
      }

}
