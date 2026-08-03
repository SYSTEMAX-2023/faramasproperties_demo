<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'name',
        'description',
        'invoice_id',
        'payment_category_id',
        'currency',
        'amount',
        'amount_tzs',
        'bank_ref',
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

    public function attachments(){
        return $this->hasMany('App\Models\Attachment','source_id');
    }

    public function payment_category(){
        return $this->belongsTo('App\Models\PaymentCategory');
    }

    public function invoice(){
        return $this->belongsTo('App\Models\Invoice');
    }

}
