<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentReminderType extends Model
{
    use HasFactory;
    use Sluggable;


    protected $fillable = [
        'name',
        'description',
        'days_before',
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

    public function payment_reminder() {
        return $this->belongsTo('App\Models\PaymentReminder', 'payment_reminder_id', 'id');
      }
}

