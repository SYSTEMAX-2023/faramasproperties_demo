@extends('index')

@php
$user_structures = \Auth::user()
    ->structures()
    ->pluck('id')
    ->toArray();
$properties = App\Models\Property::all();
$structures = App\Models\Structure::whereIn('id', $user_structures)->get();
$floors = App\Models\Floor::all();
$tenant = App\Models\Tenant::all();
@endphp

@section('title')
    Add New Payment Statement Request
@endsection

@section('head')
@endsection
@section('content')
    <div class="card">
        <div class="card-header pb-0">
            <h5>Payment Statement Request</h5>
        </div>
        
             
             
        <form class="form theme-form" method="POST" action="{{ route('payment_statement_new_request') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="card-body">

                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Tenant Name</label>
                                 <select  class="form-select input-air-primary" id="tenant_name" name="tenant_name">
                                <option value="" disabled selected>Select Tenant</option>
                                @foreach ($tenant as $ct)
                                    <option value="{{ $ct->id }}" data-structure-id="{{ $ct->code }}">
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
                                <option value="" disabled selected>Select Structure</option>
                                <!--@foreach ($structures as $ct)-->
                                <!--    <option value="{{ $ct->id }}">{{ $ct->name }}</option>-->
                                <!--@endforeach-->
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Requestor Fullname</label>
                            <input required class="form-control input-air-primary" id="requestorname" name="requestorname"
                                type="text" placeholder="">
                        </div>
                    </div>
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Phone number</label>
                            <input required class="form-control input-air-primary" id="phone" name="phone"
                                type="text" placeholder="">
                        </div>
                    </div>
                </div>
                
              
                
                 <div class="row">
                    <div class="col">
                        <div>
                            <label class="form-label" for="description">Email to receive the statement</label>
                            <input required class="form-control input-air-primary" id="email" name="email"
                                type="text" placeholder="">
                            <br>
                        </div>
                    </div>
                </div>
                 <div class="row">
                    <div class="col">
                        <div>
                            <label class="form-label" for="description">From Date </label>
                             <input required class="form-control input-air-primary" id="startdate" name="startdate"
                                type="date" placeholder=""><br>
                        </div>
                    </div>
                    
                     <div class="col">
                        <div>
                            <label class="form-label" for="description">To Date </label>
                             <input required class="form-control input-air-primary" id="enddate" name="enddate"
                                type="date" placeholder=""><br>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Priority</label>
                            <select required class="form-select input-air-primary" id="priority" name="priority">
                                <option value="" disabled selected>Select Priority</option>
                                <option value="Urgent" >Urgent</option>
                                <option value="High">High</option>
                                <option value="Normal" >Normal</option>
                                <option value="Low" >Low</option>
                              
                            </select><br>
                        </div>
                    </div>
                </div>

             
                <div class="card-footer text-end">
                    <button class="btn btn-primary" type="submit">Submit</button>
                    <input class="btn btn-light" type="reset" data-bs-toggle="modal" data-bs-target="#cancelModal"
                        value="Cancel">
                </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"
        integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        // Hide Where not Lease
        $('#structure_id').on('change', function() {
            $("#floor_id option").show();
            $("#property_id option").show();
            $("#floor_id option").not(`[data-structure-id='${this.value}']`).hide();
        });

        // Hide Where not Lease
        $('#floor_id').on('change', function() {
            $("#property_id option").show();
            $("#property_id option").not(`[data-floor-id='${this.value}']`).hide();
        });
    </script>
    
      <script type="text/javascript">
$('#tenant_name').on('change', function() {
    var selectedTenantId = $('#tenant_name').val();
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
