@extends('index')

@php
$service_bill= $data['service_bill'];
$property= App\Models\Property::find($service_bill->property_id);
$structure= App\Models\Structure::find($service_bill->structure_id);
$floor= App\Models\Floor::find($service_bill->floor_id);
$pfs = App\Models\PropertyFeature::all();
$service_bills = App\Models\ServiceBill::pending()
->where('service_bill_category_id', $service_bill->service_bill_category_id)
->where('property_id', $service_bill->property_id)
->get();
@endphp

@section('title')
Service Bill List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Service Bill Details</h3>
            </div>
            <div class="col-sm-6 right">
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button">
                    <a href="{{ route('service_bill_list') }}"><i data-feather="plus-circle"></i>Service Bill Records List</a></button>

            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="job-search">
        <div class="card-body">
            <div class="media"><img class="img-40 img-fluid m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}" alt="">
                <div class="media-body">
                    <h6 class="f-w-600"><a href="javascript:void(0)">{{$property->name ?: ''}}</a></h6>
                    <p>{{ $property->property_category->name}}</p>



                    @if ($service_bill->status !=1)
                    @can('SERVICE_BILL_VERIFY')
                    <button onclick="event.preventDefault();
                 document.getElementById('frm-service_bill-verify').submit();" class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button">
                        <a href="#"><i data-feather="check"></i>Verify</a>
                    </button>
                    @endcan
                    {{--
                    @else
                    @can('SERVICE_BILL_INVOICE_CREATE')
                    <button onclick="event.preventDefault();
                 document.getElementById('frm-service_bill-invoice-create').submit();" class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button">
                        <a href="#"><i data-feather="check"></i>INVOICE CREATE</a>
                    </button>
                    @endcan --}}
                    @endif



                    <form id="frm-service_bill-invoice-create" action="{{ route('service_bill_invoice_create') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="service_bill_id" name="service_bill_id" value="{{$service_bill->id }}">
                    </form>

                    <form id="frm-service_bill-verify" action="{{ route('service_bill_verify') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="service_bill_id" name="service_bill_id" value="{{$service_bill->id }}">
                    </form>


                </div>
            </div>
            <div class="job-description">
                <h6>Service Bill Description</h6>
                <p class="text-start">{{ $service_bill->description }}</p>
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
                            <h6>Service Bill Details </h6>
                            <hr>
                            <ul>
                                <li>Service Bill Name : <strong>{{ $service_bill->name }}</strong> </li>
                                <li>Service Bill Category : <strong>{{$service_bill->service_bill_category->name}}</strong> </li>
                                <li class="">No. of Units : <strong>{{$service_bill->units }}</strong> </li>
                                <li class="">Metre No : <strong>{{$service_bill->metre_no }}</strong> </li>
                                <li class="">Unit Price :<strong>{{$service_bill->unit_price }} TZS</strong> </li>
                                <li class="">Total Amount : <strong>{{$service_bill->cost_tzs }} TZS</strong> </li>
                                <li>Creation Date : <strong>{{ Carbon\Carbon::parse($service_bill->created_at)->format('Y-m-d')}}</strong> </li>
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

                            <div class="row">
                                <div class="col">
                                    <h6>{{ $property->name }} - Pending {{$service_bill->service_bill_category->name}} Service Bills</h6>
                                </div>
                                <div class="col">
                                    @if ($service_bills->count() > 0)

                                    @can('SERVICE_BILL_INVOICE_CREATE')
                                    <button onclick="event.preventDefault();
                                        document.getElementById('frm-service_bill-invoice-create').submit();" class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button">
                                        <a href="{{ route('service_bill_invoice_create') }}"><i data-feather="check"></i>Create Invoice</a>
                                    </button>
                                    @endif
                                    @endcan
                                </div>
                            </div>


                            <hr>

                            @if ($service_bills->count() > 0)
                            <table class="display" id="my_data_table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Tenant</th>
                                        <th>Type</th>
                                        <th>Description</th>
                                        <th>Units</th>
                                        <th>Unit Price</th>
                                        <th>Total Amount</th>
                                        <th>Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($service_bills as $service_bill)
                                    <tr>
                                        <td class="">{{$service_bill->id}}</td>
                                        <td class="">{{$service_bill->name}}</td>
                                        <td class="">{{$service_bill->tenant->name}}</td>
                                        <td class="">{{$service_bill->service_bill_category->name}}</td>
                                        <td class="">{{$service_bill->description }}</td>
                                        <td class="">{{$service_bill->units }} </td>
                                        <td class="">{{$service_bill->unit_price }} </td>
                                        <td class="">{{$service_bill->cost }} </td>
                                        <td class="">{{ Carbon\Carbon::parse($service_bill->created_at)->format('Y-m-d')}}</td>
                                        {{-- <td class="">
                                              @if (empty($service_bill->verified_by))
                                                  <button type="button" class="btn btn-danger btn-xs">Unauthorized</button>
                                              @elseif(empty($service_bill->approved_by))
                                                  <button type="button" class="btn btn-secondary btn-xs">Unapproved</button>
                                              @else
                                                  <button type="button" class="btn btn-primary btn-xs">Approved</button>
                                              @endif
                                              </td> --}}
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else
                            <div style="text-align: center; padding: 2em">No Pending Invoice</div>
                            @endif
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
                <h5 class="modal-title">Service Bill Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('service_bill_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="service_bill_id" name="service_bill_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Service Bill?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Service Bill</button>
                </div>
            </div>
        </div>
    </div>
    @endsection

    @section('scripts')
    <script>
        $(".delete_icon").on('click', function() {
            var data = $(this).attr("data-id");
            $("#service_bill_id").val(data);
        });

    </script>

    @endsection
