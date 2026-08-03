<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\ServiceBill;
use App\Models\ElectricityToken;
use Carbon\Carbon;
Use PDF;

class ServiceBillController extends Controller
{
    public function list(){
        $data['level'] = 22;
        return view('service_bill.list', compact('data'));
    }

    public function create(){
        $data['level'] = 22;
        return view('service_bill.create', compact('data'));
    }

    public function edit($slug){
        $data['service_bill'] = ServiceBill::where('slug',$slug)->first();
        $data['level'] = 22;
        // return $data;
        return view('service_bill.edit', compact('data'));
    }

    public function view($slug){
        $data['service_bill'] = ServiceBill::where('slug',$slug)->first();
        $data['level'] = 22;
        // return $data;
        return view('service_bill.view', compact('data'));
    }

    public function delete(){
        $inputs = request()->all();
        $service_bill = ServiceBill::find($inputs['service_bill_id']);
        $service_bill->delete();
        $data['level'] = 23;
        return view('service_bill.list', compact('data'));
       }

       public function store(Request $request){
        $inputs = request()->all();
        $user =\Auth::user();
        $inputs['created_by']=$user->id;

        $exchange_rate = Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')->pluck('value')->first();
        if($inputs['currency'] == 'TZS'){
            $inputs['cost_tzs'] =  round($inputs['cost'] ,2);
            $inputs['cost'] =  round($inputs['cost']/$exchange_rate ,2);
            $inputs['unit_price_tzs'] =  round($inputs['unit_price'] ,2);
            $inputs['unit_price'] =  round($inputs['unit_price']/$exchange_rate ,2);
        }else{
            $inputs['unit_price_tzs'] =  round($inputs['unit_price']*$exchange_rate ,2);
            $inputs['unit_price'] =  round($inputs['unit_price'] ,2);
            $inputs['cost_tzs'] =  round($inputs['cost']*$exchange_rate ,2);
            $inputs['cost'] =  round($inputs['cost'] ,2);
        }
        // return $inputs;
       ServiceBill::create($inputs);
       $data['level'] = 21;
       return redirect()->route('service_bill_list');
   }

   public function pdf(Request $request){
        $inputs = request()->all();
        $service_bill = ServiceBill::find($inputs['service_bill_id']);
        view()->share('service_bill',$service_bill);
        $pdf = PDF::loadView('pdf.appartment_sale_agg', $service_bill);
        return $pdf->download(time().'_'.\Str::slug($service_bill->name).'.pdf');
   }

   public function approve(Request $request){
        $inputs = request()->all();
        $service_bill = ServiceBill::find($inputs['service_bill_id']);
        $user =\Auth::user();
        $service_bill->approved_by= $user->id;
        $service_bill->approved_at= Carbon::now();
        $service_bill->save();
        return back();
   }

   public function verify_old(Request $request){
        $inputs = request()->all();
        $service_bill = ServiceBill::find($inputs['service_bill_id']);
        
        $user =\Auth::user();
        $service_bill->verified_by= $user->id;
        $service_bill->status= 1;
        $service_bill->verified_at= Carbon::now();
        $service_bill->updated_at= Carbon::now();
        $service_bill->save();
        
        $token = $service_bill->token;
        
        $token = App\Models\ElectricityToken::where('status',['available'])->get();

        
        
        
        return back();
   }
   
   public function verify(Request $request)
{
    $inputs = $request->all();
    $service_bill = ServiceBill::find($inputs['service_bill_id']);
    
    $user = \Auth::user();
    $service_bill->verified_by = $user->id;
    $service_bill->status = 1;
    $service_bill->verified_at = Carbon::now();
    $service_bill->updated_at = Carbon::now();
    $service_bill->save();

    // ✅ Update the ElectricityToken status for the token in this service bill
   ElectricityToken::where('token', $service_bill->token)
        ->update(['status' => 'used']);

    return back();
}


       public function update(Request $request){
         $inputs = request()->all();
         $service_bill = ServiceBill::find($inputs['service_bill_id']);
        //  return $service_bill;
         $service_bill->update($inputs);
         $data['level'] = 21;
         return redirect()->route('service_bill_list');
     }
}