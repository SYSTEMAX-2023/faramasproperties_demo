<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Invoice;
use App\Models\MaintenanceRecord;
use App\Models\Payment;
use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PDF;
use App\Mail\InvoiceMail;
use App\Models\Expense;
use App\Models\Tenant;
use App\Models\ViewStatement;
use Mail;
use App\Exports\ContractsExport;
use Maatwebsite\Excel\Facades\Excel;


class ReportController extends Controller
{
    function tenants(){
        $data['level'] = 22;
        return view('report.tenants', compact('data'));
    }
    function contracts(){
        $data['level'] = 22;
        return view('report.contracts', compact('data'));
    }
    function properties(){
        $data['level'] = 22;
        return view('report.properties', compact('data'));
    }
    function finance(){
        $data['level'] = 22;
        return view('report.finance', compact('data'));
    }
    function maintenance(){
        $data['level'] = 22;
        return view('report.maintenance', compact('data'));
    }
    function occupance(){
        $data['level'] = 22;
        return view('report.occupance', compact('data'));
    }
    function tenant_payments(){
        $data['level'] = 22;
        return view('report.tenant_payments', compact('data'));
    }
    
    function payment_statement(){
        $data['level'] = 22;
        return view('report.payment_statement', compact('data'));
    }

    function tenant_payments_all($slug){
        $data['tenant'] = Tenant::where('slug',$slug)->first();
        $tenant_id = $data['tenant']->id;
        $data['report_name'] = strtoupper(Tenant::find($tenant_id)->fullName).' - TENANT PAYMENTS REPORT';
        $data['records'] = Contract::with(['tenant', 'property', 'payment_schedules', 'invoices'])
        ->where([['tenant_id',$tenant_id]])->get();
        // return $data;
        return view('report.tenant_payments_full', compact('data'));
    }

    function invoice_payments_all($slug){
        $data['invoice'] = Invoice::where('slug',$slug)->first();
        $data['level'] = 22;
        $data['records'] = Invoice::with(['payments'])->where('id',$data['invoice']->id)->get();
        // return $data;
        return view('report.invoice_payments_all', compact('data'));
    }

    function tenant_payments_bills($slug){
        $data['tenant'] = Tenant::where('slug',$slug)->first();
        $data['level'] = 22;
        $data['records'] = Invoice::with(['payments'])->where([['tenant_id',$data['tenant']->id], ['invoice_category_id',91]])->get();
        // return $data;
        return view('report.tenant_payments_all', compact('data'));
    }

public function contracts_query(Request $request)
{
    $inputs = $request->all();

    $user_structures = $inputs['structures'] ?? [];

    $start_date = Carbon::parse($inputs['start_date']);
    $end_date   = Carbon::parse($inputs['end_date']);


     $contracts = Contract::with(['tenant', 'property', 'lease_type'])
    ->whereHas('property', function ($q) use ($user_structures) {
        $q->whereIn('structure_id', $user_structures);
    })
    ->where(function ($q) use ($start_date, $end_date) {
        $q->where('start_date', '<=', $end_date)
          ->where('end_date', '>=', $start_date);
    })
    ->get();

    // IMPORTANT: send to blade
    $data['contracts'] = $contracts;
    $data['currency']  = $inputs['currency'] ?? 'TZS';
    $data['inputs']    = $inputs;

    return view('report.contracts', compact('data'));
}



public function exportContracts(Request $request)
{
    $user_structures = $request->structures ?? [];

    $contracts = Contract::with(['tenant', 'lease_type'])
        ->whereHas('property', function ($q) use ($user_structures) {
            $q->whereIn('structure_id', $user_structures);
        })
        ->get();

    return Excel::download(
        new ContractsExport($contracts),
        'contracts-report.xlsx'
    );
}


