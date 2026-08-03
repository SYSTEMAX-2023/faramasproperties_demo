@extends('index')

@php
$users = App\Models\User::all();
@endphp

@section('title')
User List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
      <div class="row">
        <div class="col-sm-6">
          <h3>User List</h3>
        </div>
        <div class="col-sm-6 right">
        @can('USER_CREATE')
              <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('user_create') }}"><i data-feather="plus-circle"></i>New User</a></button>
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
              <th>Role</th>
              <th>Date Created</th>
              <th>Options</th>
            </tr>
          </thead>
          <tbody>
                @foreach($users as $user)
                <tr>
                    <td class="">{{$user->id}}</td>
                    <td class="">{{$user->name}}</td>
                    <td class="">
                        @foreach ($user->roles as $role)

                        {{$role->description ?? ''}}
                        @endforeach
                    </td>
                    <td class="">{{$user->created_at}}</td>
                    <td class="">
                        @can('USER_EDIT')
                          <a href="{{ route('user_edit', $user->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                        @endcan
                        @can('STRUCTURE_ASSIGN')
                          <a href="{{ route('structure_assign', $user->slug)}}"><i data-feather="check-square" class="icon-check-square"></i></a>
                        @endcan
                        @can('USER_DELETE')
                          <a href="#" class="delete_icon"  data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$user->id}}">  <i data-feather="delete" class="icon-delete"></i></a>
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
    <div class="modal fade" id="deleteModal" tabindex="-1" user="dialog" aria-labelledby="deleteModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" user="document">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title">User Delete</h5>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('user_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="user_id" name="user_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this User?</h6>
            <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
            <button class="btn btn-primary" type="button"  onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete User</button>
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
        $("#user_id").val(data);
    });

</script>

@endsection
