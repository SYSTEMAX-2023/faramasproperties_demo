@extends('index')

@php
$properties = $data['properties'];
$pfs = App\Models\PropertyFeature::all();
@endphp

@section('title')
{{ $data['heading'] }}
@endsection

@section('head')

<link rel="stylesheet" type="text/css" href="{{ url('assets/css/datatables.css') }}">

@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
      <div class="row">
        <div class="col-sm-6">
          <h3>{{ $data['heading'] }}</h3>
        </div>
        <div class="col-sm-6 right">
          <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button">
            <a href="{{ route('property_create') }}">
            <i data-feather="plus-circle"></i>New Property</a></button>
          <!-- Bookmark Ends-->
        </div>
      </div>
    </div>
  </div>
<?php //print_r($pfs); ?>
<div class="card">
    <div class="card-body">

      <div class="table-responsive">
        <div class="table-responsive">
            <table class="display" id="my_data_table">
                <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Type</th>
                <th>Lease</th>
                <th>Structure</th>
                <th>Floor</th>
                <th>Area</th>
                <th>Selling Price</th>
                <th>Rent Price</th>
                <th>Status</th>
                @foreach ($pfs as $pf)
                <th>{{ $pf->name }}</th>
                @endforeach
              <th>Options</th>
            </tr>
          </thead>
          <tbody>
            @foreach($properties as $property)
            <tr>
                <td class="">{{$property->id}}</td>
                <td class="">{{$property->name}}</td>
                <td class="">{{ $property->property_category->name}}</td>
                <td class="">{{ empty($property->property_category_type_id)? '' : $property->property_category_type->name}}</td>
                <td class="">{{$property->lease_type->name}}</td>
                <td class="">{{$property->structure->name}}</td>
                <td class="">{{$property->floor->name}}</td>
                <td class="">{{$property->area}}</td>
                <td class="">{{$property->selling_price}}</td>
                <td class="">{{$property->rent_price}}</td>
                <td class="">
                   @php
    $occupied = \DB::table('contracts')
        ->where('status', 1)
        ->where('end_date', '>', \Carbon\Carbon::now())
        ->whereRaw("FIND_IN_SET(?, REPLACE(property_id, ' ', ''))", [$property->id])
        ->exists();
@endphp

@if ($occupied)
    <button type="button" class="btn btn-danger btn-xs">Occupied</button>
@else
    <button type="button" class="btn btn-success btn-xs">Vacant</button>
@endif

                </td>
            @foreach ($pfs as $pf)
            <td class="">{{ \App\Models\FeatureValue::where(['property_feature_id'=>$pf->id, 'property_id'=>$property->id ])->pluck('feature_value')->first() }} </td>
            @endforeach
                    <td class="">
                        <a href="{{ route('property_edit', $property->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                        <a href="#" class="delete_icon"  data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$property->id}}">  <i data-feather="delete" class="icon-delete"></i></a>
                    </td>
                </tr>
                @endforeach
          </tbody>
        </table>
      </div>
    </div>
   </div>


    <!-- Vertically centered modal-->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title">Property Delete</h5>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('property_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="property_id" name="property_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Property?</h6>
            <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
            <button class="btn btn-primary" type="button"  onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Property</button>
            </div>
        </div>
    </div>
</div>
    </div>
@endsection

@section('scripts')
<script>
        $(".delete_icon").on('click', function() {
        var data = $(this).attr("data-id");
        $("#property_id").val(data);
    });

</script>

@endsection
