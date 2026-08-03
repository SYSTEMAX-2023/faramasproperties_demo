<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ViewStatement extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'entry_type',
        'created_at',
        'id',
        'tenant_id',
        'due_date',
        'end_date',
        'particulars',
        'amount	',
        'payment'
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

}
