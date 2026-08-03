@extends('index')

@php
    $lts = App\Models\LeaseType::contract()->get();
    $user_structures = \Auth::user()
        ->structures()
        ->pluck('id')
        ->toArray();
    $structures = App\Models\Structure::whereIn('id', $user_structures)->get();


    $currency = 'TZS';
    $req_type = '';
    $structure_items = [];
    $req_start_date = '';
    $req_end_date = '';

    $totalIncome = 0;
    $dateFrom = '';
    $dateTo = '';


    if (isset($data['inputs'])) {
        $currency = $data['inputs']['currency'];
        $req_type = $data['inputs']['report_type'];
        $structure_items = $data['inputs']['structures'];
        $req_start_date = substr($data['inputs']['start_date'],0,10);
        $req_end_date = substr($data['inputs']['end_date'],0,10);

        $dateFrom = Carbon\Carbon::parse($data['inputs']['start_date'])->startOfDay();
        $dateTo = Carbon\Carbon::parse($data['inputs']['end_date'])->endOfDay();
    }
@endphp

@section('title')
    Finance Report
@endsection

@section('head')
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
@endsection
@section('content')

    <div class="container">
        <div class="row">
            <div class="col-sm-12 card">
                <div class="card-header pb-0">
                    <h5>Billings Reports</h5>
                </div>
                <hr>
                <div class="card-body">
                    <form class="form theme-form" method="POST" action="{{ route('finance_report') }}"
                        enctype="multipart/form-data">
                        {{ csrf_field() }}

                        <div class="row">
                            <div class="col-lg-2 col-md-6 col-sm-12">
                                <div class="mb-3"><label class="form-label" for="name">Start Date</label>
                                    <input class="datepicker-here form-control digits" id="start_date" name="start_date"
                                        type="text" placeholder=""
                                        value='{{ $req_start_date == '' ? Carbon\Carbon::now()->subYears(1)->format('Y-m-d') : $req_start_date }}' data-language="en">
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 col-sm-12">
                                <div class="mb-3"><label class="form-label" for="name">End Date</label>
                                    <input class="datepicker-here form-control digits" id="end_date" name="end_date"
                                        type="text" placeholder=""
                                        value='{{  $req_end_date == '' ? Carbon\Carbon::now()->addDays(1)->format('Y-m-d') : $req_end_date  }}' data-language="en">
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="mb-3"><label class="form-label" for="name">Structures</label>

