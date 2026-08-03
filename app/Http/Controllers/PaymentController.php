<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Attachment;
use App\Models\Invoice;
use App\Models\Setting;
use App\Mail\PaymentMail;

use Carbon\Carbon;
Use PDF;
use Mail;
//use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    public function list(){
        $data['level'] = 22;
        return view('payment.list', compact('data'));
    }

    public function create($slug){
        $data['invoice'] = Invoice::where('slug',$slug)->first();
        $data['level'] = 22;
        return view('payment.create', compact('data'));
    }

    public function edit($slug){
        $data['payment'] = Payment::where('slug',$slug)->first();
        $data['level'] = 22;
        // return $data;
        return view('payment.edit', compact('data'));
    }

    public function view($slug){
        $data['payment'] = Payment::where('slug',$slug)->first();
        $data['slug'] = $slug;
        $data['level'] = 22;
        // return $data;
        return view('payment.view', compact('data'));
    }

    public function delete(){
        $inputs = request()->all();
        $payment = Payment::find($inputs['payment_id']);
        $payment->delete();
        $data['level'] = 23;
        return view('payment.list', compact('data'));
       }

       public function store(Request $request){
        $inputs = request()->all();
        $user =\Auth::user();
        $inputs['created_by']=$user->id;
        
        if (isset(Invoice::find($inputs['invoice_id'])->payment_schedule_id)){
            $exchange_rate = Invoice::find($inputs['invoice_id'])->payment_schedule->contract->usd_ex_rate;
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
       $pay = Payment::create($inputs);
        
       if ( isset($inputs['attachment_title']) && count($inputs['attachment_title'])>0){
       for ($x = 0; $x < count($inputs['attachment_title']); $x++) {
           
            $extension_name = $inputs['attachment_file'][$x]->extension();
              
            $file_name  = time().'_'.\Str::random(10).'.'.$extension_name;
            $path_name  = 'assets/files/'.$file_name;
            $inputs['attachment_file'][$x]->move('assets/files/', $file_name);
            
            $attachment['title'] = $inputs['attachment_title'][$x];
            $attachment['source_type'] = 'PAYMENT';
            $attachment['source_id'] = $pay->id;
            $attachment['file_type'] = $extension_name;
            $attachment['file_location'] = $path_name;
            Attachment::create($attachment);
        }
    }
       
       $data['level'] = 21;
       return redirect()->route('payment_list');
   }
   public function pdf(Request $request){
        $inputs = request()->all();
        $payment = Payment::find($inputs['payment_id']);
        view()->share('payment',$payment);
        $pdf = PDF::loadView('pdf.appartment_sale_agg', $payment);
        return $pdf->download(time().'_'.\Str::slug($payment->name).'.pdf');
   }
   
   public function payment_pdf_old(Request $request) {
    $payment_id = $request->input('payment_id');
    $invoice_id = $request->input('invoice_id');
    
    // Find the payment by ID
    $payment = Payment::find($payment_id);
    // Get the payment data by slug (invoice ID)
    $data_payment = Payment::where('slug', $invoice_id)->first();

    // Check if the payment and data_payment exist
    if (!$payment || !$data_payment) {
        return response()->json(['error' => 'Payment not found.'], 404);
    }

    // Prepare data for the PDF
    $data = [
        'payment' => $payment,
        'data_payment' => $data_payment,
    ];

    // Load the PDF view with the data array
    $pdf = PDF::loadView('pdf.payment_details', $data);

    return $pdf->download(time() . '_payment_receipt.pdf');
}


public function payment_pdf(Request $request)
{
    $payment_id = $request->input('payment_id');
    $invoice_id = $request->input('invoice_id');
    
    // Find the payment by ID
    $payment = Payment::find($payment_id);
    // Get the payment data by slug (invoice ID)
    $data_payment = Payment::where('slug', $invoice_id)->first();

    // Check if the payment and data_payment exist
    if (!$payment || !$data_payment) {
        return response()->json(['error' => 'Payment not found.'], 404);
    }

    // Prepare data for the PDF
    $data = [
        'payment' => $payment,
        'data_payment' => $data_payment,
    ];

    // Load the PDF view
    $pdf = PDF::loadView('pdf.payment_details', $data);

    // Stream PDF instead of downloading
    return $pdf->stream(time() . '_payment_receipt.pdf');
}


   
//     public function payment_pdf(Request $request){
//         $payment_id = $request->input('payment_id');
//         $invoice_id = $request->input('invoice_id');
//         $inputs = request()->all();
//         $payment = Payment::find($inputs['payment_id']);
//         $data_payment = Payment::where('slug',$invoice_id)->first();
        
      
//         // print_r($payment);exit();
//         view()->share('payment',$payment);
//         $pdf = PDF::loadView('pdf.payment_details', $payment,$data_payment);
//         return $pdf->download(time().'_'.'payment_receipt'.'.pdf');
//   }

   public function approve(Request $request){
        $inputs = request()->all();
        $payment = Payment::find($inputs['payment_id']);
        $user =\Auth::user();
        $payment->approved_by= $user->id;
        $payment->approved_at= Carbon::now();
        $payment->save();
        return back();
   }

   public function verify(Request $request){
        $inputs = request()->all();
        $payment = Payment::find($inputs['payment_id']);
        $user =\Auth::user();
        $payment->verified_by= $user->id;
        $payment->verified_at= Carbon::now();
        $payment->save();
        return back();
   }

       public function update(Request $request){
         $inputs = request()->all();
         $payment = Payment::find($inputs['payment_id']);
         
         
        if (isset(Invoice::find($inputs['invoice_id'])->payment_schedule_id)){
            $exchange_rate = Invoice::find($inputs['invoice_id'])->payment_schedule->contract->usd_ex_rate;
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
       
        $payment->update($inputs);
        
       if ( isset($inputs['attachment_title']) && count($inputs['attachment_title'])>0){
       for ($x = 0; $x < count($inputs['attachment_title']); $x++) {
           
            $extension_name = $inputs['attachment_file'][$x]->extension();
              
            $file_name  = time().'_'.\Str::random(10).'.'.$extension_name;
            $path_name  = 'assets/files/'.$file_name;
            $inputs['attachment_file'][$x]->move('assets/files/', $file_name);
            
            $attachment['title'] = $inputs['attachment_title'][$x];
            $attachment['source_type'] = 'PAYMENT';
            $attachment['source_id'] = $payment->id;
            $attachment['file_type'] = $extension_name;
            $attachment['file_location'] = $path_name;
            Attachment::create($attachment);
        }
    }
         $data['level'] = 21;
         return redirect()->route('payment_list');
     }
     
       public function email(Request $request)
{
    $inputs = $request->all();
    $payment = Payment::with('invoice.payment_schedule.contract.tenant')->findOrFail($inputs['payment_id']);

   // $contract = $payment->invoice;
   
    
//   dd($payment->invoice->payment_schedule); 
   if($payment->invoice->payment_schedule != null){
      $contract = $payment->invoice->payment_schedule->contract; 
   }else{
        $contractId = $payment->invoice->contract_id;
       $contract = \App\Models\Contract::find($contractId);
   }

    $tenant = $payment->invoice->tenant;
    $property = $contract->property;
    //dd($property);

    $file_name = 'payment_receipt_' . time() . '_' . \Str::slug($payment->name);

    // Determine which receipt template to use
    $template_name = 'pdf.payment_details'; // you can customize based on currency or category
    if ($property->property_category_id == 61) {
        $template_name = 'pdf.payment_details';
    }
    // Share data with the PDF view
    view()->share([
        'payment'  => $payment,
        'contract' => $contract,
        'tenant'   => $tenant,
        'property' => $property,
    ]);

    // Generate the PDF
    $pdf = PDF::loadView($template_name, compact('payment'))->setOptions(['defaultFont' => 'sans-serif']);

    $file_attachment = 'assets/files/' . $file_name . '.pdf';
    $pdf->save($file_attachment);

    // Prepare email body
    $email['ps'][] = 'Hello,';
    $email['ps'][] = 'Kindly find your payment receipt attached.';

    // Send the email
           Mail::to($tenant->email_personal)->queue(
            new PaymentMail($email, $contract, base_path($file_attachment))
        );


    return back()->with('success', 'Payment receipt emailed successfully.');
}





}