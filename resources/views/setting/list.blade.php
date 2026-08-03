@extends('index')

@php
$contract_categories = App\Models\Setting::all();
@endphp

@section('title')
Setting List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
      <div class="row">
        <div class="col-sm-6">
          <h3>Setting List</h3>
        </div>
        <div class="col-sm-6 right">
         @can('SETTING_CREATE')
              <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('setting_create') }}"><i data-feather="plus-circle"></i>New Setting</a></button>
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
                <th>Code</th>
                <th>Name</th>
                <th>Value</th>
              <th>Description</th>
              <th>Date Created</th>
              <th>Options</th>
            </tr>
          </thead>
          <tbody>
                @foreach($contract_categories as $setting)
                <tr>
                    <td class="">{{$setting->id}}</td>
                    <td class="">{{$setting->code}}</td>
                    <td class="">{{$setting->name}}</td>
                    <td class="">{{$setting->value}}</td>
                    <td class="">{{$setting->description}}</td>
                    <td class="">{{$setting->created_at}}</td>
                    <td class="">

                       @can('SETTING_EDIT')
                       {{-- <a href="{{ route('setting_edit', $setting->slug)}}"><i data-feather="edit" class="icon-edit"></i></a> --}}
                       <a href="#"><i data-feather="edit" class="icon-edit"></i></a>
                        @endcan
                        @can('SETTING_DELETE')
                        {{-- <a href="#" class="delete_icon"  data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$setting->id}}">  <i data-feather="delete" class="icon-delete"></i></a> --}}
                        <a href="#" class="delete_iconx"  data-bs-toggle="modal" data-bs-target="#deleteModalx" data-id="{{$setting->id}}">  <i data-feather="delete" 
                          class="icon-deletex"></i></a>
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
            <h5 class="modal-title">Setting Delete</h5>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('setting_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="setting_id" name="setting_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Setting?</h6>
            <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
            <button class="btn btn-primary" type="button"  onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Setting</button>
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
        $("#setting_id").val(data);
    });

</script>

@endsection
