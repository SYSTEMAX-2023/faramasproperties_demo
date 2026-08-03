@extends('index')

@php
$contract_categories = App\Models\Contract::all();
@endphp

@section('title')
Contract List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
      <div class="row">
        <div class="col-sm-6">
          <h3>Contract List</h3>
        </div>
        <div class="col-sm-6 right">
          <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('contract_create') }}"><i data-feather="plus-circle"></i>New Contract</a></button>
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
                <th>Property</th>
                <th>Type</th>
                <th>Start</th>
                <th>End</th>
                <th>Status</th>
              <th>Options</th>
            </tr>
          </thead>
          <tbody>
                @foreach($contract_categories as $contract)
                <tr>
                    <td class="">{{$contract->id}}</td>
                    <td class="">{{$contract->name}}</td>
                    <td class="">{{$contract->property->name}}</td>
                    <td class="">{{$contract->property->property_category->name}} {{$contract->lease_type->name}}</td>
                    <td class="">{{ Carbon\Carbon::parse($contract->start_date)->format('Y-m-d')}}</td>
                    <td class="">{{ Carbon\Carbon::parse($contract->end_date)->format('Y-m-d')}}</td>
                    <td class="">
                        @if (empty($contract->verified_by))
                            <button type="button" class="btn btn-danger btn-xs">Unauthorized</button>
                        @elseif(empty($contract->approved_by))
                            <button type="button" class="btn btn-secondary btn-xs">Unapproved</button>
                        @else
                            <button type="button" class="btn btn-primary btn-xs">Approved</button>
                        @endif
                        </td>
                    <td class="">
                        <a href="{{ route('contract_view', $contract->slug)}}" data-container="body" data-bs-toggle="tooltip" data-bs-placement="top" title="Popover title"><i data-feather="eye" class="icon-edit"></i></a>
                        <a href="{{ route('contract_edit', $contract->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                        <a href="#" class="delete_icon"  data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$contract->id}}">  <i data-feather="delete" class="icon-delete"></i></a>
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
            <h5 class="modal-title">Contract Delete</h5>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('contract_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="contract_id" name="contract_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Contract?</h6>
            <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
            <button class="btn btn-primary" type="button"  onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Contract</button>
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
        $("#contract_id").val(data);
    });

</script>

@endsection
