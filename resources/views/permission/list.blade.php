@extends('index')

@php
$permission_categories = App\Models\Permission::all();
@endphp

@section('title')
Permission List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
      <div class="row">
        <div class="col-sm-6">
          <h3>Permission List</h3>
        </div>
        <div class="col-sm-6 right">
         @can('PERMISSION_CREATE')
              <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('permission_create') }}"><i data-feather="plus-circle"></i>New Permission</a></button>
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
              {{-- <th>Options</th> --}}
            </tr>
          </thead>
          <tbody>
                @foreach($permission_categories as $permission)
                <tr>
                    <td class="">{{$permission->id}}</td>
                    <td class="">{{$permission->description}}</td>
                    {{-- <td class="">
                        <a href="{{ route('permission_edit', $permission->id)}}"><i data-feather="edit" class="icon-edit"></i></a>
                        <a href="#" class="delete_icon"  data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$permission->id}}">  <i data-feather="delete" class="icon-delete"></i></a>
                    </td> --}}
                </tr>
                @endforeach
          </tbody>
        </table>
      </div>
    </div>
   </div>


    <!-- Vertically centered modal-->
    <div class="modal fade" id="deleteModal" tabindex="-1" permission="dialog" aria-labelledby="deleteModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" permission="document">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title">Permission Delete</h5>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('permission_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="permission__id" name="permission_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Permission Permission?</h6>
            <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
            <button class="btn btn-primary" type="button"  onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Permission</button>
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
        $("#permission_id").val(data);
    });

</script>

@endsection
