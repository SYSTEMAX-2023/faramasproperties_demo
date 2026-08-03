@extends('index')

@php
$rental_categories = App\Models\Contract::rental()->get();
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
          <h3>Day Rental List</h3>
        </div>
        <div class="col-sm-6 right">
            @can('DAY_RENTAL_CREATE')
          <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('rental_create') }}"><i data-feather="plus-circle"></i>New Daily Rental</a></button>
          <!-- Bookmark Ends-->
          @endcan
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
                <th>Property</th>
                <th>Check In Date</th>
                <th>Check Out Date</th>
                <th>Status</th>
              <th>Options</th>
            </tr>
          </thead>
          <tbody>
                @foreach($rental_categories as $rental)
                <tr>
                    <td class="">{{$rental->id}}</td>
                    <td class="">{{$rental->name}}</td>
                    <td class="">{{$rental->property->name}}</td>
                    <td class="">{{ Carbon\Carbon::parse($rental->start_date)->format('Y-m-d')}}</td>
                    <td class="">{{ Carbon\Carbon::parse($rental->end_date)->format('Y-m-d')}}</td>
                    <td class="">
                        @if (empty($rental->verified_by))
                            <button type="button" class="btn btn-danger btn-xs">Unauthorized</button>
                        @elseif(empty($rental->approved_by))
                            <button type="button" class="btn btn-secondary btn-xs">Unapproved</button>
                        @else
                            <button type="button" class="btn btn-primary btn-xs">Approved</button>
                        @endif
                        </td>
                    <td class="">
                        <a href="{{ route('rental_view', $rental->slug)}}" data-container="body" data-bs-toggle="tooltip" data-bs-placement="top" title="Popover title"><i data-feather="eye" class="icon-edit"></i></a>

                        @can('DAY_RENTAL_EDIT')
                        <a href="{{ route('rental_edit', $rental->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                        @endcan
                        @can('DAY_RENTAL_DELETE')
                        <a href="#" class="delete_icon"  data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$rental->id}}">  <i data-feather="delete" class="icon-delete"></i></a>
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
            <button class="btn btn-primary" type="button"  onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete rental</button>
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
        $("#rental_id").val(data);
    });

</script>

@endsection
