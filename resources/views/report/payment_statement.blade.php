@extends('index')

@php
use App\Models\Contract;
use App\Models\Tenant;
use App\Models\Property;
use App\Models\ViewStatement;
use Carbon\Carbon;

// Get user structures
$user_structures = \Auth::user()->structures()->pluck('id')->toArray();

// 1. Get active contracts
$contracts = Contract::where('status', 1)
    ->where('end_date', '>', Carbon::now())
    ->get();

// 2. Get tenants for these contracts
$tenants = Tenant::whereIn('id', $contracts->pluck('tenant_id')->unique())->get();

// 3. Collect all property IDs
$allPropertyIds = collect();
foreach ($contracts as $contract) {
    if (!empty($contract->property_id)) {
        $ids = array_filter(explode(',', $contract->property_id));
        $allPropertyIds = $allPropertyIds->merge($ids);
    }
}
$allPropertyIds = $allPropertyIds->unique();

// 4. Fetch properties in user's structures
$properties = Property::whereIn('id', $allPropertyIds)
    ->whereIn('structure_id', $user_structures)
    ->get();
@endphp

@section('title')
    Payment Statement Report
@endsection

@section('head')
<style>
th, td { padding: 0.4em 1em; }
.tb_item { margin: 3em 0; }
@media print { body { zoom: 50%; } }
.table-bordered { width: 100%; border-collapse: collapse; }
.table-bordered td, .table-bordered th { border: 1px solid #ccc; padding: 0.5em; }
.text-right { text-align: right; }
.text-center { text-align: center; }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-sm-12 card">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h5>Payment Statement Report</h5>
                <button class="btn btn-outline-primary btn-sm" onclick="printContent('statement_view_page')">
                    Print Statement
                </button>
            </div>
            <hr>
            <div class="card-body">
                <form class="form theme-form" method="POST" action="{{ route('payment_statement_query') }}">
                    {{ csrf_field() }}
                    <div class="row">
                        <!-- Tenants -->
                        <div class="col-md-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Tenant</label>
                                <select required class="form-select input-air-primary" id="tenant_id" name="tenant_id">
                                    <option value="" disabled selected>Select Tenant</option>
                                    @foreach ($tenants as $tenant)
                                        <option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Properties -->
                        <div class="col-md-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Property</label>
                                <select required class="form-select input-air-primary" id="contract_id" name="contract_id">
                                    <option value="" disabled selected>Select Property</option>
                                    @foreach ($contracts as $ct)
                                        @php
                                            $ids = array_filter(explode(',', $ct->property_id));
                                            $contractProperties = $properties->whereIn('id', $ids);
                                            $propertyNames = $contractProperties->pluck('name')->implode(' & ');
                                        @endphp
                                        <option value="{{ $ct->id }}" data-tenant-id="{{ $ct->tenant_id }}">
                                            {{ $propertyNames }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Currency -->
                        <div class="col-md-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Currency</label>
                                <select required class="form-select input-air-primary" id="currency" name="currency">
                                    <option value="TZS" selected>TZS - Tanzania Shillings</option>
                                    <option value="USD">USD - US Dollars</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <button class="btn btn-primary" type="submit">Get the Report</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @isset($data['contract'])
            @php
                $contract   = $data['contract'];
                $tenant     = $contract->tenant;
                $properties = Property::whereIn('id', array_filter(explode(',', $contract->property_id)))->get();
                $pc         = $contract->property_currency;

                $propertyIds = $properties->pluck('id')->toArray();
                $statements = ViewStatement::where('tenant_id', $tenant->id)
                    ->where(function($q) use ($propertyIds) {
                        foreach ($propertyIds as $pid) {
                            $q->orWhereRaw("FIND_IN_SET(?, property_id)", [$pid]);
                        }
                    })
                    ->where('due_date', '<=', Carbon::now())
                    ->orderBy('created_at')
                    ->get();

                $inv_array = [];
            @endphp

            <div class="card mt-3">
                <div class="job-search">
                    <div class="card-body" id="statement_view_page">
                        <div class="media mb-3">
                            <img class="img-40 img-fluid m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}" alt="">
                            <div class="media-body">
                                <h6 class="f-w-600">{{ $tenant->name }}</h6>
                                <strong>{{ $tenant->description }}</strong>
                            </div>
                        </div>
                        <hr />

                        @if($statements->count() > 0)
                        <div class="row">
                            <table>
                                <tr>
                                    <td style="padding-left: 1em">
                                        <ul>
                                            <li><strong>{{ strtoupper($tenant->fullName) }}</strong></li>
                                            <li><strong>Address</strong>: {{ $tenant->address ?: $tenant->ref_2_address }}</li>
                                            <li><strong>Mobile</strong>: {{ $tenant->mobile }}</li>
                                            <li><strong>Email</strong>: {{ $tenant->email_personal }}</li>
                                        </ul>
                                    </td>
                                    <td>
                                        <h4 class="text-center" style="text-transform:uppercase">
                                           {{ optional($properties->first()->structure)->name }}
                                        </h4>
                                        <h3 class="text-center">RENT STATEMENT</h3>
                                    </td>
                                    <td style="padding-left: 1em">
                                        <ul>
                                            <li><strong>Period</strong>:
                                                {{ Carbon::parse($statements->min('due_date'))->format('d-m-Y') }} -
                                                {{ Carbon::now()->format('d-m-Y') }}
                                            </li>
                                            <li><strong>Properties</strong>:
                                                <ul>
                                                    @foreach($properties as $prop)
                                                        <li>
                                                            {{ $prop->name }} , {{ optional($prop->floor)->name }}
                                                            - {{ optional($prop->structure)->name }},
                                                            Area (m2): {{ $prop->area }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                            <li><strong>Rent & Service Charge (Excl. VAT)</strong>:
                                                <ul>
                                                    @foreach($properties as $prop)
                                                        <li>
                                                            {{ $prop->name }} :
                                                            {{ number_format($pc == 'USD' ? $prop->rent_price : $prop->rent_price_tzs, 2) }} {{ $pc }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        </ul>
                                    </td>
                                </tr>
                            </table>
                            <hr>

                            {{-- Statement Table --}}
                            <table class="table-bordered">
                                <tr style="background-color: #14224f0d; font-weight: bold">
                                    <td class="text-center"><strong>Date</strong></td>
                                    <td class="text-center"><strong>Invoice No</strong></td>
                                    <td class="text-center"><strong>Period</strong></td>
                                    <td>Particulars</td>
                                    <td class="text-right"><strong>Total (Dr)</strong></td>
                                    <td class="text-right"><strong>Payment (Cr)</strong></td>
                                    <td class="text-right"><strong>Balance</strong></td>
                                </tr>

                                @php $balance = 0; @endphp

                                {{-- Opening Balance --}}
                                <tr>
                                    <td colspan="3"></td>
                                    <td>Opening Balance ({{ Carbon::parse($statements->min('due_date'))->format('Y') }})</td>
                                    <td class="text-right">0.00</td>
                                    <td class="text-right">0.00</td>
                                    <td class="text-right">{{ number_format($balance,2) }}</td>
                                </tr>

                                {{-- Statement Entries --}}
                                @foreach ($statements as $st)
                                    @php
                                        $balance += ($pc == 'USD' ? $st->amount : $st->amount_tzs)
                                                  - ($pc == 'USD' ? $st->payment : $st->payment_tzs);
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ Carbon::parse($st->created_at)->format('d-m-Y') }}</td>
                                        <td class="text-center">{{ $st->id }}</td>
                                        <td class="text-center">
                                            @if($st->entry_type == 'invoice')
                                                {{ Carbon::parse($st->due_date)->format('d-m-Y')}} -
                                                {{ Carbon::parse($st->end_date)->format('d-m-Y')}}
                                            @endif
                                        </td>
                                        <td>{{ $st->particulars }}</td>
                                        <td class="text-right">{{ number_format($pc == 'USD' ? $st->amount : $st->amount_tzs, 2) }}</td>
                                        <td class="text-right">{{ number_format($pc == 'USD' ? $st->payment : $st->payment_tzs, 2) }}</td>
                                        <td class="text-right">{{ number_format($balance,2) }} {{ $pc }}</td>
                                    </tr>
                                @endforeach

                                {{-- Closing Balance --}}
                                <tr style="background-color: #14224f0d">
                                    <td colspan="6" class="text-right">
                                        <strong style="float: right; margin-right: 2em">Closing Balance ({{ Carbon::now()->format('Y')}})</strong>
                                    </td>
                                    <td class="text-right" style="font-weight: bold">{{ number_format($balance,2) }} {{ $pc }}</td>
                                </tr>
                            </table>
                        </div>
                        @else
                        <div class="row">
                            <p>Currently, there are no Statements to display</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        @endisset
    </div>
</div>
@endsection

@section('scripts')
<script>
$('#tenant_id').on('change', function() {
    $("#contract_id option").show();
    $("#contract_id option").not(`[data-tenant-id='${this.value}']`).hide();
});

function printContent(el) {
    var restorePage = document.body.innerHTML;
    var printContent = document.getElementById(el).cloneNode(true);
    document.body.innerHTML = '';
    document.body.appendChild(printContent);
    window.print();
    document.body.innerHTML = restorePage;
}
</script>
@endsection
