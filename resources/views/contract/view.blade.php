@extends('index')

@php
$contract= $data['contract'];
//$property= App\Models\Property::find($contract->property_id);
$ids = explode(',', $contract->property_id); // turns "6,24" into [6,24]
$properties = App\Models\Property::whereIn('id', $ids)->get();
//dd($properties);
$tenant= App\Models\Tenant::find($contract->tenant_id);
$pfs = App\Models\PropertyFeature::all();
@endphp

@section('title')
Contract List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Contract Details</h3>
            </div>
            <div class="col-sm-6 right">
                <!-- Bookmark Start-->
                {{-- <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('contract_approve') }}"><i data-feather="plus-circle"></i>Approve</a></button>
                <button class="btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('contract_verify') }}"><i data-feather="plus-circle"></i>Verify</a></button> --}}
                <!-- Bookmark Ends-->
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="job-search">
        <div class="card-body">
            <div class="media"><img class="img-40 img-fluid m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}" alt="">
                <div class="media-body">

                    @foreach($properties as $property)
                        <h6 class="f-w-600">
                            <a href="javascript:void(0)">{{ $property->name }}</a>
                        </h6>
                    @endforeach
                    <p>{{@$contract->property->property_category->name}} {{@$contract->lease_type->name}}</p>

                    @can('CONTRACT_SUMMARY_DOWNLOAD')
                    <button onclick="event.preventDefault();
                        document.getElementById('frm-contract-summary').submit();" class=" btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="#"><i data-feather="download"></i>Summary PDF</a></button>
                    @endcan
                    @can('CONTRACT_AGREEMENT_DOWNLOAD')
                    @if( strlen($contract->agreement_url)<3 )
                    <button onclick="event.preventDefault();
                        document.getElementById('frm-contract-pdf').submit();" 
                        class=" btn btn-outline-primary btn-sm iconic-btn todoitem" 
                        style="float: right; margin-left: 1em" type="button">
                            <a href="#"><i data-feather="download"></i>Download</a>
                        </button>
                        {{-- <button onclick="event.preventDefault();
                            document.getElementById('frm-contract-print').submit();" 
                            class=" btn btn-outline-primary btn-sm iconic-btn todoitem" 
                            style="float: right; margin-left: 1em" type="button">
                                <a href="#"><i data-feather="printer"></i>Print</a>
                            </button> --}}
                        @else<a href="{{url($contract->agreement_url)}}" target="_blank" >
                        <button class=" btn btn-outline-primary btn-sm iconic-btn todoitem"
                        style="float: right; margin-left: 1em" type="button"><i data-feather="download"></i>Download Agreement</button></a>
                        @endif

                        
                    <button onclick="event.preventDefault();
                    document.getElementById('frm-contract-email').submit();" 
                    class=" btn btn-outline-primary btn-sm iconic-btn todoitem" 
                    style="float: right; margin-left: 1em" type="button">
                        <a href="#"><i data-feather="envelope"></i>Email Send</a>
                    </button>
                    @endcan
                    
                    @can('CONTRACT_CREATE')
                    <button class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button">
                    <a href="{{ route('contract_renew', $contract->slug ) }}"><i data-feather="recycle"></i>Renew</a></button>
                    @endcan
                    @if (empty($contract->verified_by))
                    @can('CONTRACT_VERIFY')
                    <button onclick="event.preventDefault();
                    document.getElementById('frm-contract-verify').submit();" class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('contract_verify') }}"><i data-feather="check"></i>Verify</a></button>
                    @endcan
                    @elseif($contract->status!= 1)
                    
                    
                    @can('CONTRACT_VERIFY')
                    <button onclick="event.preventDefault();
                    document.getElementById('frm-contract-unverify').submit();" 
                    class=" btn btn-outline-secondary btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button">
                    <a href="{{ route('contract_unverify') }}"><i data-feather="cancel"></i>Un-Verify</a></button>
                    @endcan
                    @can('CONTRACT_APPROVE')
                    <button onclick="event.preventDefault();
                        document.getElementById('frm-contract-approve').submit();" class=" btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button">
                        <a href="{{ route('contract_approve') }}"><i data-feather="check-circle"></i>Approve</a></button>
                    @endcan
                    @else



                    @endif
                    <form id="frm-contract-pdf" action="{{ route('contract_pdf') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="contract_id" name="contract_id" value="{{$contract->id }}">
                    </form>

                    <form id="frm-contract-email" action="{{ route('contract_email') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="contract_id" name="contract_id" value="{{$contract->id }}">
                    </form>
                    
                    <form id="frm-contract-print" action="{{ route('contract_print') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="contract_id" name="contract_id" value="{{$contract->id }}">
                    </form>

                    <form id="frm-contract-summary" action="{{ route('contract_summary') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="contract_id" name="contract_id" value="{{$contract->id }}">
                    </form>

                    <form id="frm-contract-verify" action="{{ route('contract_verify') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="contract_id" name="contract_id" value="{{$contract->id }}">
                    </form>
                    <form id="frm-contract-unverify" action="{{ route('contract_unverify') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="contract_id" name="contract_id" value="{{$contract->id }}">
                    </form>

                    <form id="frm-contract-approve" action="{{ route('contract_approve') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="contract_id" name="contract_id" value="{{$contract->id }}">
                    </form>

                </div>
            </div>
            <div class="job-description">
                <h6>Contract Description</h6>
                <p class="text-start">{{ $contract->description }}</p>
            </div>
        </div>
    </div>
