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
use Mail;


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
        // $user_structures = \Auth::user()->structures()->pluck('id')->toArray();

        $inputs = request()->all();
        
        $user_structures = $inputs['structures'];
        $inputs['start_date'] = new Carbon($inputs['start_date']);
        $inputs['end_date']= new Carbon($inputs['end_date']);

        // $data['contracts'] = Contract::where('created_at', '<=', $inputs['end_date'])->where('created_at', '>=', $inputs['start_date'])->get();
        
        
        $contracts = \DB::table('contracts')
                        ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
                        ->where('contracts.created_at', '<=', $inputs['end_date'])
                        ->where('contracts.created_at', '>=', $inputs['start_date'])
                        ->whereIn('properties.structure_id',$user_structures)
                        ->select(\DB::raw("contracts.*"))->get();
                        
        $data['contracts']= Contract::hydrate($contracts->toArray());

        // if($inputs['lease_type_id'] != 0){
        //     $data['contracts'] = $data['contracts']->where('lease_type_id', $inputs['lease_type_id']);
        // }

        if($inputs['aging'] == 1){
            $data['contracts'] = $data['contracts']->where('end_date', '>' ,Carbon::now());
        }

        if($inputs['aging'] ==2){
            $data['contracts'] = $data['contracts']->where('end_date',Carbon::now());
        }

        if($inputs['aging'] ==3){
            $data['contracts'] = $data['contracts']->where('end_date', '<' ,Carbon::now());
        }

        $data['inputs'] = $inputs;

        // return $data;

        return view('report.contracts', compact('data'));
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

            $invoices = \DB::table('invoices')
            ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            ->whereIn('properties.structure_id',$user_structures)
            ->select(\DB::raw("invoices.*"))->get();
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


    public function tenant_payments_query(Request $request)
    {
        $inputs = request()->all();
        $data['currency'] = $inputs['currency'];
        $data['report_name'] = strtoupper(Tenant::find($inputs['tenant_id'])->fullName).' - TENANT PAYMENTS REPORT - '.$inputs['currency'];
        $data['records'] = Contract::with(['tenant', 'property', 'payment_schedules', 'invoices'])
        ->where('status', 1)
        ->find($inputs['contract_id']);

        // return $data;

        return view('report.tenant_payments', compact('data'));
    }



}