<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeatureValue extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'property_feature_id',
        'property_id',
        'feature_value',
        'feature_value_tzs'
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


    public function structure_type() {
        return $this->belongsTo('App\Models\StructureType', 'structure_type_id', 'id');
      }

}
