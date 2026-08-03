<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'title',
        'text',
        'notification_type_id',
        'status',
        'item_id',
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
                'source' => 'title',
            ],
        ];
    }

    public function notification_type() {
        return $this->belongsTo('App\Models\NotificationType');
      }

}


