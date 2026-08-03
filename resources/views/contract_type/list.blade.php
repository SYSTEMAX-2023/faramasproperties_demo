@extends('index')

@php
$contract_categories = App\Models\ContractType::all();
@endphp

@section('title')
Contract Type List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
      <div class="row">
        <div class="col-sm-6">
          <h3>Contract Type List</h3>
        </div>
        <div class="col-sm-6 right">
            @can('CONTRACT_TYPE_CREATE')
          <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('contract_type_create') }}"><i data-feather="plus-circle"></i>New Contract Type</a></button>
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
              <th>Description</th>
              <th>Date Created</th>
              <th>Options</th>
            </tr>
          </thead>
          <tbody>
                @foreach($contract_categories as $contract_type)
                <tr>
                    <td class="">{{$contract_type->id}}</td>
                    <td class="">{{$contract_type->name}}</td>
                    <td class="">{{$contract_type->description}}</td>
                    <td class="">{{$contract_type->created_at}}</td>
                    <td class="">
                        @can('CONTRACT_TYPE_EDIT')
                            <a href="{{ route('contract_type_edit', $contract_type->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                        @endcan
                        @can('CONTRACT_TYPE_DELETE')
                            <a href="#" class="delete_icon"  data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$contract_type->id}}">  <i data-feather="delete" class="icon-delete"></i></a>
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
            <h5 class="modal-title">Contract Type Delete</h5>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('contract_type_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="contract_type_id" name="contract_type_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Contract Type?</h6>
            <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
            <button class="btn btn-primary" type="button"  onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Contract Type</button>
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
        $("#contract_type_id").val(data);
    });

</script>

@endsection
