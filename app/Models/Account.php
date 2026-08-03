<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'landlord_id',
        'acc_name',
        'acc_no',
        'currency',
        'fsp_name',
        'swift_code',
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
            'slug' => ['source' => ['acc_name', 'acc_no']],
        ];
    }

    public function landlord()
    {
        return $this->belongsTo('App\Models\Landlord');
    }
}
