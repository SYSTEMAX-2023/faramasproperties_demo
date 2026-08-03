<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Tenant extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, Sluggable;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'code',
        'tenant_type',
        'first_name',
        'middle_name',
        'last_name',
        'birthdate',
        'nationality',
        'identity_type_id',
        'identity_no',
        'address',
        'tel_office',
        'tel_home',
        'mobile',
        'email_office',
        'tin',
        'vrn',
        'email_personal',
        'occupation',
        'employer_name',
        'physical_address',
        'mobile_office',
        'duration_of_service',
        'ref_1_name',
        'ref_1_position',
        'ref_1_address',
        'ref_1_mobile',
        'ref_1_email',
        'ref_2_name',
        'ref_2_position',
        'ref_2_address',
        'ref_2_mobile',
        'ref_2_email',
        'slug',
        'created_by',
        'updated_by'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */


    /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['first_name', 'middle_name', 'last_name'],
            ],
        ];
    }


    public function getNameAttribute(){
        return "{$this->first_name} {$this->last_name}";
    }
    public function getFullNameAttribute(){
        return "{$this->first_name} {$this->middle_name} {$this->last_name}";
    }


    public function tenantDetails(){
        return $this->hasMany('App\Models\TenantDetail', 'tn_id');
    }
    public function contracts(){
        return $this->hasMany('App\Models\Contract');
    }
}
