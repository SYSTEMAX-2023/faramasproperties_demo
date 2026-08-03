<?php

namespace App\Http\Controllers;

use App\Models\FeatureValue;
use App\Models\ViewProperty;
use App\Models\Property;
use App\Models\Contract;
use App\Models\HandleOver;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\PaymentScheduleItem;
use App\Models\PaymentSchedule;
use App\Models\PaymentReminder;
use App\Models\PaymentReminderType;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use App\Mail\InvoiceMail;
use Mail;

class PropertyController extends Controller
{

    function handle_over_list()
    {
        $data['level'] = 22;
        return view('property.handle_over_list', compact('data'));
    }

    function return_list()
    {
        $data['level'] = 22;
        return view('property.return_list', compact('data'));
    }
    function list()
    {
        $data['level'] = 22;
        return view('property.list', compact('data'));
    }

    public function create()
    {
        $data['level'] = 22;
        return view('property.create', compact('data'));
    }

    public function custom($slug)
    {
        if ($slug == 'appartments') {
            $data['query'] = $slug;
            $data['heading'] = 'Appartments List';
            $data['properties'] = Property::where('property_category_id', 61)->get();
        }
        if ($slug == 'mall_units') {
            $data['query'] = $slug;
            $data['heading'] = 'Mall Units List';
            $data['properties'] = Property::where('property_category_id', 62)->get();
        }
        // if ($slug == 'malls_vaccant') {
        //     $data['query'] = $slug;
        //     $data['heading'] = 'Vaccant Mall Units List';
        //     $data['properties'] = ViewProperty::where('property_category_id', 62)->where('occupied', 0)->get();
        // }
          if ($slug === 'malls_vaccant') {
            $data['query'] = $slug;
            $data['heading'] = 'Vaccant Mall Units List';
        
            // Fetch vacant apartments (occupied = 0) from the property table
        $data['properties'] = \App\Models\Property::where('property_category_id', 62)
            ->whereNotExists(function ($query) {
                $query->select(\DB::raw(1))
                      ->from('contracts')
                      ->where('status', 1)
                      ->where('end_date', '>', \Carbon\Carbon::now())
                      ->whereRaw("FIND_IN_SET(properties.id, REPLACE(contracts.property_id, ' ', '')) > 0");
            })
            ->get();
        
        
        
        } 
        // if ($slug === 'appartments_vaccant') {
        //     $data['query'] = $slug;
        //     $data['heading'] = 'Vaccant Appartments List';
        //     $data['properties'] = ViewProperty::where('property_category_id', 61)->where('occupied', 0)->get();
        // }
        
       if ($slug === 'appartments_vaccant') {
            $data['query'] = $slug;
            $data['heading'] = 'Vacant Apartments List';
        
            // Fetch vacant apartments (occupied = 0) from the property table
        $data['properties'] = \App\Models\Property::where('property_category_id', 61)
            ->whereNotExists(function ($query) {
                $query->select(\DB::raw(1))
                      ->from('contracts')
                      ->where('status', 1)
                      ->where('end_date', '>', \Carbon\Carbon::now())
                      ->whereRaw("FIND_IN_SET(properties.id, REPLACE(contracts.property_id, ' ', '')) > 0");
            })
            ->get();
        
        
        
        } 


        

        // if ($slug == 'appartments_occupied') {
        //     $data['query'] = $slug;
        //     $data['heading'] = 'Occupied Mall Units List';
        //     $data['properties'] = ViewProperty::where('property_category_id', 61)->where('occupied', 1)->get();
        // }
        
        if ($slug === 'appartments_occupied') {
            $data['query']   = $slug;
            $data['heading'] = 'Occupied Apartments List';
        
            $data['properties'] = \App\Models\Property::where('property_category_id', 61)
                ->whereExists(function ($query) {
                    $query->select(\DB::raw(1))
                          ->from('contracts')
                          ->where('status', 1)
                          ->where('end_date', '>', \Carbon\Carbon::now())
                          ->whereRaw("FIND_IN_SET(properties.id, REPLACE(contracts.property_id, ' ', '')) > 0");
                })
                ->get();
        }
        
        
         if ($slug === 'malls_occupied') {
            $data['query']   = $slug;
            $data['heading'] = 'Occupied Mall Units List';
        
            $data['properties'] = \App\Models\Property::where('property_category_id', 62)
                ->whereExists(function ($query) {
                    $query->select(\DB::raw(1))
                          ->from('contracts')
                          ->where('status', 1)
                          ->where('end_date', '>', \Carbon\Carbon::now())
                          ->whereRaw("FIND_IN_SET(properties.id, REPLACE(contracts.property_id, ' ', '')) > 0");
                })
                ->get();
        }


        // if ($slug == 'malls_occupied') {
        //     $data['query'] = $slug;
        //     $data['heading'] = 'Occupied Mall Units List';
        //     $data['properties'] = \DB::table('properties')
        //         ->leftJoin('contracts', 'properties.id', '=', 'contracts.property_id')
        //         ->where('properties.property_category_id', 62)
        //         ->where('contracts.status', 1)
        //         ->where('contracts.end_date', '>=', Carbon::now())
        //         ->select(\DB::raw("properties.*"))->get();
        //     $data['properties'] = Property::hydrate($data['properties']->toArray());
        // }
        $data['level']    = 22;
        // return $data;
        return view('property.custom', compact('data'));
    }

