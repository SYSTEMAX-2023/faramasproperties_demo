<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentReminder extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'payment_schedule_id',
        'payment_reminder_type_id',
        'run_date',
        'status',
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
                'source' => ['payment_schedule_id','payment_reminder_type_id'],
            ],
        ];
    }

    public function payment_schedule() {
        return $this->belongsTo('App\Models\PaymentSchedule');
      }

      public function payment_reminder_type() {
          return $this->belongsTo('App\Models\PaymentReminderType');
        }
}