    public function finance_query(Request $request)
    {
        // $user_structures = \Auth::user()->structures()->pluck('id')->toArray();
        $request->validate([
            'structures' => 'required|array|min:1',
        ]);

        $inputs = request()->all();
        $data['inputs'] =$inputs;
        // return $inputs;
        $user_structures = $inputs['structures'];
        // $user_structures = $request->input('structures', []);
        $inputs['start_date'] = new Carbon($inputs['start_date']);
        $inputs['end_date']= Carbon::parse($inputs['end_date'])->endOfDay();
        $data['start_date'] = new Carbon($inputs['start_date']);
        $data['end_date']= Carbon::parse($inputs['end_date'])->endOfDay();
        $date_range =  $inputs['start_date']->format('Y-m-d').' - '. $inputs['end_date']->format('Y-m-d');


        if($inputs['report_type'] =='rent_collection'){
            $data['report_name'] = 'RENT COLLECTION REPORT - '.$date_range;
            $data[$inputs['report_type']] = 1;

            $payments = \DB::table('payments')
            ->leftJoin('invoices', 'invoices.id', '=', 'payments.invoice_id')
            ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            ->where('payments.created_at', '<=', $inputs['end_date'])
            ->where('payments.created_at', '>=', $inputs['start_date'])
            ->whereIn('properties.structure_id',$user_structures)
            ->select(\DB::raw("payments.*"))->get();

            $data['records'] = Payment::hydrate($payments->toArray());
        }

        if($inputs['report_type'] =='rent_due'){
            $data['report_name'] = 'RENT DUE REPORT - '.$date_range;
            $data['inputs'] = $inputs;
            $data[$inputs['report_type']] = 1;

            // $invoices = \DB::table('invoices')
            // ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
            // ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
            // ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            // ->whereIn('properties.structure_id',$user_structures)
            // ->select(\DB::raw("invoices.*"))->get();
            
            $invoices = \DB::table('invoices')
            ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            ->where('contracts.status', 1)
            //->where('contracts.handle_over_status', 1)
            ->where('invoices.void', 0)
            ->select('invoices.*')
            ->get();
            
            
            $data['records'] = Invoice::hydrate($invoices->toArray());
        }

        if($inputs['report_type'] =='service_charge_collection'){
            $data['report_name'] = 'SERVICE CHARGE COLLECTION REPORT - '.$date_range;
            $data[$inputs['report_type']] = 1;

            $payments = \DB::table('payments')
            ->leftJoin('invoices', 'invoices.id', '=', 'payments.invoice_id')
            ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            ->where('invoices.invoice_category_id', '=', 95)
            ->where('payments.created_at', '<=', $inputs['end_date'])
            ->where('payments.created_at', '>=', $inputs['start_date'])
            ->whereIn('properties.structure_id',$user_structures)
            ->select(\DB::raw("payments.*"))->get();

            $data['records'] = Payment::hydrate($payments->toArray());
        }

        if($inputs['report_type'] =='service_charge_due'){
            $data['report_name'] = 'SERVICE CHARGE DUE REPORT - '.$date_range;
            $data['inputs'] = $inputs;
            $data[$inputs['report_type']] = 1;

            $invoices = \DB::table('invoices')
            ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            ->whereIn('properties.structure_id',$user_structures)
            ->where('invoices.invoice_category_id', 95)
            ->whereNotNull('invoices.payment_schedule_id')
            ->select(\DB::raw("invoices.*"))->get();
            $data['records'] = Invoice::hydrate($invoices->toArray());

            // $data['records'] = Invoice::where('invoice_category_id', 95)->whereNotNull('payment_schedule_id')->get();
        }

        if($inputs['report_type'] =='general_collection') {
            $data['report_name'] = 'GENERAL REPORT';
            $data['inputs'] = $inputs;
            $data[$inputs['report_type']] = 1;
            // $data['records'] = Contract::all();

            $contracts = \DB::table('contracts')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            ->whereIn('properties.structure_id',$user_structures)
            ->select(\DB::raw("contracts.*"))->get();
            
            $data['records']= Contract::hydrate($contracts->toArray());
        }
        
            if($inputs['report_type'] =='security_deposit') {
                
                
               
            $data['report_name'] = 'SECURITY DEPOSIT REPORT';
            $data['inputs'] = $inputs;
            $data[$inputs['report_type']] = 1;
            // $data['records'] = Contract::all();

            $contracts = \DB::table('contracts')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            ->whereIn('properties.structure_id',$user_structures)
            ->select(\DB::raw("contracts.*"))->get();
            
            $data['records']= Contract::hydrate($contracts->toArray());
        }

        if($inputs['report_type'] =='general_executive') {
            $data['report_name'] = 'GENERAL EXECUTIVE REPORT';
            $data['inputs'] = $inputs;
            $data[$inputs['report_type']] = 1;
            $contracts = \DB::table('contracts')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            ->whereIn('properties.structure_id',$user_structures)
            ->select(\DB::raw("contracts.*"))->get();
            
            $data['records']= Contract::hydrate($contracts->toArray());
        }

        if($inputs['report_type'] =='day_rental'){
            $data['report_name'] = 'DAY RENTAL REPORT - '.$date_range;
            $data[$inputs['report_type']] = 1;

            $invoices = \DB::table('invoices')
            ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            ->whereIn('properties.structure_id',$user_structures)
            ->select(\DB::raw("invoices.*"))->get();
            $data['records'] = Invoice::hydrate($invoices->toArray());
        }

        if($inputs['report_type'] =='bills_due'){
            $data['report_name'] = 'SERVICE BILLS DUE REPORT - '.$date_range;
            $data[$inputs['report_type']] = 1;

            $invoices = \DB::table('invoices')
            ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            ->whereIn('properties.structure_id',$user_structures)
            ->select(\DB::raw("invoices.*"))->get();
            $data['records'] = Invoice::hydrate($invoices->toArray());
        }

        if($inputs['report_type'] =='bills_collection'){
            $data['report_name'] = 'SERVICE BILLS COLLECTION REPORT - '.$date_range;
            $data[$inputs['report_type']] = 1;
            
            $payments = \DB::table('payments')
            ->leftJoin('invoices', 'invoices.id', '=', 'payments.invoice_id')
            ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            ->where('payments.created_at', '<=', $inputs['end_date'])
            ->where('payments.created_at', '>=', $inputs['start_date'])
            ->whereIn('properties.structure_id',$user_structures)
            ->select(\DB::raw("payments.*"))->get();

            $data['records'] = Payment::hydrate($payments->toArray());
        }

        if($inputs['report_type'] =='bills_collection'){
            $data['report_name'] = 'SERVICE BILLS COLLECTION REPORT - '.$date_range;
            $data[$inputs['report_type']] = 1;
            
            $payments = \DB::table('payments')
            ->leftJoin('invoices', 'invoices.id', '=', 'payments.invoice_id')
            ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            ->where('payments.created_at', '<=', $inputs['end_date'])
            ->where('payments.created_at', '>=', $inputs['start_date'])
            ->whereIn('properties.structure_id',$user_structures)
            ->select(\DB::raw("payments.*"))->get();

            $data['records'] = Payment::hydrate($payments->toArray());
        }

        if($inputs['report_type'] =='expenses'){
            $data['report_name'] = 'EXPENSES REPORT - '.$date_range;
            $data[$inputs['report_type']] = 1;
            $user_structures = $inputs['structures'];
            $data['records'] = Expense::where('created_at', '<=', $inputs['end_date'])->where('created_at', '>=', $inputs['start_date'])->where('status', 1)->whereIn('structure_id',$user_structures)->get();
        }

        if($inputs['report_type'] =='income'){
            $data['report_name'] = 'INCOME REPORT - '.$date_range;
            $data[$inputs['report_type']] = 1;
            $data['records'] =['1'];
            $data['inputs'] =$inputs;
            // return $data;
        }
        // return $data;
        return view('report.finance', compact('data'));
    }