    public function edit($slug)
    {
        $data['property'] = Property::where('slug', $slug)->first();
        $data['level']    = 22;
        // return $data;
        return view('property.edit', compact('data'));
    }
    public function handle_over($slug)
    {
        $data['contract'] = Contract::where('slug', $slug)->first();
        $data['level']    = 22;
        // return $data;
        return view('property.handle_over', compact('data'));
    }
    public function return($slug)
    {
        $data['contract'] = Contract::where('slug', $slug)->first();
        $data['level']    = 22;
        // return $data;
        return view('property.return', compact('data'));
    }

    public function delete()
    {
        $inputs   = request()->all();
        $property = Property::find($inputs['property_id']);
        $property->delete();
        $data['level'] = 23;
        return view('property.list', compact('data'));
    }

    public function search_by_floor(){
        $inputs   = request()->all();
        $properties = Property::where('floor_id',$inputs['floor_id'])->get();
        $data['level'] = 23;
        $data['properties'] = $properties;
        return view('property.list', compact('data'));
    }

    public function store(Request $request)
    {         $validated = $request->validate([
        // 'name' => 'required|unique:properties|max:255',
        'name' => Rule::unique('properties')->where(function ($query) use ($request) {
    return $query->where('structure_id', $request->structure_id);
}),
    ]);
        $inputs   = request()->all();
        $exchange_rate = Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')->pluck('value')->first();
        // return $inputs;

        if ($inputs['currency'] == 'USD'){ 
            $inputs['rent_price_tzs'] = round($inputs['rent_price']*$exchange_rate, 2);
            $inputs['selling_price_tzs'] = round($inputs['selling_price']*$exchange_rate, 2);
        }else{
            $inputs['rent_price_tzs'] = $inputs['rent_price'];
            $inputs['selling_price_tzs'] = $inputs['selling_price'];
            $inputs['rent_price'] = round($inputs['rent_price']/$exchange_rate, 2);
            $inputs['selling_price'] = round($inputs['selling_price']/$exchange_rate, 2);
        }

        $property = Property::create($inputs);
        foreach ($inputs['feature_value'] as $key => $value) {
            if (!empty($value)) {
                FeatureValue::updateOrCreate(
                    [
                        'property_id'         => $property->id,
                        'property_feature_id' => $key,
                    ],
                    ['feature_value' => $value]
                );
            }
        }
        $data['level'] = 21;
        return redirect()->route('property_list');
    }

