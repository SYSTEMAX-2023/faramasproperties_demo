@extends('index')

@php
$user_structures = \Auth::user()
    ->structures()
    ->pluck('id')
    ->toArray();
$structures = App\Models\Structure::whereIn('id', $user_structures)->get();
$properties = App\Models\Property::join('structures', 'properties.structure_id', '=', 'structures.id')
    ->select('properties.*', 'structures.name as structure_name')
    ->get();

@endphp

@section('title')
    Add New Token
@endsection

@section('head')
@endsection
@section('content')
    <div class="card">
        <div class="card-header pb-0">
            <h5>Add New Electricity Token</h5>
        </div>
        <form class="form theme-form" method="POST" action="{{ route('property_electricity_token_store') }}" enctype="multipart/form-data">
            @csrf
            <div class="card-body">

                {{-- Property --}}
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3">
                            <label class="form-label" for="property_id">Property</label>
                            <select required class="form-select input-air-primary" id="property_id" name="property_id">
                                <option value="" disabled {{ old('property_id') ? '' : 'selected' }}>Select Property</option>
                                @foreach ($properties as $ct)
                                    <option value="{{ $ct->id }}" 
                                        data-floor-id="{{ $ct->floor_id }}" 
                                        data-structure-id="{{ $ct->structure_id }}"
                                        {{ old('property_id') == $ct->id ? 'selected' : '' }}>
                                        {{ $ct->name }} -- [{{ $ct->structure_name }}]
                                    </option>
                                @endforeach
                            </select>
                            @error('property_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Units --}}
                    <div class="col-md-6 col-sm-12 TokenColumn">
                        <div class="mb-3">
                            <label class="form-label" for="unit">Units</label>
                            <input class="form-control input-air-primary" 
                                id="unit" 
                                name="unit" 
                                type="number"  
                                step="0.01" 
                                min="0"
                                value="{{ old('unit', 1) }}" 
                                required>
                            @error('unit')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Token --}}
                <div class="row">
                    <div class="col-md-12 col-sm-12 TokenColumn">
                        <div class="mb-3">
                            <label class="form-label" for="token">Token</label>
                            <input class="form-control input-air-primary" 
                                id="token" 
                                name="token" 
                                type="text"
                                pattern="\d{20}" 
                                minlength="20" 
                                maxlength="20"
                                value="{{ old('token') }}" 
                                placeholder="Enter 20 digit token" 
                                required>
                            <small class="form-text text-muted">Enter exactly 20 digits</small>
                            @error('token')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Amount + Currency --}}
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3">
                            <label class="form-label" for="cost">Total Amount</label>
                            <input class="form-control input-air-primary" 
                                id="cost" 
                                name="amount" 
                                type="number" 
                                step="0.01" 
                                min="0"
                                value="{{ old('cost', 1) }}" 
                                required>
                            @error('cost')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3">
                            <label class="form-label" for="currency">Currency</label>
                            <select class="form-select input-air-primary" id="currency" name="currency" required>
                                <option value="TZS" {{ old('currency', 'TZS') == 'TZS' ? 'selected' : '' }}>TZS - Tanzania Shillings</option>
                                <option value="$" {{ old('currency') == '$' ? 'selected' : '' }}>USD - US Dollars</option>
                            </select>
                            @error('currency')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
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
    
@endsection
