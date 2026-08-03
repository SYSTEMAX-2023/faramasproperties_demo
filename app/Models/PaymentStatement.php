<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class PaymentStatement extends Model{

public function get_tenant_structure($tenantid){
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

public function get_maintenance_request_data($requestid){
$query = DB::table('payment_statement')
            ->leftJoin('tenants', 'tenants.id', '=', 'payment_statement.tenant_id')
            ->leftJoin('properties', 'properties.id', '=', 'payment_statement.property')
            ->select('tenants.id', 'tenants.first_name', 'tenants.middle_name', 'tenants.last_name', 'tenants.email_office', 'tenants.email_personal', 'tenants.mobile', 'tenants.first_name',
              'payment_statement.email','payment_statement.requestor_name','payment_statement.phone','payment_statement.priority','properties.name',
              'payment_statement.startdate','payment_statement.enddate','payment_statement.payment_statement_id','payment_statement.tenant_id','payment_statement.property','payment_statement.status')
            ->where('payment_statement_id', $requestid)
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