</div>


<div class="card">
    <div class="job-search">
        <div class="card-body">
            <div class="media"><img class="img-40 img-fluid m-r-20" src="../assets/images/job-search/2.jpg" alt="">
                <div class="media-body">

                    <h6>Tenant Details </h6>
                    <hr>
                    <div class="row">
                        <div class="col-lg-4 col-sm-6 col-xs-12">
                            <ul>
                                <li>Tenant Name : <strong>{{ $tenant->name }}</strong> </li>
                                <li>Tenant Usergroup : <strong> TENANT</strong> </li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-sm-6 col-xs-12">
                            <ul>
                                <li>Tenant Email : <strong>{{ $tenant->email_personal ?: $tenant->email_office}}</strong> </li>
                                <li>Tenant Mobile : <strong>{{ $tenant->mobile}}</strong> </li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-sm-6 col-xs-12">
                            <ul>
                                <li>Registration Date : <strong>{{ $tenant->created_at }}</strong> </li>
                                <li>Application Date : <strong>{{ $contract->created_at}}</strong> </li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


<div class="row">

    <div class="col">
        <div class="card">
            <div class="job-search">
                <div class="card-body">
                    <div class="media"><img class="img-40 img-fluid m-r-20" src="../assets/images/job-search/2.jpg" alt="">
                        <div class="media-body">

                            <h6>Contract Details <?php //echo $contract->contract_currency; ?></h6>
                            <hr>
                            <ul>
                                <li>Contract Name : <strong>{{ $contract->name }}</strong> </li>
                                <li>Contract Type : <strong>{{@$contract->property->property_category->name}} {{@$contract->lease_type->name}}</strong> </li>
                                <li>Contract Start : <strong>{{ Carbon\Carbon::parse($contract->start_date)->format('Y-m-d')}}</strong> </li>
                                <li>Contract End: <strong>{{ Carbon\Carbon::parse($contract->end_date)->format('Y-m-d')}}</strong> </li>
                                <li>Payment Term: <strong>{{ $contract->months }} Months</strong> </li>
                                <li>Payment Terms: <strong>{{ $contract->terms }} Terms</strong> </li>
                                <li>Term Cost: <strong> {{ $contract->contract_currency == 'USD' ? number_format($contract->term_amount, 2) : number_format($contract->term_amount_tzs, 2) }} {{ $contract->contract_currency }} </strong> </li>
                                <li>Total Cost: <strong> {{$contract->contract_currency == 'USD' ? number_format($contract->term_amount*$contract->terms, 2) : number_format($contract->term_amount_tzs*$contract->terms, 2) }} {{ $contract->contract_currency }}  </strong> </li>
                                <li>Exchange Rate : <strong>{{ number_format($contract->usd_ex_rate,2) }}</strong> </li>                             
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card">
            <div class="job-search">
                <div class="card-body">
                    <div class="media"><img class="img-40 img-fluid m-r-20" src="../assets/images/job-search/2.jpg" alt="">
                        <div class="media-body">

                           <h6>Property Details</h6>
<hr>

@php
    $ids = explode(',', $contract->property_id);
    $properties = App\Models\Property::whereIn('id', $ids)->get();
@endphp

