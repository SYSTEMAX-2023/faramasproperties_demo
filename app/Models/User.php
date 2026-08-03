<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, Sluggable;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'password',
        'status',
        'mobile',
        'user_group_id',
        'created_by',
        'slug',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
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

    public function usergroup()
    {
        return $this->belongsTo('App\Models\UserGroup', 'user_group_id', 'id');
    }

    public function roles() {
        return $this->belongsToMany('App\Models\Role', 'model_has_roles', 'model_id', 'role_id');
      }


      public function structures() {
        return $this->belongsToMany('App\Models\Structure');
      }

    public function scopeProspects($query)
    {
        return $query->where('user_group_id', 23);
    }

    public function scopeStaff($query){
        return $query->where('user_group_id', '!=', 23);
    }

    public function getNameAttribute(){
        return "{$this->first_name} {$this->last_name}";
    }
    public function getFullNameAttribute(){
        return "{$this->first_name} {$this->middle_name} {$this->last_name}";
    }
}
