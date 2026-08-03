@extends('index')

@php
$expenses = App\Models\Expense::all();
@endphp

@section('title')
Expense List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Expense List</h3>
            </div>
            <div class="col-sm-6 right">
                @can('EXPENSE_CREATE')
                <!-- Bookmark Start-->
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('expense_create') }}"><i data-feather="plus-circle"></i>New Expense</a></button>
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
                        <th>Structure</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Cost</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $expense)
                    <tr>
                        <td class="">{{$expense->id}}</td>
                        <td class="">{{$expense->name}}</td>
                        <td class="">{{$expense->structure->name}}</td>
                        <td class="">{{$expense->expense_type->name}}</td>
                        <td class="">{{$expense->description }}</td>
                        <td class="">{{ $expense->currency == 'USD' ? $expense->cost :  $expense->cost_tzs }} {{$expense->currency}}</td>
                        <td class="">
                             @if($expense->verified_by == null) Not Verified
                             @elseif($expense->approved_by == null) Not Approved
                             @else Approved
                             @endif
                        </td>
                        <td class="">{{ Carbon\Carbon::parse($expense->created_at)->format('Y-m-d')}}</td>
                        {{-- <td class="">
                        @if (empty($expense->verified_by))
                            <button type="button" class="btn btn-danger btn-xs">Unauthorized</button>
                        @elseif(empty($expense->approved_by))
                            <button type="button" class="btn btn-secondary btn-xs">Unapproved</button>
                        @else
                            <button type="button" class="btn btn-primary btn-xs">Approved</button>
                        @endif
                        </td> --}}
                        <td class="">
                            <a href="{{ route('expense_view', $expense->slug)}}" data-container="body" data-bs-toggle="tooltip" data-bs-placement="top" title="Popover title"><i data-feather="eye" class="icon-edit"></i></a>

                            @can('EXPENSE_EDIT')
                            <a href="{{ route('expense_edit', $expense->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                            @endcan
                            @can('EXPENSE_DELETE')
                            <a href="#" class="delete_icon" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$expense->id}}"> <i data-feather="delete" class="icon-delete"></i></a>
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
                <h5 class="modal-title">Expense Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('expense_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="expense_id" name="expense_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Expense?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Expense</button>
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
        $("#expense_id").val(data);
    });

</script>

@endsection
