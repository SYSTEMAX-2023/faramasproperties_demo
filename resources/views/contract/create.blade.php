@extends('index')

@php
  use App\Models\ViewProperty;
  use App\Models\Property;
    use App\Models\Contract;
    use Carbon\Carbon;
    
    $contract_types = App\Models\ContractType::all();
    $accounts = App\Models\Account::all();
       // $properties = App\Models\ViewProperty::where('occupied', 0)->orderBy('name')->get();
    //$properties = App\Models\Property::all();
    
  

    // 1. Get property IDs in contracts with status != 0
    $inActiveContracts = Contract::where('status', '!=', 0)
     ->whereDate('end_date', '>=', Carbon::today())
        ->pluck('property_id')
        ->flatMap(function($ids) {
            return explode(',', $ids);
        })
        ->unique()
        ->toArray();

    // 2. Fetch properties not occupied AND not in active contracts
    $properties = App\Models\Property::whereNotIn('id', $inActiveContracts)
        ->orderBy('name')
        ->get();
    
    $tenants = App\Models\Tenant::all();
    $pcs = App\Models\PropertyCategory::all();
    $lts = App\Models\LeaseType::contract()->get();
    $ppsqm = App\Models\Setting::where('code', 'UNIT_PRICE_PER_SQM')
        ->pluck('value')
        ->first();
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
    $structuresss = App\Models\Structure::whereIn('id', $user_structures)->get();
    $structures = App\Models\Structure::all();
 //dd( $properties);   
@endphp

@section('title')
    Add New Contract
@endsection

<style>

      th,
        td {
            padding: 0.4em 1em;
        }

        .tb_item {
            margin: 3em 0;
        }

        @media print {
            body {
                zoom: 50%;
            }
        }



