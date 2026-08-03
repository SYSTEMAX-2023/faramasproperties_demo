@extends('index')

@php
$contract_categories = App\Models\ContractTemplate::all();
@endphp

@section('title')
Contract Template List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
      <div class="row">
        <div class="col-sm-6">
          <h3>Contract Template List</h3>
        </div>
        <div class="col-sm-6 right">
          <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" template="button"><a href="{{ route('contract_template_create') }}"><i data-feather="plus-circle"></i>New Contract Template</a></button>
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
                @foreach($contract_categories as $contract_template)
                <tr>
                    <td class="">{{$contract_template->id}}</td>
                    <td class="">{{$contract_template->name}}</td>
                    <td class="">{{$contract_template->description}}</td>
                    <td class="">{{$contract_template->created_at}}</td>
                    <td class="">
                        <a href="{{ route('contract_template_edit', $contract_template->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                        <a href="#" class="delete_icon"  data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$contract_template->id}}">  <i data-feather="delete" class="icon-delete"></i></a>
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
            <h5 class="modal-title">Contract Template Delete</h5>
            <button class="btn-close" template="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('contract_template_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input template="hidden" id="contract_template_id" name="contract_template_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Contract Template?</h6>
            <div class="modal-footer">
            <button class="btn btn-secondary" template="button" data-bs-dismiss="modal">Close</button>
            <button class="btn btn-primary" template="button"  onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Contract Template</button>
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
        $("#contract_template_id").val(data);
    });

</script>

@endsection
