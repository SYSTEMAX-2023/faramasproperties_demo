@extends('index')

@php
$contract_types = App\Models\ContractType::all();
$properties = App\Models\Property::all();
$tenants = App\Models\Tenant::all();
$pcs = App\Models\PropertyCategory::all();
$lts = App\Models\LeaseType::contract()->get();
$ppsqm = App\Models\Setting::where('code', 'UNIT_PRICE_PER_SQM')->pluck('value')->first();

@endphp

@section('title')
Add New Contract
@endsection

@section('head')

@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New Contract</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('contract_store')}}" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="card-body">

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Contract Name</label><input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="">
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Property Category</label>
                        <select required class="form-select input-air-primary" id="property_category_id" name="property_category_id">

                            <option value="" disabled selected>Select Property Category</option>
                            @foreach ($pcs as $pc)
                            <option value="{{$pc->id}}">{{$pc->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Lease Type</label>
                        <select required class="form-select input-air-primary" id="lease_type_id" name="lease_type_id">

                            <option value="" disabled selected>Select Lease Type</option>
                            @foreach ($lts as $lt)
                            <option value="{{$lt->id}}">{{$lt->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Property</label>
                        <select required class="form-select input-air-primary" id="property_id" name="property_id">
                            <option value="" disabled selected>Select Property</option>
                            @foreach ($properties as $ct)
                            <option value="{{$ct->id}}" data-sc="{{$ct->area*$ppsqm}}" data-lease-type="{{$ct->lease_type_id}}" data-property-category="{{$ct->property_category_id}}" data-selling_price="{{$ct->selling_price}}" data-rent_price="{{$ct->rent_price}}">{{$ct->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Tenant</label>
                        <select required class="form-select input-air-primary" id="tenant_id" name="tenant_id">
                            <option value="" disabled selected>Select Tenant</option>
                            @foreach ($tenants as $ct)
                            <option value="{{$ct->id}}">{{$ct->full_name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Contract Start Date</label>
                        <input class="datepicker-here form-control digits" id="start_date" name="start_date" type="text" data-language="en">
                    </div>
                </div>

                <div class="col-xl-2 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Payment Term(Months)</label>
                        <input required  class="form-control input-air-primary" id="months" name="months" type="number" placeholder="" min="0">
                    </div>
                </div>

                <div class="col-xl-2 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">No of Terms</label>
                        <input required  class="form-control input-air-primary" id="terms" name="terms" type="number" value="1" placeholder="" min="1" required>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Contract End Date</label>
                        <input required  class="form-control input-air-primary" id="end_date" name="end_date" type="text" value="" placeholder="" min="{{Carbon\Carbon::now()->format('Y-m-d')}}" readonly>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Amount for Each Term ($)</label>
                        <input required  class="form-control input-air-primary" id="term_amount" name="term_amount" type="text" placeholder="" readonly>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12" id="div_total_amount">
                    <div class="mb-3"><label class="form-label" for="name">Total Contract Amount ($)</label>
                        <input required  class="form-control input-air-primary" id="total_amount" name="total_amount" type="text" placeholder="" readonly>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12" id="div_service_charge">
                    <div class="mb-3"><label class="form-label" for="name">Service Charge per Month ($)</label>
                        <input required  class="form-control input-air-primary" id="monthly_service_charge" name="monthly_service_charge" type="text" placeholder="" readonly>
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
                <input class="btn btn-light" type="reset" data-bs-toggle="modal" data-bs-target="#cancelModal" value="Cancel">
            </div>
    </form>
</div>

@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
    // Hide Where not Lease
    $('#property_category_id').on('change', function() {
        $("#property_id option").show();
        $("#property_id option").not(`[data-property-category='${this.value}']`).hide();
        $("#div_service_charge").hide();
        if (this.value == 62) {
            $("#div_service_charge").show();
        } else {
            $("#div_service_charge").hide();
        }
    });

    // Hide Where not Lease
    $('#property_id').on('change', function() {
        $("#monthly_service_charge").val($("#property_id").find(':selected').attr('data-sc'));
        $("#property_id option").not(`[data-property-category='${this.value}']`).hide();
    });

    // Hide Where not Lease
    $('#lease_type_id').on('change', function() {

        var selected_category_id = $("#property_id").val();
        // $("#property_id option").show();
        $("#property_id option").not(`[data-lease-type='${this.value}']`).hide();

        if(this.value == 81){
            $("#total_amount").attr('readonly',true)
            $("#term_amount").attr('readonly',false)
        }else{
            $("#total_amount").attr('readonly',false)
            $("#term_amount").attr('readonly',true)
        }
    });

    // Hide Where not Lease
    $('#months, #terms').on('input', function() {
        var start_date = $("#start_date").val();
        var lease_type = $("#lease_type_id").val();
        var terms = $("#terms").val();
        var months = $("#months").val();
        if (lease_type == 81) {
            $("#end_date").val(moment(start_date, "MM/DD/YYYY").add(terms * months, 'M').format("YYYY-MM-DD"));
            $("#term_amount").val($("#property_id").find(':selected').attr('data-rent_price') * months);
            $("#total_amount").val($("#property_id").find(':selected').attr('data-rent_price') * months * terms);
        } else {
            $("#end_date").val(moment(start_date, "MM/DD/YYYY").add(terms * months, 'M').format("YYYY-MM-DD"));
            $("#term_amount").val($("#property_id").find(':selected').attr('data-selling_price') / terms);
            $("#total_amount").val($("#property_id").find(':selected').attr('data-selling_price'));
        }

    });

    // Hide Where not Lease -> Sale
    $('#total_amount').on('input', function() {
        var lease_type = $("#lease_type_id").val();
        var terms = $("#terms").val();
        var months = $("#months").val();
        if (lease_type == 81) {
            $("#term_amount").val($("#total_amount").val() / months);
        } else {
            $("#term_amount").val($("#total_amount").val() / terms);

        }
    });
    // Hide Where not Lease -> Rent
    $('#term_amount').on('input', function() {
        var lease_type = $("#lease_type_id").val();
        var terms = $("#terms").val();
        var months = $("#months").val();
        if (lease_type == 81) {
            $("#total_amount").val($('#term_amount').val() * months);
        } else {
            $("#total_amount").val($('#term_amount').val() * terms);
        }

    });

</script>


@endsection