@foreach($properties as $property)
    <ul>
        <li>Property Name : <strong>{{ $property->name }}</strong> </li>
        <li>Property Category : <strong>{{ $property->property_category->name ?? '' }}</strong> </li>
        <li>Property Category Type : <strong>{{ $property->property_category->name ?? '' }}</strong> </li>
        <li>Property Lease Type : <strong>{{ $property->lease_type->name ?? '' }}</strong> </li>
        <li>Property Structure : <strong>{{ $property->structure->name ?? '' }}</strong> </li>
        <li>
            Rent Price :
            <strong>
                {{ $property->currency == 'USD'
                    ? number_format($property->rent_price, 2)
                    : number_format($property->rent_price_tzs, 2)
                }}
                {{ $property->currency }}
            </strong>
        </li>
        <li>Property Floor : <strong>{{ $property->floor->name ?? '' }}</strong> </li>

        @foreach ($pfs as $pf)
            <li>
                Property {{ $pf->name }} :
                <strong>
                    {{ \App\Models\FeatureValue::where([
                        'property_feature_id' => $pf->id,
                        'property_id' => $property->id
                    ])->pluck('feature_value')->first() }}
                </strong>
            </li>
        @endforeach
    </ul>
    <hr>
@endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row">
    <div class="col">
        <div class="card">
            <div class="job-search">
                <div class="card-body">
                    <div class="media"><img class="img-40 img-fluid m-r-20" src="../assets/images/job-search/2.jpg" alt="">
                        <div class="media-body">

                            <h6>Contract Payment Schedules </h6>
                            <hr>

                            <div class="table-responsive">
                                <table class="display" id="my_data_table">
                                    <thead>
                                        <tr>
                                            <th>Schedule ID</th>
                                            <th>Description</th>
                                            <th>Due Date</th>
                                            <th>Schedule Amount</th>
                                            <th>Discount</th>
                                            <th>Paid Amount</th>
                                            <th>Status</th>
                                            <th>Invoice</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($contract->payment_schedules()->orderBy('description', 'asc')->get() as $ps)

    {{-- EXCLUDE => show per item --}}
    @if ($contract->service_charge_inclusive == 'EXCLUDE')
    <?php //print_r($ps->payment_schedule_items);?>
        @foreach ($ps->payment_schedule_items as $item)
            @php
                if ($contract->property_currency == 'USD') {
                    $paid_amount = $ps->payments->sum('amount');
                    $discount_amount = App\Models\Invoice::where('payment_schedule_id', $ps->id)->sum('discount');
                    $invoice_amount = $item->total_amount;
                } else {
                    $paid_amount = $ps->payments->sum('amount_tzs');
                    $discount_amount = App\Models\Invoice::where('payment_schedule_id', $ps->id)->sum('discount_tzs');
                    $invoice_amount = $item->total_amount_tzs;
                }
            @endphp

            <tr>
                <td>{{ $ps->id }}</td>
                <td>{{ $ps->description }}</td>
                <td>{{ \Carbon\Carbon::parse($ps->due_date)->format('Y-m-d') }}</td>
                <td>{{ number_format($invoice_amount, 2) }} {{ $contract->property_currency }}</td>
                <td>{{ number_format($discount_amount, 2) }} {{ $contract->property_currency }}</td>
                <td>{{ number_format($paid_amount, 2) }} {{ $contract->property_currency }}</td>
                <td>
                    @if ($paid_amount <= 0)
                        <button type="button" class="btn btn-danger btn-xs">Not Paid</button>
                    @elseif ($paid_amount + $discount_amount < $invoice_amount)
                        <button type="button" class="btn btn-secondary btn-xs">Partially</button>
                    @else
                        <button type="button" class="btn btn-primary btn-xs">Full Paid</button>
                    @endif
                </td>
                <td>
                    @if (empty($ps->invoice))
                        <button class="btn btn-outline-success btn-xs iconic-btn todoitem" type="button">
                            <a><i data-feather="clock"></i>Not Created</a>
                        </button>
                        <form id="frm_payment_schedule_invoice_create" action="{{ route('payment_schedule_invoice_create') }}" method="POST" style="display: none;">
                            @csrf
                            <input type="hidden" name="payment_schedule_id" value="{{ $ps->id }}">
                        </form>
                    @else
                        <button class="btn btn-outline-success btn-sm iconic-btn todoitem">
                            <a href="{{ route('invoice_view', $ps->invoice->slug) }}"><i data-feather="eye"></i>View</a>
                        </button>
                    @endif
                </td>
            </tr>
        @endforeach
    @endif

    {{-- INCLUDE => group by payment_schedule_id --}}
    @if ($contract->service_charge_inclusive == 'INCLUDE')
        @php
            if ($contract->property_currency == 'USD') {
                $paid_amount = $ps->payments->sum('amount');
                $discount_amount = App\Models\Invoice::where('payment_schedule_id', $ps->id)->sum('discount');
                $invoice_amount = $ps->payment_schedule_items->sum('total_amount'); // SUM instead of item
            } else {
                $paid_amount = $ps->payments->sum('amount_tzs');
                $discount_amount = App\Models\Invoice::where('payment_schedule_id', $ps->id)->sum('discount_tzs');
                $invoice_amount = $ps->payment_schedule_items->sum('total_amount_tzs'); // SUM instead of item
            }
        @endphp

        <tr>
            <td>{{ $ps->id }}</td>
            <td>{{ $ps->description }}</td>
            <td>{{ \Carbon\Carbon::parse($ps->due_date)->format('Y-m-d') }}</td>
            <td>{{ number_format($invoice_amount, 2) }} {{ $contract->property_currency }}</td>
            <td>{{ number_format($discount_amount, 2) }} {{ $contract->property_currency }}</td>
            <td>{{ number_format($paid_amount, 2) }} {{ $contract->property_currency }}</td>
            <td>
                @if ($paid_amount <= 0)
                    <button type="button" class="btn btn-danger btn-xs">Not Paid</button>
                @elseif ($paid_amount + $discount_amount < $invoice_amount)
                    <button type="button" class="btn btn-secondary btn-xs">Partially</button>
                @else
                    <button type="button" class="btn btn-primary btn-xs">Full Paid</button>
                @endif
            </td>
            <td>
                @if (empty($ps->invoice))
                    <button class="btn btn-outline-success btn-xs iconic-btn todoitem" type="button">
                        <a><i data-feather="clock"></i>Not Created</a>
                    </button>
                    <form id="frm_payment_schedule_invoice_create" action="{{ route('payment_schedule_invoice_create') }}" method="POST" style="display: none;">
                        @csrf
                        <input type="hidden" name="payment_schedule_id" value="{{ $ps->id }}">
                    </form>
                @else
                    <button class="btn btn-outline-success btn-sm iconic-btn todoitem">
                        <a href="{{ route('invoice_view', $ps->invoice->slug) }}"><i data-feather="eye"></i>View</a>
                    </button>
                @endif
            </td>
        </tr>
    @endif

