@extends('index')

@php
$rental= $data['rental'];
$rental_data = App\Models\InvoiceItem::where('item_name', $rental->description)->first();
$property= App\Models\Property::find($rental->property_id);
$tenant= App\Models\Tenant::find($rental->tenant_id);
$pfs = App\Models\PropertyFeature::all();
@endphp

@section('title')
rental List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>rental Details</h3>
            </div>
            <div class="col-sm-6 right">
                <!-- Bookmark Start-->
                {{-- <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                    style="float: right; margin-left: 1em" type="button"><a href="{{ route('rental_approve') }}"><i
                            data-feather="plus-circle"></i>Approve</a></button>
                <button class="btn btn-outline-success btn-sm iconic-btn todoitem"
                    style="float: right; margin-left: 1em" type="button"><a href="{{ route('rental_verify') }}"><i
                            data-feather="plus-circle"></i>Verify</a></button> --}}
                <!-- Bookmark Ends-->
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="job-search">
        <div class="card-body">
            <div class="media"><img class="img-40 img-fluid m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}"
                    alt="">
                <div class="media-body">
                    <h6 class="f-w-600"><a href="javascript:void(0)">{{$property->name}}</a></h6>
                    <p>Day Rental</p>

                    @if (empty($rental->verified_by))
                    @can('DAY_RENTAL_VERIFY')
                    <button onclick="event.preventDefault();
                    document.getElementById('frm-rental-verify').submit();"
                        class=" btn btn-outline-success btn-sm iconic-btn todoitem"
                        style="float: right; margin-left: 1em" type="button"><a href="{{ route('rental_verify') }}"><i
                                data-feather="check"></i>Verify</a></button>
                                @endcan
                    @elseif(empty($rental->approved_by))

                    @can('DAY_RENTAL_APPROVE')
                    <button onclick="event.preventDefault();
                document.getElementById('frm-rental-approve').submit();"
                        class=" btn btn-outline-primary btn-sm iconic-btn todoitem"
                        style="float: right; margin-left: 1em" type="button"><a href="{{ route('rental_approve') }}"><i
                                data-feather="check-circle"></i>Approve</a></button>
                                @endcan
                    @else



                    @endif
                    <form id="frm-rental-pdf" action="{{ route('rental_pdf') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="rental_id" name="rental_id" value="{{$rental->id }}">
                    </form>
                    <form id="frm-rental-verify" action="{{ route('rental_verify') }}" method="POST"
                        style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="rental_id" name="rental_id" value="{{$rental->id }}">
                    </form>
                    <form id="frm-rental-approve" action="{{ route('rental_approve') }}" method="POST"
                        style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="rental_id" name="rental_id" value="{{$rental->id }}">
                    </form>

                </div>
            </div>
            <div class="job-description">
                <h6>rental Description</h6>
                <p class="text-start">{{ $rental->description }}</p>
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
                                <li>Application Date : <strong>{{ $rental->created_at}}</strong> </li>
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
                    <div class="media"><img class="img-40 img-fluid m-r-20" src="../assets/images/job-search/2.jpg"
                            alt="">
                        <div class="media-body">

                            <h6>rental Details </h6>
                            <?php //print_r($rental);?>
                            <hr>
                            <ul>
                                <li>rental Name : <strong>{{ $rental->name }}</strong> </li>
                                <li>Rental Type : <strong>Day Rental</strong> </li>
                                <li>Rental Start : <strong>{{
                                        Carbon\Carbon::parse($rental->start_date)->format('Y-m-d')}}</strong> </li>
                                <li>Rental End: <strong>{{
                                        Carbon\Carbon::parse($rental->end_date)->format('Y-m-d')}}</strong> </li>
                                <li>Day Cost: <strong> {{ $rental->day_amount }} {{ $rental_data->currency }}</strong> </li>
                                <li>Total Cost: <strong> {{ $rental->total_amount }} {{ $rental_data->currency }}</strong> </li>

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
                    <div class="media"><img class="img-40 img-fluid m-r-20" src="../assets/images/job-search/2.jpg"
                            alt="">
                        <div class="media-body">

                            <h6>Property Details </h6>
                            <hr>
                            <ul>
                                <li>Property Name : <strong>{{ $property->name }}</strong> </li>
                                <li>Property Category : <strong>{{ $property->property_category->name}}</strong> </li>
                                <li>Property Category Type : <strong>{{ $property->property_category->name}}</strong>
                                </li>
                                <li>Property Lease Type : <strong>{{ $property->lease_type->name }}</strong> </li>
                                <li>Property Structure : <strong>{{ $property->structure->name }}</strong> </li>
                                <li>Property Floor : <strong>{{ $property->floor->name }}</strong> </li>

                                @foreach ($pfs as $pf)

                                <li>Property {{ $pf->name }}: <strong>{{
                                        \App\Models\FeatureValue::where(['property_feature_id'=>$pf->id,
                                        'property_id'=>$property->id ])->pluck('feature_value')->first() }}</strong>
                                </li>
                                @endforeach

                            </ul>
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
                <h5 class="modal-title">rental Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('rental_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="rental_id" name="rental_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this rental?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button"
                        onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete
                        rental</button>
                </div>
            </div>
        </div>
    </div>
    @endsection

    @section('scripts')
    <script>
        $(".delete_icon").on('click', function() {
            var data = $(this).attr("data-id");
            $("#rental_id").val(data);
        });

    </script>

    @endsection
