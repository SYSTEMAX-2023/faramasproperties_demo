<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyCategoryType extends Model
{
    use HasFactory;
    use Sluggable;


    protected $fillable = [
        'name',
        'property_category_id',
        'description',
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

    public function property_category() {
        return $this->belongsTo('App\Models\PropertyCategory', 'property_category_id', 'id');
      }
}

