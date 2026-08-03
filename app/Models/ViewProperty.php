<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ViewProperty extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'name',
        'description',
        'slug',
        'property_category_id',
        'property_category_type_id',
        'lease_type_id',
        'selling_price',
        'selling_price_tzs',
        'currency',
        'rent_price',
        'rent_price_tzs',
        'area',
        'structure_id',
        'floor_id',
        'occupied',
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

    public function structure()
    {
        return $this->belongsTo('App\Models\Structure');
    }

    public function floor()
    {
        return $this->belongsTo('App\Models\Floor', 'floor_id', 'id');
    }

    public function property_category_type()
    {
        return $this->belongsTo('App\Models\PropertyCategoryType');
    }

    public function property_category()
    {
        return $this->belongsTo('App\Models\PropertyCategory', 'property_category_id', 'id');
    }

    public function lease_type()
    {
        return $this->belongsTo('App\Models\LeaseType');
    }

    public function feature_values()
    {
        return $this->hasMany('App\Models\FeatureValue');
    }

    public function contracts(){
        return $this->hasMany('App\Models\Contract','property_id');
    }

    public function scopeAppartments($query)
    {
        return $query->where('property_category_id', 61);
    }

}
