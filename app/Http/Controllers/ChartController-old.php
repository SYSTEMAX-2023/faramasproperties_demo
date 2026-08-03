<?php

namespace App\Http\Controllers;

use App\Mail\InvoiceMail;
use App\Models\User;
use App\Models\Contract;
use App\Models\InvoiceItem;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\PaymentReminder;
use App\Models\PaymentSchedule;
use App\Models\PaymentScheduleItem;
use App\Models\ViewContract;
use App\Models\Tenant;
use App\Models\ViewProperty;
use App\Models\ViewTenant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChartController extends Controller
{
    // public function sales_chart()
    // {
    //     $user_structures = \Auth::user()->structures()->pluck('id')->toArray();

    //     for ($i = 1; $i <= 12; $i++) {
    //         $d['amount'] = Payment::where('created_at', 'like', '2023-' . str_pad($i, 2, '0', STR_PAD_LEFT) . '%')->sum("amount");
    //         $d['month'] = date("F", mktime(0, 0, 0, $i, 1, 2023));
    //         $data[] = $d;
    //     }
    //     return $data;
    // }
    
    public function sales_chart()
{
    $user_structures = \Auth::user()->structures()->pluck('id')->toArray();
    $currentYear = now()->year;

    for ($i = 1; $i <= 12; $i++) {
        $d['amount'] = Payment::where('created_at', 'like', $currentYear . '-' . str_pad($i, 2, '0', STR_PAD_LEFT) . '%')
                              ->sum("amount");
        $d['month'] = date("F", mktime(0, 0, 0, $i, 1, $currentYear));
        $data[] = $d;
    }
    return $data;
}

    public function charts(Request $request)
    {   
        $data = $request->json()->all();
        $user = User::find($data['user_id']);
        $user_structures = $user->structures()->pluck('id')->toArray();
         $currentYear = now()->year;
        for ($i = 1; $i <= 12; $i++) {
            $d['amount'] = Payment::where('created_at', 'like', '2023-' . str_pad($i, 2, '0', STR_PAD_LEFT) . '%')->sum("amount");

            // $d['amount'] = number_format(\DB::table('invoices')
            //                     ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
            //                     ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
            //                     ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            //                     ->leftJoin('payments','invoices.id','=','payments.invoice_id')
            //                     ->whereIn('properties.structure_id',$user_structures)
            //                     ->where('payments.created_at', 'like', '2023-' . str_pad($i, 2, '0', STR_PAD_LEFT) . '%')
            //                     ->select(\DB::raw("SUM(payments.amount) as sum"))
            //                     ->value('sum'),0);
            
         $d['amount'] = (float) \DB::table('invoices')
    ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
    ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
    ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
    ->leftJoin('payments','invoices.id','=','payments.invoice_id')
    ->whereIn('properties.structure_id',$user_structures)
    ->where('payments.created_at', 'like', $currentYear . '-' . str_pad($i, 2, '0', STR_PAD_LEFT) . '%')
    ->sum('payments.amount_tzs');

            $d['month'] = date("F", mktime(0, 0, 0, $i, 1, $currentYear));
            $sales[] = $d;
        }

        unset($d);
        $d['name'] = "Occupied";
        $d['count'] = ViewProperty::where('occupied', 1)->whereIn('structure_id',$user_structures)->count();
        $occupancy[] = $d;

        $d['name'] = "Vaccant";
        $d['count'] = ViewProperty::where('occupied', 0)->whereIn('structure_id',$user_structures)->count();
        $occupancy[] = $d;

        // unset($d);
        // $d['name'] = "Active";
        // $d['count'] = \DB::table('view_tenants')
        // ->leftJoin('contracts', 'contracts.tenant_id', '=', 'view_tenants.id')
        // ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
        // ->whereIn('properties.structure_id',$user_structures)
        // ->where('view_tenants.active',0)
        // ->select(\DB::raw("view_tenants.*"))->distinct()->count();
        // $tenants[] = $d;

        // $d['name'] = "Inactive";
        // $d['count'] = \DB::table('view_tenants')
        // ->leftJoin('contracts', 'contracts.tenant_id', '=', 'view_tenants.id')
        // ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
        // ->whereIn('properties.structure_id',$user_structures)
        // ->where('view_tenants.active',1)
        // ->select(\DB::raw("view_tenants.*"))->distinct()->count();
        // $tenants[] = $d;
        
        
        
$tenants = [];

// ACTIVE = has at least one active, not-expired contract
$activeCount = \DB::table('tenants')
    ->join('contracts', 'contracts.tenant_id', '=', 'tenants.id')
    ->join('properties', 'properties.id', '=', 'contracts.property_id')
    ->whereIn('properties.structure_id', $user_structures)
    ->where('contracts.status', 1)
    ->whereDate('contracts.end_date', '>=', now())
    ->distinct('tenants.id')
    ->count('tenants.id');

$tenants[] = ['name' => 'Active', 'count' => $activeCount];

// INACTIVE = NO active, not-expired contract

$totalTenants = \DB::table('tenants')->count();
$inactiveCount = $totalTenants - $activeCount ;
// $inactiveCount = \DB::table('tenants')
//     ->join('contracts', 'contracts.tenant_id', '=', 'tenants.id')
//     ->join('properties', 'properties.id', '=', 'contracts.property_id')
//     ->whereIn('properties.structure_id', $user_structures)
//     ->whereNotExists(function ($q) {
//         $q->select(\DB::raw(1))
//           ->from('contracts as c2')
//           ->whereColumn('c2.tenant_id', 'tenants.id')
//           ->where('c2.status', 1)
//           ->whereDate('c2.end_date', '>=', now());
//     })
//     ->distinct('tenants.id')
//     ->count('tenants.id');

$tenants[] = ['name' => 'Inactive', 'count' => $inactiveCount];
        
        

        unset($d);
        $d['name'] = "Active";
        $d['count'] = \DB::table('view_contracts')
        ->leftJoin('properties', 'properties.id', '=', 'view_contracts.property_id')
        ->whereIn('properties.structure_id',$user_structures)
        ->where('view_contracts.occupied',1)
        ->select(\DB::raw("view_contracts.*"))->distinct()->count();
        
        // ViewContract::where('occupied', 1)->whereIn('structure_id',$user_structures)->count();
        $contracts[] = $d;

        $d['name'] = "Inactive";
        $d['count'] = \DB::table('view_contracts')
        ->leftJoin('properties', 'properties.id', '=', 'view_contracts.property_id')
        ->whereIn('properties.structure_id',$user_structures)
        ->where('view_contracts.occupied',0)
        ->select(\DB::raw("view_contracts.*"))->distinct()->count();
        
        $contracts[] = $d;

        $data['sales'] = $sales;
        $data['occupancy'] = $occupancy;
        $data['tenants'] = $tenants;
        $data['contracts'] = $contracts;

        return $data;
    }
}
