@extends('index')

@php

$user_structures = \Auth::user()
    ->structures()
    ->pluck('id')
    ->toArray();
$structures = App\Models\Structure::whereIn('id', $user_structures)->get();
$structuresss = App\Models\Structure::all();

$pcs = App\Models\PropertyCategory::all();
$pcts = App\Models\PropertyCategoryType::all();
$lts = App\Models\LeaseType::all();
$floors = App\Models\Floor::all();
$pfs = App\Models\PropertyFeature::all();
$ppsqm = App\Models\Setting::where('code', 'UNIT_PRICE_PER_SQM')
    ->pluck('value')
    ->first();
@endphp

@section('title')
    Add New Property
@endsection

@section('head')
@endsection
@section('content')
    <div class="card">
        <div class="card-header pb-0">
            <h5>Add New Property</h5>
        </div>
        <form class="form theme-form" method="POST" action="{{ route('property_store') }}" enctype="multipart/form-data">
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
                        <div class="mb-3"><label class="form-label" for="name">Property Name</label><input required
                                class="form-control input-air-primary" id="name" name="name" type="text"
                                placeholder="">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Property Category</label>
                            <select required class="form-select input-air-primary" id="property_category_id"
                                name="property_category_id">

                                <option value="" disabled selected>Select Property Category</option>
                                @foreach ($pcs as $pc)
                                    <option value="{{ $pc->id }}" data-pcname="{{ $pc->name }}">
                                        {{ $pc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" id="property_type_label" for="name">Property
                                Type</label>
                            <select required class="form-select input-air-primary" id="property_category_type_id"
                                name="property_category_type_id">

                                <option value="" disabled selected>Select Property Category</option>
                                @foreach ($pcts as $pc)
                                    <option value="{{ $pc->id }}" data-pcid="{{ $pc->property_category_id }}">
                                        {{ $pc->name }}</option>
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
                                    <option value="{{ $lt->id }}">{{ $lt->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Structure</label>
                            <select required class="form-select input-air-primary" id="structure_id" name="structure_id">
                                <option value="" disabled selected>Select Structure</option>
                                @foreach ($structures as $ct)
                                    <option value="{{ $ct->id }}" data-ppsqm="{{ $ct->price_per_sqm }}">
                                        {{ $ct->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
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
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Area in SQM</label>
                            <input  class="form-control input-air-primary" id="area" name="area"
                                type="number" placeholder="" step="any">
                        </div>
                    </div>
                </div>

                <div class="row" id="selling_price_div">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" id="price_label" for="name">Selling Price</label>
                            <input class="form-control input-air-primary" id="selling_price" name="selling_price"
                                type="number" placeholder="" step="any">
                        </div>
                    </div>
                </div>

                <div class="row" id="rent_price_div">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" id="price_label" for="name">Rent Price per Month</label>
                            <input class="form-control input-air-primary" id="rent_price" name="rent_price"
                                type="number" placeholder="" step="any">
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Currency</label>
                            <select required class="form-select input-air-primary" id="currency" name="currency"
                                required>
                                <option value="TZS" selected>TZS - Tanzania Shillings</option>
                                <option value="USD">USD - US Dollars</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row" >
                    <div class="col">
                        <div class="mb-3"><label class="form-label" id="price_label" for="name">Electricity Meter Number</label>
                            <input class="form-control input-air-primary" id="electricity_meter" name="electricity_meter"
                                type="text" >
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
                
                

                @foreach ($pfs as $pf)
                    <div class="row extra-inputs" data-pid="{{ $pf->property_category_id }}">
                        <div class="col">
                            <div class="mb-3"><label class="form-label" for="name">{{ $pf->name }}</label>
                                <input class="form-control input-air-primary" id='feature_value[{{ $pf->id }}]'
                                    name='feature_value[{{ $pf->id }}]' type="text" placeholder="">
                            </div>
                        </div>
                    </div>
                @endforeach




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
                // $("#rent_price_div").hide();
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
                var ppsqm = $("#structure_id").find(':selected').attr('data-ppsqm');
                var price = ppsqm * this.value;
                $("#rent_price").val(price);
                // $('#rent_price').attr('readonly', true);
            }
        });
    </script>
@endsection
