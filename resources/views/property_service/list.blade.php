@extends('index')

@php
$property_categories = App\Models\PropertyService::all();
@endphp

@section('title')
Property Service List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
      <div class="row">
        <div class="col-sm-6">
          <h3>Property Service List</h3>
        </div>
        <div class="col-sm-6 right">
          <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('property_service_create') }}"><i data-feather="plus-circle"></i>New Property Service</a></button>
          <!-- Bookmark Ends-->
        </div>
      </div>
    </div>
  </div>

<div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="display" id="my_data_table">
          <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
              <th>Description</th>
              <th>Date Created</th>
              <th>Options</th>
            </tr>
          </thead>
          <tbody>
                @foreach($property_categories as $property_service)
                <tr>
                    <td class="">{{$property_service->id}}</td>
                    <td class="">{{$property_service->name}}</td>
                    <td class="">{{$property_service->description}}</td>
                    <td class="">{{$property_service->created_at}}</td>
                    <td class="">
                        <a href="{{ route('property_service_edit', $property_service->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                        <a href="#" class="delete_icon"  data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$property_service->id}}">  <i data-feather="delete" class="icon-delete"></i></a>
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
            <h5 class="modal-title">Property Service Delete</h5>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('property_service_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="property_service_id" name="property_service_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Property Service?</h6>
            <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
            <button class="btn btn-primary" type="button"  onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Property Service</button>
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
        $("#property_service_id").val(data);
    });

</script>

@endsection
