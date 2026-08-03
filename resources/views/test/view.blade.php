@extends('index')

@php
$contract= $data['contract'];
$property= App\Models\Property::find($contract->property_id);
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
                    <h6 class="f-w-600"><a href="javascript:void(0)">{{$property->name}}</a></h6>
                    <p>{{$contract->property->property_category->name}} {{$contract->lease_type->name}}</p>
                    <button onclick="event.preventDefault();
                    document.getElementById('frm-contract-pdf').submit();" class=" btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="#"><i data-feather="file-text"></i>Contract Agreement </a></button>

                    @if (empty($contract->verified_by))
                    <button onclick="event.preventDefault();
                    document.getElementById('frm-contract-verify').submit();" class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('contract_verify') }}"><i data-feather="check"></i>Verify</a></button>
                    @elseif(empty($contract->approved_by))
                    <button onclick="event.preventDefault();
                document.getElementById('frm-contract-approve').submit();" class=" btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('contract_approve') }}"><i data-feather="check-circle"></i>Approve</a></button>
                    @else



                    @endif
                    <form id="frm-contract-pdf" action="{{ route('contract_pdf') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="contract_id" name="contract_id" value="{{$contract->id }}">
                    </form>
                    <form id="frm-contract-verify" action="{{ route('contract_verify') }}" method="POST" style="display: none;">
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
                                <li>Tenant Email : <strong>{{ $tenant->email }}</strong> </li>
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

                            <h6>Contract Details </h6>
                            <hr>
                            <ul>
                                <li>Contract Name : <strong>{{ $contract->name }}</strong> </li>
                                <li>Contract Type : <strong>{{$contract->property->property_category->name}} {{$contract->lease_type->name}}</strong> </li>
                                <li>Contract Start : <strong>{{ Carbon\Carbon::parse($contract->start_date)->format('Y-m-d')}}</strong> </li>
                                <li>Contract End: <strong>{{ Carbon\Carbon::parse($contract->end_date)->format('Y-m-d')}}</strong> </li>
                                <li>Payment Term: <strong>{{ $contract->months }} Months</strong> </li>
                                <li>Payment Terms: <strong>{{ $contract->terms }} Terms</strong> </li>
                                <li>Term Cost: <strong> {{($contract->lease_type_id == 81) ? $contract->property->rent_price*$contract->months : $contract->property->selling_price/$contract->terms }} $</strong> </li>
                                <li>Total Cost: <strong> {{($contract->lease_type_id == 81) ? $contract->property->rent_price*$contract->months*$contract->terms : $contract->property->selling_price}} $</strong> </li>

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

                            <h6>Property Details </h6>
                            <hr>
                            <ul>
                                <li>Property Name : <strong>{{ $property->name }}</strong> </li>
                                <li>Property Category : <strong>{{ $property->property_category->name}}</strong> </li>
                                <li>Property Category Type : <strong>{{ $property->property_category->name}}</strong> </li>
                                <li>Property Lease Type : <strong>{{ $property->lease_type->name }}</strong> </li>
                                <li>Property Structure : <strong>{{ $property->structure->name }}</strong> </li>
                                <li>Property Floor : <strong>{{ $property->floor->name }}</strong> </li>

                                @foreach ($pfs as $pf)

                                <li>Property {{ $pf->name }}: <strong>{{ \App\Models\FeatureValue::where(['property_feature_id'=>$pf->id, 'property_id'=>$property->id ])->pluck('feature_value')->first() }}</strong> </li>
                                @endforeach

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

                            <h6>Contract Payment Schedules </h6>
                            <hr>

                            @foreach ($contract->payment_schedules as $ps)

                            @endforeach

                            <div class="table-responsive">
                                <table class="display" id="my_data_table">
                                    <thead>
                                        <tr>
                                            <th>Schedule ID</th>
                                            <th>Description</th>
                                            <th>Due Date</th>
                                            <th>Schedule Amount</th>
                                            <th>Paid Amount</th>
                                            <th>Status</th>
                                            <th>Invoice</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($contract->payment_schedules as $ps)
                                        @php
                                            $paid_amount = $ps->payments->sum('amount');
                                            $invoice_amount = $ps->payment_schedule_items->sum('total_amount');
                                        @endphp
                                        <tr>
                                            <td class="">{{$ps->id}}</td>
                                            <td class="">{{$ps->description}}</td>
                                            <td class="">{{ Carbon\Carbon::parse($ps->due_date)->format('Y-m-d')}}</td>
                                            <td class="">{{$invoice_amount}}</td>
                                            <td class="">{{$paid_amount}}</td>
                                            <td class="">
                                                @if ($paid_amount<=0)
                                                <button type="button" class="btn btn-danger btn-xs">Not Paid</button>
                                                @elseif($paid_amount< $invoice_amount)
                                                <button type="button" class="btn btn-secondary btn-xs">Partially</button>
                                                @else
                                                <button type="button" class="btn btn-primary btn-xs">Full Paid</button>
                                                @endif
                                            </td>
                                            <td class="">
                                                @if(empty($ps->invoice))
                                                <button onclick="event.preventDefault();
                                                document.getElementById('frm_payment_schedule_invoice_create').submit();" class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="margin-left: 1em" type="button">
                                                    <a href="{{ route('payment_schedule_invoice_create') }}"><i data-feather="file"></i>Create</a>
                                                </button>
                                                <form
                                                id="frm_payment_schedule_invoice_create" action="{{ route('payment_schedule_invoice_create') }}"
                                                method="POST" style="display: none;">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" id="payment_schedule_id" name="payment_schedule_id" value="{{$ps->id }}">
                                                </form>
                                                @else
                                            <button class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="margin-left: 1em" >
                                                       <a href="{{ route('invoice_view', $ps->invoice->slug) }}"><i data-feather="eye"></i>View</a>
                                                    </button>

                                                @endif

                                            </td>
                                        </tr>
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
