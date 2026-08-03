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
Property Handle Over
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
<div class="card">
    <div class="card-header pb-0">
        <div class="card">
            <div class="card-header pb-0">
                <h5>Property Handle Over</h5>
            </div>


            <form class="form theme-form" method="POST" action="{{ route('property_handle_over_store')}}" enctype="multipart/form-data">
                {{ csrf_field() }}

                <input type="hidden" id="property_id" name="property_id" value="{{$property->id}}">
                <input type="hidden" id="contract_id" name="contract_id" value="{{$contract->id}}">

                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <div class="mb-3"><label class="form-label" for="name">Handle Over Date</label>
                                    <input class="datepicker-here form-control digits" id="handle_over_date" name="handle_over_date" type="text" value="{{Carbon\Carbon::now()->format('Y-m-d')}}" data-language="en">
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

        @endsection

        @section('scripts')


        @endsection