    public function handle_over_store(Request $request)
    {
        $inputs   = request()->all();
        $user = \Auth::user();
        $inputs['created_by'] = $user->id;
        $inputs['handle_over_date'] = Carbon::parse($inputs['handle_over_date']);
        $handleOver = HandleOver::create($inputs);

        $contract = $handleOver->contract;
        $contract->handle_over_status = 1;
        // $contract->end_date = Carbon::parse($handleOver->handle_over_date);
        $contract->save();
        $tenant = $contract->tenant;

        // if (isset($contract->monthly_service_charge) && ($contract->monthly_service_charge > 1)) {

        //     $months = Carbon::parse($handleOver->handle_over_date)->diffInMonths(Carbon::parse($contract->end_date));
        //     // return $months;

        //     for ($i = 0; $i <= $months+1; $i++) {
        //         $payment_schedule_input['contract_id'] = $contract->id;
        //         $payment_schedule_input['description'] = 'Service Charge - ' . Carbon::parse($handleOver->handle_over_date)->addMonths($i)->format('F, Y');
        //         $payment_schedule_input['due_date']    = Carbon::parse($handleOver->handle_over_date)->addMonths($i)->format('Y-m-d');
        //         $payment_schedule_input['end_date']    = Carbon::parse($handleOver->handle_over_date)->addMonths($i+1)->subDays(1)->format('Y-m-d');

        //         $payment_schedule = PaymentSchedule::create($payment_schedule_input);

        //         $payment_schedule_item_input['payment_schedule_id'] = $payment_schedule->id;
        //         $payment_schedule_item_input['description']         = $payment_schedule->description;
        //         $payment_schedule_item_input['quantity']            = 1;
        //         $payment_schedule_item_input['unit_amount']         = $contract->monthly_service_charge;
        //         $payment_schedule_item_input['total_amount']        = $contract->monthly_service_charge;

        //         PaymentScheduleItem::create($payment_schedule_item_input);


        //         $payment_reminder_types = PaymentReminderType::all();

        //         foreach ($payment_reminder_types as $prt) {
        //             $ps_input['payment_schedule_id']      = $payment_schedule->id;
        //             $ps_input['payment_reminder_type_id'] = $prt->id;
        //             $ps_input['run_date']                 = Carbon::parse($payment_schedule->due_date)->subDays($prt->days_before)->format('Y-m-d');
        //             $ps_input['status']                   = 0;
        //             PaymentReminder::create($ps_input);
        //         }


        //         $invoice_input['name'] = $payment_schedule->description . ' Invoice';
        //         $invoice_input['description'] = $payment_schedule->description;
        //         $invoice_input['payment_schedule_id'] = $payment_schedule->id;
        //         $invoice_input['tenant_id'] = $payment_schedule->contract->tenant_id;
        //         $invoice_input['invoice_category_id'] = 95;
        //         $invoice_input['created_by'] = $user->id;
        //         $invoice = Invoice::create($invoice_input);

        //         if($i==0){
        //             $first_invoice = $invoice ;
        //         }

        //         foreach ($payment_schedule->payment_schedule_items as $item) {
        //             // return $item;
        //             $invoiceItemInput['invoice_id'] = $invoice->id;
        //             $invoiceItemInput['payment_schedule_id'] = $payment_schedule->id;
        //             $invoiceItemInput['invoice_item_category_id'] = 95;
        //             $invoiceItemInput['item_name'] = $item->description;
        //             $invoiceItemInput['quantity'] = $item->quantity;
        //             $invoiceItemInput['unit_amount'] = $item->unit_amount;
        //             $invoiceItemInput['total_amount'] = $item->total_amount;
        //             $invoiceItem = InvoiceItem::create($invoiceItemInput);
        //         }
        //     }

            // $hc = new HomeController;
            // $hc->sms(
            //     '255' . substr($tenant->mobile, -9),
            //     "Dear Tenant, you are reminded to pay your service charge before its due. Please check your email for invoice details"
            // );

            // Mail::to($tenant->email_personal)->queue(new InvoiceMail($first_invoice));
        // }

        $data['level'] = 21;
        return redirect()->route('property_handle_over_list');
    }

    public function return_store(Request $request)
    {


        $inputs   = request()->all();
        $user = \Auth::user();

        $contract = Contract::find($inputs['contract_id']);
        $contract->handle_over_status = 0;
        $contract->status = 0;
        $contract->end_date = Carbon::parse($inputs['return_date']);
        $contract->save();

        $data['level'] = 21;
        return redirect()->route('property_return_list');
    }

    public function update(Request $request)
    {
        $inputs   = request()->all();
        $property = Property::find($inputs['property_id']);

        $exchange_rate = Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')->pluck('value')->first();
        // return $inputs;

        if ($inputs['currency'] == 'USD'){ 
            $inputs['rent_price_tzs'] = round($inputs['rent_price']*$exchange_rate, 2);
            $inputs['selling_price_tzs'] = round($inputs['selling_price']*$exchange_rate, 2);
        }else{
            $inputs['rent_price_tzs'] = $inputs['rent_price'];
            $inputs['selling_price_tzs'] = $inputs['selling_price'];
            $inputs['rent_price'] = round($inputs['rent_price']/$exchange_rate,2);
            $inputs['selling_price'] = round($inputs['selling_price']/$exchange_rate,2);
        }
        
        $property->update($inputs);

        foreach ($inputs['feature_value'] as $key => $value) {
            if (!empty($value)) {
                FeatureValue::updateOrCreate(
                    [
                        'property_id'         => $property->id,
                        'property_feature_id' => $key,
                    ],
                    ['feature_value' => $value]
                );
            }
        }

        $data['level'] = 21;
        return redirect()->route('property_list');
    }
}