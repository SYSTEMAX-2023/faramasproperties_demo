<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\PaymentScheduleItem;
use App\Models\ServiceBill;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PDF;
use App\Mail\InvoiceMail;
use App\Models\PaymentSchedule;
use Mail;


class InvoiceController extends Controller
{
    function list()
    {
        $data['level'] = 22;
        return view('invoice.list', compact('data'));
    }
    function service_charge_list()
    {
        $data['level'] = 22;
        return view('invoice.service_charge_list', compact('data'));
    }
    function day_rental_list()
    {
        $data['level'] = 22;
        return view('invoice.day_rental', compact('data'));
    }
    
      function security_deposit_list()
    {
        $data['level'] = 22;
        return view('invoice.security_deposit', compact('data'));
    }

    public function create()
    {
        $data['level'] = 22;
        return view('invoice.create', compact('data'));
    }

    public function view($slug)
    {
        $data['invoice'] = Invoice::where('slug', $slug)->first();
        $data['level']   = 22;
        // return $data;
        return view('invoice.view', compact('data'));
    }
    
     public function payments($slug)
    {
        $data['invoice'] = Invoice::where('slug', $slug)->first();
        $data['level']    = 22;
        // return $data; 
        return view('invoice.payment_list', compact('data'));
    }
    
     public function payment_statement($slug)
    {
        $data['invoice'] = Invoice::where('slug', $slug)->first();
        // $data['level']    = 22;
         return view('invoice.payment_statement', compact('data'));
    }

    public function discount($slug)
    {
        $data['invoice'] = Invoice::where('slug', $slug)->first();
        $data['level']   = 22;
        // return $data;
        return view('discount.create', compact('data'));
    }

    public function edit($slug)
    {
        $data['invoice'] = Invoice::where('slug', $slug)->first();
        $data['level']   = 22;
        // return $data;
        return view('invoice.edit', compact('data'));
    }

    public function service_bill_invoice_view($slug)
    {
        $data['invoice'] = Invoice::where('slug', $slug)->first();
        $data['level']   = 22;
        // return $data;
        return view('invoice.service_bill_invoice_view', compact('data'));
    }


    public function contract_invoice_view($slug)
    {
        $data['invoice'] = Invoice::where('slug', $slug)->first();
        $data['level']   = 22;
        // return $data;
        return view('invoice.contract_invoice_view', compact('data'));
    }

    public function delete()
    {
        $inputs  = request()->all();
        $invoice = Invoice::find($inputs['invoice_id']);
        $invoice->delete();
        $data['level'] = 23;
        return view('invoice.list', compact('data'));
    }

    public function store(Request $request)
    {
        $inputs               = request()->all();
        $user                 = \Auth::user();
        $inputs['created_by'] = $user->id;
        // return $inputs;
        Invoice::create($inputs);
        $data['level'] = 21;
        return redirect()->route('invoice_list');
    }
    public function pdf(Request $request)
    {
        $inputs  = request()->all();
        $invoice = Invoice::find($inputs['invoice_id']);
        view()->share('invoice', $invoice);
        $invoice_template = 'pdf.invoice';
        $pdf = PDF::loadView($invoice_template, $invoice)->setOptions(['defaultFont' => 'sans-serif']);
        return $pdf->download(time() . '_' . \Str::slug($invoice->name) . '.pdf');
    }
    public function email(Request $request)
    {
        $inputs  = request()->all();
        $invoice = Invoice::find($inputs['invoice_id']);

        view()->share('invoice', $invoice);
        $invoice_template = 'pdf.invoice';
        $pdf = PDF::loadView($invoice_template, $invoice)->setOptions(['defaultFont' => 'sans-serif']);

        $file_attachment = 'assets/files/'.time() . '_' . \Str::slug($invoice->name) . '.pdf';
        $invoice['attachment'] = $file_attachment;
        $pdf->save($file_attachment);

        // Mail::to('masakamarwa@gmail.com')->queue(new InvoiceMail($invoice, base_path($file_attachment)));
        Mail::to($invoice->tenant->email_personal)->queue(new InvoiceMail($invoice, base_path($file_attachment)));
        return back();
    }

