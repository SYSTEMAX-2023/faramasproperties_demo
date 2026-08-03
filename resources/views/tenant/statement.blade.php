@extends('index')

@php
use Carbon\Carbon;

$contract = $data['contract'];
$tenant   = $contract->tenant;
$pc       = $contract->property_currency;

// Multiple property IDs
$propertyIds = array_filter(explode(',', $contract->property_id));

// Fetch properties
$properties = App\Models\Property::whereIn('id', $propertyIds)->get();

// Fetch statements for all properties
$statements_old = App\Models\ViewStatement::where('tenant_id', $tenant->id)
    ->whereIn('property_id', $propertyIds)
    ->where('due_date', '<=', Carbon::now())
    ->get();
    
    $statements = App\Models\ViewStatement::where('tenant_id', $tenant->id)
    ->where(function($q) use ($propertyIds) {
        foreach ($propertyIds as $pid) {
            $q->orWhereRaw("FIND_IN_SET(?, property_id)", [$pid]);
        }
    })
    ->where('due_date', '<=', Carbon::now())
    ->get();

    
    $statements2= App\Models\ViewStatement::where('tenant_id',$tenant->id)->whereIn('property_id', $propertyIds)->where('due_date','<=', Carbon::now())->get();

//    print_r($propertyIds);
  //  print_r($statements);

//exit();
$inv_array = [];
@endphp

@section('title')
    {{ $tenant->fullName }} Statement
@endsection

@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Statement Details</h3>
            </div>
            <div class="col-sm-6 right">
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button">
                    <a href="{{ route('invoice_list') }}">
                        <i data-feather="plus-circle"></i> Statement List
                    </a>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="job-search">
        <div class="card-body">
            <div class="media">
                <img class="img-40 img-fluid m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}" alt="">
                <div class="media-body">
                    <h6 class="f-w-600"><a href="javascript:void(0)">{{ $tenant->name }}</a></h6>
                    <strong>{{ $tenant->description }}</strong>
                </div>
            </div>
            <hr />

            @if($statements->count() > 0)
            <div class="row" id="statement_view_page">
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
                                                {{ $prop->name }} ,
                                                {{ optional($prop->floor)->name }}
                                                - {{ optional($prop->structure)->name }},
                                                Area (m2):{{ $prop->area }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                                <li><strong>Rent & Service Charge (Excl. VAT)</strong>:
                                    <ul>
                                        @foreach($properties as $prop)
                                            <li>
                                                {{ $prop->name }} :
                                                {{ number_format($pc == 'USD' ? $prop->rent_price : $prop->rent_price_tzs, 2) }}
                                                {{ $pc }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            </ul>
                        </td>
                    </tr>
                </table>
                <hr>

                {{-- STATEMENT TABLE --}}
                <table>
                    <tr style="background-color: #14224f0d; font-weight: bold">
                        <td class="text-center"><strong>Date</strong></td>
                        <td class="text-center"><strong>Invoice No</strong></td>
                        <td class="text-center"><strong>Period</strong></td>
                        <td>Particulars</td>
                        <td style="text-align:right;"><strong>Total (Dr)</strong></td>
                        <td style="text-align:right;"><strong>Payment (Cr)</strong></td>
                        <td style="text-align:right;"><strong>Balance</strong></td>
                    </tr>

                    @php $balance = 0; @endphp

                    {{-- Opening Balance --}}
                    <tr>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td>Opening Balance ({{ Carbon::parse($statements->min('due_date'))->format('Y') }})</td>
                        <td class="text-right">{{ number_format(0, 2) }}</td>
                        <td class="text-right">{{ number_format(0, 2) }}</td>
                        <td class="text-right">{{ number_format($balance, 2) }}</td>
                    </tr>

                    {{-- Statement Entries --}}
                    @foreach ($statements as $st)
                        @if($st->entry_type == 'payment')
                            @php
                                $ist = App\Models\ViewStatement::where([
                                    ['id', $st->id],
                                    ['entry_type','invoice'],
                                    ['due_date','>', Carbon::now()]
                                ])->first();
                            @endphp

                            @if($ist && !in_array($ist->id ,$inv_array))
                                @php
                                    $balance += ($pc == 'USD' ? $ist->amount : $ist->amount_tzs)
                                              - ($pc == 'USD' ? $ist->payment : $ist->payment_tzs);
                                @endphp
                                <tr>
                                    <td class="text-center">{{ Carbon::parse($ist->created_at)->format('d-m-Y')}}</td>
                                    <td class="text-center">{{ $ist->id }}</td>
                                    <td class="text-center">
                                        @if($ist->entry_type == 'invoice')
                                            {{ Carbon::parse($ist->due_date)->format('d-m-Y') }} -
                                            {{ Carbon::parse($ist->end_date)->format('d-m-Y') }}
                                        @endif
                                    </td>
                                    <td>{{ $ist->particulars }}</td>
                                    <td class="text-right">
                                        {{ number_format($pc == 'USD' ? $ist->amount : $ist->amount_tzs , 2) }}
                                    </td>
                                    <td class="text-right">
                                        {{ number_format($pc == 'USD' ? $ist->payment : $ist->payment_tzs, 2) }}
                                    </td>
                                    <td class="text-right">{{ number_format($balance, 2) }} {{ $pc }}</td>
                                </tr>
                                @php $inv_array[] = $ist->id; @endphp
                            @endif
                        @endif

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
                            <td class="text-right">
                                {{ number_format($pc == 'USD' ? $st->amount : $st->amount_tzs, 2) }}
                            </td>
                            <td class="text-right">
                                {{ number_format($pc == 'USD' ? $st->payment : $st->payment_tzs, 2) }}
                            </td>
                            <td class="text-right">{{ number_format($balance, 2) }} {{ $pc }}</td>
                        </tr>
                    @endforeach

                    {{-- Closing Balance --}}
                    <tr style="background-color: #14224f0d">
                        <td colspan="6" class="text-right">
                            <strong style="float: right; margin-right: 2em">
                                Closing Balance ({{ Carbon::now()->format('Y')}})
                            </strong>
                        </td>
                        <td class="text-right" style="font-weight: bold">
                            {{ number_format($balance,2) }} {{ $pc }}
                        </td>
                    </tr>
                </table>
                <hr>
            </div>
            @else
                <div class="row" id="statement_view_page">
                    <p>Currently, there are no Statements to display</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(".delete_icon").on('click', function() {
        var data = $(this).attr("data-id");
        $("#statement_id").val(data);
    });
</script>
@endsection
