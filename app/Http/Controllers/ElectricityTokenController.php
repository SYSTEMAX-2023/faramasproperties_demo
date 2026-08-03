<?php

namespace App\Http\Controllers;


use App\Models\ElectricityToken;
use App\Models\Property;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use App\Mail\InvoiceMail;
use Mail;

class ElectricityTokenController extends Controller
{

    function list()
    {
        $data['level'] = 22;
        return view('electricity_token.list', compact('data'));
    }
    
      function create()
    {
        $data['level'] = 22;
        return view('electricity_token.create', compact('data'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'token' => [
                'required',
                'digits:20',
                'unique:electricity_tokens,token', // make sure table name is plural
            ],
            'property_id' => 'required|exists:properties,id',
            'unit' => 'required|numeric|min:0',
            'amount' => 'required|numeric|min:0', // matches your form input
            'currency' => 'required|string',
        ]);
    
        // Save to DB
        ElectricityToken::create([
            'token' => $validated['token'],
            'property_id' => $validated['property_id'],
            'unit' => $validated['unit'],
            'amount' => $validated['amount'],
            'currency' => $validated['currency'],
            'status' => 'available', // default status if needed
        ]);
    
        return redirect()->route('property_electricity_token_list')
                         ->with('success', 'Electricity token added successfully!');
    }
    
        public function edit($id)
    {
        $data['token'] = ElectricityToken::where('id', $id)->first();
        $data['level']    = 22;
        // return $data;
        return view('electricity_token.edit', compact('data'));
    }
    
    
    public function update(Request $request)
    {
        $inputs   = request()->all();
        $token = ElectricityToken::find($inputs['token_id']);
        $token->update($inputs);

        $data['level'] = 21;
        return redirect()->route('property_electricity_token_list');
    }
    
    public function search_by_property()
    {
        $inputs   = request()->all();
        $token = ElectricityToken::with('property')->where('property_id',$inputs['property_id'])->whereNotIn('status',['deleted'])->orderBy('id', 'asc')->get();
        $data['level'] = 23;
        $data['tokens'] = $token;
        return view('electricity_token.list', compact('data'));
    }
     
    public function delete()
    {
       $inputs   = request()->all();
        $token = ElectricityToken::find($inputs['token_id']);
        
        if ($token) {
            $token->status = 'deleted';
            $token->save();
        }

        $data['level'] = 23;
        return view('electricity_token.list', compact('data'));
    }



    
 
}