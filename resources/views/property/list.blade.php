@extends('index')

@php

$user_structures = \Auth::user()->structures()->pluck('id')->toArray();
$property_categories = App\Models\Property::whereIn('structure_id',$user_structures)->get();
$pfs = App\Models\PropertyFeature::all();
$pcs = App\Models\PropertyCategory::all();
$pcts = App\Models\PropertyCategoryType::all();
$properties = App\Models\Property::all();
$structures = App\Models\Structure::whereIn('id',$user_structures)->get();
$structuresss = App\Models\Structure::all();
$floors = App\Models\Floor::all();

if(isset($data['properties'])){
$property_categories = $data['properties']->whereIn('structure_id',$user_structures);
}
@endphp

@section('title')
Property List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">

            <div class="col-sm-12 card">
                <div class="card-header pb-0">
                    <h5>Property Search</h5>
                </div>
                <hr>
                <div class="card-body">
                    <form class="form theme-form" method="POST" action="{{ route('property_search_by_floor')}}" enctype="multipart/form-data">
                        {{ csrf_field() }}

                        <div class="row">
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="name">Structure</label>
                                    <select required class="form-select input-air-primary" id="structure_id" name="structure_id" required>

                                        <option value="" disabled selected>Select Structure</option>
                                        @foreach ($structures as $structure)
                                        <option value="{{$structure->id}}">{{$structure->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col" id="property_category_type_div">
                                <div class="mb-3"><label class="form-label" id="property_type_label" for="name">Floor</label>
                                    <select required class="form-select input-air-primary" id="floor_id" name="floor_id">

                                        <option value="" disabled selected>Select Floor</option>
                                        @foreach ($floors as $floor)
                                        <option value="{{$floor->id}}" data-structure-id="{{$floor->structure_id}}"> {{$floor->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col">
                                <div>
                                    <button class="btn btn-primary" type="submit">Search Properties</button></div>
                            </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-sm-6">
            <h3>Property List</h3>
        </div>
        <div class="col-sm-6 right">
            @can('PROPERTY_CREATE')
            <!-- Bookmark Start-->
            <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button">
                <a href="{{ route('property_create') }}">
                    <i data-feather="plus-circle"></i>New Property</a></button>
            <!-- Bookmark Ends-->
            @endcan
        </div>


    </div>
</div>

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
                            <th>Electricity Meter</th>
                            <th>Status</th>
                            @foreach ($pfs as $pf)
                            <th>{{ $pf->name }}</th>
                            @endforeach
                            <th>Options</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($property_categories as $property)
                        <tr>
                            <td class="">{{@$property->id}}</td>
                            <td class="">{{@$property->name}}</td>
                            <td class="">{{ @$property->property_category->name}}</td>
                            <td class="">{{  isset($property->property_category_type->name) ? $property->property_category_type->name : ''}}</td>
                            <td class="">{{@$property->lease_type->name ?? ''}}</td>
                            <td class="">{{@$property->structure->name ?? ''}}</td>
                            <td class="">{{@$property->floor->name ?? ''}}</td> 
                            <td class="">{{@$property->area ?? ''}}</td>
                            <td class="">{{ @$property->currency == 'USD' ? number_format(@$property->selling_price,2) ?? '' :  number_format($property->selling_price,2) ?? ''}} {{$property->currency}}</td>
                            <td class="">{{ @$property->currency == 'USD' ? number_format(@$property->rent_price,2) ?? '' :  number_format($property->rent_price_tzs,2) ?? ''}} {{$property->currency}}</td>
                             <td class="">{{@$property->electricity_meter ?? ''}}</td>
                      <td class="">
    <?php
    $contractCount = \DB::table('contracts')
        ->whereRaw('FIND_IN_SET(?, property_id)', [$property->id])
        ->where(function($q) {
            $q->where('status', 1)
              ->where('end_date', '>', \Carbon\Carbon::now())
              ->orWhere('handle_over_status', 1);
        })
        ->count();

    //echo $contractCount;
    ?>


                                @if ($contractCount > 0)
                                <button type="button" class="btn btn-danger btn-xs">Occupied</button>
                                @else
                                <button type="button" class="btn btn-success btn-xs">Vacant</button>
                                @endif
                            </td>
                          

                            @foreach ($pfs as $pf)
                            <td class="">{{ \App\Models\FeatureValue::where(['property_feature_id'=>$pf->id, 'property_id'=>$property->id ])->pluck('feature_value')->first() }} </td>
                            @endforeach
                            <td class="">
                                @can('PROPERTY_EDIT')
                                <a href="{{ route('property_edit', @$property->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                                @endcan
                                @can('PROPERTY_DELETE')
                                <a href="#" class="delete_icon" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{@$property->id}}"> <i data-feather="delete" class="icon-delete"></i></a>
                                @endcan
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
                        <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Property</button>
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
    <script>
        // Hide Where not Lease
        $('#structure_id').on('change', function() {
            $("#floor_id option").show();
            $("#floor_id option").not(`[data-structure-id='${this.value}']`).hide();
        });

    </script>

    @endsection
