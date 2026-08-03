<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MaintenanceRecord;
use App\Models\MaintenanceRequest;
use App\Models\Notification;
use App\Models\Setting;
use Carbon\Carbon;
Use PDF;

class MaintenanceController extends Controller
{
    public function list(){
        $data['level'] = 22;
        return view('maintenance.list', compact('data'));
    }

    public function create(){
        $data['level'] = 22;
        return view('maintenance.create', compact('data'));
    }

    public function feedback($slug){
        $data['maintenance'] = MaintenanceRecord::where('slug',$slug)->first();
        $data['level'] = 22;
        // return $data;
        return view('maintenance.feedback', compact('data'));
    }

    public function edit($slug){
        $data['maintenance'] = MaintenanceRecord::where('slug',$slug)->first();
        $data['level'] = 22;
        // return $data;
        return view('maintenance.edit', compact('data'));
    }

    public function view($slug){
        $data['maintenance'] = MaintenanceRecord::where('slug',$slug)->first();
        $data['level'] = 22;
        // return $data;
        return view('maintenance.view', compact('data'));
    }

    public function delete(){
        $inputs = request()->all();
        $maintenance = MaintenanceRecord::find($inputs['maintenance_id']);
        $maintenance->delete();
        $data['level'] = 23;
        return view('maintenance.list', compact('data'));
       }

       public function store(Request $request){
        $inputs = request()->all();
        $user =\Auth::user();
        $inputs['created_by']=$user->id;
        
        $exchange_rate = Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')->pluck('value')->first();
        if($inputs['currency'] == 'TZS'){
            $inputs['cost_tzs'] =  round($inputs['cost'] ,2);
            $inputs['cost'] =  round($inputs['cost']/$exchange_rate ,2);
        }else{
            $inputs['cost_tzs'] =  round($inputs['cost']*$exchange_rate ,2);
            $inputs['cost'] =  round($inputs['cost'] ,2);
        }
        
        // return $inputs;
       MaintenanceRecord::create($inputs);
       $data['level'] = 21;
       return redirect()->route('maintenance_list');
   }
   public function pdf(Request $request){
        $inputs = request()->all();
        $maintenance = MaintenanceRecord::find($inputs['maintenance_id']);
        view()->share('maintenance',$maintenance);
        $pdf = PDF::loadView('pdf.appartment_sale_agg', $maintenance);
        return $pdf->download(time().'_'.\Str::slug($maintenance->name).'.pdf');
   }

   public function approve(Request $request){
        $inputs = request()->all();
        $maintenance = MaintenanceRecord::find($inputs['maintenance_id']);
        $user =\Auth::user();
        $maintenance->status= 1;
        $maintenance->approved_by= $user->id;
        $maintenance->approved_at= Carbon::now();
        $maintenance->save();

        $notification_input['title']                = 'Maintenance Approval';
        $notification_input['text']                 = 'Maintenance : ' . $maintenance->name . ' has been approved successfully';
        $notification_input['notification_type_id'] = 84;
        $notification_input['status']               = 1;
        $notification_input['item_id']              = $maintenance->id;
        Notification::create($notification_input);

        return back();
   }

   public function verify(Request $request){
        $inputs = request()->all();
        $maintenance = MaintenanceRecord::find($inputs['maintenance_id']);
        $user =\Auth::user();
        $maintenance->verified_by= $user->id;
        $maintenance->verified_at= Carbon::now();
        $maintenance->save();

        $notification_input['title']                = 'Maintenance Verified';
        $notification_input['text']                 = 'Maintenance : ' . $maintenance->name . ' has been verified successfully';
        $notification_input['notification_type_id'] = 83;
        $notification_input['status']               = 1;
        $notification_input['item_id']              = $maintenance->id;
        Notification::create($notification_input);

        return back();
   }

   public function update(Request $request){
     $inputs = request()->all();
     $maintenance = MaintenanceRecord::find($inputs['maintenance_id']);
    //  return $maintenance;
     $maintenance->update($inputs);
     $data['level'] = 21;
     return redirect()->route('maintenance_list');
 }

 public function feedback_store(Request $request){
   $inputs = request()->all();
   $maintenance = MaintenanceRecord::find($inputs['maintenance_id']);
   $maintenance->update($inputs);

    
    if ($inputs['completion_status'] == 1) {
    // Trim the description input
    $description = trim($inputs['maintenance_request_desc']);

    // Use DB query builder to find the maintenance request by description
    $maintenance_request = DB::table('maintenance_requests')
                              ->where('description', $description)
                              ->first(); // Get the first matching row
    
    // Check if the maintenance request exists
    if ($maintenance_request) {
        // Update the status to 'COMPLETED'
        DB::table('maintenance_requests')
          ->where('id', $maintenance_request->id)  // Find the request by its ID
          ->update(['status' => 'COMPLETED']);   // Update the status column
    }
}

    
   $data['level'] = 21;
   return redirect()->route('maintenance_list');
}
}
