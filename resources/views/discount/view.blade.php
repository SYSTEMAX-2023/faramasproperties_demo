@extends('index')

@php
$discount= $data['discount'];
$property= App\Models\Property::find($discount->property_id);
$structure= App\Models\Structure::find($discount->structure_id);
$floor= App\Models\Floor::find($discount->floor_id);
@endphp

@section('title')
Discount List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Discount Details</h3>
            </div>
            <div class="col-sm-6 right">
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('discount_list') }}"><i data-feather="plus-circle"></i>Discount Records List</a></button>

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

                    <button onclick="event.preventDefault();
                        document.getElementById('frm-discount-invoice-create').submit();"
                        class=" btn btn-outline-success btn-sm iconic-btn todoitem"
                        style="float: right; margin-left: 1em" type="button">
                        <a href="{{ route('discount_invoice_create') }}"><i data-feather="check"></i>Create Invoice</a>
                </button>


                    <form id="frm-discount-invoice-create" action="{{ route('discount_invoice_create') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="discount_id" name="discount_id" value="{{$discount->id }}">
                    </form>


                </div>
            </div>
            <div class="job-description">
                <h6>Discount Description</h6>
                <p class="text-start">{{ $discount->description }}</p>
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

                            <h6>Discount Details </h6>
                            <hr>
                            <ul>
                                <li>Discount Name : <strong>{{ $discount->name }}</strong> </li>
                                <li>Discount Category : <strong>{{$structure->name}}</strong> </li>
                                <li>Structure : <strong>{{$structure->name}}</strong> </li>
                                <li>Floor : <strong>{{$floor->name}}</strong> </li>
                                <li>Property : <strong>{{$property->name}}</strong> </li>
                                <li>Creation Date   : <strong>{{ Carbon\Carbon::parse($discount->created_at)->format('Y-m-d')}}</strong> </li>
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
                <h5 class="modal-title">Discount Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('discount_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="discount_id" name="discount_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Discount?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Discount</button>
                </div>
            </div>
        </div>
    </div>
    @endsection

    @section('scripts')
    <script>
        $(".delete_icon").on('click', function() {
            var data = $(this).attr("data-id");
            $("#discount_id").val(data);
        });

    </script>

    @endsection
