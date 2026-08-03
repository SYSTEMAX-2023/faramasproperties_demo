@extends('index')

@php
$properties = App\Models\ViewProperty::where('occupied',0)->where('property_category_id', 61)->get();
$tenants = App\Models\Tenant::all();

@endphp

@section('title')
Add New Day Rental
@endsection

@section('head')

@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New Day Rental</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('rental_store')}}" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="card-body">
            
            
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Rental Name</label>
                        <input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Appartment</label>
                        <select required class="form-select input-air-primary" id="property_id" name="property_id" required>
                            <option value="" disabled selected>Select Appartment</option>
                            @foreach ($properties as $ct)
                            <option value="{{$ct->id}}">{{$ct->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Tenant</label>
                        <select  required class="js-example-basic-single form-select input-air-primary" id="tenant_id" name="tenant_id" required>
                            <option value="" disabled selected>Select Tenant</option>
                            @foreach ($tenants as $ct)
                            <option value="{{$ct->id}}">{{$ct->full_name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">No of People</label>
                        <input required  class="form-control input-air-primary" id="people_no" name="people_no" type="number" placeholder="1" value="1" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Check in Date</label>
                        <input class="datepicker-here form-control digits" id="start_date" name="start_date" min="{{Carbon\Carbon::now()->format('Y-m-d')}}" type="text" data-language="en" required>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">No of Days</label>
                        <input required  class="form-control input-air-primary" id="days" name="days" type="days" value="1" placeholder="" min="1" required>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Amount for Each Day </label>
                        <input required  class="form-control input-air-primary" id="day_amount" name="day_amount" type="text" placeholder="" required>
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Currency</label>
                        <select required class="form-select input-air-primary" id="currency" name="currency" required>
                            <option value="Tsh" selected>TZS - Tanzania Shillings</option>
                            <option value="$" >USD - US Dollars</option>
                        </select>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Check out Date</label>
                        <input required  class="form-control input-air-primary" id="end_date" name="end_date" type="text" value="" placeholder="" min="{{Carbon\Carbon::now()->format('Y-m-d')}}" readonly required>
                    </div>
                </div>
               
               
                <div class="col-xl-4 col-md-6 col-sm-12" id="div_total_amount">
                    <div class="mb-3"><label class="form-label" for="name">Total Rental Amount</label>
                        <input required  class="form-control input-air-primary" id="total_amount" name="total_amount" type="text" placeholder="" readonly required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control input-air-primary" name="description" id="description" rows="3" required></textarea>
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
    $('#days, #start_date, #day_amount').on('input', function() {
        var start_date = $("#start_date").val();
        var days = $("#days").val();
        $("#end_date").val(moment(start_date, "MM/DD/YYYY").add(days, 'd').format("YYYY-MM-DD"));
        $("#total_amount").val($("#day_amount").val() * days);

    });

</script>


@endsection
