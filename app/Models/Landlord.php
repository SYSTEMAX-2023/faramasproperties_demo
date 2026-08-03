<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Landlord extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'address',
        'tin',
        'vrn',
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

    public function accounts(){
        return $this->hasMany('App\Models\Account');
    }
}


