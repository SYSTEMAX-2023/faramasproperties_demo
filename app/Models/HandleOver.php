<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HandleOver extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'contract_id',
        'handle_over_date',
        'remarks',
        'slug',
        'created_by'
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
                'source' => ['contract_id', 'handle_over_date'],
            ],
        ];
    }
    public function contract(){
        return $this->belongsTo('App\Models\Contract');
    }

    // public function property() {
    //     return $this->hasOneThrough('App\Models\Property','App\Models\Contract');
    // }

    // public function tenant() {
    //     return $this->hasOneThrough('App\Models\Tenant','App\Models\Contract');
    // }

}
