<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\PaymentReminder;
use App\Models\PaymentReminderType;
use App\Models\PaymentSchedule;
use App\Models\PaymentScheduleItem;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Notification;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PDF;

class RentalController extends Controller
{
    function list()
    {
        $data['level'] = 22;
        return view('rental.list', compact('data'));
    }

    public function create()
    {
        $data['level'] = 22;
        return view('rental.create', compact('data'));
    }

    public function edit($slug)
    {
        $data['rental'] = Contract::where('slug', $slug)->first();
        $data['level']    = 22;
        // return $data;
        return view('rental.edit', compact('data'));
    }

    public function view($slug)
    {
        $data['rental'] = Contract::where('slug', $slug)->first();
        $data['level']    = 22;
        // return $data;
        return view('rental.view', compact('data'));
    }

    public function delete()
    {
        $inputs   = request()->all();
        $rental = Contract::find($inputs['rental_id']);
        $rental->delete();
        $data['level'] = 23;
        return view('rental.list', compact('data'));
    }

    public function store(Request $request)
    {
        $inputs               = request()->all();
        $user                 = \Auth::user();

        $exchange_rate = Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')->pluck('value')->first();
        
        $inputs['rental_type'] = 2;
        $inputs['status'] = 0;
        $inputs['created_by'] = $user->id;
        $inputs['start_date'] = Carbon::parse($inputs['start_date'])->format('Y-m-d');
        $inputs['end_date']   = Carbon::parse($inputs['end_date'])->format('Y-m-d');
        // return $inputs;
        $rental = Contract::create($inputs);



        $invoice_input['name'] = $rental->name . ' Invoice';
        $invoice_input['description'] = strlen($rental->description) <3 ? $rental->name : $rental->description;
        $invoice_input['contract_id'] = $rental->id;
        $invoice_input['tenant_id'] = $rental->tenant_id;
        $invoice_input['invoice_category_id'] = 93;
        $invoice_input['created_by'] = $user->id;
        $invoice = Invoice::create($invoice_input);
        
         

        // return $item;
        $invoiceItemInput['invoice_id'] = $invoice->id;
        $invoiceItemInput['invoice_item_category_id'] = 93;
        $invoiceItemInput['item_name'] = strlen($rental->description) <3 ? $rental->name : $rental->description;
        $invoiceItemInput['quantity'] = $rental->days;
        $invoiceItemInput['currency'] = $inputs['currency'];



       if($inputs['currency'] == 'Tsh'){
            $invoiceItemInput['unit_amount_tzs'] =  round($inputs['day_amount'],2);
            $invoiceItemInput['unit_amount'] =  round($inputs['day_amount']/$exchange_rate ,2);

            $invoiceItemInput['subtotal_tzs'] =  round(($inputs['day_amount'] * $rental->days),2);
            $invoiceItemInput['subtotal'] =  round((($inputs['day_amount']/$exchange_rate)* $rental->days),2);

            $invoiceItemInput['total_amount_tzs'] =  round(($inputs['day_amount'] * $rental->days),2);
            $invoiceItemInput['total_amount'] =  round((($inputs['day_amount']/$exchange_rate)* $rental->days),2);
        }else{            
            $invoiceItemInput['unit_amount_tzs'] =  round($inputs['day_amount']*$exchange_rate ,2);
            $invoiceItemInput['unit_amount'] =  round($inputs['day_amount'] ,2);

            $invoiceItemInput['subtotal_tzs'] =  round((($inputs['day_amount']*$exchange_rate) * $rental->days),2);
            $invoiceItemInput['subtotal'] =  round(($inputs['day_amount'] * $rental->days),2);

            $invoiceItemInput['total_amount_tzs'] =  round((($inputs['day_amount']*$exchange_rate) * $rental->days),2);
            $invoiceItemInput['total_amount'] =  round(($inputs['day_amount'] * $rental->days),2);
        }


        // print_r( $inputs);
     //dd($invoiceItemInput);
        $invoiceItem = InvoiceItem::create($invoiceItemInput);
        $data['level'] = 21;
        return redirect()->route('rental_list');
    }


    public function pdf(Request $request)
    {
        $inputs   = request()->all();
        $rental = Contract::find($inputs['rental_id']);

        $abc['lease_type_id']        = $rental->lease_type_id;
        $abc['property_category_id'] = $rental->property->property_category_id;
        $template_name               = '';
        if ($rental->lease_type_id == 81 && $rental->property->property_category_id == 61) {
            $template_name = 'pdf.appartment_rent_agg';
        } else if ($rental->lease_type_id == 82 && $rental->property->property_category_id == 61) {
            $template_name = 'pdf.appartment_sale_agg';
        } else if ($rental->lease_type_id == 81 && $rental->property->property_category_id == 62) {
            $template_name = 'pdf.unit_rent_agg';
        }

        view()->share('rental', $rental);
        $pdf = PDF::loadView($template_name, $rental);
        return $pdf->download(time() . '_' . \Str::slug($rental->name) . '.pdf');
    }

    public function approve(Request $request)
    {
        $inputs                = request()->all();
        $rental              = Contract::find($inputs['rental_id']);
        $user                  = \Auth::user();
        $rental->status = 1;
        $rental->approved_by = $user->id;
        $rental->approved_at = Carbon::now();
        $rental->save();

        $notification_input['title']                = 'Day Rental Approved';
        $notification_input['text']                 = 'Day Rental : ' . $rental->name . ' has been approved successfully';
        $notification_input['notification_type_id'] = 90;
        $notification_input['status']               = 1;
        $notification_input['item_id']              = $rental->id;

        Notification::create($notification_input);
 
        return back();
    }

    public function verify(Request $request)
    {
        $inputs                = request()->all();
        $rental              = Contract::find($inputs['rental_id']);
        $user                  = \Auth::user();
        $rental->verified_by = $user->id;
        $rental->verified_at = Carbon::now();
        $rental->save();

        $notification_input['title']                = 'Day Rental Verified';
        $notification_input['text']                 = 'Day Rental : ' . $rental->name . ' has been approved successfully';
        $notification_input['notification_type_id'] = 90;
        $notification_input['status']               = 1;
        $notification_input['item_id']              = $rental->id;

        Notification::create($notification_input);

        return back();
    }

    public function update(Request $request)
    {
        $inputs   = request()->all();
        $rental = Contract::find($inputs['rental_id']);
        //  return $rental;
        $rental->update($inputs);
        $data['level'] = 21;
        return redirect()->route('rental_list');
    }
}