    public function properties_query(Request $request)
    {
        $inputs = request()->all();
        // return $inputs;
        $user_structures = $inputs['structures'];

        
        $contracts = \DB::table('contracts')
        ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
        ->where('contracts.status', 1)
        ->where('contracts.end_date', '>', \Carbon\Carbon::now())
        ->whereIn('properties.structure_id', $user_structures)
        ->select(\DB::raw('contracts.*'))
        ->get();

        $data['active_contracts'] = Contract::hydrate($contracts->toArray());
        $data['properties'] = Property::where('structure_id', $user_structures)->get();
        $data['inputs'] =$inputs;

        return view('report.properties', compact('data'));
    }



    public function tenants_query(Request $request)
    {
        $inputs = request()->all();
        $user_structures = $inputs['structures'];
        
        $contracts = \DB::table('contracts')
        ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
        ->where('contracts.status',1)
        // ->where('contracts.end_date','>', \Carbon\Carbon::now())
        ->whereIn('properties.structure_id',$user_structures)
        ->select(\DB::raw("contracts.*"))->get();        

        $data['active_contracts'] = Contract::hydrate($contracts->toArray());
        $data['inputs'] =$inputs;

        return view('report.tenants', compact('data'));
    }


    public function maintenance_query(Request $request)
    {
        $user_structures = \Auth::user()->structures()->pluck('id')->toArray();
        $inputs = request()->all();
        $inputs['start_date'] = new Carbon($inputs['start_date']);
        $inputs['end_date']= Carbon::parse($inputs['end_date'])->endOfDay();
        $data['report_name'] = 'MAINTENANCE REPORT';
        $data['records'] = MaintenanceRecord::whereIn('structure_id',$user_structures)->where('created_at', '<=', $inputs['end_date'])->where('created_at', '>=', $inputs['start_date'])
        ->where('status', 1)
        ->get();
        $data['inputs'] = $inputs;

        return view('report.maintenance', compact('data'));
    }


    public function occupance_query(Request $request)
    {
        $inputs = request()->all();
        $data['report_name'] = strtoupper(Property::find($inputs['property_id'])->name).' - OCCUPANCY REPORT';
        $data['records'] = Contract::where('status', 1)
        ->where('property_id', $inputs['property_id'])
        ->get();

    //  return $data;
        return view('report.occupance', compact('data'));
    }


