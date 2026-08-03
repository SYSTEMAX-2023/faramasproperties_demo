<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyCategoryType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'slug'
      ];

      use Cviebrock\EloquentSluggable\Sluggable;
    use Sluggable;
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

}
