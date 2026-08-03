@extends('index')

@php

$user_structures = \Auth::user()
    ->structures()
    ->pluck('id')
    ->toArray();
$properties = App\Models\Property::all();
$floors = App\Models\Floor::all();
$tenant = App\Models\Tenant::all();
@endphp

@section('title')
Edit Tenant
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Edit Payment Statement</h5>
        <?php 
use App\Models\PaymentStatement; 
 $paymentRequestModel = new PaymentStatement();
 $structures = $paymentRequestModel->get_tenant_structure_list($payment->tenant_id);
?>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('payment_statement_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="request_id" name="request_id" value="{{$payment->payment_statement_id}}">

         <div class="card-body">

                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Tenant Name </label>
                                 <select  class="form-select input-air-primary" id="tenant_name" name="tenant_name">
                                <option value="" disabled selected>Select Tenant</option>
                                @foreach ($tenant as $ct)
                                    <option <?php if($payment->tenant_id == $ct->id){echo "selected";} ?>  value="{{ $ct->id }}" data-structure-id="{{ $ct->code }}">
                                        {{ $ct->first_name }} {{ $ct->last_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Office/House/Unit</label>
                            <select required class="form-select input-air-primary" id="structure_id" name="structure_id">
                                <option value="" disabled selected>Select Property</option>
                                @foreach ($structures as $ct)
                                    <option <?php if($payment->property == $ct->id){echo "selected";} ?> value="{{ $ct->id }}">{{ $ct->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Reporter Full name</label>
                            <input required class="form-control input-air-primary" id="requestorname" name="requestorname" value="{{$payment->requestor_name}}"
                                type="text" placeholder="">
                        </div>
                    </div>
                      <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Phone number</label>
                            <input required class="form-control input-air-primary" id="phone" name="phone" value="{{$payment->phone}}"
                                type="text" placeholder="">
                        </div>
                    </div>
                </div>
                
              
                 <div class="row">
                    <div class="col">
                        <div>
                           <label class="form-label" for="description">Email to receive the statement</label>
                            <input required class="form-control input-air-primary" id="email" name="email" value="{{$payment->email}}"
                                type="text" placeholder=""><br>
                        </div>
                    </div>
                </div>
                 <div class="row">
                    <div class="col">
                        <div>
                            <label class="form-label" for="description">From Date</label>
                             <input required class="form-control input-air-primary" id="date" name="startdate" value="{{$payment->startdate}}"
                                type="date" placeholder=""><br>
                        </div>
                    </div>
                    <div class="col">
                        <div>
                            <label class="form-label" for="description">To Date</label>
                             <input required class="form-control input-air-primary" id="date" name="enddate" value="{{$payment->enddate}}"
                                type="date" placeholder=""><br>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Priority</label>
                            <select required class="form-select input-air-primary" id="priority" name="priority">
                                <option value="" disabled selected>Select Priority</option>
                                <option <?php if($payment->priority =="Urgent"){echo "selected";} ?> value="Urgent" >Urgent</option>
                                <option <?php if($payment->priority =="High"){echo "selected";} ?> value="High">High</option>
                                <option <?php if($payment->priority =="Normal"){echo "selected";} ?> value="Normal" >Normal</option>
                                <option <?php if($payment->priority =="Low"){echo "selected";} ?> value="Low" >Low</option>
                              
                            </select><br>
                        </div>
                    </div>
                </div>
                 <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Request Status</label>
                            <select required class="form-select input-air-primary" id="status" name="status">
                                <option value="" disabled selected>Select Status</option>
                                <option <?php if($payment->status =="PENDING"){echo "selected";} ?> value="PENDING" >PENDING</option>
                                <option <?php if($payment->status =="COMPLETED"){echo "selected";} ?> value="COMPLETED">COMPLETED</option>
                               
                            </select><br>
                        </div>
                    </div>
                </div>

             
                <div class="card-footer text-end">
                    <button class="btn btn-primary" type="submit">Update</button>
                    <input class="btn btn-light" type="reset" data-bs-toggle="modal" data-bs-target="#cancelModal"
                        value="Cancel">
                </div>
        
    </div>
   
    </form>
</div>



       



@endsection

@section('scripts')

 <script type="text/javascript">
$('#tenant_name2').on('change', function() {
    var selectedTenantId = $('#tenant_name').val();
    alert(selectedTenantId);
 $.ajaxSetup({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
        });
       
 
    $.ajax({
      url: "<?php echo url('/maintenance/request/get_tenant_structure');?>",
      method:"get",
      // dataType:'json',
      data:{selectedTenantId:selectedTenantId},
      success: function(data){

         $("#structure_id").html(data);


     }
  });

  });
  </script>


@endsection
