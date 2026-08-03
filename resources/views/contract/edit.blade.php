@extends('index')

@php
    $accounts = App\Models\Account::all();
    $contract = $data['contract'];
    $contract_types = App\Models\ContractType::all();
    $properties = App\Models\Property::all();
    $tenants = App\Models\Tenant::all();
    $pcs = App\Models\PropertyCategory::all();
    $lts = App\Models\LeaseType::contract()->get();
    $scpsqm = App\Models\Setting::where('code', 'SERVICE_CHARGE_PER_SQM')
        ->pluck('value')
        ->first();
    $exchange_rate = App\Models\Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')
        ->pluck('value')
        ->first();
        
    $user_structures = \Auth::user()
        ->structures()
        ->pluck('id')
        ->toArray();
    $structures = App\Models\Structure::whereIn('id', $user_structures)->get();
    
@endphp

@section('title')
    Edit Contract
@endsection

@section('head')
@endsection
@section('content')
    <div class="card">
        <div class="card-header pb-0">
            <h5>Edit Contract</h5>
        </div>
        <form class="form theme-form" method="POST" action="{{ route('contract_update') }}" enctype="multipart/form-data">
            {{ csrf_field() }}

            <input type="hidden" id="contract_id" name="contract_id" value="{{ $contract->id }}">
            <input type="hidden" id="property_currency" name="property_currency"
                value="{{ $contract->property_currency }}">

            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Contract Name</label>
                            <input required class="form-control input-air-primary" id="name" name="name"
                                value="{{ $contract->name }}" type="text" placeholder="">
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Property Category</label>
                            <select required class="form-select input-air-primary" id="property_category_id"
                                name="property_category_id">

                                <option value="" disabled selected>Select Property Category</option>
                                @foreach ($pcs as $pc)
                                    <option value="{{ $pc->id }}"
                                        {{ $contract->property->property_category_id == $pc->id ? 'selected' : '' }}>
                                        {{ $pc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Lease Type</label>
                            <select required class="form-select input-air-primary" id="lease_type_id" name="lease_type_id"
                                value="{{ $contract->lease_type_id }}">

                                <option value="" disabled selected>Select Lease Type</option>
                                @foreach ($lts as $lt)
                                    <option value="{{ $lt->id }}"
                                        {{ $contract->lease_type_id == $lt->id ? 'selected' : '' }}>{{ $lt->name }}
                                    </option>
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
                                    <option {{ $contract->property->structure_id == $ct->id ? 'selected' : '' }} value="{{ $ct->id }}" data-ppsqm="{{ $ct->price_per_sqm }}"  data_landlord_id="{{ $ct->landlord_id }}">
                                        {{ $ct->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Property</label>
                            <select required class="form-select input-air-primary" id="property_id" name="property_id"
                                value="{{ $contract->property_id }}">
                                <option value="" disabled selected>Select Property</option>
                                @foreach ($properties as $ct)
                                    <option value="{{ $ct->id }}"
                                        {{ $contract->property_id == $ct->id ? 'selected' : '' }}
                                        data-sc="{{ $ct->area * $scpsqm }}" data-lease-type="{{ $ct->lease_type_id }}"
                                        data-property-category="{{ $ct->property_category_id }}"
                                        data-selling_price="{{ $ct->selling_price }}"
                                        data-rent_price="{{ $contract->property_currency == 'USD' ? $ct->rent_price : $ct->rent_price_tzs }}">
                                        {{ $ct->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    </div>
                    
                    <div class="row">
                    <div class="col-md-4 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Tenant</label>
                            <select required class="form-select input-air-primary" id="tenant_id" name="tenant_id"
                                value="{{ $contract->tenant_id }}">
                                <option value="" disabled selected>Select Tenant</option>
                                @foreach ($tenants as $ct)
                                    <option value="{{ $ct->id }}"
                                        {{ $contract->tenant_id == $ct->id ? 'selected' : '' }}>{{ $ct->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Contract Language</label>
                            <select required class="form-select input-air-primary" id="language" name="language" required>
                                <option value="" disabled selected>Select Language</option>
                                <option <?php if($contract->language == 'SW'){ echo 'selected';}?> value="SW">Swahili</option>
                                <option <?php if($contract->language == 'ENG'){ echo 'selected';}?> value="ENG">English</option>
                            </select>
                        </div>
                    </div>
                    
                    
                    <div class="col-md-4 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="usd_ex_rate">USD - TZS Exchange Rate</label>
                            <input required class="form-control input-air-primary" id="usd_ex_rate" name="usd_ex_rate"
                                type="text" value="{{ $exchange_rate }}" data-language="en">
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-4 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Security Deposit</label>
                            <input required class="form-control input-air-primary" id="security_deposit"
                                name="security_deposit"
                                value={{ $contract->sd_currency == 'USD' ? $contract->security_deposit : $contract->security_deposit_tzs }}
                                type="text" data-language="en">
                        </div>
                    </div>


                    <div class="col-md-4 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Security Deposit Currency</label>
                            <select required class="form-select input-air-primary" id="sd_currency" name="sd_currency"
                                required>
                                <option value="TZS" {{ $contract->sd_currency == 'TZS' ? 'selected' : '' }}>TZS -
                                    Tanzania Shillings</option>
                                <option value="USD" {{ $contract->sd_currency == 'USD' ? 'selected' : '' }}>USD - US
                                    Dollars</option>
                            </select>
                        </div>
                    </div>


                    <div class="col-md-4 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Parking Spaces</label>
                            <input required class="form-control input-air-primary" id="parking_spaces"
                                name="parking_spaces" value={{ $contract->parking_spaces }} type="number" value=1
                                data-language="en">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Contract Start Date</label>
                            <input class="datepicker-here form-control digits" id="start_date" name="start_date"
                                value="{{ Carbon\Carbon::parse($contract->start_date)->format('m/d/Y') }}" type="text"
                                data-language="en">
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Payment Term(Months)</label>
                            <input required class="form-control input-air-primary" id="months" name="months"
                                value="{{ $contract->months }}" type="number" placeholder="" min="0">
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">No of Terms</label>
                            <input required class="form-control input-air-primary" id="terms" name="terms"
                                value="{{ $contract->terms }}" type="number" placeholder="" min="1" required>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Contract End Date</label>
                            <input required class="form-control input-air-primary" id="end_date" name="end_date"
                                value="{{ Carbon\Carbon::parse($contract->end_date)->format('Y-m-d') }}" type="text"
                                placeholder="" min="{{ Carbon\Carbon::now()->format('Y-m-d') }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Amount for Each Term</label>
                            <input required class="form-control input-air-primary" id="term_amount" name="term_amount"
                                value="{{ $contract->sd_currency == 'USD' ? $contract->term_amount : $contract->term_amount_tzs }}"
                                type="text" placeholder="" readonly>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-sm-12" id="div_total_amount">
                        <div class="mb-3"><label class="form-label" for="name">Total Contract Amount</label>
                            <input required class="form-control input-air-primary" id="total_amount" name="total_amount"
                                value="{{ $contract->sd_currency == 'USD' ? $contract->total_amount : $contract->total_amount_tzs }}"
                                type="text" placeholder="" readonly>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-sm-12" id="div_service_charge">
                        <div class="mb-3"><label class="form-label" for="name">Service Charge per Month</label>
                            <input required class="form-control input-air-primary" id="monthly_service_charge"
                                name="monthly_service_charge"
                                value="{{ $contract->sd_currency == 'USD' ? $contract->monthly_service_charge : $contract->monthly_service_charge_tzs }}"
                                type="text" placeholder="" readonly>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Service Charge Currency</label>
                            <select required class="form-select input-air-primary" id="sc_currency" name="sc_currency"
                                required>
                                <option value="TZS" {{ $contract->sc_currency == 'TZS' ? 'selected' : '' }}>TZS -
                                    Tanzania Shillings</option>
                                <option value="USD" {{ $contract->sc_currency == 'USD' ? 'selected' : '' }}>USD - US
                                    Dollars</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div>
                            <label class="form-label" for="description">Description</label>
                            <textarea class="form-control input-air-primary" name="description" id="description" rows="3">{{ $contract->description }}</textarea>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">

                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">VAT Inclusive</label>
                            <select required class="form-select input-air-primary" id="vat" name="vat"
                                required>
                                <option value="INCLUDE" {{ $contract->vat == 'INCLUDE' ? 'selected' : '' }}>Include VAT
                                </option>
                                <option value="EXCLUDE" {{ $contract->vat == 'EXCLUDE' ? 'selected' : '' }}>Do not Include
                                    VAT </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Service Charge Inclusive</label>
                            <select required class="form-select input-air-primary" id="service_charge_inclusive"
                                name="service_charge_inclusive" required>
                                <option value="INCLUDE"
                                    {{ $contract->service_charge_inclusive == 'INCLUDE' ? 'selected' : '' }}>Include
                                    Service Charge inthe Invoice</option>
                                <option value="EXCLUDE"
                                    {{ $contract->service_charge_inclusive == 'EXCLUDE' ? 'selected' : '' }}>Separate
                                    Service Charge</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-12" style="display: none;">
                        <div class="mb-3"><label class="form-label" for="name">Witholding TAX Inclusive</label>
                            <select required class="form-select input-air-primary" id="wht_inclusive"
                                name="wht_inclusive" required>
                                <option value="0" {{ $contract->wht_inclusive == '0' ? 'selected' : '' }}>Exclude WHT
                                </option>
                                <option value="1" {{ $contract->wht_inclusive == '1' ? 'selected' : '' }}>Include WHT
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Invoice Currency</label>
                            <select required class="form-select input-air-primary" id="invoice_currency"
                                name="invoice_currency" required>
                                <option value="TZS" {{ $contract->invoice_currency == 'TZS' ? 'selected' : '' }}>TZS
                                    Only</option>
                                <option value="BOTH" {{ $contract->invoice_currency == 'BOTH' ? 'selected' : '' }}>Both
                                    TZS and USD</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Contract Currency</label>
                            <select required class="form-select input-air-primary" id="contract_currency"
                                name="contract_currency" required>
                                <option value="TZS" {{ $contract->contract_currency == 'TZS' ? 'selected' : '' }}>TZS
                                </option>
                                <option value="USD" {{ $contract->contract_currency == 'USD' ? 'selected' : '' }}>USD
                                </option>
                            </select>
                        </div>
                    </div>

                    <hr>
                    <div class="row">

                        <div class="col-sm-6">
                            <div class="mb-3"><label class="form-label" for="name">Contract FSP Account</label>
                                <select required class="form-select input-air-primary" id="account_id" name="account_id">

                                    <option value="" disabled selected>Select Contract FSP Account</option>
                                    @foreach ($accounts as $acc)
                                        <option value="{{ $acc->id }}" data_landlord_id="{{ $acc->landlord_id }}"
                                            {{ $contract->account_id == $acc->id ? 'selected' : '' }}>
                                            {{ $acc->acc_name }} - {{ $acc->acc_no }} -{{ $acc->name }}
                                            -{{ $acc->currency }} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="mb-3"><label class="form-label" for="name">Service Charge Account</label>
                                <select required class="form-select input-air-primary" id="account_id" name="sc_account_id">

                            <option value="" disabled selected>Select Service Charge Account</option>
                                    @foreach ($accounts as $acc)
                                        <option value="{{ $acc->id }}" data_landlord_id="{{ $acc->landlord_id }}"
                                            {{ $contract->sc_account_id == $acc->id ? 'selected' : '' }}>
                                            {{ $acc->acc_name }} - {{ $acc->acc_no }} -{{ $acc->name }}
                                            -{{ $acc->currency }} </option>
                                    @endforeach
                                </select>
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
        var landlord_id = $("#structure_id").find(':selected').attr('data_landlord_id');
        $("#account_id option").show();
        $("#account_id option").not(`[data_landlord_id='${landlord_id}']`).hide();

        // Hide Where not Lease
        $('#structure_id').on('change', function() {
            console.log('Hello World: ',$("#structure_id").find(':selected').attr('data_landlord_id'))
            var landlord_id = $("#structure_id").find(':selected').attr('data_landlord_id');
            console.log('Hello World: ',landlord_id)
            $("#property_id option").show();
            $("#property_id option").not(`[data-structure-id='${this.value}']`).hide();
            $("#account_id option").show();
            $("#account_id option").not(`[data_landlord_id='${landlord_id}']`).hide();
        });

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

            var selected_category_id = $("#property_category_id").val();
            $("#property_id option").hide();
            $('#property_id option[data-property-category="' + selected_category_id + '"]').show();
            $("#property_id option").not(`[data-lease-type='${this.value}']`).hide();
            $('#property_id option[data-lease-type="' + 83 + '"]').show();

            if (this.value == 81) {
                $("#total_amount").attr('readonly', true)
                $("#term_amount").attr('readonly', false)
            } else {
                $("#total_amount").attr('readonly', false)
                $("#term_amount").attr('readonly', true)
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
                $("#term_amount").val(($("#property_id").find(':selected').attr('data-rent_price') * months)
                    .toFixed(2));
                $("#total_amount").val(($("#property_id").find(':selected').attr('data-rent_price') * months *
                    terms).toFixed(2));
            } else {
                $("#end_date").val(moment(start_date, "MM/DD/YYYY").add(terms * months, 'M').format("YYYY-MM-DD"));
                $("#term_amount").val($("#property_id").find(':selected').attr('data-selling_price') / terms)
                    .toFixed(2);
                $("#total_amount").val($("#property_id").find(':selected').attr('data-selling_price').toFixed(2));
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
