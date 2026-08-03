<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRecord extends Model
{
    use HasFactory;
    use Sluggable;

    protected $table = 'maintenances';

    protected $fillable = [
        'name',
        'description',
        'structure_id',
        'floor_id',
        'property_id',
        'cost',
        'cost_tzs',
        'currency',
        'status',
        'completion_status',
        'completion_remarks',
        'created_by',
        'updated_by',
        'slug',
        'verified_by',
        'verified_at',
        'approved_by',
        'approved_at',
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



    public function scopeApproved($query){
        return $query->whereNotNull('approved_at');
    }

    public function structure(){
        return $this->belongsTo('App\Models\Structure');
    }

    public function floor(){
        return $this->belongsTo('App\Models\Floor');
    }

    public function property(){
        return $this->belongsTo('App\Models\Property');
    }
}
