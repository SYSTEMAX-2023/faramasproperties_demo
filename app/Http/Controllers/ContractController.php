<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\ContractProperty;
use App\Models\PaymentReminder;
use App\Models\PaymentReminderType;
use App\Models\PaymentSchedule;
use App\Models\PaymentScheduleItem;
use App\Models\Invoice;
use App\Models\Property;
use App\Models\InvoiceItem;
use App\Models\Notification;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use App\Mail\ContractMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;
use Mail;

class ContractController extends Controller
{
    function list()
    {
        $data['level'] = 22;
        return view('contract.list', compact('data'));
    }

    public function create()
    {
        $data['level'] = 22;
        return view('contract.create', compact('data'));
    }

    public function edit($slug)
    {
        $data['contract'] = Contract::where('slug', $slug)->first();
        $data['level']    = 22;
        // return $data;
        return view('contract.edit', compact('data'));
    }

    public function renew($slug)
    {
        $data['contract'] = Contract::where('slug', $slug)->first();
        $data['level']    = 22;
        // return $data;
        return view('contract.renew', compact('data'));
    }

    public function view($slug)
    {
        $data['contract'] = Contract::where('slug', $slug)->first();
        $data['level']    = 22;
        // return $data;
        return view('contract.view', compact('data'));
    }
    
     public function payments($slug)
    {
        $data['contract'] = Contract::where('slug', $slug)->first();
        $data['level']    = 22;
        // return $data; 
        return view('contract.payment_list', compact('data'));
    }

    public function delete()
    {
        $inputs   = request()->all();
        $contract = Contract::find($inputs['contract_id']);


        \DB::table('payments')
            ->leftJoin('invoices', 'invoices.id', '=', 'payments.invoice_id')
            ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
            ->where('contracts.id', $inputs['contract_id'])->delete();

        foreach ($contract->invoices as $inv) {
            $inv->invoice_items()->delete();
        }
        // Delete Invoices
        $contract->invoices()->delete();

        // Delete Paymentr Schedule Items
        foreach ($contract->payment_schedules as $inv) {
            $inv->payment_schedule_items()->delete();
        }

        // Delete Paymentr Schedule Items
        foreach ($contract->payment_schedules as $inv) {
            $inv->payment_reminders()->delete();
        }

        // Delete Payment_schedules
        $contract->payment_schedules()->delete();

        $contract->delete();
        $data['level'] = 23;
        return view('contract.list', compact('data'));
    }

    public function unverify(Request $request)
    {
        $inputs                = request()->all();
        $contract              = Contract::find($inputs['contract_id']);
        $contract->verified_by = null;
        $contract->verified_at = null;
        $contract->save();

        Notification::where('item_id', $contract->id)->where('notification_type_id', 88)->delete();
        return back();
    }