    public function invoice_create_service_bill(Request $request)
    {
        $inputs       = request()->all();
        $service_bill = ServiceBill::find($inputs['service_bill_id']);

        $user = \Auth::user();

        $invoice['name'] = $service_bill->service_bill_category->name . ' Service Bill - ' . Carbon::now()->format('Y-m-d');
        $invoice['description'] = $service_bill->service_bill_category->name . ' Service Bill - ' . Carbon::now()->format('Y-m-d');
        $invoice['tenant_id'] = $service_bill->tenant_id;
        $invoice['invoice_category_id'] = 91;
        $invoice['service_bill_id'] = $service_bill->id;
        $invoice['created_by'] = $user->id;
        $invoice = Invoice::create($invoice);

        $service_bills = ServiceBill::pending()
            ->where('service_bill_category_id', $service_bill->service_bill_category_id)
            ->where('property_id', $service_bill->property_id)
            ->get();

        foreach ($service_bills as $sb) {
            $sb->invoice_id = $invoice->id;
            $sb->save();

            $invoiceItemInput['invoice_id'] = $invoice->id;
            $invoiceItemInput['service_bill_id'] = $sb->id;
            $invoiceItemInput['invoice_item_category_id'] = 91;
            $invoiceItemInput['item_name'] = $sb->service_bill_category->name . ' Service Bill - ' . Carbon::parse($service_bill->created_at)->format('Y-m-d');
            $invoiceItemInput['quantity'] = $sb->units;

            $invoiceItemInput['unit_amount'] = $sb->unit_price;
            $invoiceItemInput['subtotal'] = $sb->cost;
            $invoiceItemInput['total_amount'] = $sb->cost;

            $invoiceItemInput['unit_amount_tzs'] = $sb->unit_price_tzs;
            $invoiceItemInput['subtotal_tzs'] = $sb->cost_tzs;
            $invoiceItemInput['total_amount_tzs'] = $sb->cost_tzs;

            InvoiceItem::create($invoiceItemInput);
        }

        return redirect()->route('invoice_view', $invoice->slug);
    }

    public function invoice_create_payment_schedule(Request $request)
    {
        $inputs   = request()->all();
        $payment_schedule = PaymentSchedule::find($inputs['payment_schedule_id']);
        $user = \Auth::user();

        $invoice['name'] = $payment_schedule->name . ' Invoice';
        $invoice['description'] = $payment_schedule->description;
        $invoice['payment_schedule_id'] = $payment_schedule->id;
        $invoice['tenant_id'] = $payment_schedule->contract->tenant_id;
        $invoice['invoice_category_id'] = 92;
        $invoice['created_by'] = $user->id;
        $invoice = Invoice::create($invoice);

        foreach ($payment_schedule->payment_schedule_items as $item) {
            // return $item;
            $invoiceItemInput['invoice_id'] = $invoice->id;
            $invoiceItemInput['payment_schedule_id'] = $payment_schedule->id;
            $invoiceItemInput['invoice_item_category_id'] = 92;
            $invoiceItemInput['item_name'] = $item->description;
            $invoiceItemInput['quantity'] = $item->quantity;
            $invoiceItemInput['unit_amount'] = $item->unit_amount;
            $invoiceItemInput['total_amount'] = $item->total_amount;
            $invoiceItem = InvoiceItem::create($invoiceItemInput);
        }

        return redirect()->route('invoice_view', $invoice->slug);
    }

    public function discount_store(Request $request)
    {
        $inputs = request()->all();
        $invoice = Invoice::find($inputs['invoice_id']);
        $user = \Auth::user();

        if (isset($invoice ->payment_schedule_id)){
            $exchange_rate = $invoice->payment_schedule->contract->usd_ex_rate;
        }else{
            $exchange_rate = Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')->pluck('value')->first();
        }

        if($inputs['currency'] == 'TZS'){
            $inputs['amount_tzs'] =  round($inputs['amount'],2);
            $inputs['amount'] =  round($inputs['amount']/$exchange_rate ,2);
        }else{
            $inputs['amount_tzs'] =  round($inputs['amount']*$exchange_rate ,2);
            $inputs['amount'] =  round($inputs['amount'] ,2);
        }

        $invoice->discount = $inputs['amount'];
        $invoice->discount_tzs = $inputs['amount_tzs'];

        $invoice->save();
        return redirect()->route('invoice_view', $invoice->slug);
    }

    public function approve(Request $request)
    {
        $inputs = request()->all();
        $invoice = Invoice::find($inputs['invoice_id']);
        $user = \Auth::user();
        $invoice->approved_by = $user->id;
        $invoice->approved_at = Carbon::now();
        $invoice->save();
        return back();
    }

    public function void(Request $request)
    {
        $inputs = request()->all();
        $invoice = Invoice::find($inputs['invoice_id']);
        $user = \Auth::user();
        $invoice->void = 1;
        $invoice->save();
        return redirect()->route('invoice_list');
    }

    public function search(Request $request)
    {
        
       
        $inputs = request()->all();
        
        $inputs['start_date'] = new Carbon($inputs['start_date']);
        $inputs['end_date'] = Carbon::parse($inputs['end_date'])->endOfDay();
        $data['start_date'] = new Carbon($inputs['start_date']);
        $data['end_date'] = Carbon::parse($inputs['end_date'])->endOfDay();
        $data['date_range'] =  $inputs['start_date']->format('Y-m-d') . ' - ' . $inputs['end_date']->format('Y-m-d');
        $data['invoices'] =  Invoice::where([['created_at', '>=', $data['start_date']], ['created_at', '<=', $data['end_date']]]);

        if ($inputs['tenant_id'] != 0) {
            $data['invoices'] = $data['invoices']->where('tenant_id', $inputs['tenant_id']);
        }

        if ($inputs['page_id'] === 'INVOICES') {
            return view('invoice.list', compact('data'));
        }

        if ($inputs['page_id'] === 'DAY_RENTAL') {
            return view('invoice.day_rental', compact('data'));
        }
        
         if ($inputs['page_id'] === 'SECURITY_DEPOSIT') {
            return view('invoice.security_deposit', compact('data'));
        }

        return view('invoice.service_charge_list', compact('data'));
    }

