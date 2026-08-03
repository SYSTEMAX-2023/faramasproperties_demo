<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Carbon\Carbon;

class TenantDetail extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, Sluggable;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'tn_id',
        'tn_code',
        'tn_first_name',
        'tn_middle_name',
        'tn_last_name',
        'tn_birthdate',
        'tn_nationality',
        'tn_address',
        'tn_tel_office',
        'tn_tel_home',
        'tn_mobile',
        'tn_email_office',
        'tn_email_personal',
        'tn_occupation',
        'tn_employer_name',
        'tn_physical_address',
        'tn_mobile_office',
        'tn_duration_of_service',
        'tn_ref_1_name',
        'tn_ref_1_position',
        'tn_ref_1_address',
        'tn_ref_1_mobile',
        'tn_ref_1_email',
        'tn_ref_2_name',
        'tn_ref_2_position',
        'tn_ref_2_address',
        'tn_ref_2_mobile',
        'tn_ref_2_email',
        'tn_slug',
        'tn_created_at',
        'tn_updated_at',
        'tn_created_by',
        'tn_updated_by',
        'pr_id',
        'pr_name',
        'pr_description',
        'pr_property_category_id',
        'pr_property_category_type_id',
        'pr_lease_type_id',
        'pr_selling_price',
        'pr_rent_price',
        'pr_area',
        'pr_structure_id',
        'pr_floor_id',
        'pr_slug',
        'pr_created_at',
        'pr_updated_at',
        'cn_id',
        'cn_name',
        'cn_description',
        'cn_tenant_id',
        'cn_lease_type_id',
        'cn_property_id',
        'cn_start_date',
        'cn_end_date',
        'cn_months',
        'cn_terms',
        'cn_term_amount',
        'cn_total_amount',
        'cn_monthly_service_charge',
        'cn_status',
        'cn_created_by',
        'cn_verified_by',
        'cn_approved_by',
        'cn_slug',
        'cn_created_at',
        'cn_updated_at',
        'cn_verified_at',
        'cn_approved_at',
        'st_id',
        'st_name',
        'st_description',
        'st_slug',
        'fl_id',
        'fl_name',
        'fl_description',
        'fl_slug',
        'pc_id',
        'pc_name',
        'pc_description',
        'pc_slug',
        'pct_id',
        'pct_name',
        'pct_description',
        'pct_slug',
        'lt_id',
        'lt_name',
        'lt_description',
        'lt_slug',
        'clt_id',
        'clt_name',
        'clt_description',
        'clt_slug'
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

    public function scopeActi($query){
        return $query->where('cn_status', 1)->where('cn_end_date','>', \Carbon\Carbon::now());
    }

    public function tenant(){
        return $this->belongsTo('App\Models\Tenant', 'tn_id');
    }
}
