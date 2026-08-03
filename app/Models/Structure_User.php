<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Structure_User extends Model
{
    
      use HasFactory;

      protected $table = 'structure_user';
    // use HasFactory, Sluggable;

    protected $fillable = [
        'structure_id',
        'user_id',
    ];
    
    public $timestamps = false;

    /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */

}
