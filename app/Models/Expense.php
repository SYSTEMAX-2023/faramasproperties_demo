<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'name',
        'description',
        'structure_id',
        'maintenace_record_id',
        'expense_type_id',
        'cost',
        'cost_tzs',
        'currency',
        'attachment',
        'created_by',
        'approved_by',
        'verified_by',
        'approved_at',
        'verified_at',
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

    public function expense_type() {
        return $this->belongsTo('App\Models\ExpenseType');
      }
      
    public function structure(){
        return $this->belongsTo('App\Models\Structure');
    }

}