    public function verify(Request $request)
    {
        $inputs = request()->all();
        $invoice = Invoice::find($inputs['invoice_id']);
        $user = \Auth::user();
        $invoice->verified_by = $user->id;
        $invoice->verified_at = Carbon::now();
        $invoice->save();
        return back();
    }

    public function update(Request $request)
    {
        $inputs  = request()->all();
        $invoice = Invoice::find($inputs['invoice_id']);
        $exchange_rate = Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')->pluck('value')->first();
        //  return $inputs ;

        if ( !isset($inputs['item_price'])){
            return back();
        }

        //  Get Currency and set Ex Rate
        $exchange_rate =  $inputs['ccy'] == 'TZS' ? 1/$exchange_rate : 1;
        // return $exchange_rate;

        //  Get Service Bill ID
        $service_bill_id = $invoice->service_bill_id;

        //  Check if Service Bill
        if($service_bill_id  != null){
            // If service bill,
            // Delete Invoice Items
            $invoice->invoice_items()->delete();

            foreach($inputs['item_price'] as $index => $value) {


                $quantity =  str_replace(',', '', $inputs['quantity'][$index]);
                $item_price =  str_replace(',', '', $inputs['item_price'][$index])*$exchange_rate;
                $vat =  str_replace(',', '', $inputs['vat'][$index])*$exchange_rate;

                $subtotal = round($quantity*$item_price,2);
                $total = round($subtotal+$vat,2);

                $invoiceItemInput['invoice_id'] = $invoice->id;
                $invoiceItemInput['service_bill_id'] = $service_bill_id;
                $invoiceItemInput['invoice_item_category_id'] = 91;
                $invoiceItemInput['item_name'] = $inputs['item_name'][$index];
                $invoiceItemInput['quantity'] = $quantity;
                $invoiceItemInput['unit_amount'] = $item_price;
                $invoiceItemInput['vat'] = $vat;
                $invoiceItemInput['subtotal'] = $subtotal;
                $invoiceItemInput['total_amount'] = $total;
                InvoiceItem::create($invoiceItemInput);
            }



        }else{
            // else - If PaymentSchedule
            // Get Payment Schedule ID
            $payment_schedule_id = $invoice->payment_schedule_id;
            $payment_schedule = $invoice->payment_schedule;

            // Delete payment schedule items
            $payment_schedule->payment_schedule_items()->delete();

            // return count(array_keys($inputs['item_price']));

            // create payment schedules items
            foreach($inputs['item_price'] as $index => $value) {

                $quantity =  str_replace(',', '', $inputs['quantity'][$index]);
                $item_price =  str_replace(',', '', $inputs['item_price'][$index])*$exchange_rate;
                $vat =  str_replace(',', '', $inputs['vat'][$index])*$exchange_rate;

                $subtotal = round($quantity*$item_price,2);
                $total = round($subtotal+$vat,2);

                $paymentscheduleItemInput['payment_schedule_id'] = $payment_schedule_id;
                $paymentscheduleItemInput['description'] = $inputs['item_name'][$index];
                $paymentscheduleItemInput['quantity'] = $quantity;
                $paymentscheduleItemInput['unit_amount'] = $item_price;
                $paymentscheduleItemInput['vat'] = $vat;
                $paymentscheduleItemInput['subtotal'] = $subtotal;
                $paymentscheduleItemInput['total_amount'] = $total;
                $ps = PaymentScheduleItem::create($paymentscheduleItemInput);
                // return $ps;
            }

            // return $payment_schedule->payment_schedule_items;

            // Delete invoice items
            $invoice->invoice_items()->delete();

            // Create invoice items
            foreach ($payment_schedule->payment_schedule_items as $item) {
                $invoiceItemInput['invoice_id'] = $invoice->id;
                $invoiceItemInput['payment_schedule_id'] = $payment_schedule->id;
                $invoiceItemInput['invoice_item_category_id'] = 92;
                $invoiceItemInput['item_name'] = $item->description;
                $invoiceItemInput['quantity'] = $item->quantity;
                $invoiceItemInput['unit_amount'] = $item->unit_amount;
                $invoiceItemInput['subtotal'] = $item->subtotal;
                $invoiceItemInput['vat'] = $item->vat;
                $invoiceItemInput['total_amount'] = $item->total_amount;
                InvoiceItem::create($invoiceItemInput);
            }

        }
        $data['level'] = 21;
        return back();
    }
}