.multi-select {
  display: flex;
  box-sizing: border-box;
  flex-direction: column;
  position: relative;
  width: 100%;
  user-select: none;
}
.multi-select .multi-select-header {
  border: 1px solid #dee2e6;
  padding: 5px 20px 5px 8px;
  overflow: hidden;
  gap: 6px;
  min-height: 40px;
}
.multi-select .multi-select-header::after {
  content: "";
  display: block;
  position: absolute;
  top: 50%;
  right: 15px;
  transform: translateY(-50%);
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23949ba3' viewBox='0 0 16 16'%3E%3Cpath d='M8 13.1l-8-8 2.1-2.2 5.9 5.9 5.9-5.9 2.1 2.2z'/%3E%3C/svg%3E");
  height: 12px;
  width: 12px;
}
.multi-select .multi-select-header.multi-select-header-active {
  border-color: #c1c9d0;
}
.multi-select .multi-select-header.multi-select-header-active::after {
  transform: translateY(-50%) rotate(180deg);
}
.multi-select .multi-select-header.multi-select-header-active + .multi-select-options {
  display: flex;
}
.multi-select .multi-select-header .multi-select-header-placeholder {
  color: #65727e;
}
.multi-select .multi-select-header .multi-select-header-option {
  display: inline-flex;
  align-items: center;
  background-color: #f3f4f7;
  font-size: 14px;
  padding: 2px 5px;
  border-radius: 5px;
}
.multi-select .multi-select-header .multi-select-header-max {
  font-size: 14px;
  color: #65727e;
}
.multi-select .multi-select-options {
  display: none;
  box-sizing: border-box;
  flex-flow: wrap;
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  z-index: 999;
  margin-top: 5px;
  padding: 2px;
  background-color: #fff;
  border-radius: 5px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  max-height: 200px;
  overflow-y: auto;
  overflow-x: hidden;
}
.multi-select .multi-select-options::-webkit-scrollbar {
  width: 5px;
}
.multi-select .multi-select-options::-webkit-scrollbar-track {
  background: #f0f1f3;
}
.multi-select .multi-select-options::-webkit-scrollbar-thumb {
  background: #cdcfd1;
}
.multi-select .multi-select-options::-webkit-scrollbar-thumb:hover {
  background: #b2b6b9;
}
.multi-select .multi-select-options .multi-select-option, .multi-select .multi-select-options .multi-select-all {
  padding: 4px 12px;
  height: 42px;
}
.multi-select .multi-select-options .multi-select-option .multi-select-option-radio, .multi-select .multi-select-options .multi-select-all .multi-select-option-radio {
  margin-right: 1px;
  height: 16px;
  width: 16px;
  border: 1px solid #ced4da;
  border-radius: 4px;
}
.multi-select .multi-select-options .multi-select-option .multi-select-option-text, .multi-select .multi-select-options .multi-select-all .multi-select-option-text {
  box-sizing: border-box;
  flex: 1;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  color: inherit;
  font-size: 13px;
  line-height: 20px;
}
.multi-select .multi-select-options .multi-select-option.multi-select-selected .multi-select-option-radio, .multi-select .multi-select-options .multi-select-all.multi-select-selected .multi-select-option-radio {
  border-color: #40c979;
  background-color: #40c979;
}
.multi-select .multi-select-options .multi-select-option.multi-select-selected .multi-select-option-radio::after, .multi-select .multi-select-options .multi-select-all.multi-select-selected .multi-select-option-radio::after {
  content: "";
  display: block;
  width: 3px;
  height: 7px;
  margin: 0.12em 0 0 0.27em;
  border: solid #fff;
  border-width: 0 0.15em 0.15em 0;
  transform: rotate(45deg);
}
.multi-select .multi-select-options .multi-select-option.multi-select-selected .multi-select-option-text, .multi-select .multi-select-options .multi-select-all.multi-select-selected .multi-select-option-text {
  color: #40c979;
}
.multi-select .multi-select-options .multi-select-option:hover, .multi-select .multi-select-options .multi-select-option:active, .multi-select .multi-select-options .multi-select-all:hover, .multi-select .multi-select-options .multi-select-all:active {
  background-color: #f3f4f7;
}
.multi-select .multi-select-options .multi-select-all {
  border-bottom: 1px solid #f1f3f5;
  border-radius: 0;
}
.multi-select .multi-select-options .multi-select-search {
  padding: 5px 7px;
  border: 1px solid #dee2e6;
  border-radius: 5px;
  margin: 10px 10px 5px 10px;
  width: 100%;
  outline: none;
  font-size: 13px;
}
.multi-select .multi-select-options .multi-select-search::placeholder {
  color: #b2b5b9;
}
.multi-select .multi-select-header, .multi-select .multi-select-option, .multi-select .multi-select-all {
  display: flex;
  flex-wrap: wrap;
  box-sizing: border-box;
  align-items: center;
  border-radius: 5px;
  cursor: pointer;
  display: flex;
  align-items: center;
  width: 100%;
  font-size: 13px;
  color: #212529;
}


