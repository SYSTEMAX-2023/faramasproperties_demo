<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tenant;
use App\Models\Attachment;
use App\Models\Contract;
use Carbon\Carbon;

class TenantController extends Controller
{
    public function list(){
        $data['level'] = 22;
        return view('tenant.list', compact('data'));
    }
    public function staff(){
        $data['level'] = 22;
        return view('tenant.staff', compact('data'));
    }
    public function tenants(){
        $data['level'] = 22;
        return view('tenant.tenants', compact('data'));
    }

    public function create(){
        $data['level'] = 22;
        return view('tenant.create', compact('data'));
    }

    public function edit($slug){
        $data['tenant'] = Tenant::where('slug',$slug)->first();
        $data['level'] = 22;
        // return $data;
        return view('tenant.edit', compact('data'));
    }

    public function view($slug){
        $data['tenant'] = Tenant::where('slug',$slug)->first();
        $data['level'] = 22;
        // return $data;
        return view('tenant.view', compact('data'));
    }


    public function statement($slug){
        $data['contract'] = Contract::where('slug',$slug)->first();
        $data['level'] = 22;
        return view('tenant.statement', compact('data'));
    }

    public function delete(){
        $inputs = request()->all();
        $tenant = Tenant::find($inputs['tenant_id']);
        $tenant->delete();
        $data['level'] = 23;
        return view('tenant.list', compact('data'));
    }

    public function store(Request $request){
        $inputs = request()->all();
        $user =\Auth::user();
        $inputs['created_by']=$user->id;
        if(isset($inputs['birthdate'])){
            $inputs['birthdate'] = Carbon::parse($inputs['birthdate'])->format('Y-m-d');
        }


        if (strcmp($inputs['tenant_type'], 'individual') !== 0) {
            //  Tenant Type is not individual Tenant is Corporate Tenant
            $inputs['email_personal'] = $inputs['email_office'];
            $inputs['address'] = $inputs['ref_2_address'];
        }

        $inputs['password']=bcrypt('Pass.123');
        $inputs['status']=1;
        $tenant = Tenant::create($inputs);

        if (isset($inputs['attachment_title']) && count($inputs['attachment_title'])>0){
            for ($x = 0; $x < count($inputs['attachment_title']); $x++) {

                $extension_name = $inputs['attachment_file'][$x]->extension();

                $file_name  = time().'_'.\Str::random(10).'.'.$extension_name;
                $path_name  = 'assets/files/'.$file_name;
                $inputs['attachment_file'][$x]->move('assets/files/', $file_name);

                $attachment['title'] = $inputs['attachment_title'][$x];
                $attachment['source_type'] = 'TENANT';
                $attachment['source_id'] = $tenant->id;
                $attachment['file_type'] = $extension_name;
                $attachment['file_location'] = $path_name;
                Attachment::create($attachment);
            }
        }


        $data['level'] = 21;
        return redirect()->route('tenant_list');
    }

    public function update(Request $request){
        $inputs = request()->all();
        $tenant = Tenant::find($inputs['tenant_id']);

        if (strcmp($inputs['tenant_type'], 'individual') !== 0) {
            //  Tenant Type is not individual Tenant is Corporate Tenant
            $inputs['email_personal'] = $inputs['email_office'];
            $inputs['address'] = $inputs['ref_2_address'];
        }
        $tenant->update($inputs);
        $data['level'] = 21;
        return redirect()->route('tenant_list');
    }
}