<!--                                <select required id="structures" name="structures[]" data-placeholder="Select Structure" multiple data-multi-select>-->
<!--    @foreach ($structures as $structure)-->
<!--        <option value="{{ $structure->id }}" {{ in_array($structure->id, $structure_items) ? 'selected' : '' }}>-->
<!--            {{ $structure->name }}-->
<!--        </option>-->
<!--    @endforeach-->
<!--</select>-->



                             <select required id="structures" name="structures" data-placeholder="Select Structure" multiple data-multi-select>
                                                  @foreach ($structures as $structure)
                                         <option value="{{ $structure->id }}" {{ in_array($structure->id, $structure_items)? 'selected' : '' }}>  {{ $structure->name }}</option>
                                        @endforeach
                             </select>

                                    <select  class="form-select input-air-primary" id="structures2"
                                        name="structures2[]" multiple hidden>
                                        @foreach ($structures as $structure)
                                         <option value="{{ $structure->id }}" {{ in_array($structure->id, $structure_items)? 'selected' : '' }}>  {{ $structure->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="mb-3"><label class="form-label" for="name">Report Type</label>
                                    <select required class="form-select input-air-primary" id="report_type"
                                        name="report_type">
                                        @can('REPORT_GENERAL_COLLECTIONS')
                                            <option value="general_collection"
                                                {{ $req_type === 'general_collection' ? 'selected' : '' }}>General Collections
                                                Report</option>
                                        @endcan
                                        @can('REPORT_GENERAL_EXECUTIVE')
                                            <option value="general_executive"
                                                {{ $req_type === 'general_executive' ? 'selected' : '' }}>General Executive
                                                Report</option>
                                        @endcan
                                        @can('REPORT_SERVICE_CHARGE_COLLECTIONS')
                                            <option value="service_charge_collection"
                                                {{ $req_type === 'service_charge_collection' ? 'selected' : '' }}>Service Charge
                                                Collections Report</option>
                                        @endcan
                                        @can('REPORT_RENT_COLLECTIONS')
                                            <option value="rent_collection"
                                                {{ $req_type === 'rent_collection' ? 'selected' : '' }}>Rent Collections Report
                                            </option>
                                        @endcan
                                        @can('REPORT_SERVICE_BILLS_COLLECTIONS')
                                            <option value="bills_collection"
                                                {{ $req_type === 'bills_collection' ? 'selected' : '' }}>Service Bills
                                                Collections Report</option>
                                        @endcan
                                        @can('REPORT_SERVICE_CHARGE_DUE')
                                            <option value="service_charge_due"
                                                {{ $req_type === 'service_charge_due' ? 'selected' : '' }}>Service Charge Due
                                                Report</option>
                                        @endcan
                                        
                                        @can('REPORT_GENERAL_COLLECTIONS')
                                            <option value="security_deposit"
                                                {{ $req_type === 'security_deposit' ? 'selected' : '' }}>Security Deposit
                                                Report</option>
                                         @endcan     
                                                
                                        @can('REPORT_RENT_DUE')
                                            <option value="rent_due" {{ $req_type === 'rent_due' ? 'selected' : '' }}>Rent Due
                                                Report</option>
                                        @endcan
                                        @can('REPORT_BILLS_DUE')
                                            <option value="bills_due" {{ $req_type === 'bills_due' ? 'selected' : '' }}>Bills
                                                Due Report</option>
                                        @endcan
                                        {{-- @can('REPORT_DAY_RENTAL_COLLECTIONS')
                                            <option value="day_rental" {{ $req_type == 'day_rental' ? 'selected' : '' }}>Day
                                                Rental Collections Report</option>
                                        @endcan --}}
                                        @can('REPORT_EXPENSES_REPORT')
                                            <option value="expenses" {{ $req_type === 'expenses' ? 'selected' : '' }}>Expenses
                                                Report Report</option>
                                        @endcan
                                        @can('REPORT_INCOME_REPORT')
                                            <option value="income" {{ $req_type === 'income' ? 'selected' : '' }}>Income Report
                                            </option>
                                        @endcan
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 col-sm-12">
                                <div class="mb-3"><label class="form-label" for="name">Currency</label>
                                    <select class="form-select input-air-primary" id="currency" name="currency"
                                        required>
                                        <option value="TZS" {{ $currency === 'TZS' ? 'selected' : '' }}>TZS - TZ Shillings</option>
                                        <option value="USD" {{ $currency === 'USD' ? 'selected' : '' }}>USD - US Dollars</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col">
                                <div>
                                    <button class="btn btn-primary" type="submit">Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @isset($data['income'])
                <div class="col-sm-12 card">
                    <div class="card-body">
                        <div class="row">
                            <div>
                                <button data-id="tb_finance" onclick="printContent('tb_finance');"
                                    class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                    style="float: right; margin-left: 2em" type="button"><i
                                        data-feather="printer"></i>Print</button>
                                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                    onclick="fnExcelReport1('tb_finance');" style="float: right; margin-left: 2em"
                                    type="button"><i data-feather="file-text"></i>Download Excel</button>
                            </div>
                        </div>
                        <hr>

                        <div class="table-responsive">
                            <table id="tb_finance" class="table ">
                                <thead>
                                    <tr>
                                        <th colspan="2">
                                            <h2 class="text-center"> {{ $data['report_name'] }} - {{ $currency }}</h2>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>Income</th>
                                        <th>Collection</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($currency === 'USD')
                                        <tr>
                                            <td class="">Rent collections</td>
                                            <td class="">
{{--                                                {{ number_format(--}}
{{--                                                    DB::table('invoices')--}}
{{--                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')--}}
{{--                                                    ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')--}}
{{--                                                    ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')--}}
{{--                                                    ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')--}}
{{--                                                    ->where('invoices.invoice_category_id', 92)--}}
{{--                                                    ->where('contracts.lease_type_id', 81)--}}
{{--                                                    ->where('payments.created_at', '>=', $data['inputs']['start_date'])--}}
{{--                                                    ->where('payments.created_at', '<=', $data['inputs']['end_date'])--}}
{{--                                                    ->select(DB::raw('SUM(payments.amount) as sum'))->value('sum'),--}}
{{--                                                    2--}}
{{--                                                ) }}--}}

                                                @php
                                                    $rentCollections = DB::table('invoices')
                                                        ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                        ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                        ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                        ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                        ->whereIn('properties.structure_id', $structure_items)
                                                        ->where('invoices.invoice_category_id', 92)
                                                        ->where('contracts.lease_type_id', 81)
                                                        ->whereBetween('payments.created_at', [$dateFrom, $dateTo])
                                                        ->sum('payments.amount');
                                                @endphp
                                                {{ number_format($rentCollections, 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="">House Sales collections</td>
                                            <td class="">
{{--                                                {{ number_format(--}}
{{--                                                    DB::table('invoices')--}}
{{--                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')--}}
{{--                                                    ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')--}}
{{--                                                    ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')--}}
{{--                                                    ->where('contracts.lease_type_id', 82)--}}
{{--                                                    ->where('payments.created_at', '>=', $data['inputs']['start_date'])--}}
{{--                                                    ->where('payments.created_at', '<=', $data['inputs']['end_date'])--}}
{{--                                                    ->select(DB::raw('SUM(payments.amount) as sum'))->value('sum'),--}}
{{--                                                    2--}}
{{--                                                ) }}--}}

                                                @php
                                                    $houseSalesCollections = DB::table('invoices')
                                                        ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                        ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                        ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                        ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                        ->whereIn('properties.structure_id', $structure_items)
                                                        ->where('invoices.invoice_category_id', 92)
                                                        ->where('contracts.lease_type_id', 82)
                                                        ->whereBetween('payments.created_at', [$dateFrom, $dateTo])
                                                        ->sum('payments.amount');
                                                @endphp
                                                {{ number_format($houseSalesCollections, 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="">Daily Rental Collections</td>
                                            <td class="">
                                                @php
                                                 /*$paid_amount = DB::table('invoices')
                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                    ->where('invoices.invoice_category_id', 93)
                                                    ->where('payments.created_at', '>=', $data['inputs']['start_date'])
                                                    ->where('payments.created_at', '<=', $data['inputs']['end_date'])
                                                    ->select(DB::raw('SUM(payments.amount) as sum'))
                                                    ->value('sum');
                                                    echo number_format($paid_amount,2);*/

                                                    $dayRentCollections = DB::table('invoices')
                                                        ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                        ->leftJoin('contracts', 'contracts.id', '=', 'invoices.contract_id')
                                                        ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                        ->whereIn('properties.structure_id', $structure_items)
                                                        ->where('invoices.invoice_category_id', 93)
                                                        ->whereBetween('payments.created_at', [$dateFrom,$dateTo])
                                                        ->sum('payments.amount')
                                                @endphp
                                                {{ number_format($dayRentCollections, 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="">Service Bills Collections</td>
                                            <td class="">
{{--                                                {{ number_format(--}}
{{--                                                    DB::table('invoices')--}}
{{--                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')--}}
{{--                                                    ->where('invoices.invoice_category_id', 91)--}}
{{--                                                    ->where('payments.created_at', '>=', $data['inputs']['start_date'])--}}
{{--                                                    ->where('payments.created_at', '<=', $data['inputs']['end_date'])--}}
{{--                                                    ->select(DB::raw('SUM(payments.amount) as sum'))->value('sum'),--}}
{{--                                                    2--}}
{{--                                                ) }}--}}

                                                @php
                                                    $serviceBillsCollections = DB::table('invoices')
                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                    ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                    ->whereIn('properties.structure_id', $structure_items)
                                                    ->where('invoices.invoice_category_id', 91)
                                                    //->where('contracts.lease_type_id', 81)
                                                    ->whereBetween('payments.created_at', [$dateFrom, $dateTo])
                                                    ->sum('payments.amount');
                                                @endphp
                                                {{ number_format($serviceBillsCollections, 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="">Service Charge Collections</td>
                                            <td class="">
{{--                                                {{ number_format(--}}
{{--                                                    DB::table('invoices')--}}
{{--                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')--}}
{{--                                                    ->where('invoices.invoice_category_id', 95)--}}
{{--                                                    ->where('payments.created_at', '>=', $data['inputs']['start_date'])--}}
{{--                                                    ->where('payments.created_at', '<=', $data['inputs']['end_date'])--}}
{{--                                                    ->select(DB::raw('SUM(payments.amount) as sum'))->value('sum'),--}}
{{--                                                    2--}}
{{--                                                ) }}--}}

                                                @php
                                                    $serviceChargeCollections = DB::table('invoices')
                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                    ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                    ->whereIn('properties.structure_id', $structure_items)
                                                    ->where('invoices.invoice_category_id', 95)
                                                    //->where('contracts.lease_type_id', 81)
                                                    ->whereBetween('payments.created_at', [$dateFrom, $dateTo])
                                                    ->sum('payments.amount');
                                                @endphp
                                                {{ number_format($serviceBillsCollections, 2) }}
                                            </td>
                                        </tr>
                                        <tr style="font-weight: bold; background-color: #14224f0d">
                                            <td class="text-right" style="" colspan="">Total Collections</td>
                                            <td class="">
{{--                                                {{ number_format(--}}
{{--                                                    DB::table('invoices')--}}
{{--                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')--}}
{{--                                                    ->where('payments.created_at', '>=', $data['inputs']['start_date'])--}}
{{--                                                    ->where('payments.created_at', '<=', $data['inputs']['end_date'])--}}
{{--                                                    ->select(DB::raw('SUM(payments.amount) as sum'))->value('sum'),--}}
{{--                                                    2--}}
{{--                                                ) }}--}}

                                                @php $totalIncome = array_sum([$rentCollections,$houseSalesCollections,$dayRentCollections,$serviceBillsCollections,$serviceChargeCollections]) @endphp
                                                {{ number_format($totalIncome, 2) }}
                                            </td>
                                            <td class=""></td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td class="">Rent collections</td>
                                            <td class="">
                                                {{--                                                {{ number_format(--}}
                                                {{--                                                    DB::table('invoices')--}}
                                                {{--                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')--}}
                                                {{--                                                    ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')--}}
                                                {{--                                                    ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')--}}
                                                {{--                                                    ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')--}}
                                                {{--                                                    ->where('invoices.invoice_category_id', 92)--}}
                                                {{--                                                    ->where('contracts.lease_type_id', 81)--}}
                                                {{--                                                    ->where('payments.created_at', '>=', $data['inputs']['start_date'])--}}
                                                {{--                                                    ->where('payments.created_at', '<=', $data['inputs']['end_date'])--}}
                                                {{--                                                    ->select(DB::raw('SUM(payments.amount_tzs) as sum'))->value('sum'),--}}
                                                {{--                                                    2--}}
                                                {{--                                                ) }}--}}

                                                @php
                                                    $rentCollections = DB::table('invoices')
                                                        ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                        ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                        ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                        ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                        ->whereIn('properties.structure_id', $structure_items)
                                                        ->where('invoices.invoice_category_id', 92)
                                                        ->where('contracts.lease_type_id', 81)
                                                        ->whereBetween('payments.created_at', [$dateFrom, $dateTo])
                                                        ->sum('payments.amount_tzs');
                                                @endphp
                                                {{ number_format($rentCollections, 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="">House Sales collections</td>
                                            <td class="">
                                                {{--                                                {{ number_format(--}}
                                                {{--                                                    DB::table('invoices')--}}
                                                {{--                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')--}}
                                                {{--                                                    ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')--}}
                                                {{--                                                    ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')--}}
                                                {{--                                                    ->where('contracts.lease_type_id', 82)--}}
                                                {{--                                                    ->where('payments.created_at', '>=', $data['inputs']['start_date'])--}}
                                                {{--                                                    ->where('payments.created_at', '<=', $data['inputs']['end_date'])--}}
                                                {{--                                                    ->select(DB::raw('SUM(payments.amount_tzs) as sum'))->value('sum'),--}}
                                                {{--                                                    2--}}
                                                {{--                                                ) }}--}}

                                                @php
                                                    $houseSalesCollections = DB::table('invoices')
                                                        ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                        ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                        ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                        ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                        ->whereIn('properties.structure_id', $structure_items)
                                                        ->where('invoices.invoice_category_id', 92)
                                                        ->where('contracts.lease_type_id', 82)
                                                        ->whereBetween('payments.created_at', [$dateFrom, $dateTo])
                                                        ->sum('payments.amount_tzs');
                                                @endphp
                                                {{ number_format($houseSalesCollections, 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="">Daily Rental Collections</td>
                                            <td class="">
                                                @php
                                                    /*$paid_amount = DB::table('invoices')
                                                       ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                       ->where('invoices.invoice_category_id', 93)
                                                       ->where('payments.created_at', '>=', $data['inputs']['start_date'])
                                                       ->where('payments.created_at', '<=', $data['inputs']['end_date'])
                                                       ->select(DB::raw('SUM(payments.amount_tzs) as sum'))
                                                       ->value('sum');
                                                       echo number_format($paid_amount,2);*/

                                                       $dayRentCollections = DB::table('invoices')
                                                           ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                           ->leftJoin('contracts', 'contracts.id', '=', 'invoices.contract_id')
                                                           ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                           ->whereIn('properties.structure_id', $structure_items)
                                                           ->where('invoices.invoice_category_id', 93)
                                                           ->whereBetween('payments.created_at', [$dateFrom,$dateTo])
                                                           ->sum('payments.amount_tzs')
                                                @endphp
                                                {{ number_format($dayRentCollections, 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="">Service Bills Collections</td>
                                            <td class="">
                                                {{--                                                {{ number_format(--}}
                                                {{--                                                    DB::table('invoices')--}}
                                                {{--                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')--}}
                                                {{--                                                    ->where('invoices.invoice_category_id', 91)--}}
                                                {{--                                                    ->where('payments.created_at', '>=', $data['inputs']['start_date'])--}}
                                                {{--                                                    ->where('payments.created_at', '<=', $data['inputs']['end_date'])--}}
                                                {{--                                                    ->select(DB::raw('SUM(payments.amount_tzs) as sum'))->value('sum'),--}}
                                                {{--                                                    2--}}
                                                {{--                                                ) }}--}}

                                                @php
                                                    $serviceBillsCollections = DB::table('invoices')
                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                    ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                    ->whereIn('properties.structure_id', $structure_items)
                                                    ->where('invoices.invoice_category_id', 91)
                                                    //->where('contracts.lease_type_id', 81)
                                                    ->whereBetween('payments.created_at', [$dateFrom, $dateTo])
                                                    ->sum('payments.amount_tzs');
                                                @endphp
                                                {{ number_format($serviceBillsCollections, 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="">Service Charge Collections</td>
                                            <td class="">
                                                {{--                                                {{ number_format(--}}
                                                {{--                                                    DB::table('invoices')--}}
                                                {{--                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')--}}
                                                {{--                                                    ->where('invoices.invoice_category_id', 95)--}}
                                                {{--                                                    ->where('payments.created_at', '>=', $data['inputs']['start_date'])--}}
                                                {{--                                                    ->where('payments.created_at', '<=', $data['inputs']['end_date'])--}}
                                                {{--                                                    ->select(DB::raw('SUM(payments.amount_tzs) as sum'))->value('sum'),--}}
                                                {{--                                                    2--}}
                                                {{--                                                ) }}--}}

                                                @php
                                                    $serviceChargeCollections = DB::table('invoices')
                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                    ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                    ->whereIn('properties.structure_id', $structure_items)
                                                    ->where('invoices.invoice_category_id', 95)
                                                    //->where('contracts.lease_type_id', 81)
                                                    ->whereBetween('payments.created_at', [$dateFrom, $dateTo])
                                                    ->sum('payments.amount_tzs');
                                                @endphp
                                                {{ number_format($serviceChargeCollections, 2) }}
                                            </td>
                                        </tr>
                                        <tr style="font-weight: bold; background-color: #14224f0d">
                                            <td class="text-right" style="" colspan="">Total Collections</td>
                                            <td class="">
                                                {{--                                                {{ number_format(--}}
                                                {{--                                                    DB::table('invoices')--}}
                                                {{--                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')--}}
                                                {{--                                                    ->where('payments.created_at', '>=', $data['inputs']['start_date'])--}}
                                                {{--                                                    ->where('payments.created_at', '<=', $data['inputs']['end_date'])--}}
                                                {{--                                                    ->select(DB::raw('SUM(payments.amount_tzs) as sum'))->value('sum'),--}}
                                                {{--                                                    2--}}
                                                {{--                                                ) }}--}}

                                                @php $totalIncome = array_sum([$rentCollections,$houseSalesCollections,$dayRentCollections,$serviceBillsCollections,$serviceChargeCollections]) @endphp
                                                {{ number_format($totalIncome, 2) }}
                                            </td>
                                            <td class=""></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($data['expenses'])
                <div class="col-sm-12 card">
                    <div class="card-body">

                        @if ($data['records']->count() < 1)
                            <p style="padding: 2em" class="text-center">
                                No data to display
                            </p>
                        @else
                            <div class="row">
                                <div>
                                    <button data-id="tb_finance" onclick="printContent('tb_finance');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_finance');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Download Excel</button>

                                </div>
                            </div>
                            <hr>

                            <div class="table-responsive">
                                <table id="tb_finance" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="7">
                                                <h2 class="text-center"> {{ $data['report_name'] }}</h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>ID</th>
                                            <th>Date</th>
                                            <th>Structure</th>
                                            <th>Expense Type</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Cost</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total_cost = 0;
                                        @endphp

                                        @foreach ($data['records'] as $record)
                                            @php
                                                $total_cost += $currency === 'USD' ? $record->cost : $record->cost_tzs;
                                            @endphp

                                            <tr>
                                                <td class="">{{ $record->id }}</td>
                                                <td class="">
                                                    {{ Carbon\Carbon::parse($record->created_at)->format('Y-m-d') }}</td>
                                                <td class="">{{ $record->structure->name }}</td>
                                                <td class="">{{ $record->expense_type->name }}</td>
                                                <td class="">{{ $record->name }}</td>
                                                <td class="">{{ $record->description }}</td>
                                                <td class="">
                                                    {{ number_format($currency === 'USD' ? $record->cost : $record->cost_tzs, 2) }}
                                                    {{ $currency }}</td>
                                            </tr>
                                        @endforeach
                                        <tr style="font-weight: bold; background-color: #14224f0d">
                                            <td class="text-right" style="" colspan="6">Total Expenses</td>
                                            <td class="">{{ number_format($total_cost, 2) }} {{ $currency }}</td>
                                            <td class=""></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @endisset

            @isset($data['bills_due'])
                <div class="col-sm-12 card">
                    <div class="card-body">

                        @if ($data['records']->count() < 1)
                            <p style="padding: 2em" class="text-center">
                                No data to display
                            </p>
                        @else
                            <div class="row">
                                <div>
                                    <button data-id="tb_finance" onclick="printContent('tb_finance');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_finance');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Download Excel</button>

                                </div>
                            </div>
                            <hr>

                            <div class="table-responsive">
                                <table id="tb_finance" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="7">
                                                <h2 class="text-center"> {{ $data['report_name'] }}</h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>ID</th>
                                            <th>Invoice No</th>
                                            <th>Tenant Name</th>
                                            <th>Bill Description</th>
                                            <th>Due Date</th>
                                            <th>Due Age</th>
                                            <th>Due Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total_amount = 0;
                                            $total_due = 0;
                                        @endphp
                                        @foreach ($data['records'] as $record)
                                            @if ($record->invoice_category_id === 91)
                                                @php

                                                    if ($currency === 'USD') {
                                                        $invoice_amount = $record->invoice_items->sum('total_amount');
                                                        $paid_amount = $record->payments->sum('amount');
                                                        $total_amount = $total_amount + $record->amount;
                                                    } else {
                                                        $invoice_amount = $record->invoice_items->sum('total_amount_tzs');
                                                        $paid_amount = $record->payments->sum('amount_tzs');
                                                        $total_amount = $total_amount + $record->amount_tzs;
                                                    }

                                                @endphp

                                                @if ($invoice_amount > $paid_amount || $paid_amount == 0)
                                                    @php
                                                        $amount_due = $invoice_amount - $paid_amount;
                                                        $total_due = $total_due + $amount_due;
                                                    @endphp

                                                    <tr>
                                                        <td class=""><a
                                                                href="{{ route('invoice_payments_all_report', $record->slug) }}">{{ $record->id }}
                                                            </a></td>
                                                        <td class=""><a
                                                                href="{{ route('invoice_payments_all_report', $record->slug) }}">{{ $record->id }}
                                                            </a></td>
                                                        <td class=""> <a
                                                                href="{{ route('tenant_payments_bills_report', $record->tenant->slug) }}">{{ $record->tenant->fullName }}</a>
                                                        </td>
                                                        <td class="">{{ $record->description }}</td>
                                                        <td class="">
                                                            {{ Carbon\Carbon::parse($record->service_bill->created_at)->addMonths(1)->format('Y-m-d') }}
                                                        </td>
                                                        <td class="">
                                                            @php
                                                                $today = Carbon\Carbon::today();
                                                                $dueDate = Carbon\Carbon::parse($record->service_bill->created_at)->addMonths(1)->format('Y-m-d');

                                                                $daysRemaining = $today->diffInDays($dueDate, false); // false to allow negative if overdue

                                                                if ($daysRemaining > 0) {
                                                                    echo "$daysRemaining days remaining";
                                                                } elseif ($daysRemaining === 0) {
                                                                    echo "Due today";
                                                                } else {
                                                                    echo "<p class='text-danger'>".abs($daysRemaining) . " days overdue </p>";
                                                                }
                                                            @endphp
                                                        </td>
                                                        <td class="">{{ number_format($amount_due, 2) }}
                                                            {{ $currency }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endif
                                        @endforeach
                                        <tr style="font-weight: bold; background-color: #14224f0d">
                                            <td class="text-right" style="" colspan="6">Total Dues </td>
                                            <td class="">{{ number_format($total_due, 2) }} {{ $currency }}</td>
                                            <td class=""></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @endisset

            @isset($data['day_rental'])
                <div class="col-sm-12 card">
                    <div class="card-body">

                        @if ($data['records']->count() < 1)
                            <p style="padding: 2em" class="text-center">
                                No data to display
                            </p>
                        @else
                            <div class="row">
                                <div>
                                    <button data-id="tb_finance" onclick="printContent('tb_finance');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_finance');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Download Excel</button>

                                </div>
                            </div>
                            <hr>

                            <div class="table-responsive">
                                <table id="tb_finance" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="8">
                                                <h2 class="text-center"> {{ $data['report_name'] }}</h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>Invoice No</th>
                                            <th>Tenant Name</th>
                                            <th>Property Name</th>
                                            <th>Check In</th>
                                            <th>Check Out</th>
                                            <th>Invoice Amount</th>
                                            <th>Paid Amount</th>
                                            <th>Invoice Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total_amount = 0;
                                            $total_balance = 0;
                                            $total_paid = 0;
                                            $balance_amount = 0;
                                        @endphp
                                        @foreach ($data['records'] as $record)
                                            @if ($record->invoice_category_id === 93)
                                                @php
                                                    $invoice_amount = $record->invoice_items->sum('total_amount');
                                                    $paid_amount = $record->payments->sum('amount');
                                                    // $total_amount = $total_amount + $record->amount;
                                                    $balance_amount = max($invoice_amount - $paid_amount, 0);

                                                    $total_amount += $invoice_amount;
                                                    $total_balance += $balance_amount;
                                                    $total_paid += $paid_amount;
                                                @endphp

                                                <tr>
                                                    <td class=""><a
                                                            href="{{ route('invoice_payments_all_report', $record->slug) }}">
                                                            {{ $record->id }} </a></td>
                                                    <td class="">{{ $record->tenant->fullName }}</td>
                                                    <td class="">{{ $record->contract->property->name }}</td>
                                                    <td class="">
                                                        {{ Carbon\Carbon::parse($record->contract->start_date)->format('Y-m-d') }}
                                                    </td>
                                                    <td class="">
                                                        {{ Carbon\Carbon::parse($record->contract->end_date)->format('Y-m-d') }}
                                                    </td>
                                                    <td class="">{{ number_format($invoice_amount, 2) }}</td>
                                                    <td class="">{{ number_format($paid_amount, 2) }}</td>
                                                    <td class="">{{ number_format($balance_amount, 2) }}</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                        <tr style="font-weight: bold; background-color: #14224f0d">
                                            <td class="text-right" style="" colspan="5">Total </td>
                                            <td class="">{{ number_format($total_amount, 2) }}</td>
                                            <td class="">{{ number_format($total_paid, 2) }}</td>
                                            <td class="">{{ number_format($total_balance, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @endisset

            @isset($data['rent_due'])
                <div class="col-sm-12 card">
                    <div class="card-body">

                        @if ($data['records']->count() < 1)
                            <p style="padding: 2em" class="text-center">
                                No data to display
                            </p>
                        @else
                            <div class="row">
                                <div>
                                    <button data-id="tb_finance" onclick="printContent('tb_finance');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_finance');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Download Excel</button>

                                </div>
                            </div>
                            <hr>

                            <div class="table-responsive">
                                <table id="tb_finance" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="6">
                                                <h2 class="text-center"> {{ $data['report_name'] }}</h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>ID</th>
                                            <th>Invoice No</th>
                                            <th>Tenant Name</th>
                                            <!--<th>Schedule Description</th>-->
                                            <th>Property Name</th>
                                            <th>Due Date</th>
                                            <th>Due Age</th>
                                            <th>Due Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total_amount = 0;
                                            $total_due = 0;
                                        @endphp
                                        <?php //print_r($data['records']); ?>
                                        @foreach ($data['records'] as $record)
                                            @if ($record->invoice_category_id === 92)
                                                @if ($record->payment_schedule->contract->lease_type_id === 81)
                                                    @if ($record->payment_schedule->due_date > $data['inputs']['start_date'] &&
                                                        $record->payment_schedule->due_date < $data['inputs']['end_date'])
                                                        @php

                                                            if ($currency === 'USD') {
                                                                $invoice_amount = $record->invoice_category_id == 92 ? $record->invoice_items->sum('total_amount') : $record->invoice_items->sum('total_amount');
                                                                $paid_amount = $record->payments->sum('amount');
                                                                $total_amount = $total_amount + $record->amount;
                                                            } else {
                                                                $invoice_amount = $record->invoice_category_id == 92 ? $record->invoice_items->sum('total_amount_tzs') : $record->invoice_items->sum('total_amount_tzs');
                                                                $paid_amount = $record->payments->sum('amount_tzs');
                                                                $total_amount = $total_amount + $record->amount_tzs;
                                                            }

                                                        @endphp

                                                        @if ($invoice_amount > $paid_amount)
                                                            @php
                                                                $amount_due = $invoice_amount - $paid_amount;
                                                                $total_due = $total_due + $amount_due;
                                                            @endphp

                                                            <tr>
                                                                <td class=""><a href="{{ route('invoice_payments_all_report', $record->slug) }}">{{ $record->id }}</a></td>
                                                                <td class=""><a href="{{ route('invoice_payments_all_report', $record->slug) }}">{{ $record->id }}</a></td>
                                                                <td class=""><a href="{{ route('tenant_payments_all_report', $record->tenant->slug) }}">{{ $record->payment_schedule->contract->tenant->fullName }}</a></td>
                                                                <!--<td class="">{{ $record->description }}</td>-->
                                                                <td class="">
                                                                
                                                                <?php 
                                                    $ids = explode(',', $record->payment_schedule->contract->property_id); // turns "6,24" into [6,24]
                                                    $properties = App\Models\Property::whereIn('id', $ids)->get();
                                                    if($properties->count() > 1){
                                                         foreach($properties as $property){
                                                                echo $property->name.' ,  <br>';
                                                         }
                                                        
                                                    }else{
                                                        $property = $properties->first();
                                                        echo $property->name;
                                                    }
                                                    
                                                    ?>
                                                                
                                                                </td>
                                                                <td class="">{{ Carbon\Carbon::parse($record->payment_schedule->due_date)->format('Y-m-d') }}</td>
                                                                <td class="">
                                                                    @php
                                                                      $dueDate = Carbon\Carbon::parse($record->payment_schedule->due_date);
                                                                      $today = Carbon\Carbon::today();

                                                                      $daysRemaining = $today->diffInDays($dueDate, false); // false to allow negative if overdue

                                                                      if ($daysRemaining > 0) {
                                                                          echo "$daysRemaining days remaining";
                                                                      } elseif ($daysRemaining === 0) {
                                                                          echo "Due today";
                                                                      } else {
                                                                          echo "<p class='text-danger'>".abs($daysRemaining) . " days overdue </p>";
                                                                      }
                                                                    @endphp
                                                                </td>
                                                                <td class="">{{ number_format($amount_due, 2) }}{{ $currency }}</td>
                                                                <!--<td></td>-->
                                                            </tr>
                                                        @endif
                                                    @endif
                                                @endif
                                            @endif
                                        @endforeach
                                        <tr style="font-weight: bold; background-color: #14224f0d">
                                            <td class="text-right" style="" colspan="6">Total Dues </td>
                                            <td class="">{{ number_format($total_due, 2) }} {{ $currency }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @endisset

            @isset($data['service_charge_due'])
                <div class="col-sm-12 card">
                    <div class="card-body">

                        @if ($data['records']->count() < 1)
                            <p style="padding: 2em" class="text-center">
                                No data to display
                            </p>
                        @else
                            <div class="row">
                                <div>
                                    <button data-id="tb_finance" onclick="printContent('tb_finance');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_finance');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Download Excel</button>

                                </div>
                            </div>
                            <hr>

                            <div class="table-responsive">
                                <table id="tb_finance" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="6">
                                                <h2 class="text-center"> {{ $data['report_name'] }}</h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>ID</th>
                                            <th>Invoice No</th>
                                            <th>Tenant Name</th>
                                            <th>Schedule Description</th>
                                            <th>Due Date</th>
                                            <th>Due Age</th>
                                            <th>Due Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total_amount = 0;
                                            $total_due = 0;
                                        @endphp
                                        @foreach ($data['records'] as $record)
                                            @if ($record->invoice_category_id === 95)
                                                @if ($record->payment_schedule->due_date > $data['inputs']['start_date'] &&
                                                    $record->payment_schedule->due_date < $data['inputs']['end_date'])
                                                    @php

                                                    if($currency === 'USD'){
                                                    $invoice_amount = $record->invoice_category_id === 92 ?
                                                    $record->invoice_items->sum('total_amount') : $record->invoice_items->sum('total_amount');
                                                    $paid_amount = $record->payments->sum('amount');
                                                    }else{
                                                    $invoice_amount = $record->invoice_category_id === 92 ?
                                                    $record->invoice_items->sum('total_amount_tzs') : $record->invoice_items->sum('total_amount_tzs');
                                                    $paid_amount = $record->payments->sum('amount_tzs');
                                                    }

                                                    $total_amount = $total_amount + $record->amount;
                                                    @endphp

                                                    @if ($invoice_amount > $paid_amount)
                                                        @php
                                                            $amount_due = $invoice_amount - $paid_amount;
                                                            $total_due = $total_due + $amount_due;
                                                        @endphp

                                                        <tr>
                                                            <td class=""><a
                                                                    href="{{ route('invoice_payments_all_report', $record->slug) }}">{{ $record->id }}</a>
                                                            </td>
                                                            <td class=""><a
                                                                    href="{{ route('invoice_payments_all_report', $record->slug) }}">{{ $record->id }}</a>
                                                            </td>
                                                            <td class=""><a
                                                                    href="{{ route('tenant_payments_all_report', $record->tenant->slug) }}">{{ $record->payment_schedule->contract->tenant->fullName }}</a>
                                                            </td>
                                                            <td class="">{{ $record->description }}</td>
                                                            <td class="">
                                                                {{ Carbon\Carbon::parse($record->payment_schedule->due_date)->format('Y-m-d') }}
                                                            </td>
                                                            <td class="">
                                                                @php
                                                                    $dueDate = Carbon\Carbon::parse($record->payment_schedule->due_date);
                                                                    $today = Carbon\Carbon::today();

                                                                    $daysRemaining = $today->diffInDays($dueDate, false); // false to allow negative if overdue

                                                                    if ($daysRemaining > 0) {
                                                                        echo "$daysRemaining days remaining";
                                                                    } elseif ($daysRemaining === 0) {
                                                                        echo "Due today";
                                                                    } else {
                                                                        echo "<p class='text-danger'>".abs($daysRemaining) . " days overdue </p>";
                                                                    }
                                                                @endphp
                                                            </td>
                                                            <td class="">{{ number_format($amount_due, 2) }} {{$currency}}</td>
                                                        </tr>
                                                    @endif
                                                @endif
                                            @endif
                                        @endforeach
                                        <tr style="font-weight: bold; background-color: #14224f0d">
                                            <td class="text-right" style="" colspan="6">Total Dues </td>
                                            <td class="">{{ number_format($total_due, 2) }} {{$currency}}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @endisset

            @isset($data['rent_collection'])
                <div class="col-sm-12 card">
                    <div class="card-body">

                        @if ($data['records']->count() < 1)
                            <p style="padding: 2em" class="text-center">
                                No data to display
                            </p>
                        @else
                            <div class="row">
                                <div>
                                    <button data-id="tb_finance" onclick="printContent('tb_finance');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_finance');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Download Excel</button>

                                </div>
                            </div>
                            <hr>

                            <div class="table-responsive">
                                <table id="tb_finance" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="8">
                                                <h2 class="text-center"> {{ $data['report_name'] }}</h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>Invoice No</th>
                                            <th>Tenant Name</th>
                                            <th>Invoice Description</th>
                                            <th>Invoice Date</th>
                                            <th>Invoice Amount</th>
                                            <th>Paid Amount</th>
                                            <th>Invoice Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total_amount = 0;
                                            $total_balance = 0;
                                            $total_paid = 0;
                                            $balance_amount = 0;

                                            // dd($data['records'] ->pluck('invoice_id')->toArray())
                                            $invoices = App\Models\Invoice::whereIn('id', $data['records']->pluck('invoice_id')->toArray())
                                                ->where('invoice_category_id', 92)
                                                ->get();
                                            // dd($invoices);
                                        @endphp


                                        @foreach ($invoices as $invoice)
                                            @if ($invoice->invoice_category_id ?? '' === 92)
                                                @if ($invoice->payment_schedule->contract->lease_type_id ?? '' === 81)

                                                    @php
                                                        if($currency === 'USD'){
                                                            $invoice_amount = $invoice->invoice_items->sum('total_amount');
                                                            $paid_amount = App\Models\Payment::where('created_at', '<=', $data['end_date'])
                                                                ->where('invoice_id', $invoice->id)
                                                                ->sum('amount');
                                                            }else{
                                                            $invoice_amount = $invoice->invoice_items->sum('total_amount_tzs');
                                                            $paid_amount = App\Models\Payment::where('created_at', '<=', $data['end_date'])
                                                                ->where('invoice_id', $invoice->id)
                                                                ->sum('amount_tzs');
                                                            }

                                                        $balance_amount = $invoice_amount - $paid_amount;
                                                        $total_amount += $invoice_amount;
                                                        $total_balance += $balance_amount;
                                                        $total_paid += $paid_amount;
                                                    @endphp
                                                    <tr>
                                                        <td class=""><a
                                                                href="{{ route('invoice_payments_all_report', $invoice->slug) }}">{{ $invoice->id }}</a>
                                                        </td>
                                                        <td class=""><a
                                                                href="{{ route('tenant_payments_all_report', $invoice->tenant->slug) }}">{{ $invoice->payment_schedule->contract->tenant->fullName }}</a>
                                                        </td>
                                                        <td class="">{{ $invoice->description }}</td>
                                                        <td class="">
                                                            {{ Carbon\Carbon::parse($invoice->created_at)->format('Y-m-d') }}
                                                        </td>
                                                        <td class="">{{ number_format($invoice_amount, 2) }}</td>
                                                        <td class="">{{ number_format($paid_amount, 2) }}</td>
                                                        <td class="">{{ number_format($balance_amount, 2) }}</td>
                                                    </tr>
                                                @endif
                                            @endif
                                        @endforeach
                                        <tr style="font-weight: bold; background-color: #14224f0d">
                                            <td class="text-right" style="" colspan="4">Total Payments ({{$currency}}) </td>
                                            <td class="">{{ number_format($total_amount, 2) }}</td>
                                            <td class="">{{ number_format($total_paid, 2) }}</td>
                                            <td class="">{{ number_format($total_balance, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @endisset

            @isset($data['service_charge_collection'])
                <div class="col-sm-12 card">
                    <div class="card-body">

                        @if ($data['records']->count() < 1)
                            <p style="padding: 2em" class="text-center">
                                No data to display
                            </p>
                        @else
                            <div class="row">
                                <div>
                                    <button data-id="tb_finance" onclick="printContent('tb_finance');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_finance');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Download Excel</button>

                                </div>
                            </div>
                            <hr>

                            <div class="table-responsive">
                                <table id="tb_finance" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="8">
                                                <h2 class="text-center"> {{ $data['report_name'] }}</h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>Invoice No</th>
                                            <th>Tenant Name</th>
                                            <th>Invoice Description</th>
                                            <th>Invoice Date</th>
                                            <th>Invoice Amount</th>
                                            <th>Paid Amount</th>
                                            <th>Invoice Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total_amount = 0;
                                            $total_balance = 0;
                                            $total_paid = 0;
                                            $balance_amount = 0;

                                            // dd($data['records'] ->pluck('invoice_id')->toArray())
                                            $invoices = App\Models\Invoice::whereIn('id', $data['records']->pluck('invoice_id')->toArray())->get();
                                            // dd($invoices);
                                        @endphp


                                        @foreach ($invoices as $invoice)
                                            @if ($invoice->invoice_category_id ?? '' === 92)
                                                @if ($invoice->payment_schedule->contract->lease_type_id ?? '' === 81)
                                                    @php

                                                    if($currency === 'USD'){
                                                        $invoice_amount = $invoice->invoice_items->sum('total_amount');
                                                        $paid_amount = App\Models\Payment::where('created_at', '<=', $data['end_date'])
                                                            ->where('invoice_id', $invoice->id)
                                                            ->sum('amount');
                                                    }else{
                                                        $invoice_amount = $invoice->invoice_items->sum('total_amount_tzs');
                                                        $paid_amount = App\Models\Payment::where('created_at', '<=', $data['end_date'])
                                                            ->where('invoice_id', $invoice->id)
                                                            ->sum('amount_tzs');
                                                    }

                                                        $balance_amount = $invoice_amount - $paid_amount;
                                                        $total_amount += $invoice_amount;
                                                        $total_balance += $balance_amount;
                                                        $total_paid += $paid_amount;
                                                    @endphp
                                                    <tr>
                                                        <td class=""><a
                                                                href="{{ route('invoice_payments_all_report', $invoice->slug) }}">{{ $invoice->id }}</a>
                                                        </td>
                                                        <td class=""><a
                                                                href="{{ route('tenant_payments_all_report', $invoice->tenant->slug) }}">{{ $invoice->payment_schedule->contract->tenant->fullName }}
                                                            </a></td>
                                                        <td class="">{{ $invoice->description }}</td>
                                                        <td class="">
                                                            {{ Carbon\Carbon::parse($invoice->created_at)->format('Y-m-d') }}
                                                        </td>
                                                        <td class="">{{ number_format($invoice_amount, 2) }}</td>
                                                        <td class="">{{ number_format($paid_amount, 2) }}</td>
                                                        <td class="">{{ number_format($balance_amount, 2) }}</td>
                                                    </tr>
                                                @endif
                                            @endif
                                        @endforeach
                                        <tr style="font-weight: bold; background-color: #14224f0d">
                                            <td class="text-right" style="" colspan="4">Total Payments ({{$currency}})</td>
                                            <td class="">{{ number_format($total_amount, 2) }}</td>
                                            <td class="">{{ number_format($total_paid, 2) }}</td>
                                            <td class="">{{ number_format($total_balance, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @endisset

            @isset($data['general_collection'])
                <div class="col-sm-12 card">
                    <div class="card-body">

                        @if ($data['records']->count() < 1)
                            <p style="padding: 2em" class="text-center">
                                No data to display
                            </p>
                        @else
                            <div class="row">
                                <div>
                                    <button data-id="tb_finance" onclick="printContent('tb_finance');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_finance');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Download Excel</button>

                                </div>
                            </div>
                            <hr>

                            <div class="table-responsive">
                                <table id="tb_finance" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="9">
                                                <h2 class="text-center"> {{ $data['report_name'] }}</h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>Property Type</th>
                                            <th>Property Name</th>
                                            <th>Lease Type</th>
                                            <th>Tenant Name</th>
                                            <th>Contract Start Date</th>
                                            <th>Contract End Date</th>
                                            <th>Contract Value</th>
                                            <th>Discount</th>
                                            <th>Amount Paid</th>
                                            <th>Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total_amount = 0;
                                            $total_balance = 0;
                                            $total_paid = 0;
                                            $total_discount = 0;
                                            $balance_amount = 0;
                                        @endphp
                                        @foreach ($data['records'] as $record)
                                            @php
                                                if($currency === 'USD'){

                                                $invoice_amount = DB::table('contracts')
                                                    ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('payment_schedule_items', 'payment_schedules.id', '=', 'payment_schedule_items.payment_schedule_id')
                                                    ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    ->whereNotIn('invoices.invoice_category_id',['94'])
                                                    ->where('contracts.id', $record->id)
                                                        ->whereBetween('payment_schedules.due_date', [$data['inputs']['start_date'], $data['inputs']['end_date']]) // date filter
                                                    ->select(DB::raw('SUM(payment_schedule_items.total_amount) as sum'))
                                                    ->value('sum');
                                                
                                                $discount = DB::table('contracts')
                                                            ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                            ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                            ->where('contracts.id', $record->id)
                                                            ->sum('invoices.discount');

                                                $paid_amount = DB::table('contracts')
                                                    ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    ->whereNotIn('invoices.invoice_category_id',['94'])
                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                    ->where('contracts.id', $record->id)
                                                    ->select(DB::raw('SUM(payments.amount) as sum'))
                                                    ->value('sum');
                                                }else{

                                                $invoice_amount = DB::table('contracts')
                                                    ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('payment_schedule_items', 'payment_schedules.id', '=', 'payment_schedule_items.payment_schedule_id')
                                                    ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    ->whereNotIn('invoices.invoice_category_id',['94'])
                                                    ->where('contracts.id', $record->id)
                                                        ->whereBetween('payment_schedules.due_date', [$data['inputs']['start_date'], $data['inputs']['end_date']]) // date filter
                                                    ->select(DB::raw('SUM(payment_schedule_items.total_amount_tzs) as sum'))
                                                    ->value('sum');
                                                    
                                                $discount = DB::table('contracts')
                                                                ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                                ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                                ->where('contracts.id', $record->id)
                                                                ->sum('invoices.discount_tzs');


                                                $paid_amount = DB::table('contracts')
                                                    ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    ->whereNotIn('invoices.invoice_category_id',['94'])
                                                    ->where('contracts.id', $record->id)
                                                    ->select(DB::raw('SUM(payments.amount_tzs) as sum'))
                                                    ->value('sum');
                                                }

                                                $balance_amount = max($invoice_amount - $discount - $paid_amount, 0);
                                                $total_amount += $invoice_amount;
                                                $total_balance += $balance_amount;
                                                $total_paid += $paid_amount;
                                                $total_discount += $discount;
                                            @endphp
                                           <?php
                                                if ($record->rental_type === 2) {
                                                    $invoice_amount_query = DB::table('contracts')
                                                      ->leftJoin('invoices', 'contracts.id', '=', 'invoices.contract_id')
                                                    ->leftJoin('invoice_items', 'invoices.id', '=', 'invoice_items.invoice_id')->where('contracts.id', $record->id)
                                                    ->select('invoice_items.*', 'invoices.discount as discount', 'invoices.discount_tzs as discount_tzs')->get();
                                                
                                                    $invoice_id = $invoice_amount_query->first()->invoice_id;



                                                    if ($currency === 'USD') {
                                                        $invoice_amount = $invoice_amount_query->first()->total_amount;
                                                        $paid_amount = DB::table('payments')->where('invoice_id', $invoice_id)
                                                    ->select(DB::raw('SUM(payments.amount) as sum'))
                                                    ->value('sum');
                                                     $balance_amount = max($invoice_amount - $paid_amount, 0);
                                                      $discount = $invoice_amount_query->first()->discount;
                                                     
                                                    }else{
                                                         $invoice_amount = $invoice_amount_query->first()->total_amount_tzs;
                                                         $paid_amount = DB::table('payments')->where('invoice_id', $invoice_id)
                                                    ->select(DB::raw('SUM(payments.amount_tzs) as sum'))
                                                    ->value('sum');
                                                    $balance_amount = max($invoice_amount - $discount - $paid_amount, 0);
                                                    $discount = $invoice_amount_query->first()->discount_tzs;
                                                    }
                                                    $total_amount += $invoice_amount;
                                                    $total_balance += $balance_amount;
                                                    $total_paid += $paid_amount;
                                                    $total_discount += $discount;

                                                }
                                                ?>

                                            <tr>
                                                <td class="">{{ @$record->property->property_category->name }}</td>
                                                <td class=""> <?php 
                                                    $ids = explode(',', $record->property_id); // turns "6,24" into [6,24]
                                                    $properties = App\Models\Property::whereIn('id', $ids)->get();
                                                    if($properties->count() > 1){
                                                         foreach($properties as $property){
                                                                echo $property->name.' ,  <br>';
                                                         }
                                                        
                                                    }else{
                                                        $property = $properties->first();
                                                        echo $property->name;
                                                    }
                                                    
                                                    ?>
                                                </td>
                                                <td class="">
                                                    {{ $record->rental_type == 2 ? 'Day Rent' : $record->lease_type->name }}
                                                </td>
                                                <td class="">{{ @$record->tenant->name }}</td>
                                                <td class="">
                                                    {{ Carbon\Carbon::parse($record->start_date)->format('Y-m-d') }}</td>
                                                <td class="">
                                                    {{ Carbon\Carbon::parse($record->end_date)->format('Y-m-d') }}</td>
                                                <td class="">{{ number_format($invoice_amount, 2) }}</td>
                                                <td class="">{{ number_format($discount, 2) }}</td>
                                                <td class="">{{ number_format($paid_amount, 2) }}</td>
                                                <td class="">{{ number_format($balance_amount, 2) }}</td>
                                            </tr>
                                        @endforeach
                                        <tr style="font-weight: bold; background-color: #14224f0d">
                                            <td class="text-right" style="" colspan="6">Total ({{$currency}})</td>
                                            <td class="">{{ number_format($total_amount, 2) }}</td>
                                            <td class="">{{ number_format($total_discount, 2) }}</td>
                                            <td class="">{{ number_format($total_paid, 2) }}</td>
                                            <td class="">{{ number_format($total_balance, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @endisset
            
            
              @isset($data['security_deposit'])
               <?php  //if($req_type !== 'security_deposit')
               {?>
             
                <div class="col-sm-12 card">
                    <div class="card-body">

                        @if ($data['records']->count() < 1)
                            <p style="padding: 2em" class="text-center">
                                No data to display
                            </p>
                        @else
                            <div class="row">
                                <div>
                                    <button data-id="tb_finance" onclick="printContent('tb_finance');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_finance');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Download Excel</button>

                                </div>
                            </div>
                            <hr>

                            <div class="table-responsive">
                                <table id="tb_finance" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="9">
                                                <h2 class="text-center"> {{ $data['report_name'] }}</h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>Property Type</th>
                                            <th>Property Name</th>
                                            <th>Lease Type</th>
                                            <th>Tenant Name</th>
                                            <th>Contract Start Date</th>
                                            <th>Contract End Date</th>
                                            <th>Security Deposit</th>
                                            <th>Amount Paid</th>
                                            <th>Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total_amount = 0;
                                            $total_balance = 0;
                                            $total_paid = 0;
                                            $total_discount = 0;
                                            $balance_amount = 0;
                                        @endphp
                                        @foreach ($data['records'] as $record)
                                        <?php if ($record->rental_type !== 2) {  $discount = DB::table('contracts')->where('contracts.id', $record->id)->first();?>
                                            @php
                                                if($currency === 'USD'){

                                                    
                                                
                                               
                                                            if($discount->security_deposit_tzs != '0'){
                                                             $discount = $discount->security_deposit;
                                                           
                                                            }else{
                                                              $discount = $discount->security_deposit;
                                                            
                                                            $rate = DB::table('settings')->where('id','101')->first();
                                                            $discount = round($discount/$rate->value, 2);
                                                             }

                                                $paid_amount = DB::table('contracts')
                                                    ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    ->whereIn('invoices.invoice_category_id',['94'])
                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                    ->where('contracts.id', $record->id)
                                                    ->select(DB::raw('SUM(payments.amount) as sum'))
                                                    ->value('sum');
                                                }else{

                                       
                                                    
                                                
                                                            if($discount->security_deposit_tzs == '0'){
                                                            $discount = $discount->security_deposit;
                                                            
                                                            }else{
                                                            $discount = $discount->security_deposit_tzs;
                                                             
                                                            }
                                                            


                                                $paid_amount = DB::table('contracts')
                                                    ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    ->whereIn('invoices.invoice_category_id',['94'])
                                                    ->where('contracts.id', $record->id)
                                                    ->select(DB::raw('SUM(payments.amount_tzs) as sum'))
                                                    ->value('sum');
                                                }

                                                $balance_amount = max($discount - $paid_amount, 0);
                                                $total_balance += $balance_amount;
                                                $total_paid += $paid_amount;
                                                $total_discount += $discount;
                                            @endphp
                                           

                                            <tr>
                                                <td class="">{{ @$record->property->property_category->name }}</td>
                                                <td class="">
                                                <?php 
                                                    $ids = explode(',', $record->property_id); // turns "6,24" into [6,24]
                                                    $properties = App\Models\Property::whereIn('id', $ids)->get();
                                                    if($properties->count() > 1){
                                                         foreach($properties as $property){
                                                                echo $property->name.' ,  <br>';
                                                         }
                                                        
                                                    }else{
                                                        $property = $properties->first();
                                                        echo $property->name;
                                                    }
                                                    
                                                    ?>
                                                </td>
                                                <td class="">
                                                    {{ $record->rental_type == 2 ? 'Day Rent' : $record->lease_type->name }}
                                                </td>
                                                <td class="">{{ @$record->tenant->name }}</td>
                                                <td class="">
                                                    {{ Carbon\Carbon::parse($record->start_date)->format('Y-m-d') }}</td>
                                                <td class="">
                                                    {{ Carbon\Carbon::parse($record->end_date)->format('Y-m-d') }}</td>
                                                <td class="">{{ number_format($discount, 2) }}</td>
                                                <td class="">{{ number_format($paid_amount, 2) }}</td>
                                                <td class="">{{ number_format($balance_amount, 2) }}</td>
                                            </tr>
                                            <?php } ?>
                                        @endforeach
                                        <tr style="font-weight: bold; background-color: #14224f0d">
                                            <td class="text-right" style="" colspan="6">Total ({{$currency}})</td>
                                            <td class="">{{ number_format($total_discount, 2) }}</td>
                                            <td class="">{{ number_format($total_paid, 2) }}</td>
                                            <td class="">{{ number_format($total_balance, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
                <?php } ?>
            @endisset

            @isset($data['general_executive'])
                @php
                    $total_amount = 0;
                    $total_balance = 0;
                    $total_paid = 0;
                @endphp

                <div class="col-sm-12 card">
                    <div class="card-body">

                        @if ($data['records']->count() < 1)
                            <p style="padding: 2em" class="text-center">
                                No data to display
                            </p>
                        @else
                            <div class="row">
                                <div>
                                    <button data-id="tb_finance" onclick="printContent('tb_finance');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_finance');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Download Excel</button>

                                </div>
                            </div>
                            <hr>

                            <div class="table-responsive">
                                <table id="tb_finance" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="9">
                                                <h2 class="text-center"> {{ $data['report_name'] }} </h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>Property Type</th>
                                            <th>Lease Type</th>
                                            <th>Contracts Value</th>
                                            <th>Total Paid</th>
                                            <th>Total Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            @php
                                                $contract_amount = 0;
                                                $paid_amount = 0;
                                                $balance_amount = 0;

                                                if($currency === 'USD'){

                                                $contract_amount = DB::table('contracts')
                                                    ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                    ->leftJoin('payment_schedule_items', 'payment_schedules.id', '=', 'payment_schedule_items.payment_schedule_id')
                                                    ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    ->whereNotIn('invoices.invoice_category_id',['94'])
                                                    ->where('contracts.lease_type_id', 81)
                                                    ->where('properties.property_category_id', 61)
                                                    ->whereIn('properties.structure_id', $structure_items)
                                                    ->select(DB::raw('SUM(payment_schedule_items.total_amount) as sum'))
                                                    ->value('sum');

                                                $paid_amount = DB::table('contracts')
                                                      ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                    ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    
                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                    ->whereNotIn('invoices.invoice_category_id',['94'])
                                                    ->where('contracts.lease_type_id', 81)
                                                    ->whereBetween('payments.created_at', [$dateFrom, $dateTo])
                                                     ->where('properties.property_category_id', 61)
                                                     ->whereIn('properties.structure_id', $structure_items)
                                                    ->select(DB::raw('SUM(payments.amount) as sum'))
                                                    ->value('sum');
                                                }else{


                                                $contract_amount = DB::table('contracts')
                                                    ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                    ->leftJoin('payment_schedule_items', 'payment_schedules.id', '=', 'payment_schedule_items.payment_schedule_id')
                                                    ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    ->whereNotIn('invoices.invoice_category_id',['94'])
                                                    ->where('contracts.lease_type_id', 81)
                                                    ->where('properties.property_category_id', 61)
                                                    ->whereIn('properties.structure_id', $structure_items)
                                                    ->select(DB::raw('SUM(payment_schedule_items.total_amount_tzs) as sum'))
                                                    ->value('sum');

                                                $paid_amount = DB::table('contracts')
                                                    ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                    ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                    ->whereNotIn('invoices.invoice_category_id',['94'])
                                                    ->where('contracts.lease_type_id', 81)
                                                     ->where('properties.property_category_id', 61)
                                                     ->whereBetween('payments.created_at', [$dateFrom, $dateTo])
                                                     ->whereIn('properties.structure_id', $structure_items)
                                                    ->select(DB::raw('SUM(payments.amount_tzs) as sum'))
                                                    ->value('sum');
                                                }

                                                $balance_amount = max($contract_amount - $paid_amount, 0);
                                                $total_amount += $contract_amount;
                                                $total_balance += $balance_amount;
                                                $total_paid += $paid_amount;
                                            @endphp
                                            <td class="">Appartments</td>
                                            <td class="">Rent</td>
                                            <td class="">{{ number_format($contract_amount, 2) }}</td>
                                            <td class="">{{ number_format($paid_amount, 2) }}</td>
                                            <td class="">{{ number_format($balance_amount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            @php
                                                $contract_amount = 0;
                                                $paid_amount = 0;
                                                $balance_amount = 0;
                                                if($currency === 'USD'){

                                                    $contract_amount = DB::table('contracts')
                                                        ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                        ->leftJoin('payment_schedule_items', 'payment_schedules.id', '=', 'payment_schedule_items.payment_schedule_id')
                                                        ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    ->whereNotIn('invoices.invoice_category_id',['94'])
                                                        ->where('contracts.lease_type_id', 82)
                                                        ->select(DB::raw('SUM(payment_schedule_items.total_amount) as sum'))
                                                        ->value('sum');

                                                    $paid_amount = DB::table('contracts')
                                                        ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                        ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    
                                                        ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                        ->whereNotIn('invoices.invoice_category_id',['94'])
                                                        ->where('contracts.lease_type_id', 82)
                                                        ->select(DB::raw('SUM(payments.amount) as sum'))
                                                        ->value('sum');
                                                    }
                                                else{

                                                    $contract_amount = DB::table('contracts')
                                                        ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                        ->leftJoin('payment_schedule_items', 'payment_schedules.id', '=', 'payment_schedule_items.payment_schedule_id')
                                                        ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    ->whereNotIn('invoices.invoice_category_id',['94'])
                                                        ->where('contracts.lease_type_id', 82)
                                                        ->select(DB::raw('SUM(payment_schedule_items.total_amount_tzs) as sum'))
                                                        ->value('sum');

                                                    $paid_amount = DB::table('contracts')
                                                        ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                        ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    
                                                        ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                        ->whereNotIn('invoices.invoice_category_id',['94'])
                                                        ->where('contracts.lease_type_id', 82)
                                                        ->select(DB::raw('SUM(payments.amount_tzs) as sum'))
                                                        ->value('sum');
                                                }

                                                $balance_amount = max($contract_amount - $paid_amount, 0);
                                                $total_amount += $contract_amount;
                                                $total_balance += $balance_amount;
                                                $total_paid += $paid_amount;
                                            @endphp
                                            <td class="">Appartments</td>
                                            <td class="">Sales</td>
                                            <td class="">{{ number_format($contract_amount, 2) }}</td>
                                            <td class="">{{ number_format($paid_amount, 2) }}</td>
                                            <td class="">{{ number_format($balance_amount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <?php
                                                $contract_amount = 0;
                                                $paid_amount = 0;
                                                $balance_amount = 0;

                                                if($currency === 'USD'){
                                                $contract_amount = DB::table('invoices')
                                                    ->Join('invoice_items', 'invoices.id', '=', 'invoice_items.invoice_id')
                                                    ->where('invoices.invoice_category_id', 93)
                                                    ->select(DB::raw('SUM(invoice_items.total_amount) as sum'))
                                                    ->value('sum');
                                                    
                                                      $paid_amount = DB::table('invoices')
                                                        ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                        ->leftJoin('contracts', 'contracts.id', '=', 'invoices.contract_id')
                                                        ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                        ->whereIn('properties.structure_id', $structure_items)
                                                        ->where('invoices.invoice_category_id', 93)
                                                        ->whereBetween('payments.created_at', [$dateFrom,$dateTo])
                                                         ->select(DB::raw('SUM(payments.amount) as sum'))
                                                    ->value('sum');

                                                // $paid_amount = DB::table('invoices')
                                                //     ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                //     ->where('invoices.invoice_category_id', 93)
                                                //     ->select(DB::raw('SUM(payments.amount) as sum'))
                                                //     ->value('sum');
                                                }
                                                else{
                                                $contract_amount = DB::table('invoices')
                                                    ->Join('invoice_items', 'invoices.id', '=', 'invoice_items.invoice_id')
                                                    ->where('invoices.invoice_category_id', 93)
                                                    ->select(DB::raw('SUM(invoice_items.total_amount_tzs) as sum'))
                                                    ->value('sum');
                                                    
                                                    $paid_amount = DB::table('invoices')
                                                        ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                        ->leftJoin('contracts', 'contracts.id', '=', 'invoices.contract_id')
                                                        ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                        ->whereIn('properties.structure_id', $structure_items)
                                                        ->where('invoices.invoice_category_id', 93)
                                                        ->whereBetween('payments.created_at', [$dateFrom,$dateTo])
                                                         ->select(DB::raw('SUM(payments.amount_tzs) as sum'))
                                                    ->value('sum');

                                                // $paid_amount = DB::table('invoices')
                                                //     ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                //     ->where('invoices.invoice_category_id', 93)
                                                //     ->select(DB::raw('SUM(payments.amount_tzs) as sum'))
                                                //     ->value('sum');
                                                }

                                                $balance_amount = max($contract_amount - $paid_amount, 0);
                                                $total_amount += $contract_amount;
                                                $total_balance += $balance_amount;
                                                $total_paid += $paid_amount;
                                            ?>
                                            <td class="">Appartments</td>
                                            <td class="">Day Rental</td>
                                            <td class="">{{ number_format($contract_amount, 2) }}</td>
                                            <td class="">{{ number_format($paid_amount, 2) }}</td>
                                            <td class="">{{ number_format($balance_amount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            @php
                                                $contract_amount = 0;
                                                $paid_amount = 0;
                                                $balance_amount = 0;

                                                if($currency === 'USD'){
                                                $contract_amount = DB::table('contracts')
                                                    ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                    ->leftJoin('payment_schedule_items', 'payment_schedules.id', '=', 'payment_schedule_items.payment_schedule_id')
                                                    ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    ->whereNotIn('invoices.invoice_category_id',['94'])
                                                    ->where('contracts.lease_type_id', 81)
                                                    ->where('properties.property_category_id', 62)
                                                    ->select(DB::raw('SUM(payment_schedule_items.total_amount) as sum'))
                                                    ->value('sum');

                                                $paid_amount = DB::table('contracts')
                                                     ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                    ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    
                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                    ->whereNotIn('invoices.invoice_category_id',['94'])
                                                    ->where('contracts.lease_type_id', 81)
                                                     ->where('properties.property_category_id', 62)
                                                    ->select(DB::raw('SUM(payments.amount) as sum'))
                                                    ->value('sum');
                                                }else{
                                                $contract_amount = DB::table('contracts')
                                                    ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                    ->leftJoin('payment_schedule_items', 'payment_schedules.id', '=', 'payment_schedule_items.payment_schedule_id')
                                                    ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    ->whereNotIn('invoices.invoice_category_id',['94'])
                                                    ->where('contracts.lease_type_id', 81)
                                                    ->where('properties.property_category_id', 62)
                                                    ->select(DB::raw('SUM(payment_schedule_items.total_amount_tzs) as sum'))
                                                    ->value('sum');

                                                $paid_amount = DB::table('contracts')
                                                      ->leftJoin('payment_schedules', 'contracts.id', '=', 'payment_schedules.contract_id')
                                                    ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                    ->leftJoin('invoices', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                                    ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                                    
                                                    ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                    ->whereNotIn('invoices.invoice_category_id',['94'])
                                                    ->where('contracts.lease_type_id', 81)
                                                     ->where('properties.property_category_id', 62)
                                                    ->select(DB::raw('SUM(payments.amount_tzs) as sum'))
                                                    ->value('sum');
                                                }

                                                $balance_amount = max($contract_amount - $paid_amount, 0);
                                                $total_amount += $contract_amount;
                                                $total_balance += $balance_amount;
                                                $total_paid += $paid_amount;
                                            @endphp
                                            <td class="">Office Units</td>
                                            <td class="">Rent</td>
                                            <td class="">{{ number_format($contract_amount, 2) }}</td>
                                            <td class="">{{ number_format($paid_amount, 2) }}</td>
                                            <td class="">{{ number_format($balance_amount, 2) }}</td>
                                        </tr>
                                        <tr style="font-weight: bold; background-color: #14224f0d">
                                            <td class="text-right" style="" colspan="2">Total ({{$currency}})</td>
                                            <td class="">{{ number_format($total_amount, 2) }}</td>
                                            <td class="">{{ number_format($total_paid, 2) }}</td>
                                            <td class="">{{ number_format($total_balance, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @endisset

            @isset($data['bills_collection'])
                <div class="col-sm-12 card">
                    <div class="card-body">

                        @if ($data['records']->count() < 1)
                            <p style="padding: 2em" class="text-center">
                                No data to display
                            </p>
                        @else
                            <div class="row">
                                <div>
                                    <button data-id="tb_finance" onclick="printContent('tb_finance');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_finance');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Download Excel</button>

                                </div>
                            </div>
                            <hr>

                            <div class="table-responsive">
                                <table id="tb_finance" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="8">
                                                <h2 class="text-center"> {{ $data['report_name'] }}</h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>ID</th>
                                            <th>Invoice No</th>
                                            <th>Tenant Name</th>
                                            <th>Schedule Description</th>
                                            <th>Payment Date</th>
                                            <th>Invoice Amount</th>
                                            <th>Paid Amount</th>
                                            <th>Invoice Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total_amount = 0;
                                            $total_balance = 0;
                                            $total_paid = 0;
                                            $balance_amount = 0;
                                        @endphp
                                        @foreach ($data['records'] as $record)
                                            @if ($record->invoice->invoice_category_id ?? '' === 91)
                                                @php

                                                if($currency === 'USD'){
                                                    $invoice_amount = $record->invoice->invoice_category_id === 92 ?
                                                    $record->invoice->invoice_items->sum('total_amount') : $record->invoice->invoice_items->sum('total_amount');
                                                    $paid_amount = $record->invoice->payments->sum('amount');
                                                }else{
                                                    $invoice_amount = $record->invoice->invoice_category_id === 92 ?
                                                    $record->invoice->invoice_items->sum('total_amount_tzs') : $record->invoice->invoice_items->sum('total_amount_tzs');
                                                    $paid_amount = $record->invoice->payments->sum('amount_tzs');
                                                }

                                                    $balance_amount = max($invoice_amount - $paid_amount, 0);
                                                    $total_amount += $invoice_amount;
                                                    $total_balance += $balance_amount;
                                                    $total_paid += $paid_amount;
                                                @endphp
                                                <tr>
                                                    <td class=""><a
                                                            href="{{ route('invoice_payments_all_report', $record->invoice->slug) }}">{{ $record->invoice->id }}</a>
                                                    </td>
                                                    <td class=""><a
                                                            href="{{ route('invoice_payments_all_report', $record->slug) }}">{{ $record->invoice->id }}</a>
                                                    </td>
                                                    <td class=""><a
                                                            href="{{ route('tenant_payments_bills_report', $record->invoice->tenant->slug ?? '') }}">
                                                            {{ $record->invoice->tenant->fullName ?? '' }}</a>
                                                    </td>
                                                    <td class="">{{ $record->description }}</td>
                                                    <td class="">
                                                        {{ Carbon\Carbon::parse($record->created_at)->format('Y-m-d') }}</td>
                                                    <td class="">{{ number_format($invoice_amount, 2) }}</td>
                                                    <td class="">{{ number_format($paid_amount, 2) }}</td>
                                                    <td class="">{{ number_format($balance_amount, 2) }}</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                        <tr style="font-weight: bold; background-color: #14224f0d">
                                            <td class="text-right" style="" colspan="5">Total ({{$currency}})</td>
                                            <td class="">{{ number_format($total_amount, 2) }}</td>
                                            <td class="">{{ number_format($total_paid, 2) }}</td>
                                            <td class="">{{ number_format($total_balance, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @endisset

        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ url('assets/js/select2/select2.full.min.js') }}"></script>
    <script src="{{ url('assets/js/select2/select2-custom.js') }}"></script>
    <script>
    
// if ($('#structures').val() === null || $('#structures').val().length === 0) {
//     alert('Please select at least one structure');
//     return false; // prevent submission
// }


    document.querySelector('form').addEventListener('submit', function(e) {
    // Get the multi-select element
    let select = document.getElementById('structures');

    // Check if any option is selected
    let selected = select.selectedOptions.length > 0;

    if (!selected) {
        e.preventDefault(); // Stop form submission
        alert('Please select at least one structure'); // Show message
        select.focus();
    }
});

    
    
        function fnExcelReport1(x) {
            var tab_text = "<table border='2px'><tr bgcolor='#87AFC6'>";
            var textRange;
            var j = 0;
            tab = document.getElementById(x); // id of table

            for (j = 0; j < tab.rows.length; j++) {
                tab_text = tab_text + tab.rows[j].innerHTML + "</tr>";
                //tab_text=tab_text+"</tr>";
            }

            tab_text = tab_text + "</table>";
            tab_text = tab_text.replace(/<A[^>]*>|<\/A>/g, ""); //remove if u want links in your table
            tab_text = tab_text.replace(/<img[^>]*>/gi, ""); // remove if u want images in your table
            tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // reomves input params

            var ua = window.navigator.userAgent;
            var msie = ua.indexOf("MSIE ");

            if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./)) // If Internet Explorer
            {
                txtArea1.document.open("txt/html", "replace");
                txtArea1.document.write(tab_text);
                txtArea1.document.close();
                txtArea1.focus();
                sa = txtArea1.document.execCommand("SaveAs", true, "Say Thanks to Sumit.xls");
            } else //other browser not tested on IE 11
                sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));

            return (sa);
        }
    </script>
    <script>
        function printContent(el) {
            var restorepage = $('body').html();
            var printcontent = $('#' + el).clone();
            $('body').empty().html(printcontent);
            window.print();
            $('body').html(restorepage);
        }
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
            optionsHTML += `
                <div class="multi-select-option${this.selectedValues.includes(this.data[i].value) ? ' multi-select-selected' : ''}" data-value="${this.data[i].value}">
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
                this.element.querySelectorAll('.multi-select-option').forEach(option => option.style.display = 'flex');
                if (this.options.closeListOnItemSelect === true || this.options.closeListOnItemSelect === 'true') {
                    headerElement.classList.remove('multi-select-header-active');
                }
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
    document.querySelectorAll('[data-multi-select]').forEach(select => new MultiSelect(select));
    </script>
@endsection