@endforeach






                                        
                                        
                                        
                                        
                                        
                                        
                                        
                                        
                                        
                                        
                                        
                                  
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>


<div class="card">
    <div class="card-header pb-0">
        <div class="card">
            <div class="card-header pb-0">
                <h5>{{ strlen($contract->agreement_url)<3 ? 'Upload ' : 'Update '}} Contract agreement</h5>
            </div>


            <form class="form theme-form" method="POST" action="{{ route('contract_upload_agreement')}}" enctype="multipart/form-data">
                {{ csrf_field() }}

                <input type="hidden" id="property_id" name="property_id" value="{{ @$property->id}}">
                <input type="hidden" id="contract_id" name="contract_id" value="{{ @$contract->id}}">

                <div class="card-body">
                    <div class="row">
                        <div class="form-group{{ $errors->has('agreement_url') ? ' has-error' : '' }}">

                            <div class="col-md-10">
                                <input id="agreement_url" name="agreement_url" type="file" class="form-control" aria-describedby="fileHelp" accept=".png, .jpg, .jpeg, .pdf, .doc, .docx">

                                @if ($errors->has('agreement_url'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('agreement_url') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end row">
                        <div class="col-md-10">
                            <button class="btn btn-primary" type="submit">Submit</button>
                            <input class="btn btn-light" type="reset" data-bs-toggle="modal" data-bs-target="#cancelModal" value="Cancel">
                        </div>
                    </div>
            </form>
        </div>
    </div>
</div>




<!-- Vertically centered modal-->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Contract Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('contract_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="contract_id" name="contract_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Contract?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Contract</button>
                </div>
            </div>
        </div>
    </div>
    @endsection

    @section('scripts')
    <script>
        $(".delete_icon").on('click', function() {
            var data = $(this).attr("data-id");
            $("#contract_id").val(data);
        });

    </script>

    @endsection
