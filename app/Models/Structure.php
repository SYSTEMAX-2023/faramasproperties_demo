<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Structure extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'name',
        'structure_type_id',
        'description',
        'location',
        'price_per_sqm',
        'landlord_id',
        'swift_code',
        'other_details',
        'lld_name',
        'lld_address',
        'lld_email',
        'lld_mobile',
        'lld_vrn',
        'lld_tin',
        'lld_acc_no',
        'lld_acc_name',
        'lld_acc_bank_name',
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
            'slug' => [ 'source' => 'name',],
        ];
    }

    public function users(){
        return $this->belongsToMany('App\Models\User');
    }

    public function landlord(){
        return $this->belongsTo('App\Models\Landlord');
    }

    public function floors(){
        return $this->hasMany('App\Models\Floor');
    }

    public function structure_type() {
        return $this->belongsTo('App\Models\StructureType', 'structure_type_id', 'id');
      }

}


