@extends('index')

@php
$user_structures = \Auth::user()
    ->structures()
    ->pluck('id')
    ->toArray();
$structures = App\Models\Structure::whereIn('id', $user_structures)->get();
$service_bill_categories = App\Models\ServiceBillCategory::all();
$properties = App\Models\Property::all();
$tenants = App\Models\Tenant::all();
$floors = App\Models\Floor::all();
$token = App\Models\ElectricityToken::where('status',['available'])->get();

$contracts = \DB::table('contracts')
    ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
    ->where('contracts.status', 1)
    ->where('contracts.end_date', '>', \Carbon\Carbon::now())
    ->whereIn('properties.structure_id', $user_structures)
    ->select(\DB::raw('contracts.*'))
    ->get();

$contracts = App\Models\Contract::hydrate($contracts->toArray());
@endphp

@section('title')
    Add New Service Bill
@endsection

@section('head')
@endsection
@section('content')
    <div class="card">
        <div class="card-header pb-0">
            <h5>Add New Service Bill</h5>
        </div>
        <form class="form theme-form" method="POST" action="{{ route('service_bill_store') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="card-body">

                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Name</label>
                            <input required class="form-control input-air-primary" id="name" name="name"
                                type="text" placeholder="">
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Service Bill Type</label>
                            <select required class="form-select input-air-primary service_bill_category_id" id="service_bill_category_id"
                                name="service_bill_category_id">
                                <option value="" disabled selected>Select Service Bill Type</option>
                                @foreach ($service_bill_categories as $ct)
                                    <option value="{{ $ct->id }}">{{ $ct->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Structure</label>
                            <select required class="form-select input-air-primary" id="structure_id" name="structure_id">
                                <option value="" disabled selected>Select Structure</option>
                                @foreach ($structures as $ct)
                                    <option value="{{ $ct->id }}">{{ $ct->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Floor</label>
                            <select required class="form-select input-air-primary" id="floor_id" name="floor_id">
                                <option value="" disabled selected>Select Floor</option>
                                @foreach ($floors as $ct)
                                    <option value="{{ $ct->id }}" data-structure-id="{{ $ct->structure_id }}">
                                        {{ $ct->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Property</label>
                            <select required class="form-select input-air-primary" id="property_id" name="property_id">
                                <option value="" disabled selected>Select Property</option>
                                @foreach ($properties as $ct)
                                    <option value="{{ $ct->id }}" data-floor-id="{{ $ct->floor_id }}" data-structure-id="{{ $ct->structure_id }}"  data-meter-id="{{ $ct->electricity_meter }}">
                                        {{ $ct->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Tenant</label>
                            <select required class="form-select input-air-primary" id="tenant_id" name="tenant_id">
                                <option value="" disabled selected>Select Tenant</option>
                                @foreach ($contracts as $ct)
                                    <option value="{{ $ct->tenant_id }}" data-property-id="{{ $ct->property_id }}">
                                        {{ @$ct->tenant->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-sm-12 MetreNoColumn" style="display:none;">
                        <div class="mb-3"><label class="form-label" for="name">Metre No</label>
                            <input class="form-control input-air-primary" id="metre_no" name="metre_no"
                                type="text" value="" placeholder="Metre No">
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12 TokenColumn" style="display:none;">
                        <div class="mb-3"><label class="form-label" for="name">Token</label>
                         <select required class="form-select input-air-primary" id="token" name="token">
                                <option value="" disabled selected>Select Token</option>
                                @foreach ($token as $ct)
                                    <option value="{{ $ct->token }}" data-property-id="{{ $ct->property_id }}" data-amount-id="{{ $ct->amount }}" data-currency-id="{{ $ct->currency }}" data-unit-id="{{ $ct->unit }}">
                                        {{ @$ct->token }}   -   (  {{ @$ct->amount }} )</option>
                                @endforeach
                            </select>
                          
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Total Amount</label>
                            <input required class="form-control input-air-primary" id="cost" name="cost"
                                type="number" step="0.01" value="1" placeholder="" min="0">
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Currency</label>
                            <select required class="form-select input-air-primary" id="currency" name="currency"
                                required>
                                <option value="TZS" selected>TZS - Tanzania Shillings</option>
                                <option value="USD">USD - US Dollars</option>
                            </select>
                        </div>
                    </div>
                </div>                

                <div class="row CalColumn" style="display:none;">
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Unit Price</label>
                            <input required class="form-control input-air-primary" id="unit_price" name="unit_price"
                                type="number" step="0.01" value="1" placeholder="" min="0">
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Units</label>
                            <input required class="form-control input-air-primary" id="units" name="units"
                                type="number" step="0.01" value="1" placeholder="" min="0" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div>
                            <label class="form-label" for="description">Description</label>
                            <textarea class="form-control input-air-primary" name="description" id="description" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button class="btn btn-primary" type="submit">Submit</button>
                    <input class="btn btn-light" type="reset" data-bs-toggle="modal" data-bs-target="#cancelModal"
                        value="Cancel">
                </div>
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

        // Hide Where not Lease
        $('#cost, #unit_price').on('input', function() {
            $("#units").val(($("#cost").val() / $("#unit_price").val()).toFixed(2));
        });

        $('#property_id').on('change', function() {
            $("#tenant_id option").show();
            $("#tenant_id option").not(`[data-property-id='${this.value}']`).hide();
        });
    </script>
    
    
<script>



$('#service_bill_category_id').on('change', function() {

var catID = $('#service_bill_category_id').val();

if(catID == 64){
$(".MetreNoColumn").show();
$(".TokenColumn").show();
$("#metre_no").attr('required', '');
$("#token").attr('required', '');


} else {

$(".MetreNoColumn").hide();
$(".TokenColumn").hide();

$("#metre_no").removeAttr('required', '');
$("#token").removeAttr('required', '');

}

 });
 
</script>

<script>
$(document).ready(function() {
    // Clear token options on page load (leave only placeholder)
    $("#token option").not("[value='']").remove();

    // When property is selected
    $('#property_id').on('change', function() {
        var propertyID = $(this).val();
        var selectedOption = $("#property_id option:selected");

        // Show electricity meter number in the metre_no field
        var meterNo = selectedOption.data('meter-id');
        $('#metre_no').val(meterNo);

        // Clear old tokens (except placeholder)
        $("#token option").not("[value='']").remove();

        var foundToken = false;

        // Loop through all tokens in Blade template (hidden in DOM)
        @foreach ($token as $ct)
            if ("{{ $ct->property_id }}" == propertyID) {
                $("#token").append(
                    `<option value="{{ $ct->token }}" 
                             data-property-id="{{ $ct->property_id }}" 
                             data-amount-id="{{ $ct->amount }}" 
                             data-currency-id="{{ $ct->currency }}" data-unit-id="{{ $ct->unit }}">
                        {{ $ct->token }}  -   (  {{ @$ct->unit }} Units )
                     </option>`
                );
                foundToken = true;
            }
        @endforeach

        // Show/Hide TokenColumn based on availability
        if (foundToken) {
            $(".TokenColumn").show();
            $("#token").attr('required', true);
        } else {
            $(".TokenColumn").hide();
            $("#token").removeAttr('required');
        }

        // Reset token selection
        $("#token").val('');
    });

    // When token is selected
    $('#token').on('change', function() {
        var selectedOption = $("#token option:selected");

        var amount = selectedOption.data('amount-id');
        var currency = selectedOption.data('currency-id');
        var unit = selectedOption.data('unit-id');

        // Put token amount into cost field
        $('#cost').val(amount);

        // Select currency automatically
        $('#currency').val(currency);
        
         // Select currency automatically
        $('#units').val(unit);
    });
});


</script>

    
@endsection