    // public function tenant_payments_query(Request $request)
    // {
    //     $inputs = request()->all();
    //     $data['currency'] = $inputs['currency'];
    //     $data['report_name'] = strtoupper(Tenant::find($inputs['tenant_id'])->fullName).' - TENANT PAYMENTS REPORT - '.$inputs['currency'];
    //     // $data['records'] = Contract::with(['tenant', 'property', 'payment_schedules', 'invoices'])
    //     // ->where('status', 1)
    //     // ->find($inputs['contract_id']);
        
    //     $contract = Contract::with(['tenant', 'payment_schedules', 'invoices'])
    //     ->where('status', 1)
    //     ->where('id', $inputs['contract_id'])
    //     ->first();

    //     if ($contract) {
    //         // Convert comma separated property_id into collection
    //         $propertyIds = array_filter(explode(',', $contract->property_id));
    //         $contract->properties = Property::whereIn('id', $propertyIds)->get();
    //     }
        
    //     $data['records'] = $contract;
        
        
    //     // echo $inputs['contract_id'];exit();

    //     // return $data;

    //     return view('report.tenant_payments', compact('data'));
    // }
    
    public function tenant_payments_query(Request $request)
{
    $inputs = $request->all();
    $data['currency'] = $inputs['currency'];

    $tenant = Tenant::find($inputs['tenant_id']);
    $data['report_name'] = strtoupper($tenant->fullName) . ' - TENANT PAYMENTS REPORT - ' . $inputs['currency'];

    $contract = Contract::with(['tenant', 'payment_schedules', 'invoices'])
        ->where('status', 1)
        ->where('id', $inputs['contract_id'])
        ->first();

    if ($contract) {
        // Convert comma separated property_id into collection
        $propertyIds = array_filter(explode(',', $contract->property_id));
        $properties = Property::whereIn('id', $propertyIds)->get();

        // Attach full property collection
        $contract->properties = $properties;

        // Attach concatenated property names for easy display
        $contract->property_names = $properties->pluck('name')->implode(' | ');
    }

    $data['records'] = $contract;

    return view('report.tenant_payments', compact('data'));
}

//   public function payment_statement_query(Request $request)
// {
//     $inputs = $request->all();
//     $data['currency'] = $inputs['currency'];

//     $tenant = Tenant::find($inputs['tenant_id']);
//     $data['report_name'] = strtoupper($tenant->fullName) . ' - TENANT PAYMENTS REPORT - ' . $inputs['currency'];

//     $contract = Contract::with(['tenant', 'payment_schedules', 'invoices'])
//         ->where('status', 1)
//         ->where('id', $inputs['contract_id'])
//         ->first();

//     if ($contract) {
//         // Convert comma separated property_id into collection
//         $propertyIds = array_filter(explode(',', $contract->property_id));
//         $properties = Property::whereIn('id', $propertyIds)->get();

//         // Attach full property collection
//         $contract->properties = $properties;

//         // Attach concatenated property names for easy display
//         $contract->property_names = $properties->pluck('name')->implode(' | ');
//     }

//     $data['records'] = $contract;

//     return view('report.tenant_payments', compact('data'));
// }

public function payment_statement_query(Request $request)
{
    $inputs = $request->all();
    $data['currency'] = $inputs['currency'];

    $tenant = Tenant::find($inputs['tenant_id']);
    $data['report_name'] = strtoupper($tenant->fullName) . ' - TENANT PAYMENTS REPORT - ' . $inputs['currency'];

    $contract = Contract::with(['tenant', 'payment_schedules', 'invoices'])
        ->where('status', 1)
        ->where('id', $inputs['contract_id'])
        ->first();

    if ($contract) {
        // Multiple property IDs
        $propertyIds = array_filter(explode(',', $contract->property_id));

        // Fetch properties
        $properties = Property::whereIn('id', $propertyIds)->get();

        // Attach properties collection & names
        $contract->properties = $properties;
        $contract->property_names = $properties->pluck('name')->implode(' | ');

        // Currency from contract
        $contract->property_currency = $inputs['currency'];

        // Fetch statements (simple whereIn)
        $statements_old = ViewStatement::where('tenant_id', $tenant->id)
            ->whereIn('property_id', $propertyIds)
            ->where('due_date', '<=', Carbon::now())
            ->get();

        // Fetch statements (with FIND_IN_SET to handle comma-separated property_id in view)
        $statements = ViewStatement::where('tenant_id', $tenant->id)
            ->where(function($q) use ($propertyIds) {
                foreach ($propertyIds as $pid) {
                    $q->orWhereRaw("FIND_IN_SET(?, property_id)", [$pid]);
                }
            })
            ->where('due_date', '<=', Carbon::now())
            ->get();

        // Attach to contract
        $contract->statements = $statements;
        $contract->statements_old = $statements_old;
    }

    $data['contract'] = $contract;

    return view('report.payment_statement', compact('data'));
}





}