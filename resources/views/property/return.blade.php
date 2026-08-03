@extends('index')

@php
$contract= $data['contract'];
$tenant= $data['contract']->tenant;
$property= App\Models\Property::find($contract->property_id);
$structure= App\Models\Structure::find($property->structure_id);
$floor= App\Models\Floor::find($property->floor_id);
$pfs = App\Models\PropertyFeature::all();
@endphp

@section('title')
Property Return
@endsection

@section('head')


@endsection
@section('content')




<div class="row">
    <div class="col">

        <div class="card">
            <div class="job-search">
                <div class="card-body">
                    <div class="media"><img class="img-40 img-fluid m-r-20" src="../assets/images/job-search/2.jpg" alt="">
                        <div class="media-body">

                            <h6>Tenant Details </h6>
                            <hr>
                            <ul>
                                <li>Tenant Name : <strong>{{ $tenant->name }}</strong> </li>
                                <li>Tenant Usergroup : <strong> TENANT</strong> </li>
                                <li>Tenant Email : <strong>{{ $tenant->email_personal }}</strong> </li>
                                <li>Tenant Mobile : <strong>{{ $tenant->mobile}}</strong> </li>
                                <li>Registration Date : <strong>{{ $tenant->created_at }}</strong> </li>
                                <li>Application Date : <strong>{{ $contract->created_at}}</strong> </li>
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

                            <h6>Contract Details </h6>
                            <hr>
                            <ul>
                                <li>Contract Name : <strong>{{ $contract->name }}</strong> </li>
                                <li>Contract Type : <strong>{{$contract->property->property_category->name}}
                                        {{$contract->lease_type->name ?? ''}}
                                    </strong> </li>
                                <li>Contract Start : <strong>{{ Carbon\Carbon::parse($contract->start_date)->format('Y-m-d')}}</strong> </li>
                                <li>Contract End: <strong>{{ Carbon\Carbon::parse($contract->end_date)->format('Y-m-d')}}</strong> </li>
                                <li>Payment Term: <strong>{{ $contract->months }} Months</strong> </li>
                                <li>Payment Terms: <strong>{{ $contract->terms }} Terms</strong> </li>
                                @if($contract->lease_type)
                                <li>Term Cost: <strong> {{($contract->lease_type_id == 81) ? $contract->property->rent_price*$contract->months : $contract->property->selling_price/$contract->terms }} $</strong> </li>
                                <li>Total Cost: <strong> {{($contract->lease_type_id == 81) ? $contract->property->rent_price*$contract->months*$contract->terms : $contract->property->selling_price}} $</strong> </li>
                                @endif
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

                            <h6>Pending Invoices </h6>
                            <hr>

                            <div class="table-responsive">
                                <table class="display" id="my_data_table">
                                    <thead>
                                        <tr>
                                            <th>Invoice ID</th>
                                            <th>Invoice Name</th>
                                            <th>Due Date</th>
                                            <th>Schedule Amount</th>
                                            <th>Paid Amount</th>
                                            <th>Status</th>
                                            <th>Invoice</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($contract->payment_schedules()->orderBy('description', 'asc')->get() as $ps)
                                        @php
                                        $paid_amount = $ps->payments->sum('amount');
                                        $invoice_amount = $ps->payment_schedule_items->sum('total_amount');
                                        $invoice = $ps->invoice;
                                        @endphp
                                        @if($paid_amount < $invoice_amount) <tr>
                                            <td class="">{{$invoice?->id}}</td>
                                            <td class="">{{$invoice?->name}}</td>
                                            <td class="">{{ Carbon\Carbon::parse($ps->due_date)->format('Y-m-d')}}</td>
                                            <td class="">{{$invoice_amount}}</td>
                                            <td class="">{{$paid_amount}}</td>
                                            <td class="">
                                                @if ($paid_amount<=0) <button type="button" class="btn btn-danger btn-xs">Not Paid</button>
                                                    @elseif($paid_amount< $invoice_amount) <button type="button" class="btn btn-secondary btn-xs">Partially</button>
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
                                                <form id="frm_payment_schedule_invoice_create" action="{{ route('payment_schedule_invoice_create') }}" method="POST" style="display: none;">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" id="payment_schedule_id" name="payment_schedule_id" value="{{$ps->id }}">
                                                </form>
                                                @else
                                                <button class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="margin-left: 1em">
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
                <h5>Property Return Form</h5>
            </div>


            <form class="form theme-form" method="POST" action="{{ route('property_return_store')}}" enctype="multipart/form-data">
                {{ csrf_field() }}

                <input type="hidden" id="property_id" name="property_id" value="{{$property->id}}">
                <input type="hidden" id="contract_id" name="contract_id" value="{{$contract->id}}">

                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <div class="mb-3"><label class="form-label" for="name">Return Date</label>
                                    <input class="datepicker-here form-control digits" id="return_date" name="return_date" type="text" value="{{Carbon\Carbon::now()->format('Y-m-d')}}" data-language="en">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div>
                                    <label class="form-label" for="description">Remarks</label>
                                    <textarea class="form-control input-air-primary" name="remarks" id="remarks" rows="3"></textarea>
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
    </div>
</div>


@endsection

@section('scripts')


@endsection
