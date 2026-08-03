<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentScheduleItem extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'payment_schedule_id',
        'description',
        'quantity',
        'unit_amount',
        'subtotal',
        'wht',
        'vat',
        'discount',
        'total_amount',
        'unit_amount_tzs',
        'subtotal_tzs',
        'vat_tzs',
        'wht_tzs',
        'discount_tzs',
        'total_amount_tzs',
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
                'source' => ['description', 'payment_schedule_id'],
            ],
        ];
    }
      public function payment_schedule() {
          return $this->belongsTo('App\Models\PaymentSchedule');
      }

}