    public function pss($req){
        $subtotal = round(round($req['unit_amount'],2)*round($req['quantity'], 2), 2);
        $subtotal_tzs = round(round($req['unit_amount_tzs'],2)*round($req['quantity'], 2), 2);

        $res['wht_tzs'] = 0.00;
        $res['wht'] =  0.00;        

        if($req['wht_inclusive'] == 1){
            $res['wht_tzs'] = $subtotal_tzs*0.1;
            $res['wht'] = $subtotal*0.1;
        }

        $vat_tzs = round($subtotal_tzs * $req['vat_pct'], 2);
        $vat = round($subtotal* $req['vat_pct'], 2);

        $res['payment_schedule_id'] = $req['ps_id'];
        $res['description'] = $req['ppt_name'] . ', ' . $req['ppt_area'] . ' SQ MT, '.$req['pay_type'].': ' . Carbon::parse($req['due_date'])->format('d-M-Y') . ' - ' . Carbon::parse($req['end_date'])->format('d-M-Y');
        $res['quantity'] = $req['quantity'];

        $res['unit_amount'] = round($req['unit_amount'], 2);
        $res['vat'] = $vat;
        $res['subtotal'] = $subtotal;
        $res['total_amount'] = round($subtotal + $res['wht'] + $vat, 2);

        $res['unit_amount_tzs'] = round($req['unit_amount_tzs'], 2);
        $res['vat_tzs'] = $vat_tzs;
        $res['subtotal_tzs'] = $subtotal_tzs;
        $res['total_amount_tzs'] = round($subtotal_tzs + $res['wht_tzs'] + $vat_tzs, 2);

        return $res;
    }



    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|unique:contracts|max:255'
        ]);
        $inputs               = request()->all();
        // return $inputs;
        $user                 = \Auth::user();
        $inputs['terms'] = 12 * $inputs['years'] / $inputs['months'];
        $inputs['status'] = 0;
        $inputs['created_by'] = $user->id;
        $inputs['start_date'] = Carbon::parse($inputs['start_date'])->format('Y-m-d');
        $inputs['end_date']   = Carbon::parse($inputs['end_date'])->format('Y-m-d');

        $structures = $inputs['structures'];

        if (is_array($structures)) {
            $structuresString = implode(',', $structures);
        } else {
            $structuresString = $structures; // in case it's already a single value
        }
        
        // echo $structuresString;


        
        // $inputs['selling_price_tzs'] = round($inputs['selling_price']*$exchange_rate, -3);
        // $inputs['rent_price'] = round($inputs['rent_price']/$exchange_rate,0);
        $inputs['property_currency'] = 'TZS';

        if ($inputs['property_currency'] == 'TZS') {
            $inputs['term_amount_tzs'] =  round($inputs['term_amount'], 2);
            $inputs['total_amount_tzs'] =  round($inputs['total_amount'], 2);
            $inputs['term_amount'] =  round($inputs['term_amount'] / $inputs['usd_ex_rate'], 2);
            $inputs['total_amount'] =  round($inputs['total_amount'] / $inputs['usd_ex_rate'], 2);
        } else {
            $inputs['term_amount_tzs'] =  round($inputs['term_amount'] * $inputs['usd_ex_rate'], 2);
            $inputs['total_amount_tzs'] =  round($inputs['total_amount'] * $inputs['usd_ex_rate'], 2);
            $inputs['term_amount'] =  round($inputs['term_amount'], 2);
            $inputs['total_amount'] =  round($inputs['total_amount'], 2);
        }

        if ($inputs['sd_currency'] == 'TZS') {
            $inputs['security_deposit_tzs'] =  round($inputs['security_deposit'], 2);
            $inputs['security_deposit'] =  round($inputs['security_deposit'] / $inputs['usd_ex_rate'], 2);
        } else {
            $inputs['security_deposit_tzs'] =  round($inputs['security_deposit'] * $inputs['usd_ex_rate'], 2);
            $inputs['security_deposit'] =  round($inputs['security_deposit'], 2);
        }

        if ($inputs['sc_currency'] == 'TZS') {
            $inputs['monthly_service_charge_tzs'] =  round($inputs['monthly_service_charge'], 2);
            $inputs['monthly_service_charge'] =  round($inputs['monthly_service_charge'] / $inputs['usd_ex_rate'], 2);
        } else {
            $inputs['monthly_service_charge_tzs'] =  round($inputs['monthly_service_charge'] * $inputs['usd_ex_rate'], 2);
            $inputs['monthly_service_charge'] =  round($inputs['monthly_service_charge'], 2);
        } 
        $inputs['property_id'] =  $structuresString;

        // return $inputs;
        $contract = Contract::create($inputs);
        // $property = $contract->property;
        $property = $inputs['structures'];
        $propert_name = "";
        $propert_area = "";
        

        foreach($property  as $property){
             $property_data = Property::find($property);
            
            $data['contract_id'] = $contract->id;
            $data['property_id'] = $property;
            $data['term_amount'] = $property_data->rent_price * $inputs['months'];
            $data['term_amount_tzs'] = $property_data->rent_price_tzs * $inputs['months'];
            $data['total_amount'] = $property_data->rent_price * $inputs['years'] * 12;
            $data['total_amount_tzs'] = $property_data->rent_price_tzs  * $inputs['years'] * 12;
            $data['monthly_service_charge'] = $property_data->rent_price / 5;
            $data['monthly_service_charge_tzs'] = $property_data->rent_price_tzs/5;
            $data['security_deposit'] = $property_data->rent_price;
            $data['security_deposit_tzs'] = $property_data->rent_price_tzs;

            ContractProperty::create($data);
            
            
          $propert_name = $propert_name.'-'.$property_data->name;
          $propert_area = $propert_area.'-'.$property_data->area;
      
        }
        
        $structure_template = 'default';//$contract->property->structure->contract_template;
        $vat_percent = $contract->vat == 'EXCLUDE' ? 0 : 0.18;
        $wht_inclusive = $contract->wht_inclusive;

        for ($i = 1; $i <= $contract->terms; $i++) {
            $payment_schedule_input['contract_id'] = $contract->id;
            $payment_schedule_input['description'] = $contract->name . ' Term - ' . $i;
            $payment_schedule_input['due_date']    = Carbon::parse($inputs['start_date'])->addMonths(($i - 1) * $contract->months)->format('Y-m-d');
            $payment_schedule_input['end_date']    = Carbon::parse($inputs['end_date'])->addMonths($i * $contract->months)->subDays(1)->format('Y-m-d');

            $payment_schedule = PaymentSchedule::create($payment_schedule_input);

            $req['vat_pct'] = $vat_percent;
            $req['ps_id'] = $payment_schedule->id;
            $req['ppt_name'] = @$propert_name;
            $req['ppt_area'] = @$propert_area;
            $req['quantity'] = $contract->months;
            $req['pay_type'] = 'RENT';
            $req['due_date'] = $payment_schedule->due_date;
            $req['end_date'] = $payment_schedule->end_date;
            $req['unit_amount'] = $contract->term_amount/$contract->months;
            $req['unit_amount_tzs'] = $contract->term_amount_tzs/$contract->months;
            $req['wht_inclusive'] = $wht_inclusive;

            PaymentScheduleItem::create($this->pss($req));

            if ($i == 1) {

                // $security_deposit_charge['contract_id'] = $contract->id;
                // $security_deposit_charge['description'] = 'Security Deposit  Charge';
                // $security_deposit_charge['due_date']    = Carbon::parse($inputs['start_date'])->addMonths(($i - 1) * $contract->months)->format('Y-m-d');
                // $security_deposit_charge['end_date']    = Carbon::parse($inputs['end_date'])->addMonths($i * $contract->months)->subDays(1)->format('Y-m-d');

                // $security_deposit_charge = PaymentSchedule::create($security_deposit_charge);
                
                $security_deposit_charge_data['contract_id'] = $contract->id;
                $security_deposit_charge_data['description'] = 'Security Deposit Charge';
                $security_deposit_charge_data['due_date']    = Carbon::parse($inputs['start_date'])->addMonths(($i - 1) * $contract->months)->format('Y-m-d');
                $security_deposit_charge_data['end_date']    = Carbon::parse($inputs['end_date'])->addMonths($i * $contract->months)->subDays(1)->format('Y-m-d');
                
                $security_deposit_charge = PaymentSchedule::create($security_deposit_charge_data);
                
                
                
                $req['vat_pct'] = 0;
                $req['ps_id'] = $security_deposit_charge->id;
                $req['ppt_name'] = $propert_name;
                $req['ppt_area'] = $propert_area;
                $req['quantity'] = 1;
                $req['pay_type'] = 'SECURITY DEPOSIT';
                $req['due_date'] = $payment_schedule->due_date;
                $req['end_date'] = $payment_schedule->end_date;
                $req['unit_amount'] = $contract->security_deposit;
                $req['unit_amount_tzs'] = $contract->security_deposit_tzs;
                $req['wht_inclusive'] = $wht_inclusive;
    
                PaymentScheduleItem::create($this->pss($req));
                
                $invoice_input['name'] = $security_deposit_charge->name . ' Invoice';
                $invoice_input['description'] = $security_deposit_charge->description;
                $invoice_input['payment_schedule_id'] = $security_deposit_charge->id;
                $invoice_input['tenant_id'] = $security_deposit_charge->contract->tenant_id;
                $invoice_input['invoice_category_id'] = 94;
                $invoice_input['created_by'] = $user->id;
                $invoice_input['void'] = 1;
                $invoice = Invoice::create($invoice_input);

            foreach ($security_deposit_charge->payment_schedule_items as $item) {
                // return $item;
                $invoiceItemInput['invoice_id'] = $invoice->id;
                $invoiceItemInput['payment_schedule_id'] = $security_deposit_charge->id;
                $invoiceItemInput['invoice_item_category_id'] = 94;
                $invoiceItemInput['item_name'] = $item->description;
                $invoiceItemInput['quantity'] = $item->quantity;
                
                $invoiceItemInput['unit_amount'] = $item->unit_amount;
                $invoiceItemInput['subtotal'] = $item->subtotal;
                $invoiceItemInput['vat'] = $item->vat;
                $invoiceItemInput['wht'] = $item->wht;
                $invoiceItemInput['total_amount'] = $item->total_amount;
                
                $invoiceItemInput['unit_amount_tzs'] = $item->unit_amount_tzs;
                $invoiceItemInput['subtotal_tzs'] = $item->subtotal_tzs;
                $invoiceItemInput['vat_tzs'] = $item->vat_tzs;
                $invoiceItemInput['wht_tzs'] = $item->wht_tzs;
                $invoiceItemInput['total_amount_tzs'] = $item->total_amount_tzs;

                $invoiceItem = InvoiceItem::create($invoiceItemInput);
            }
            }


            if ($contract->service_charge_inclusive == 'EXCLUDE') {
                // Natai -> Separate Invoice for Service Charge                
                $ser_chrg_pay_shdl_in['contract_id'] = $contract->id;
                $ser_chrg_pay_shdl_in['description'] = 'Monthly Service Charge Term - ' . $i;
                $ser_chrg_pay_shdl_in['due_date']    = Carbon::parse($inputs['start_date'])->addMonths(($i - 1) * $contract->months)->format('Y-m-d');
                $ser_chrg_pay_shdl_in['end_date']    = Carbon::parse($inputs['end_date'])->addMonths($i * $contract->months)->subDays(1)->format('Y-m-d');

                $ser_chrg_pay_shdl = PaymentSchedule::create($ser_chrg_pay_shdl_in);

                if (isset($contract->monthly_service_charge) && ($contract->monthly_service_charge > 1)) {                    

                $req['vat_pct'] = $vat_percent;
                $req['ps_id'] = $ser_chrg_pay_shdl->id;
                $req['ppt_name'] = $propert_name;
                $req['ppt_area'] = $propert_area;
                $req['quantity'] = $contract->months;
                $req['pay_type'] = 'SERVICE CHARGE';
                $req['due_date'] = $ser_chrg_pay_shdl->due_date;
                $req['end_date'] = $ser_chrg_pay_shdl->end_date;
                $req['unit_amount'] = round($contract->monthly_service_charge, 2);
                $req['unit_amount_tzs'] = round($contract->monthly_service_charge_tzs, 2);
                $req['wht_inclusive'] = $wht_inclusive;
    
                PaymentScheduleItem::create($this->pss($req));
               
                }
            } else {
                // Mpakani & Nuki -> Same Invoice for Service Charge
                if (isset($contract->monthly_service_charge) && ($contract->monthly_service_charge > 1)) {

                    $req['vat_pct'] = $vat_percent;
                    $req['ps_id'] = $payment_schedule->id;
                    $req['ppt_name'] = $propert_name;
                    $req['ppt_area'] = $propert_area;
                    $req['quantity'] = $contract->months;
                    $req['pay_type'] = 'SERVICE CHARGE';
                    $req['due_date'] = $payment_schedule->due_date;
                    $req['end_date'] = $payment_schedule->end_date;
                    $req['unit_amount'] = round($contract->monthly_service_charge, 2);
                    $req['unit_amount_tzs'] = round($contract->monthly_service_charge_tzs, 2);
                    $req['wht_inclusive'] = $wht_inclusive;
        
                    PaymentScheduleItem::create($this->pss($req));
                }
            }

            $payment_reminder_types = PaymentReminderType::all();

            foreach ($payment_reminder_types as $prt) {
                $ps_input['payment_schedule_id']      = $payment_schedule->id;
                $ps_input['payment_reminder_type_id'] = $prt->id;
                $ps_input['run_date']                 = Carbon::parse($payment_schedule->due_date)->subDays($prt->days_before)->format('Y-m-d');
                $ps_input['status']                   = 0;
                PaymentReminder::create($ps_input);
            }

            if ($contract->service_charge_inclusive == 'EXCLUDE') {
                $ser_chrg_inv_in['name'] = $ser_chrg_pay_shdl->name . ' Invoice';
                $ser_chrg_inv_in['description'] = $ser_chrg_pay_shdl->description;
                $ser_chrg_inv_in['payment_schedule_id'] = $ser_chrg_pay_shdl->id;
                $ser_chrg_inv_in['tenant_id'] = $ser_chrg_pay_shdl->contract->tenant_id;
                $ser_chrg_inv_in['invoice_category_id'] = 95;
                $ser_chrg_inv_in['created_by'] = $user->id;
                $ser_chrg_inv_in['void'] = 1;
                $invoice = Invoice::create($ser_chrg_inv_in);

                foreach ($ser_chrg_pay_shdl->payment_schedule_items as $item) {
                    // return $item;
                    $ser_chrg_inv_itm_in['invoice_id'] = $invoice->id;
                    $ser_chrg_inv_itm_in['payment_schedule_id'] = $ser_chrg_pay_shdl->id;
                    $ser_chrg_inv_itm_in['invoice_item_category_id'] = 95;
                    $ser_chrg_inv_itm_in['item_name'] = $item->description;
                    $ser_chrg_inv_itm_in['quantity'] = $item->quantity;
                    
                    $ser_chrg_inv_itm_in['unit_amount'] = $item->unit_amount;
                    $ser_chrg_inv_itm_in['subtotal'] = $item->subtotal;
                    $ser_chrg_inv_itm_in['vat'] = $item->vat;
                    $ser_chrg_inv_itm_in['total_amount'] = $item->total_amount;
                    
                    $ser_chrg_inv_itm_in['unit_amount_tzs'] = $item->unit_amount_tzs;
                    $ser_chrg_inv_itm_in['subtotal_tzs'] = $item->subtotal_tzs;
                    $ser_chrg_inv_itm_in['vat_tzs'] = $item->vat_tzs;
                    $ser_chrg_inv_itm_in['total_amount_tzs'] = $item->total_amount_tzs;

                    
                    $ser_chrg_inv_itm_in['wht_tzs'] = $item->wht_tzs;
                    $ser_chrg_inv_itm_in['wht'] = $item->wht;

                    $ser_chrg_inv_itm = InvoiceItem::create($ser_chrg_inv_itm_in);
                }
            }

            $invoice_input['name'] = $payment_schedule->name . ' Invoice';
            $invoice_input['description'] = $payment_schedule->description;
            $invoice_input['payment_schedule_id'] = $payment_schedule->id;
            $invoice_input['tenant_id'] = $payment_schedule->contract->tenant_id;
            $invoice_input['invoice_category_id'] = 92;
            $invoice_input['created_by'] = $user->id;
            $invoice_input['void'] = 1;
            $invoice = Invoice::create($invoice_input);

            foreach ($payment_schedule->payment_schedule_items as $item) {
                // return $item;
                $invoiceItemInput['invoice_id'] = $invoice->id;
                $invoiceItemInput['payment_schedule_id'] = $payment_schedule->id;
                $invoiceItemInput['invoice_item_category_id'] = 92;
                $invoiceItemInput['item_name'] = $item->description;
                $invoiceItemInput['quantity'] = $item->quantity;
                
                $invoiceItemInput['unit_amount'] = $item->unit_amount;
                $invoiceItemInput['subtotal'] = $item->subtotal;
                $invoiceItemInput['vat'] = $item->vat;
                $invoiceItemInput['wht'] = $item->wht;
                $invoiceItemInput['total_amount'] = $item->total_amount;
                
                $invoiceItemInput['unit_amount_tzs'] = $item->unit_amount_tzs;
                $invoiceItemInput['subtotal_tzs'] = $item->subtotal_tzs;
                $invoiceItemInput['vat_tzs'] = $item->vat_tzs;
                $invoiceItemInput['wht_tzs'] = $item->wht_tzs;
                $invoiceItemInput['total_amount_tzs'] = $item->total_amount_tzs;

                $invoiceItem = InvoiceItem::create($invoiceItemInput);
            }
        }
        // }
        $data['level'] = 21;
        return redirect()->route('contract_list');
    }
    public function pdf(Request $request)
    {
        $inputs   = request()->all();
        $contract = Contract::find($inputs['contract_id']);
        $property = Property::find($contract->property_id);
        $file_name = time() . '_' . \Str::slug($contract->name);

        $abc['lease_type_id']        = $contract->lease_type_id;
        $abc['property_category_id'] = $contract->property->property_category_id;
        $template_name = 'pdf.' . $property->structure->contract_template;

        view()->share('contract', $contract);

        if ($property->structure->contract_template == 'default') {
            if ($abc['property_category_id']  == 61) {
                  if($contract->language == 'SW'){
                $template_name = 'pdf.default_appartment_tzs';
                  }else{
                     $template_name = 'pdf.default_eng_appartment_tzs';  
                  }
            } else if ($contract->contract_currency == 'TZS') {
                 if($contract->language == 'SW'){
                $template_name = 'pdf.default_office_tzs';
                 }else{
                   $template_name = 'pdf.default_eng_office_tzs';  
                 }
            } else if ($contract->contract_currency == 'USD') {
                $template_name = 'pdf.default_office_usd';
            }
        }

        $pdf = PDF::loadView($template_name, $contract);
        $headers = array(
            "Content-type" => "text/html",
            "Content-Disposition" => "attachment;Filename=" . $file_name . ".doc"
        );

        return \Response::make(view($template_name, $contract), 200, $headers);
        // return $pdf->download($file_name . '.pdf');

    }

    public function email_old(Request $request)
    {
        $inputs   = request()->all();
        $contract = Contract::find($inputs['contract_id']);
        
        
        // print_r($contract);exit();
        // $ids = explode(',', $contract->property_id); // turns "6,24" into [6,24]
        // $properties = App\Models\Property::whereIn('id', $ids)->get();
        
        //  foreach($properties as $property){
        // echo $property->name;
        //  }
        $property = Property::find($contract->property_id);
        $file_name = time() . '_' . \Str::slug($contract->name);

        $abc['lease_type_id']        = $contract->lease_type_id;
        $abc['property_category_id'] = $contract->property->property_category_id;
        $template_name = 'pdf.' . $property->structure->contract_template;


        view()->share('contract', $contract);

        if ($property->structure->contract_template == 'default') {
            if ($abc['property_category_id']  == 61) {
                if($contract->language == 'SW'){
                    $template_name = 'pdf.default_appartment_tzs';
                }else{
                    $template_name = 'pdf.default_eng_appartment_tzs';  
                }
            } else if ($contract->contract_currency == 'TZS') {
                  if($contract->language == 'SW'){
                      $template_name = 'pdf.default_office_tzs';
                  }else{
                     $template_name = 'pdf.default_eng_office_tzs';  
                  }
            } else if ($contract->contract_currency == 'USD') {
                $template_name = 'pdf.default_office_usd';
            }
        }
        $email['ps'][] = 'Hello,';
        $email['ps'][] = 'Kindly receive your attached copy of the Contract';


        // ---------------------------------------------

        $pdf = PDF::loadView($template_name, $contract)->setOptions(['defaultFont' => 'sans-serif']);

        $file_attachment = 'assets/files/'.'contract_'.time() . '_' . \Str::slug($contract->name) . '.pdf';
        $invoice['attachment'] = $file_attachment;

        // return $pdf->setPaper('A4')->download('contract_'.time() . '_' . \Str::slug($contract->name) . '.pdf');
        // 
        $pdf->save($file_attachment);

        // return $contract->tenant->email_personal;

        Mail::to($contract->tenant->email_personal)->queue(new ContractMail($email, $contract, base_path($file_attachment)));
        return back();
    }
    
    public function email(Request $request)
    {
    $inputs   = $request->all();
    $contract = Contract::findOrFail($inputs['contract_id']);

    // explode property ids into an array
    $ids = explode(',', $contract->property_id);
    $properties = Property::whereIn('id', $ids)->get();

    // 🔹 Pick the first property to determine template
    $firstProperty = $properties->first();

    $file_name = time() . '_' . \Str::slug($contract->name);

    $abc['lease_type_id']        = $contract->lease_type_id;
    $abc['property_category_id'] = $firstProperty->property_category_id ?? null;

    // Default template from property structure
    $template_name = 'pdf.' . ($firstProperty->structure->contract_template ?? 'default');

    // 🔹 Override template based on category/currency/language
    if ($firstProperty->structure->contract_template == 'default') {
        if ($abc['property_category_id'] == 61) {
            $template_name = $contract->language == 'SW'
                ? 'pdf.default_appartment_tzs'
                : 'pdf.default_eng_appartment_tzs';
        } elseif ($contract->contract_currency == 'TZS') {
            $template_name = $contract->language == 'SW'
                ? 'pdf.default_office_tzs'
                : 'pdf.default_eng_office_tzs';
        } elseif ($contract->contract_currency == 'USD') {
            $template_name = 'pdf.default_office_usd';
        }
    }

    // Share both contract and properties with the PDF view
    view()->share([
        'contract'   => $contract,
        'properties' => $properties
    ]);

    $email['ps'][] = 'Hello,';
    $email['ps'][] = 'Kindly receive your attached copy of the Contract';

    // Generate the PDF
    $pdf = PDF::loadView($template_name, [
        'contract'   => $contract,
        'properties' => $properties
    ])->setOptions(['defaultFont' => 'sans-serif']);

    $file_attachment = 'assets/files/' . 'contract_' . $file_name . '.pdf';
    $pdf->save($file_attachment);

    // Send email with PDF
    Mail::to($contract->tenant->email_personal)
        ->queue(new ContractMail($email, $contract, base_path($file_attachment)));

    return back();
}



    public function print(Request $request)
    {
        $inputs   = request()->all();
        $contract = Contract::find($inputs['contract_id']);
        $property = Property::find($contract->property_id);
        $file_name = time() . '_' . \Str::slug($contract->name);

        $abc['lease_type_id']        = $contract->lease_type_id;
        $abc['property_category_id'] = $contract->property->property_category_id;
        $template_name = 'pdf.' . $property->structure->contract_template;

        view()->share('contract', $contract);
        $pdf = PDF::loadView($template_name, $contract);
        return $pdf->stream();
    }

    public function summary(Request $request)
    {
        $inputs   = request()->all();
        $data['contract'] = Contract::find($inputs['contract_id']);
        $template_name = 'pdf.contract_summary';

        view()->share('data', $data);
        $pdf = PDF::loadView($template_name, $data);
        return $pdf->download(time() . '_' . \Str::slug($data['contract']->name) . '.pdf');
    }

    public function upload_agreement(Request $request)
    {


        $validatedData = $request->validate([
            'agreement_url' => 'required|mimes:pdf,doc,docx,odt',
        ]);

        //   return $validatedData;

        $inputs   = request()->all();
        // return $inputs ;


        $contract = Contract::find($inputs['contract_id']);

        $document_path = 'assets';
        // $documentname  = 'assets';
        $document = $request->file('agreement_url');
        if ($document) {
            $documentname  = time() . '_' . \Str::random(10) . '.' . $document->getClientOriginalExtension();
            $document_path = 'assets/docs/agreements/' . $documentname;
            $document->move('assets/docs/agreements/', $documentname);
        }
        $contract->agreement_url = $document_path;
        $contract->save();
        return back();
    }

    public function approve(Request $request)
    {
        $inputs                = request()->all();
        $contract              = Contract::find($inputs['contract_id']);
        $user                  = \Auth::user();
        $contract->status = 1;
        $contract->approved_by = $user->id;
        $contract->approved_at = Carbon::now();
        $contract->save();

        // Get Payment Schedules
        $schedules = PaymentSchedule::where('contract_id', $contract->id)->pluck('id')->toArray();
        DB::table('invoices')->whereIn('payment_schedule_id', $schedules)->update(['void' => 0]);

        // Unvoid Invoices
        $notification_input['title']                = 'Contract Approved';
        $notification_input['text']                 = 'Contract ' . $contract->name . ' has been approved successfully';
        $notification_input['notification_type_id'] = 90;
        $notification_input['status']               = 1;
        $notification_input['item_id']              = $contract->id;

        Notification::create($notification_input);

        return back();
    }

    public function verify(Request $request)
    {
        $inputs                = request()->all();
        $contract              = Contract::find($inputs['contract_id']);
        $user                  = \Auth::user();
        $contract->verified_by = $user->id;
        $contract->verified_at = Carbon::now();
        $contract->save();

        $notification_input['title']                = 'Contract Verified';
        $notification_input['text']                 = 'Contract ' . $contract->name . ' has been verified successfully';
        $notification_input['notification_type_id'] = 88;
        $notification_input['status']               = 1;
        $notification_input['item_id']              = $contract->id;

        Notification::create($notification_input);
        return back();
    }

    public function update(Request $request)
    {
        $inputs   = request()->all();
        $contract = Contract::find($inputs['contract_id']);
        $user                 = \Auth::user();
        $inputs['status'] = 0;
        // $inputs['terms'] = 12*$inputs['years']/$inputs['months'];
        $inputs['term_amount'] =  round($inputs['term_amount'], 2);
        $inputs['total_amount'] =  round($inputs['total_amount'], 2);
        $inputs['created_by'] = $user->id;
        $inputs['start_date'] = Carbon::parse($inputs['start_date'])->format('Y-m-d');
        $inputs['end_date']   = Carbon::parse($inputs['end_date'])->format('Y-m-d');        
        
        
        if ($inputs['property_currency'] == 'TZS') {
            $inputs['term_amount_tzs'] =  round($inputs['term_amount'], 2);
            $inputs['total_amount_tzs'] =  round($inputs['total_amount'], 2);
            $inputs['term_amount'] =  round($inputs['term_amount'] / $inputs['usd_ex_rate'], 2);
            $inputs['total_amount'] =  round($inputs['total_amount'] / $inputs['usd_ex_rate'], 2);
        } else {
            $inputs['term_amount_tzs'] =  round($inputs['term_amount'] * $inputs['usd_ex_rate'], 2);
            $inputs['total_amount_tzs'] =  round($inputs['total_amount'] * $inputs['usd_ex_rate'], 2);
            $inputs['term_amount'] =  round($inputs['term_amount'], 2);
            $inputs['total_amount'] =  round($inputs['total_amount'], 2);
        }

        if ($inputs['sd_currency'] == 'TZS') {
            $inputs['security_deposit_tzs'] =  round($inputs['security_deposit'], 2);
            $inputs['security_deposit'] =  round($inputs['security_deposit'] / $inputs['usd_ex_rate'], 2);
        } else {
            $inputs['security_deposit_tzs'] =  round($inputs['security_deposit'] * $inputs['usd_ex_rate'], 2);
            $inputs['security_deposit'] =  round($inputs['security_deposit'], 2);
        }

        if ($inputs['sc_currency'] == 'TZS') {
            $inputs['monthly_service_charge_tzs'] =  round($inputs['monthly_service_charge'], 2);
            $inputs['monthly_service_charge'] =  round($inputs['monthly_service_charge'] / $inputs['usd_ex_rate'], 2);
        } else {
            $inputs['monthly_service_charge_tzs'] =  round($inputs['monthly_service_charge'] * $inputs['usd_ex_rate'], 2);
            $inputs['monthly_service_charge'] =  round($inputs['monthly_service_charge'], 2);
        }


        $contract->update($inputs);
        $property = $contract->property;

        $structure_template = $contract->property->structure->contract_template;
        $vat_percent = $contract->vat == 'EXCLUDE' ? 0 : 0.18;
        $wht_inclusive = $contract->wht_inclusive;

        \DB::table('invoice_items')
            ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoice_items.payment_schedule_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
            ->where('contracts.id', $contract->id)->delete();


        // Delete Invoices
        $contract->invoices()->delete();

        // Delete Paymentr Schedule Items
        foreach ($contract->payment_schedules as $inv) {
            $inv->payment_schedule_items()->delete();
        }

        // Delete Paymentr Schedule Items
        foreach ($contract->payment_schedules as $inv) {
            $inv->payment_reminders()->delete();
        }

        // Delete Payment_schedules
        $contract->payment_schedules()->delete();


        // $payment_schedule = PaymentSchedule::create($payment_schedule_input);
        // $unit_amount = round($contract->term_amount / $contract->months,2);

        // $payment_schedule_item_input['payment_schedule_id'] = $payment_schedule->id;
        // $payment_schedule_item_input['description']         = $property->name.', '.$property->area.' SQ MT, RENT: ' . Carbon::parse($payment_schedule->due_date)->format('d-M-Y').' - '.Carbon::parse($payment_schedule->end_date)->format('d-M-Y');
        // $payment_schedule_item_input['quantity']            = $contract->months;
        // $payment_schedule_item_input['unit_amount']         = $unit_amount;
        // $payment_schedule_item_input['subtotal']        = round($unit_amount*$contract->months,2);
        // $payment_schedule_item_input['vat']         = round($contract->term_amount*$vat_percent,2);
        // $payment_schedule_item_input['total_amount']        = round($contract->term_amount*(1+$vat_percent),2);

        for ($i = 1; $i <= $contract->terms; $i++) {
            $payment_schedule_input['contract_id'] = $contract->id;
            $payment_schedule_input['description'] = $contract->name . ' Term - ' . $i;
            $payment_schedule_input['due_date']    = Carbon::parse($inputs['start_date'])->addMonths(($i - 1) * $contract->months)->format('Y-m-d');
            $payment_schedule_input['end_date']    = Carbon::parse($inputs['end_date'])->addMonths($i * $contract->months)->subDays(1)->format('Y-m-d');

            $payment_schedule = PaymentSchedule::create($payment_schedule_input);

            $req['vat_pct'] = $vat_percent;
            $req['ps_id'] = $payment_schedule->id;
            $req['ppt_name'] = $property->name;
            $req['ppt_area'] = $property->area;
            $req['quantity'] = $contract->months;
            $req['pay_type'] = 'RENT';
            $req['due_date'] = $payment_schedule->due_date;
            $req['end_date'] = $payment_schedule->end_date;
            $req['unit_amount'] = $contract->term_amount/$contract->months;
            $req['unit_amount_tzs'] = $contract->term_amount_tzs/$contract->months;
            $req['wht_inclusive'] = $wht_inclusive;

            
        //    return $this->pss($req);

            PaymentScheduleItem::create($this->pss($req));



            if ($i == 1) {
                
                $req['vat_pct'] = 0;
                $req['ps_id'] = $payment_schedule->id;
                $req['ppt_name'] = $property->name;
                $req['ppt_area'] = $property->area;
                $req['quantity'] = 1;
                $req['pay_type'] = 'SECURITY DEPOSIT';
                $req['due_date'] = $payment_schedule->due_date;
                $req['end_date'] = $payment_schedule->end_date;
                $req['unit_amount'] = $contract->security_deposit;
                $req['unit_amount_tzs'] = $contract->security_deposit_tzs;
                $req['wht_inclusive'] = $wht_inclusive;

                PaymentScheduleItem::create($this->pss($req));


                // $sub_total = round($contract->security_deposit, 2);
                // $vat     = 0;

                // $sec_dep_item_input['payment_schedule_id'] = $payment_schedule->id;
                // $sec_dep_item_input['description']         = $property->name . ', ' . $property->area . ' SQ MT, SECURITY DEPOSIT: ' . Carbon::parse($payment_schedule->due_date)->format('d-M-Y') . ' - ' . Carbon::parse($payment_schedule->end_date)->format('d-M-Y');
                // $sec_dep_item_input['quantity']            = 1;
                // $sec_dep_item_input['unit_amount']         = round($contract->security_deposit, 2);
                // $sec_dep_item_input['vat']         = $vat;
                // $sec_dep_item_input['subtotal']        =  $sub_total;
                // $sec_dep_item_input['total_amount']        = round($vat + $sub_total, 2);

                // PaymentScheduleItem::create($sec_dep_item_input);
            }


            if ($contract->service_charge_inclusive == 'EXCLUDE') {
                // Natai -> Separate Invoice for Service Charge                
                $ser_chrg_pay_shdl_in['contract_id'] = $contract->id;
                $ser_chrg_pay_shdl_in['description'] = 'Monthly Service Charge Term - ' . $i;
                $ser_chrg_pay_shdl_in['due_date']    = Carbon::parse($inputs['start_date'])->addMonths(($i - 1) * $contract->months)->format('Y-m-d');
                $ser_chrg_pay_shdl_in['end_date']    = Carbon::parse($inputs['start_date'])->addMonths($i * $contract->months)->subDays(1)->format('Y-m-d');

                $ser_chrg_pay_shdl = PaymentSchedule::create($ser_chrg_pay_shdl_in);


                if (isset($contract->monthly_service_charge) && ($contract->monthly_service_charge > 1)) {

                    $req['vat_pct'] = $vat_percent;
                    $req['ps_id'] = $ser_chrg_pay_shdl->id;
                    $req['ppt_name'] = $property->name;
                    $req['ppt_area'] = $property->area;
                    $req['quantity'] = $contract->months;
                    $req['pay_type'] = 'SERVICE CHARGE';
                    $req['due_date'] = $ser_chrg_pay_shdl->due_date;
                    $req['end_date'] = $ser_chrg_pay_shdl->end_date;
                    $req['unit_amount'] = round($contract->monthly_service_charge, 2);
                    $req['unit_amount_tzs'] = round($contract->monthly_service_charge_tzs, 2);
                    $req['wht_inclusive'] = $wht_inclusive;

        
                    PaymentScheduleItem::create($this->pss($req));

                    // $sub_total = round($contract->monthly_service_charge * $contract->months, 2);
                    // $vat     = round($contract->monthly_service_charge * $contract->months * $vat_percent, 2);

                    // $ser_chrg_pay_shdl_itm_in['payment_schedule_id'] = $ser_chrg_pay_shdl->id;
                    // $ser_chrg_pay_shdl_itm_in['description']         = $property->name . ', ' . $property->area . ' SQ MT, SERVICE CHARGE: ' . Carbon::parse($payment_schedule->due_date)->format('d-M-Y') . ' - ' . Carbon::parse($payment_schedule->end_date)->format('d-M-Y');
                    // $ser_chrg_pay_shdl_itm_in['quantity']            = $contract->months;
                    // $ser_chrg_pay_shdl_itm_in['unit_amount']         = round($contract->monthly_service_charge, 2);
                    // $ser_chrg_pay_shdl_itm_in['vat']         = $vat;
                    // $ser_chrg_pay_shdl_itm_in['subtotal']        = $sub_total;
                    // $ser_chrg_pay_shdl_itm_in['total_amount']        = round($vat + $sub_total, 2);

                    // PaymentScheduleItem::create($ser_chrg_pay_shdl_itm_in);
                }
            } else {
                // Mpakani & Nuki -> Same Invoice for Service Charge
                if (isset($contract->monthly_service_charge) && ($contract->monthly_service_charge > 1)) {

                    $req['vat_pct'] = $vat_percent;
                    $req['ps_id'] = $payment_schedule->id;
                    $req['ppt_name'] = $property->name;
                    $req['ppt_area'] = $property->area;
                    $req['quantity'] = $contract->months;
                    $req['pay_type'] = 'SERVICE CHARGE';
                    $req['due_date'] = $payment_schedule->due_date;
                    $req['end_date'] = $payment_schedule->end_date;
                    $req['unit_amount'] = round($contract->monthly_service_charge, 2);
                    $req['unit_amount_tzs'] = round($contract->monthly_service_charge_tzs, 2);
                    $req['wht_inclusive'] = $wht_inclusive;
        
                    PaymentScheduleItem::create($this->pss($req));

                    // $sub_total = round($contract->monthly_service_charge * $contract->months, 2);
                    // $vat     = round($contract->monthly_service_charge * $contract->months * $vat_percent, 2);

                    // $payment_schedule_item_input['payment_schedule_id'] = $payment_schedule->id;
                    // $payment_schedule_item_input['description']         = $property->name . ', ' . $property->area . ' SQ MT, SERVICE CHARGE: ' . Carbon::parse($payment_schedule->due_date)->format('d-M-Y') . ' - ' . Carbon::parse($payment_schedule->end_date)->format('d-M-Y');
                    // $payment_schedule_item_input['quantity']            = $contract->months;
                    // $payment_schedule_item_input['unit_amount']         = round($contract->monthly_service_charge, 2);
                    // $payment_schedule_item_input['vat']                 = $vat;
                    // $payment_schedule_item_input['subtotal']            = $sub_total;
                    // $payment_schedule_item_input['total_amount']        = round($vat + $sub_total, 2);

                    // PaymentScheduleItem::create($payment_schedule_item_input);
                }
            }


            $payment_reminder_types = PaymentReminderType::all();

            foreach ($payment_reminder_types as $prt) {
                $ps_input['payment_schedule_id']      = $payment_schedule->id;
                $ps_input['payment_reminder_type_id'] = $prt->id;
                $ps_input['run_date']                 = Carbon::parse($payment_schedule->due_date)->subDays($prt->days_before)->format('Y-m-d');
                $ps_input['status']                   = 0;
                PaymentReminder::create($ps_input);
            }



            if ($contract->service_charge_inclusive == 'EXCLUDE') {

                $ser_chrg_inv_in['name'] = $ser_chrg_pay_shdl->name . ' Invoice';
                $ser_chrg_inv_in['description'] = $ser_chrg_pay_shdl->description;
                $ser_chrg_inv_in['payment_schedule_id'] = $ser_chrg_pay_shdl->id;
                $ser_chrg_inv_in['tenant_id'] = $ser_chrg_pay_shdl->contract->tenant_id;
                $ser_chrg_inv_in['invoice_category_id'] = 95;
                $ser_chrg_inv_in['created_by'] = $user->id;
                $ser_chrg_inv_in['void'] = 1;
                $invoice = Invoice::create($ser_chrg_inv_in);

                foreach ($ser_chrg_pay_shdl->payment_schedule_items as $item) {
                    // return $item;
                    $ser_chrg_inv_itm_in['invoice_id'] = $invoice->id;
                    $ser_chrg_inv_itm_in['payment_schedule_id'] = $ser_chrg_pay_shdl->id;
                    $ser_chrg_inv_itm_in['invoice_item_category_id'] = 95;
                    $ser_chrg_inv_itm_in['item_name'] = $item->description;
                    $ser_chrg_inv_itm_in['quantity'] = $item->quantity;
                    $ser_chrg_inv_itm_in['unit_amount'] = $item->unit_amount;
                    $ser_chrg_inv_itm_in['subtotal'] = $item->subtotal;
                    $ser_chrg_inv_itm_in['vat'] = $item->vat;
                    $ser_chrg_inv_itm_in['total_amount'] = $item->total_amount;
                    $ser_chrg_inv_itm_in['wht_tzs'] = $item->wht_tzs;
                    $ser_chrg_inv_itm_in['wht'] = $item->wht;

                    $ser_chrg_inv_itm_in['unit_amount_tzs'] = $item->unit_amount_tzs;
                    $ser_chrg_inv_itm_in['subtotal_tzs'] = $item->subtotal_tzs;
                    $ser_chrg_inv_itm_in['vat_tzs'] = $item->vat_tzs;
                    $ser_chrg_inv_itm_in['total_amount_tzs'] = $item->total_amount_tzs;
                    $ser_chrg_inv_itm = InvoiceItem::create($ser_chrg_inv_itm_in);
                }
            }


            $invoice_input['name'] = $payment_schedule->name . ' Invoice';
            $invoice_input['description'] = $payment_schedule->description;
            $invoice_input['payment_schedule_id'] = $payment_schedule->id;
            $invoice_input['tenant_id'] = $payment_schedule->contract->tenant_id;
            $invoice_input['invoice_category_id'] = 92;
            $invoice_input['created_by'] = $user->id;
            $invoice = Invoice::create($invoice_input);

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
                $invoiceItemInput['unit_amount_tzs'] = $item->unit_amount_tzs;
                $invoiceItemInput['subtotal_tzs'] = $item->subtotal_tzs;
                $invoiceItemInput['vat_tzs'] = $item->vat_tzs;
                $invoiceItemInput['total_amount_tzs'] = $item->total_amount_tzs;
                $invoiceItemInput['wht_tzs'] = $item->wht_tzs;
                $invoiceItemInput['wht'] = $item->wht;
                $invoiceItem = InvoiceItem::create($invoiceItemInput);

                //print_r($invoiceItemInput);
            }
        }
        $data['level'] = 21;
        return redirect()->route('contract_list');
    }

    public function clone(Request $request)
    {
        
      
        $inputs = request()->all();
        $user = \Auth::user();

        $inputs['term_amount'] =  round($inputs['term_amount'], 2);
        $inputs['total_amount'] =  round($inputs['total_amount'], 2);
         $inputs['terms'] = 12 * $inputs['terms'] / $inputs['months'];

        $inputs['status'] = 0;
        $inputs['created_by'] = $user->id;
        $inputs['start_date'] = Carbon::parse($inputs['start_date'])->format('Y-m-d');
        $inputs['end_date']   = Carbon::parse($inputs['end_date'])->format('Y-m-d');
        
        $structures = $inputs['structures'];

        if (is_array($structures)) {
            // Flatten nested arrays
            $structuresFlat = array_map(function ($item) {
                return is_array($item) ? reset($item) : $item;
            }, $structures);
        
            $structuresString = implode(',', $structuresFlat);
        } else {
            $structuresString = $structures;
        }
        
     

        $inputs['property_currency'] = 'TZS';

        if ($inputs['property_currency'] == 'TZS') {
            $inputs['term_amount_tzs'] =  round($inputs['term_amount'], 2);
            $inputs['total_amount_tzs'] =  round($inputs['total_amount'], 2);
            $inputs['term_amount'] =  round($inputs['term_amount'] / $inputs['usd_ex_rate'], 2);
            $inputs['total_amount'] =  round($inputs['total_amount'] / $inputs['usd_ex_rate'], 2);
        } else {
            $inputs['term_amount_tzs'] =  round($inputs['term_amount'] * $inputs['usd_ex_rate'], 2);
            $inputs['total_amount_tzs'] =  round($inputs['total_amount'] * $inputs['usd_ex_rate'], 2);
            $inputs['term_amount'] =  round($inputs['term_amount'], 2);
            $inputs['total_amount'] =  round($inputs['total_amount'], 2);
        }

        if ($inputs['sc_currency'] == 'TZS') {
            $inputs['monthly_service_charge_tzs'] =  round($inputs['monthly_service_charge'], 2);
            $inputs['monthly_service_charge'] =  round($inputs['monthly_service_charge'] / $inputs['usd_ex_rate'], 2);
        } else {
            $inputs['monthly_service_charge_tzs'] =  round($inputs['monthly_service_charge'] * $inputs['usd_ex_rate'], 2);
            $inputs['monthly_service_charge'] =  round($inputs['monthly_service_charge'], 2);
        }
        
        $inputs['property_id'] =  $structuresString;

        $contract = Contract::create($inputs);
        // $property = $contract->property;
        
        $properties = $inputs['structures'];
        $propert_name = "";
        $propert_area = "";
        
        foreach ($properties as $prop) {
            // Handle nested arrays like [0 => 17]
            $propertyId = is_array($prop) ? reset($prop) : $prop;
        
            $property_data = Property::find($propertyId);
        
            $data['contract_id'] = $contract->id;
            $data['property_id'] = $propertyId;
            $data['term_amount'] = $property_data->rent_price * $inputs['months'];
            $data['term_amount_tzs'] = $property_data->rent_price_tzs * $inputs['months'];
            $data['total_amount'] = $property_data->rent_price * $inputs['terms'] * 12;
            $data['total_amount_tzs'] = $property_data->rent_price_tzs * $inputs['terms'] * 12;
            $data['monthly_service_charge'] = $property_data->rent_price / 5;
            $data['monthly_service_charge_tzs'] = $property_data->rent_price_tzs / 5;
            $data['security_deposit'] = $property_data->rent_price;
            $data['security_deposit_tzs'] = $property_data->rent_price_tzs;
        
            ContractProperty::create($data);
        
            $propert_name .= '-' . $property_data->name;
            $propert_area .= '-' . $property_data->area;
        }

        
      
        $structure_template = 'default';
        $vat_percent = $contract->vat == 'EXCLUDE' ? 0 : 0.18;
        $wht_inclusive = $contract->wht_inclusive;


        for ($i = 1; $i <= $contract->terms; $i++) {
            $payment_schedule_input['contract_id'] = $contract->id;
            $payment_schedule_input['description'] = $contract->name . ' Term - ' . $i;
            $payment_schedule_input['due_date']    = Carbon::parse($inputs['start_date'])->addMonths(($i - 1) * $contract->months)->format('Y-m-d');
            $payment_schedule_input['end_date']    = Carbon::parse($inputs['end_date'])->addMonths($i * $contract->months)->subDays(1)->format('Y-m-d');

            $payment_schedule = PaymentSchedule::create($payment_schedule_input);

            $req['vat_pct'] = $vat_percent;
            $req['ps_id'] = $payment_schedule->id;
            $req['ppt_name'] = @$propert_name;
            $req['ppt_area'] = @$propert_area;
            // $req['ppt_name'] = $property->name;
            // $req['ppt_area'] = $property->area;
            $req['quantity'] = $contract->months;
            $req['pay_type'] = 'RENT';
            $req['due_date'] = $payment_schedule->due_date;
            $req['end_date'] = $payment_schedule->end_date;
            $req['unit_amount'] = $contract->term_amount/$contract->months;
            $req['unit_amount_tzs'] = $contract->term_amount_tzs/$contract->months;
            $req['wht_inclusive'] = $wht_inclusive;

            
            PaymentScheduleItem::create($this->pss($req));


            if ($contract->service_charge_inclusive == 'EXCLUDE') {
                $ser_chrg_pay_shdl_in['contract_id'] = $contract->id;
                $ser_chrg_pay_shdl_in['description'] = 'Monthly Service Charge Term - ' . $i;
                $ser_chrg_pay_shdl_in['due_date']    = Carbon::parse($inputs['start_date'])->addMonths(($i - 1) * $contract->months)->format('Y-m-d');
                $ser_chrg_pay_shdl_in['end_date']    = Carbon::parse($inputs['start_date'])->addMonths($i * $contract->months)->subDays(1)->format('Y-m-d');

                $ser_chrg_pay_shdl = PaymentSchedule::create($ser_chrg_pay_shdl_in);


                if (isset($contract->monthly_service_charge) && ($contract->monthly_service_charge > 1)) {

                    $req['vat_pct'] = $vat_percent;
                    $req['ps_id'] = $ser_chrg_pay_shdl->id;
                    $req['ppt_name'] = $propert_name;
                    $req['ppt_area'] = $propert_area;
                    // $req['ppt_name'] = $property->name;
                    // $req['ppt_area'] = $property->area;
                    $req['quantity'] = $contract->months;
                    $req['pay_type'] = 'SERVICE CHARGE';
                    $req['due_date'] = $ser_chrg_pay_shdl->due_date;
                    $req['end_date'] = $ser_chrg_pay_shdl->end_date;
                    $req['unit_amount'] = round($contract->monthly_service_charge, 2);
                    $req['unit_amount_tzs'] = round($contract->monthly_service_charge_tzs, 2);
                    $req['wht_inclusive'] = $wht_inclusive;

        
                    PaymentScheduleItem::create($this->pss($req));
       
                }
            } else {
                // Mpakani & Nuki -> Same Invoice for Service Charge
                if (isset($contract->monthly_service_charge) && ($contract->monthly_service_charge > 1)) {

                    $req['vat_pct'] = $vat_percent;
                    $req['ps_id'] = $payment_schedule->id;
                    $req['ppt_name'] = $propert_name;
                    $req['ppt_area'] = $propert_area;
                    // $req['ppt_name'] = $property->name;
                    // $req['ppt_area'] = $property->area;
                    $req['quantity'] = $contract->months;
                    $req['pay_type'] = 'SERVICE CHARGE';
                    $req['due_date'] = $payment_schedule->due_date;
                    $req['end_date'] = $payment_schedule->end_date;
                    $req['unit_amount'] = round($contract->monthly_service_charge, 2);
                    $req['unit_amount_tzs'] = round($contract->monthly_service_charge_tzs, 2);
                    $req['wht_inclusive'] = $wht_inclusive;
        
                    PaymentScheduleItem::create($this->pss($req));
                   
                }
            }


            $payment_reminder_types = PaymentReminderType::all();

            foreach ($payment_reminder_types as $prt) {
                $ps_input['payment_schedule_id']      = $payment_schedule->id;
                $ps_input['payment_reminder_type_id'] = $prt->id;
                $ps_input['run_date']                 = Carbon::parse($payment_schedule->due_date)->subDays($prt->days_before)->format('Y-m-d');
                $ps_input['status']                   = 0;
                PaymentReminder::create($ps_input);
            }


            if ($contract->service_charge_inclusive == 'EXCLUDE') {

                $ser_chrg_inv_in['name'] = $ser_chrg_pay_shdl->name . ' Invoice';
                $ser_chrg_inv_in['description'] = $ser_chrg_pay_shdl->description;
                $ser_chrg_inv_in['payment_schedule_id'] = $ser_chrg_pay_shdl->id;
                $ser_chrg_inv_in['tenant_id'] = $ser_chrg_pay_shdl->contract->tenant_id;
                $ser_chrg_inv_in['invoice_category_id'] = 95;
                $ser_chrg_inv_in['created_by'] = $user->id;
                $ser_chrg_inv_in['void'] = 1;
                $invoice = Invoice::create($ser_chrg_inv_in);

                foreach ($ser_chrg_pay_shdl->payment_schedule_items as $item) {
                    // return $item;
                    $ser_chrg_inv_itm_in['invoice_id'] = $invoice->id;
                    $ser_chrg_inv_itm_in['payment_schedule_id'] = $ser_chrg_pay_shdl->id;
                    $ser_chrg_inv_itm_in['invoice_item_category_id'] = 95;
                    $ser_chrg_inv_itm_in['item_name'] = $item->description;
                    $ser_chrg_inv_itm_in['quantity'] = $item->quantity;
                    $ser_chrg_inv_itm_in['unit_amount'] = $item->unit_amount;
                    $ser_chrg_inv_itm_in['subtotal'] = $item->subtotal;
                    $ser_chrg_inv_itm_in['vat'] = $item->vat;
                    $ser_chrg_inv_itm_in['total_amount'] = $item->total_amount;
                    $ser_chrg_inv_itm_in['wht_tzs'] = $item->wht_tzs;
                    $ser_chrg_inv_itm_in['wht'] = $item->wht;

                    $ser_chrg_inv_itm_in['unit_amount_tzs'] = $item->unit_amount_tzs;
                    $ser_chrg_inv_itm_in['subtotal_tzs'] = $item->subtotal_tzs;
                    $ser_chrg_inv_itm_in['vat_tzs'] = $item->vat_tzs;
                    $ser_chrg_inv_itm_in['total_amount_tzs'] = $item->total_amount_tzs;
                    $ser_chrg_inv_itm = InvoiceItem::create($ser_chrg_inv_itm_in);
                }
            }


            $invoice_input['name'] = $payment_schedule->name . ' Invoice';
            $invoice_input['description'] = $payment_schedule->description;
            $invoice_input['payment_schedule_id'] = $payment_schedule->id;
            $invoice_input['tenant_id'] = $payment_schedule->contract->tenant_id;
            $invoice_input['invoice_category_id'] = 92;
            $invoice_input['created_by'] = $user->id;
            $invoice = Invoice::create($invoice_input);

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
                $invoiceItemInput['unit_amount_tzs'] = $item->unit_amount_tzs;
                $invoiceItemInput['subtotal_tzs'] = $item->subtotal_tzs;
                $invoiceItemInput['vat_tzs'] = $item->vat_tzs;
                $invoiceItemInput['total_amount_tzs'] = $item->total_amount_tzs;
                $invoiceItemInput['wht_tzs'] = $item->wht_tzs;
                $invoiceItemInput['wht'] = $item->wht;
                $invoiceItem = InvoiceItem::create($invoiceItemInput);

            }
        }
        $data['level'] = 21;
        return redirect()->route('contract_list');
    }

    
    
    
     public function clone_old(Request $request)
    {
        
        //  dd($request->all()); 
        
         
        // $validated = $request->validate([
        //     'name' => 'required|unique:contracts|max:255'
        // ]);
        $inputs = request()->all();
        
     //  print_r($inputs); exit();
       
        
       
        // return $inputs;
        $user                 = \Auth::user();
        // $inputs['terms'] = 12 * $inputs['years'] / $inputs['months'];
        
        $inputs['term_amount'] =  round($inputs['term_amount'], 2);
        $inputs['total_amount'] =  round($inputs['total_amount'], 2);

        $inputs['status'] = 0;
        $inputs['created_by'] = $user->id;
        $inputs['start_date'] = Carbon::parse($inputs['start_date'])->format('Y-m-d');
        $inputs['end_date']   = Carbon::parse($inputs['end_date'])->format('Y-m-d');

        // $inputs['selling_price_tzs'] = round($inputs['selling_price']*$exchange_rate, -3);
        // $inputs['rent_price'] = round($inputs['rent_price']/$exchange_rate,0);

        if ($inputs['property_currency'] == 'TZS') {
            $inputs['term_amount_tzs'] =  round($inputs['term_amount'], 2);
            $inputs['total_amount_tzs'] =  round($inputs['total_amount'], 2);
            $inputs['term_amount'] =  round($inputs['term_amount'] / $inputs['usd_ex_rate'], 2);
            $inputs['total_amount'] =  round($inputs['total_amount'] / $inputs['usd_ex_rate'], 2);
        } else {
            $inputs['term_amount_tzs'] =  round($inputs['term_amount'] * $inputs['usd_ex_rate'], 2);
            $inputs['total_amount_tzs'] =  round($inputs['total_amount'] * $inputs['usd_ex_rate'], 2);
            $inputs['term_amount'] =  round($inputs['term_amount'], 2);
            $inputs['total_amount'] =  round($inputs['total_amount'], 2);
        }

        if ($inputs['sc_currency'] == 'TZS') {
            $inputs['monthly_service_charge_tzs'] =  round($inputs['monthly_service_charge'], 2);
            $inputs['monthly_service_charge'] =  round($inputs['monthly_service_charge'] / $inputs['usd_ex_rate'], 2);
        } else {
            $inputs['monthly_service_charge_tzs'] =  round($inputs['monthly_service_charge'] * $inputs['usd_ex_rate'], 2);
            $inputs['monthly_service_charge'] =  round($inputs['monthly_service_charge'], 2);
        }

        

        // return $inputs;
        $contract = Contract::create($inputs);
        $property = $contract->property;
        
       

        // $structure_template = $contract->property->structure->contract_template;
        $vat_percent = $contract->vat == 'EXCLUDE' ? 0 : 0.18;
        $wht_inclusive = $contract->wht_inclusive;


        for ($i = 1; $i <= $contract->terms; $i++) {
            $payment_schedule_input['contract_id'] = $contract->id;
            $payment_schedule_input['description'] = $contract->name . ' Term - ' . $i;
            $payment_schedule_input['due_date']    = Carbon::parse($inputs['start_date'])->addMonths(($i - 1) * $contract->months)->format('Y-m-d');
            $payment_schedule_input['end_date']    = Carbon::parse($inputs['end_date'])->addMonths($i * $contract->months)->subDays(1)->format('Y-m-d');

            $payment_schedule = PaymentSchedule::create($payment_schedule_input);

            $req['vat_pct'] = $vat_percent;
            $req['ps_id'] = $payment_schedule->id;
            $req['ppt_name'] = $property->name;
            $req['ppt_area'] = $property->area;
            $req['quantity'] = $contract->months;
            $req['pay_type'] = 'RENT';
            $req['due_date'] = $payment_schedule->due_date;
            $req['end_date'] = $payment_schedule->end_date;
            $req['unit_amount'] = $contract->term_amount/$contract->months;
            $req['unit_amount_tzs'] = $contract->term_amount_tzs/$contract->months;
            $req['wht_inclusive'] = $wht_inclusive;

            
        //    return $this->pss($req);

            PaymentScheduleItem::create($this->pss($req));


            if ($contract->service_charge_inclusive == 'EXCLUDE') {
                // Natai -> Separate Invoice for Service Charge                
                $ser_chrg_pay_shdl_in['contract_id'] = $contract->id;
                $ser_chrg_pay_shdl_in['description'] = 'Monthly Service Charge Term - ' . $i;
                $ser_chrg_pay_shdl_in['due_date']    = Carbon::parse($inputs['start_date'])->addMonths(($i - 1) * $contract->months)->format('Y-m-d');
                $ser_chrg_pay_shdl_in['end_date']    = Carbon::parse($inputs['start_date'])->addMonths($i * $contract->months)->subDays(1)->format('Y-m-d');

                $ser_chrg_pay_shdl = PaymentSchedule::create($ser_chrg_pay_shdl_in);


                if (isset($contract->monthly_service_charge) && ($contract->monthly_service_charge > 1)) {

                    $req['vat_pct'] = $vat_percent;
                    $req['ps_id'] = $ser_chrg_pay_shdl->id;
                    $req['ppt_name'] = $property->name;
                    $req['ppt_area'] = $property->area;
                    $req['quantity'] = $contract->months;
                    $req['pay_type'] = 'SERVICE CHARGE';
                    $req['due_date'] = $ser_chrg_pay_shdl->due_date;
                    $req['end_date'] = $ser_chrg_pay_shdl->end_date;
                    $req['unit_amount'] = round($contract->monthly_service_charge, 2);
                    $req['unit_amount_tzs'] = round($contract->monthly_service_charge_tzs, 2);
                    $req['wht_inclusive'] = $wht_inclusive;

        
                    PaymentScheduleItem::create($this->pss($req));

                    // $sub_total = round($contract->monthly_service_charge * $contract->months, 2);
                    // $vat     = round($contract->monthly_service_charge * $contract->months * $vat_percent, 2);

                    // $ser_chrg_pay_shdl_itm_in['payment_schedule_id'] = $ser_chrg_pay_shdl->id;
                    // $ser_chrg_pay_shdl_itm_in['description']         = $property->name . ', ' . $property->area . ' SQ MT, SERVICE CHARGE: ' . Carbon::parse($payment_schedule->due_date)->format('d-M-Y') . ' - ' . Carbon::parse($payment_schedule->end_date)->format('d-M-Y');
                    // $ser_chrg_pay_shdl_itm_in['quantity']            = $contract->months;
                    // $ser_chrg_pay_shdl_itm_in['unit_amount']         = round($contract->monthly_service_charge, 2);
                    // $ser_chrg_pay_shdl_itm_in['vat']         = $vat;
                    // $ser_chrg_pay_shdl_itm_in['subtotal']        = $sub_total;
                    // $ser_chrg_pay_shdl_itm_in['total_amount']        = round($vat + $sub_total, 2);

                    // PaymentScheduleItem::create($ser_chrg_pay_shdl_itm_in);
                }
            } else {
                // Mpakani & Nuki -> Same Invoice for Service Charge
                if (isset($contract->monthly_service_charge) && ($contract->monthly_service_charge > 1)) {

                    $req['vat_pct'] = $vat_percent;
                    $req['ps_id'] = $payment_schedule->id;
                    $req['ppt_name'] = $property->name;
                    $req['ppt_area'] = $property->area;
                    $req['quantity'] = $contract->months;
                    $req['pay_type'] = 'SERVICE CHARGE';
                    $req['due_date'] = $payment_schedule->due_date;
                    $req['end_date'] = $payment_schedule->end_date;
                    $req['unit_amount'] = round($contract->monthly_service_charge, 2);
                    $req['unit_amount_tzs'] = round($contract->monthly_service_charge_tzs, 2);
                    $req['wht_inclusive'] = $wht_inclusive;
        
                    PaymentScheduleItem::create($this->pss($req));

                    // $sub_total = round($contract->monthly_service_charge * $contract->months, 2);
                    // $vat     = round($contract->monthly_service_charge * $contract->months * $vat_percent, 2);

                    // $payment_schedule_item_input['payment_schedule_id'] = $payment_schedule->id;
                    // $payment_schedule_item_input['description']         = $property->name . ', ' . $property->area . ' SQ MT, SERVICE CHARGE: ' . Carbon::parse($payment_schedule->due_date)->format('d-M-Y') . ' - ' . Carbon::parse($payment_schedule->end_date)->format('d-M-Y');
                    // $payment_schedule_item_input['quantity']            = $contract->months;
                    // $payment_schedule_item_input['unit_amount']         = round($contract->monthly_service_charge, 2);
                    // $payment_schedule_item_input['vat']                 = $vat;
                    // $payment_schedule_item_input['subtotal']            = $sub_total;
                    // $payment_schedule_item_input['total_amount']        = round($vat + $sub_total, 2);

                    // PaymentScheduleItem::create($payment_schedule_item_input);
                }
            }


            $payment_reminder_types = PaymentReminderType::all();

            foreach ($payment_reminder_types as $prt) {
                $ps_input['payment_schedule_id']      = $payment_schedule->id;
                $ps_input['payment_reminder_type_id'] = $prt->id;
                $ps_input['run_date']                 = Carbon::parse($payment_schedule->due_date)->subDays($prt->days_before)->format('Y-m-d');
                $ps_input['status']                   = 0;
                PaymentReminder::create($ps_input);
            }


            if ($contract->service_charge_inclusive == 'EXCLUDE') {

                $ser_chrg_inv_in['name'] = $ser_chrg_pay_shdl->name . ' Invoice';
                $ser_chrg_inv_in['description'] = $ser_chrg_pay_shdl->description;
                $ser_chrg_inv_in['payment_schedule_id'] = $ser_chrg_pay_shdl->id;
                $ser_chrg_inv_in['tenant_id'] = $ser_chrg_pay_shdl->contract->tenant_id;
                $ser_chrg_inv_in['invoice_category_id'] = 95;
                $ser_chrg_inv_in['created_by'] = $user->id;
                $ser_chrg_inv_in['void'] = 1;
                $invoice = Invoice::create($ser_chrg_inv_in);

                foreach ($ser_chrg_pay_shdl->payment_schedule_items as $item) {
                    // return $item;
                    $ser_chrg_inv_itm_in['invoice_id'] = $invoice->id;
                    $ser_chrg_inv_itm_in['payment_schedule_id'] = $ser_chrg_pay_shdl->id;
                    $ser_chrg_inv_itm_in['invoice_item_category_id'] = 95;
                    $ser_chrg_inv_itm_in['item_name'] = $item->description;
                    $ser_chrg_inv_itm_in['quantity'] = $item->quantity;
                    $ser_chrg_inv_itm_in['unit_amount'] = $item->unit_amount;
                    $ser_chrg_inv_itm_in['subtotal'] = $item->subtotal;
                    $ser_chrg_inv_itm_in['vat'] = $item->vat;
                    $ser_chrg_inv_itm_in['total_amount'] = $item->total_amount;
                    $ser_chrg_inv_itm_in['wht_tzs'] = $item->wht_tzs;
                    $ser_chrg_inv_itm_in['wht'] = $item->wht;

                    $ser_chrg_inv_itm_in['unit_amount_tzs'] = $item->unit_amount_tzs;
                    $ser_chrg_inv_itm_in['subtotal_tzs'] = $item->subtotal_tzs;
                    $ser_chrg_inv_itm_in['vat_tzs'] = $item->vat_tzs;
                    $ser_chrg_inv_itm_in['total_amount_tzs'] = $item->total_amount_tzs;
                    $ser_chrg_inv_itm = InvoiceItem::create($ser_chrg_inv_itm_in);
                }
            }


            $invoice_input['name'] = $payment_schedule->name . ' Invoice';
            $invoice_input['description'] = $payment_schedule->description;
            $invoice_input['payment_schedule_id'] = $payment_schedule->id;
            $invoice_input['tenant_id'] = $payment_schedule->contract->tenant_id;
            $invoice_input['invoice_category_id'] = 92;
            $invoice_input['created_by'] = $user->id;
            $invoice = Invoice::create($invoice_input);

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
                $invoiceItemInput['unit_amount_tzs'] = $item->unit_amount_tzs;
                $invoiceItemInput['subtotal_tzs'] = $item->subtotal_tzs;
                $invoiceItemInput['vat_tzs'] = $item->vat_tzs;
                $invoiceItemInput['total_amount_tzs'] = $item->total_amount_tzs;
                $invoiceItemInput['wht_tzs'] = $item->wht_tzs;
                $invoiceItemInput['wht'] = $item->wht;
                $invoiceItem = InvoiceItem::create($invoiceItemInput);

               // print_r($invoiceItemInput);
            }
        }
        $data['level'] = 21;
        return redirect()->route('contract_list');
    }


    public function search(Request $request)
    {

        $user_structures = \Auth::user()->structures()->pluck('id')->toArray();

        $inputs = request()->all();

        $inputs = request()->all();
        $inputs['start_date'] = new Carbon($inputs['start_date']);
        $inputs['end_date'] = Carbon::parse($inputs['end_date'])->endOfDay();
        $data['start_date'] = new Carbon($inputs['start_date']);
        $data['end_date'] = Carbon::parse($inputs['end_date'])->endOfDay();
        $data['date_range'] =  $inputs['start_date']->format('Y-m-d') . ' - ' . $inputs['end_date']->format('Y-m-d');


        $conts = \DB::table('contracts')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
            ->where('contracts.created_at', '<=', $inputs['end_date'])
            ->where('contracts.created_at', '>=', $inputs['start_date'])
            ->whereIn('properties.structure_id', $user_structures)
            ->select(\DB::raw("contracts.*"))->get();


        $data['contracts']  = Contract::hydrate($conts->toArray());

        // $data['contracts'] =  Contract::where([['created_at', '>=', $data['start_date']], ['created_at', '<=', $data['end_date']]]);

        if ($inputs['tenant_id'] != 0) {
            $data['contracts'] = $data['contracts']->where('tenant_id', $inputs['tenant_id']);
        }
        if ($inputs['status'] != 10) {
            $data['contracts'] = $data['contracts']->where('status', $inputs['status']);
        }
        if ($inputs['page_id'] == 'NORMAL') {
            return view('contract.list', compact('data'));
        } else {
            return view('rental.list', compact('data'));
        }
    }
}