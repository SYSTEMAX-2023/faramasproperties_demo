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
        <h5>Edit Maintenance Request</h5>
        <?php 
use App\Models\MaintenanceRequest; 
 $maintenanceRequestModel = new MaintenanceRequest();
 $structures = $maintenanceRequestModel->get_tenant_structure_list($maintenance->tenant_id);
?>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('maintenance_request_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="request_id" name="request_id" value="{{$maintenance->maintenance_requests_id}}">

         <div class="card-body">

                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Tenant Name </label>
                                 <select  class="form-select input-air-primary" id="tenant_name" name="tenant_name">
                                <option value="" disabled selected>Select Tenant</option>
                                @foreach ($tenant as $ct)
                                    <option <?php if($maintenance->tenant_id == $ct->id){echo "selected";} ?>  value="{{ $ct->id }}" data-structure-id="{{ $ct->code }}">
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
                                    <option <?php if($maintenance->property == $ct->id){echo "selected";} ?> value="{{ $ct->id }}">{{ $ct->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Reporter Full name</label>
                            <input required class="form-control input-air-primary" id="reportername" name="reportername" value="{{$maintenance->reporter_name}}"
                                type="text" placeholder="">
                        </div>
                    </div>
                      <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Phone number</label>
                            <input required class="form-control input-air-primary" id="phone" name="phone" value="{{$maintenance->phone}}"
                                type="text" placeholder="">
                        </div>
                    </div>
                </div>
                
              
                 <div class="row">
                    <div class="col">
                        <div>
                            <label class="form-label" for="description">Maintenance Issue description</label>
                            <textarea  required class="form-control input-air-primary" name="description" id="description" rows="3">{{$maintenance->description}}</textarea><br>
                        </div>
                    </div>
                </div>
                 <div class="row">
                    <div class="col">
                        <div>
                            <label class="form-label" for="description">Date the issue was identified</label>
                             <input required class="form-control input-air-primary" id="date" name="date" value="{{$maintenance->date}}"
                                type="date" placeholder=""><br>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Priority</label>
                            <select required class="form-select input-air-primary" id="priority" name="priority">
                                <option value="" disabled selected>Select Priority</option>
                                <option <?php if($maintenance->priority =="Urgent"){echo "selected";} ?> value="Urgent" >Urgent</option>
                                <option <?php if($maintenance->priority =="High"){echo "selected";} ?> value="High">High</option>
                                <option <?php if($maintenance->priority =="Normal"){echo "selected";} ?> value="Normal" >Normal</option>
                                <option <?php if($maintenance->priority =="Low"){echo "selected";} ?> value="Low" >Low</option>
                              
                            </select><br>
                        </div>
                    </div>
                </div>
                 <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Maintenance Status</label>
                            <select required class="form-select input-air-primary" id="status" name="status">
                                <option value="" disabled selected>Select Status</option>
                                <option <?php if($maintenance->status =="PENDING"){echo "selected";} ?> value="PENDING" >PENDING</option>
                                <option <?php if($maintenance->status =="COMPLETED"){echo "selected";} ?> value="COMPLETED">COMPLETED</option>
                               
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
