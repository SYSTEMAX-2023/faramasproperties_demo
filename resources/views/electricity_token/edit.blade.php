@extends('index')

@php
$user_structures = \Auth::user()
    ->structures()
    ->pluck('id')
    ->toArray();
$structures = App\Models\Structure::whereIn('id', $user_structures)->get();
$token = $data['token'];
$properties = App\Models\Property::join('structures', 'properties.structure_id', '=', 'structures.id')
    ->select('properties.*', 'structures.name as structure_name')
    ->get();

@endphp

@section('title')
Edit  Electricity Token Details
@endsection

@section('head')


@endsection
@section('content') 
<div class="card">
    <div class="card-header pb-0">
        <h5>Edit Electricity Token Details</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('property_electricity_token_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}


        <div class="card-body">

            <input type="hidden" id="token_id" name="token_id" value="{{$token->id}}">
            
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
                                        {{$token->property_id == $ct->id ? 'selected' : '' }}>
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
                                value="{{ $token->unit }}" 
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
                                value="{{ $token->token }}" 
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
                                value="{{ $token->amount }}" 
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
                                <option value="TZS" {{ $token->currency == 'TZS' ? 'selected' : '' }}>TZS - Tanzania Shillings</option>
                                <option value="$" {{ $token->currency == '$' ? 'selected' : '' }}>USD - US Dollars</option>
                            </select>
                            @error('currency')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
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

<script>
    $('#property_category_id').on('change', function() {
        $('#price').attr('readonly', false);
        var pcname = $(this).find(':selected').attr('data-pcname');
        $("#property_type_label").text(pcname + " Type");
        $('.extra-inputs').hide();
        $("div").find(`[data-pid='${this.value}']`).show();
        $("#property_category_type_id option").show();
        $("#property_category_type_id option").not(`[data-pcid='${this.value}']`).hide();
    });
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
    $('#lease_type_id').on('change', function() {
        if (this.value == 81) {
            $("#selling_price_div").hide();
            $("#rent_price_div").show();
            $("#selling_price").val("");
        } else if (this.value == 82) {
            $("#rent_price_div").hide();
            $("#selling_price_div").show();
            $("#rent_price").val("");
        } else {
            $("#rent_price_div").show();
            $("#selling_price_div").show();
        }
    });

    // Hide Where not Lease
    $('#area').on('input', function() {
        var property_category_id = $("#property_category_id").val();
        if (property_category_id == 62) {
            var ppsqm = $(this).attr('data-ppsqm');
            var price = ppsqm * this.value;
            $("#rent_price").val(price);
            // $('#rent_price').attr('readonly', true);
        }
    });

</script>
@endsection
