<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class MaintenanceRequest extends Model{

public function get_tenant_structure_old($tenantid){
$query = DB::table('properties')
            ->leftJoin('contracts', 'contracts.property_id', '=', 'properties.id')
            ->select('properties.id', 'properties.name', DB::raw('COUNT(contracts.id) as contract_count'))
            ->where('contracts.tenant_id', $tenantid)
            ->where('contracts.status','1')
            ->groupBy('properties.id', 'properties.name')
            ->get();

$output = '';
$output .= '<option value=""> Select Structure </option>';
foreach ($query as $row) {
$output .='<option value="'.@$row->id.'">'.@$row->name.'</option>';
}
return $output;
}

public function get_tenant_structure($tenantid){
    $query = DB::table('contracts')
        ->join('properties', function($join) {
            $join->whereRaw('FIND_IN_SET(properties.id, contracts.property_id)');
        })
        ->select(
            'properties.id',
            'properties.name',
            DB::raw('COUNT(contracts.id) as contract_count')
        )
        ->where('contracts.tenant_id', $tenantid)
        ->where('contracts.status', '1')
        ->groupBy('properties.id', 'properties.name')
        ->get();

    $output = '<option value=""> Select Structure </option>';
    foreach ($query as $row) {
        $output .= '<option value="'.@$row->id.'">'.@$row->name.'</option>';
    }

    return $output;
}


public function get_maintenance_request_data($requestid){
$query = DB::table('maintenance_requests')
            ->leftJoin('tenants', 'tenants.id', '=', 'maintenance_requests.tenant_id')
            ->leftJoin('properties', 'properties.id', '=', 'maintenance_requests.property')
            ->select('tenants.id', 'tenants.first_name', 'tenants.middle_name', 'tenants.last_name', 'tenants.email_office', 'tenants.email_personal', 'tenants.mobile', 'tenants.first_name',
              'maintenance_requests.description','maintenance_requests.reporter_name','maintenance_requests.phone','maintenance_requests.priority','properties.name',
              'maintenance_requests.date','maintenance_requests.maintenance_requests_id','maintenance_requests.tenant_id','maintenance_requests.property','maintenance_requests.status')
            ->where('maintenance_requests_id', $requestid)
            ->first();


return $query;
}

public function get_tenant_structure_list($tenantid){
    $query = DB::table('properties')
             ->leftJoin('contracts', 'contracts.property_id', '=', 'properties.id')
            ->select('properties.id', 'properties.name', DB::raw('COUNT(contracts.id) as contract_count'))
            ->where('contracts.tenant_id', $tenantid)
            ->where('contracts.status','1')
            ->groupBy('properties.id', 'properties.name')
            ->get();
    return $query;
}


}
?>