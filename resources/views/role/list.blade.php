@extends('index')

@php
$role_categories = App\Models\Role::all();
@endphp

@section('title')
Role List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
      <div class="row">
        <div class="col-sm-6">
          <h3>Role List</h3>
        </div>
        <div class="col-sm-6 right">
          @can('ROLE_CREATE')
              <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('role_create') }}"><i data-feather="plus-circle"></i>New Role</a></button>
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
                <th>Role Code</th>
              <th>Role Description</th>
              <th>Options</th>
            </tr>
          </thead>
          <tbody>
                @foreach($role_categories as $role)
                <tr>
                    <td class="">{{$role->id}}</td>
                    <td class="">{{$role->name}}</td>
                    <td class="">{{$role->description}}</td>
                    <td class="">
                        @can('ROLE_CREATE')
                            <a href="{{ route('role_assign', $role->id) }}" data-container="body" data-bs-toggle="tooltip" data-bs-placement="top" title="Popover title"><i data-feather="eye" class="icon-edit"></i></a>
                        @endcan
                        @can('ROLE_EDIT')
                            <a href="{{ route('role_edit', $role->id)}}"><i data-feather="edit" class="icon-edit"></i></a>
                        @endcan
                        @can('ROLE_DELETE')
                            <a href="#" class="delete_icon"  data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$role->id}}">  <i data-feather="delete" class="icon-delete"></i></a>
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
            <h5 class="modal-title">Role Delete</h5>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('role_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="role_id" name="role_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Role?</h6>
            <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
            <button class="btn btn-primary" type="button"  onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Role</button>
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
        $("#role_id").val(data);
    });

</script>

@endsection