</style>
@section('head')
@endsection
@section('content')
    <div class="card">
        <div class="card-header pb-0">
            <h5>Add New Contract</h5>
        </div>
        <form class="form theme-form" method="POST" action="{{ route('contract_store') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            
            <input type="hidden" id="property_currency" name="property_currency" value="">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Contract Name</label><input required
                                class="form-control input-air-primary" id="name" name="name" type="text"
                                placeholder="">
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
                                    <option value="{{ $pc->id }}">{{ $pc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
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
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Structure</label>
                            <select required class="form-select input-air-primary" id="structure_id" name="structure_id">
                                <option value="" disabled selected>Select Structure</option>
                                @foreach ($structures as $ct)
                                    <option value="{{ $ct->id }}" data-ppsqm="{{ $ct->price_per_sqm }}"  data_landlord_id="{{ $ct->landlord_id }}">
                                        {{ $ct->name }}</option>
                                @endforeach
                            </select>

                             
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Property</label>
                              <select required id="structures" name="structures" data-placeholder="Select Property" multiple data-multi-select>
                                                      @foreach ($properties as $ct)
                                            <option value="{{ $ct->id }}" data-sc="{{ $ct->area * $scpsqm }}"
                                        data-lease-type="{{ $ct->lease_type_id }}"
                                        data-property-category="{{ $ct->property_category_id }}"
                                        data-currency="{{ $ct->currency }}"
                                        data-selling_price="{{ $ct->currency == 'USD' ? $ct->selling_price : $ct->selling_price_tzs }}"
                                        data-rent_price="{{ $ct->currency == 'USD' ? $ct->rent_price : $ct->rent_price_tzs }}"
                                        data-structure-id="{{ $ct->structure_id }}">{{ $ct->name }}</option>
                                            @endforeach
                                 </select>
                                 
                                   <!-- Hidden select that will submit property_id[].
             Note: we add the SAME data-* attributes so we can filter it too. -->
        <select class="form-select input-air-primary" id="property_id" name="property_id[]" multiple hidden>
            @foreach ($properties as $ct)
                <option value="{{ $ct->id }}"
                    data-sc="{{ $ct->area * $scpsqm }}"
                    data-lease-type="{{ $ct->lease_type_id }}"
                    data-property-category="{{ $ct->property_category_id }}"
                    data-currency="{{ $ct->currency }}"
                    data-selling_price="{{ $ct->currency == 'USD' ? $ct->selling_price : $ct->selling_price_tzs }}"
                    data-rent_price="{{ $ct->currency == 'USD' ? $ct->rent_price : $ct->rent_price_tzs }}"
                    data-structure-id="{{ $ct->structure_id }}">
                    {{ $ct->name }}
                </option>
            @endforeach
            </select>


                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Tenant</label>
                            <select required class="form-select input-air-primary" id="tenant_id" name="tenant_id">
                                <option value="" disabled selected>Select Tenant</option>
                                @foreach ($tenants as $ct)
                                    <option value="{{ $ct->id }}">{{ $ct->full_name }}</option>
                                @endforeach
                            </select> 
                        </div>
                    </div>
                      <div class="col-md-4 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Contract Language</label>
                            <select required class="form-select input-air-primary" id="language" name="language" required>
                                <option value="" disabled selected>Select Language</option>
                                <option value="SW">Swahili</option>
                                <option value="ENG">English</option>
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
                                name="security_deposit" type="text" data-language="en">
                        </div>
                    </div>


                    <div class="col-md-4 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Security Deposit Currency</label>
                            <select required class="form-select input-air-primary" id="sd_currency" name="sd_currency"
                                required>
                                <option value="TZS" selected>TZS - Tanzania Shillings</option>
                                <option value="USD" >USD - US Dollars</option>
                            </select>
                        </div>
                    </div>


                    <div class="col-md-4 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Parking Spaces</label>
                            <input required class="form-control input-air-primary" id="parking_spaces"
                                name="parking_spaces" type="number" data-language="en">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Contract Start Date</label>
                            <input required class="datepicker-here form-control digits" id="start_date" name="start_date"
                                type="text" data-language="en">
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Payment Term(Months)</label>
                            <input required class="form-control input-air-primary" id="months" name="months"
                                type="number" placeholder="" min="1">
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">No of Years</label>
                            <input required class="form-control input-air-primary" id="years" name="years"
                                type="number" value="1" placeholder="" min="0.1" step="0.01" required>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Contract End Date</label>
                            <input required class="form-control input-air-primary" id="end_date" name="end_date"
                                type="text" value="" placeholder=""
                                min="{{ Carbon::now()->format('Y-m-d') }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Amount for Each Term</label>
                            <input required class="form-control input-air-primary" id="term_amount" name="term_amount"
                                min="1" type="text" placeholder="" readonly>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-sm-12" id="div_total_amount">
                        <div class="mb-3"><label class="form-label" for="name">Total Contract Amount</label>
                            <input required class="form-control input-air-primary" id="total_amount" name="total_amount"
                                min="1" type="text" placeholder="" readonly>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-sm-12" id="div_service_charge">
                        <div class="mb-3"><label class="form-label" for="name">Service Charge per Month</label>
                            <input required class="form-control input-air-primary" id="monthly_service_charge"
                                name="monthly_service_charge" min="1" type="text" placeholder="">
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-sm-12" id="div_service_charge">
                        <div class="mb-3"><label class="form-label" for="name">Service Charge Currency</label>
                            <select required class="form-select input-air-primary" id="sc_currency" name="sc_currency"
                                required>
                                <option value="TZS" selected>TZS - Tanzania Shillings</option>
                                <option value="USD" >USD - US Dollars</option>
                            </select>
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
                <hr>
                <div class="row">

                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">VAT Inclusive</label>
                            <select required class="form-select input-air-primary" id="vat" name="vat"
                                required>
                                <option value="INCLUDE">Include VAT</option>
                                <option value="EXCLUDE" selected>Do not Include VAT </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Service Charge Inclusive</label>
                            <select required class="form-select input-air-primary" id="service_charge_inclusive"
                                name="service_charge_inclusive" required>
                                <option value="INCLUDE">Include Service Charge inthe Invoice</option>
                                <option value="EXCLUDE" selected>Separate Service Charge</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-12" style="display: none;">
                        <div class="mb-3"><label class="form-label" for="name">Witholding Tax Inclusive</label>
                            <select required class="form-select input-air-primary" id="wht_inclusive"
                                name="wht_inclusive" required>
                                <option value="0" selected>Exclude WHT</option>
                                <option value="1">Include WHT</option>
                            </select>
                        </div>
                    </div>

                    

                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Invoice Currency</label>
                            <select required class="form-select input-air-primary" id="invoice_currency"
                                name="invoice_currency" required>
                                <option value="TZS" selected>TZS Only</option>
                                <option value="BOTH" >Both TZS and USD</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Contract Currency</label>
                            <select required class="form-select input-air-primary" id="contract_currency"
                                name="contract_currency" required>
                                <option value="TZS" selected>TZS</option>
                                <option value="USD">USD</option>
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
                                    <option value="{{ $acc->id }}" 
                                        data_landlord_id="{{ $acc->landlord_id }}">
                                        {{ $acc->acc_name }} - {{ $acc->acc_no }} -{{ $acc->name }} -{{ $acc->currency }} </option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    <div class="col-sm-6">
                        <div class="mb-3"><label class="form-label" for="name">Service Charge Account</label>
                            <select required class="form-select input-air-primary" id="account_id" name="sc_account_id">

                                <option value="" disabled selected>Select Service Charge Account</option>
                                @foreach ($accounts as $acc)
                                    <option value="{{ $acc->id }}" 
                                        data_landlord_id="{{ $acc->landlord_id }}">
                                        {{ $acc->acc_name }} - {{ $acc->acc_no }} -{{ $acc->name }} -{{ $acc->currency }} </option>
                                @endforeach
                            </select>
                        </div>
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
$(document).ready(function() {

    // ---------- Utility functions ----------
    function attrVal($el, name) {
        return $el.attr(name) === undefined ? '' : String($el.attr(name));
    }

    // Sync MultiSelect hidden inputs to #property_id
    function syncHiddenFromMultiSelect() {
        const selectedValues = $('.multi-select input[name="structures[]"]').map(function() { return $(this).val(); }).get();
        $('#property_id option').prop('selected', false);
        selectedValues.forEach(val => $('#property_id option[value="' + val + '"]').prop('selected', true));
        updatePropertyValues();
    }

    // Update computed totals
    function updatePropertyValues() {
        const selectedValues = $('.multi-select input[name="structures[]"]').map(function() { return $(this).val(); }).get();
        let totalSecurity = 0, totalService = 0;
        selectedValues.forEach(val => {
            const $opt = $('#property_id option[value="' + val + '"]');
            if ($opt.length) {
                const rentPrice = parseFloat($opt.attr('data-rent_price') || 0);
                totalSecurity += rentPrice;
                totalService += rentPrice / 5;
            }
        });
        $('#security_deposit').val(totalSecurity.toFixed(2));
        $('#monthly_service_charge').val(totalService.toFixed(2));
    }

    // Apply filter to MultiSelect and hidden #property_id
    function applyPropertyFilter() {
        const selectedStructure = String($('#structure_id').val() || '');
        const selectedCategory = String($('#property_category_id').val() || '');

        $('.multi-select-option').each(function() {
            const $opt = $(this);
            const structureId = attrVal($opt, 'data-structure-id');
            const categoryId = attrVal($opt, 'data-property-category');
            const matches = (!selectedStructure || structureId === selectedStructure) &&
                            (!selectedCategory  || categoryId === selectedCategory);
            $opt.toggle(matches);

            // Unselect hidden options to prevent incorrect selection
            if (!matches && $opt.hasClass('multi-select-selected')) $opt.click();
        });
        
               
            console.log('Hello World: ',$("#structure_id").find(':selected').attr('data_landlord_id'))
            var landlord_id = $("#structure_id").find(':selected').attr('data_landlord_id');
            console.log('Hello World: ',landlord_id)
            // $("#property_id option").show();
            // $("#property_id option").not(`[data-structure-id='${this.value}']`).hide();
            $("#account_id option").show();
            $("#account_id option").not(`[data_landlord_id='${landlord_id}']`).hide();
      

        // Sync hidden select
        syncHiddenFromMultiSelect();
    }

    // ---------- MultiSelect initialization ----------
    document.querySelectorAll('[data-multi-select]').forEach(select => new MultiSelect(select));

    // MutationObserver for MultiSelect hidden inputs
    const multiContainer = document.getElementById('structures');
    if (multiContainer) {
        const observer = new MutationObserver(syncHiddenFromMultiSelect);
        observer.observe(multiContainer, { childList: true, subtree: true });
    }

    // ---------- Event bindings ----------
    $('#structure_id, #property_category_id').on('change', applyPropertyFilter);

    // When user manually selects a property in hidden select
    $(document).on('change', '#property_id', function() {
        updatePropertyValues();
    });

    // Calculate end date / amounts when months, years, or start date change
    $('#months, #years, #start_date').on('input change', function() {
        const lease_type = $("#lease_type_id").val();
        const years = parseFloat($("#years").val()) || 0;
        const months = parseFloat($("#months").val()) || 0;
        const start_date = $("#start_date").val();

        const selectedOptions = Array.from(document.querySelectorAll('.multi-select-option.multi-select-selected'));
        if (!selectedOptions.length) return;

        let totalRent = 0, totalSelling = 0;
        selectedOptions.forEach(opt => {
            totalRent += parseFloat(opt.dataset.rent_price || 0);
            totalSelling += parseFloat(opt.dataset.selling_price || 0);
        });

        const endDate = moment(start_date, "MM/DD/YYYY").add(years * 12, 'M').format("YYYY-MM-DD");
        $("#end_date").val(endDate);

        if (lease_type == 81) { // Rent
            $("#term_amount").val((totalRent * months).toFixed(2));
            $("#total_amount").val((totalRent * years * 12).toFixed(2));
        } else { // Sale
            $("#term_amount").val((totalSelling * months / 12 / years).toFixed(2));
            $("#total_amount").val(totalSelling.toFixed(2));
        }
    });

    // Sync term_amount / total_amount
    $('#total_amount').on('input', function() {
        const lease_type = $("#lease_type_id").val();
        const years = parseFloat($("#years").val()) || 0;
        const months = parseFloat($("#months").val()) || 0;
        if (lease_type == 81) {
            $("#term_amount").val(($("#total_amount").val() / months).toFixed(2));
        } else {
            $("#term_amount").val(($("#total_amount").val() * months / 12 / years).toFixed(2));
        }
    });

    $('#term_amount').on('input', function() {
        const years = parseFloat($("#years").val()) || 0;
        const months = parseFloat($("#months").val()) || 0;
        $("#total_amount").val(($('#term_amount').val() * 12 * years / months).toFixed(2));
    });

    // ---------- Initial filter ----------
    applyPropertyFilter();

});
</script>




<script>
/*
* Created by David Adams
* https://codeshack.io/multi-select-dropdown-html-javascript/
*
* Released under the MIT license
*/
class MultiSelect {

    constructor(element, options = {}) {
        let defaults = {
            placeholder: 'Select item(s)',
            max: null,
            search: true,
            selectAll: true,
            listAll: true,
            closeListOnItemSelect: false,
            name: '',
            width: '',
            height: '',
            dropdownWidth: '',
            dropdownHeight: '',
            data: [],
            onChange: function() {},
            onSelect: function() {},
            onUnselect: function() {}
        };
        this.options = Object.assign(defaults, options);
        this.selectElement = typeof element === 'string' ? document.querySelector(element) : element;
        for(const prop in this.selectElement.dataset) {
            if (this.options[prop] !== undefined) {
                this.options[prop] = this.selectElement.dataset[prop];
            }
        }
        
        this.name = this.selectElement.getAttribute('name') ? this.selectElement.getAttribute('name') : 'multi-select-' + Math.floor(Math.random() * 1000000);
        if (!this.options.data.length) {
            let options = this.selectElement.querySelectorAll('option');
            for (let i = 0; i < options.length; i++) {
                this.options.data.push({
                    value: options[i].value,
                    text: options[i].innerHTML,
                    selected: options[i].selected,
                    html: options[i].getAttribute('data-html')
                });
            }
        }
        this.element = this._template();
        this.selectElement.replaceWith(this.element);
        this._updateSelected();
        this._eventHandlers();
    }
    
    _template() {
    let optionsHTML = '';
    for (let i = 0; i < this.data.length; i++) {

        // Collect all data-* attributes from the original option
        let dataAttributes = '';
        const originalOption = this.selectElement.querySelector(`option[value="${this.data[i].value}"]`);
        if (originalOption) {
            Array.from(originalOption.attributes).forEach(attr => {
                if (attr.name.startsWith('data-')) {
                    dataAttributes += ` ${attr.name}="${attr.value}"`;
                }
            });
        }

        optionsHTML += `
            <div class="multi-select-option${this.selectedValues.includes(this.data[i].value) ? ' multi-select-selected' : ''}" 
                 data-value="${this.data[i].value}"${dataAttributes}>
                <span class="multi-select-option-radio"></span>
                <span class="multi-select-option-text">${this.data[i].html ? this.data[i].html : this.data[i].text}</span>
            </div>
        `;
    }

    let selectAllHTML = '';
    if (this.options.selectAll === true || this.options.selectAll === 'true') {
        selectAllHTML = `<div class="multi-select-all">
            <span class="multi-select-option-radio"></span>
            <span class="multi-select-option-text">Select all</span>
        </div>`;
    }

    let template = `
        <div class="multi-select ${this.name}"${this.selectElement.id ? ' id="' + this.selectElement.id + '"' : ''} style="${this.width ? 'width:' + this.width + ';' : ''}${this.height ? 'height:' + this.height + ';' : ''}">
            ${this.selectedValues.map(value => `<input type="hidden" name="${this.name}[]" value="${value}">`).join('')}
            <div class="multi-select-header" style="${this.width ? 'width:' + this.width + ';' : ''}${this.height ? 'height:' + this.height + ';' : ''}">
                <span class="multi-select-header-max">${this.options.max ? this.selectedValues.length + '/' + this.options.max : ''}</span>
                <span class="multi-select-header-placeholder">${this.placeholder}</span>
            </div>
            <div class="multi-select-options" style="${this.options.dropdownWidth ? 'width:' + this.options.dropdownWidth + ';' : ''}${this.options.dropdownHeight ? 'height:' + this.options.dropdownHeight + ';' : ''}">
                ${this.options.search === true || this.options.search === 'true' ? '<input type="text" class="multi-select-search" placeholder="Search...">' : ''}
                ${selectAllHTML}
                ${optionsHTML}
            </div>
        </div>
    `;
    let element = document.createElement('div');
    element.innerHTML = template;
    return element;
}




    _eventHandlers() {
        let headerElement = this.element.querySelector('.multi-select-header');
        this.element.querySelectorAll('.multi-select-option').forEach(option => {
            option.onclick = () => {
                let selected = true;
                if (!option.classList.contains('multi-select-selected')) {
                    if (this.options.max && this.selectedValues.length >= this.options.max) {
                        return;
                    }
                    option.classList.add('multi-select-selected');
                    if (this.options.listAll === true || this.options.listAll === 'true') {
                        if (this.element.querySelector('.multi-select-header-option')) {
                            let opt = Array.from(this.element.querySelectorAll('.multi-select-header-option')).pop();
                            opt.insertAdjacentHTML('afterend', `<span class="multi-select-header-option" data-value="${option.dataset.value}">${option.querySelector('.multi-select-option-text').innerHTML}</span>`);
                        } else {
                            headerElement.insertAdjacentHTML('afterbegin', `<span class="multi-select-header-option" data-value="${option.dataset.value}">${option.querySelector('.multi-select-option-text').innerHTML}</span>`);
                        }
                    }
                    this.element.querySelector('.multi-select').insertAdjacentHTML('afterbegin', `<input type="hidden" name="${this.name}[]" value="${option.dataset.value}">`);
                    this.data.filter(data => data.value == option.dataset.value)[0].selected = true;
                } else {
                    option.classList.remove('multi-select-selected');
                    this.element.querySelectorAll('.multi-select-header-option').forEach(headerOption => headerOption.dataset.value == option.dataset.value ? headerOption.remove() : '');
                    this.element.querySelector(`input[value="${option.dataset.value}"]`).remove();
                    this.data.filter(data => data.value == option.dataset.value)[0].selected = false;
                    selected = false;
                }
                if (this.options.listAll === false || this.options.listAll === 'false') {
                    if (this.element.querySelector('.multi-select-header-option')) {
                        this.element.querySelector('.multi-select-header-option').remove();
                    }
                    headerElement.insertAdjacentHTML('afterbegin', `<span class="multi-select-header-option">${this.selectedValues.length} selected</span>`);
                }
                if (!this.element.querySelector('.multi-select-header-option')) {
                    headerElement.insertAdjacentHTML('afterbegin', `<span class="multi-select-header-placeholder">${this.placeholder}</span>`);
                } else if (this.element.querySelector('.multi-select-header-placeholder')) {
                    this.element.querySelector('.multi-select-header-placeholder').remove();
                }
                if (this.options.max) {
                    this.element.querySelector('.multi-select-header-max').innerHTML = this.selectedValues.length + '/' + this.options.max;
                }
                if (this.options.search === true || this.options.search === 'true') {
                    this.element.querySelector('.multi-select-search').value = '';
                }
                // this.element.querySelectorAll('.multi-select-option').forEach(option => option.style.display = 'flex');
                // Keep filtered options visible, hide others
const selectedStructure = String($('#structure_id').val() || '');
const selectedCategory = String($('#property_category_id').val() || '');
this.element.querySelectorAll('.multi-select-option').forEach(option => {
    const structureId = option.dataset.structureId;
    const categoryId = option.dataset.propertyCategory;
    const matches = (!selectedStructure || structureId === selectedStructure) &&
                    (!selectedCategory || categoryId === selectedCategory);
    option.style.display = matches ? 'flex' : 'none';
});

                if (this.options.closeListOnItemSelect === true || this.options.closeListOnItemSelect === 'true') {
                    headerElement.classList.remove('multi-select-header-active');
                }

                // ALERT selected properties whenever selection changes
                // alert('Selected Properties: ' + this.selectedValues.join(', '));

                this.options.onChange(option.dataset.value, option.querySelector('.multi-select-option-text').innerHTML, option);
                if (selected) {
                    this.options.onSelect(option.dataset.value, option.querySelector('.multi-select-option-text').innerHTML, option);
                } else {
                    this.options.onUnselect(option.dataset.value, option.querySelector('.multi-select-option-text').innerHTML, option);
                }
            };
        });

        headerElement.onclick = () => headerElement.classList.toggle('multi-select-header-active');
        if (this.options.search === true || this.options.search === 'true') {
            let search = this.element.querySelector('.multi-select-search');
            search.oninput = () => {
                this.element.querySelectorAll('.multi-select-option').forEach(option => {
                    option.style.display = option.querySelector('.multi-select-option-text').innerHTML.toLowerCase().indexOf(search.value.toLowerCase()) > -1 ? 'flex' : 'none';
                });
            };
        }
        if (this.options.selectAll === true || this.options.selectAll === 'true') {
            let selectAllButton = this.element.querySelector('.multi-select-all');
            selectAllButton.onclick = () => {
                let allSelected = selectAllButton.classList.contains('multi-select-selected');
                this.element.querySelectorAll('.multi-select-option').forEach(option => {
                    let dataItem = this.data.find(data => data.value == option.dataset.value);
                    if (dataItem && ((allSelected && dataItem.selected) || (!allSelected && !dataItem.selected))) {
                        option.click();
                    }
                });
                selectAllButton.classList.toggle('multi-select-selected');
            };
        }
        if (this.selectElement.id && document.querySelector('label[for="' + this.selectElement.id + '"]')) {
            document.querySelector('label[for="' + this.selectElement.id + '"]').onclick = () => {
                headerElement.classList.toggle('multi-select-header-active');
            };
        }
        document.addEventListener('click', event => {
            if (!event.target.closest('.' + this.name) && !event.target.closest('label[for="' + this.selectElement.id + '"]')) {
                headerElement.classList.remove('multi-select-header-active');
            }
        });
    }

    _updateSelected() {
        if (this.options.listAll === true || this.options.listAll === 'true') {
            this.element.querySelectorAll('.multi-select-option').forEach(option => {
                if (option.classList.contains('multi-select-selected')) {
                    this.element.querySelector('.multi-select-header').insertAdjacentHTML('afterbegin', `<span class="multi-select-header-option" data-value="${option.dataset.value}">${option.querySelector('.multi-select-option-text').innerHTML}</span>`);
                }
            });
        } else {
            if (this.selectedValues.length > 0) {
                this.element.querySelector('.multi-select-header').insertAdjacentHTML('afterbegin', `<span class="multi-select-header-option">${this.selectedValues.length} selected</span>`);
            }
        }
        if (this.element.querySelector('.multi-select-header-option')) {
            this.element.querySelector('.multi-select-header-placeholder').remove();
        }
    }

    get selectedValues() {
        return this.data.filter(data => data.selected).map(data => data.value);
    }

    get selectedItems() {
        return this.data.filter(data => data.selected);
    }

    set data(value) {
        this.options.data = value;
    }

    get data() {
        return this.options.data;
    }

    set selectElement(value) {
        this.options.selectElement = value;
    }

    get selectElement() {
        return this.options.selectElement;
    }

    set element(value) {
        this.options.element = value;
    }

    get element() {
        return this.options.element;
    }

    set placeholder(value) {
        this.options.placeholder = value;
    }

    get placeholder() {
        return this.options.placeholder;
    }

    set name(value) {
        this.options.name = value;
    }

    get name() {
        return this.options.name;
    }

    set width(value) {
        this.options.width = value;
    }

    get width() {
        return this.options.width;
    }

    set height(value) {
        this.options.height = value;
    }

    get height() {
        return this.options.height;
    }

}

// Initialize all multi-select dropdowns
document.querySelectorAll('[data-multi-select]').forEach(select => new MultiSelect(select));
</script>


@endsection