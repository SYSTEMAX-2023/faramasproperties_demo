<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentSchedule extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'contract_id',
        'amount',
        'description',
        'due_date',
        'end_date',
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
                'source' => ['due_date', 'description'],
            ],
        ];
    }

    public function contract() {
        return $this->belongsTo('App\Models\Contract');
    }

    public function payment_schedule_items() {
        return $this->hasMany('App\Models\PaymentScheduleItem');
    }

    public function payment_reminders() {
        return $this->hasMany('App\Models\PaymentReminder');
    }

    public function invoice_items() {
        return $this->hasMany('App\Models\InvoiceItem');
    }
    public function invoice() {
        return $this->hasOne('App\Models\Invoice');
    }

    public function payments() {
        return $this->hasManyThrough('App\Models\Payment','App\Models\Invoice');
    }

}
