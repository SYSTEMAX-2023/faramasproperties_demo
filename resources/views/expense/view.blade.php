@extends('index')

@php
$expense= $data['expense'];
$property= App\Models\Property::find($expense->property_id);
$structure= App\Models\Structure::find($expense->structure_id);
$floor= App\Models\Floor::find($expense->floor_id);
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
                <h3>Expense Details</h3>
            </div>
            <div class="col-sm-6 right">
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('expense_list') }}"><i data-feather="plus-circle"></i>Expense Records List</a></button>

            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="job-search">
        <div class="card-body">
            <div class="media"><img class="img-40 img-fluid m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}" alt="">
                <div class="media-body">
                    <h6 class="f-w-600"><a href="javascript:void(0)">{{$expense->name}}</a></h6>
                    <p>{{ $expense->description}}</p>

                    @if (empty($expense->verified_by))
                    <button onclick="event.preventDefault();
                    document.getElementById('frm-expense-verify').submit();" class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('expense_verify') }}"><i data-feather="check"></i>Verify</a></button>
                    @elseif(empty($expense->approved_by))
                    <button onclick="event.preventDefault();
                document.getElementById('frm-expense-approve').submit();" class=" btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('expense_approve') }}"><i data-feather="check-circle"></i>Approve</a></button>
                    @endif
                    
                     @can('INVOICE_DOWNLOAD')
                            <button
                                onclick="event.preventDefault();
                    document.getElementById('frm-invoice-pdf').submit();"
                                class=" btn btn-outline-primary btn-sm iconic-btn todoitem"
                                style="float: right; margin-left: 1em" type="button">
                                <a href="{{ route('invoice_email') }}"><i data-feather="eye"></i>PREVIEW ATTACHMENT</a></button>
                        @endcan

                    <form id="frm-expense-pdf" action="{{ route('expense_pdf') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="expense_id" name="expense_id" value="{{$expense->id }}">
                    </form>
                    <form id="frm-expense-verify" action="{{ route('expense_verify') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="expense_id" name="expense_id" value="{{$expense->id }}">
                    </form>
                    <form id="frm-expense-approve" action="{{ route('expense_approve') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="expense_id" name="expense_id" value="{{$expense->id }}">
                    </form>
                    
                    <form id="frm-invoice-pdf" action="{{ route('expense_attachment') }}" method="POST"
                            style="display: none;">
                            {{ csrf_field() }}
                            <input type="hidden" id="expense_id" name="expense_id" value="{{ $expense->id }}">
                        </form>

                </div>
            </div>
            <div class="job-description">
                <h6>Expense Description</h6>
                <p class="text-start">{{ $expense->description }}</p>
            </div>
        </div>
    </div>
</div>


<div class="row">

    <div class="col">
        <div class="card">
            <div class="job-search">
                <div class="card-body">
                    <div class="media"><img class="img-40 img-fluid m-r-20" src="../assets/images/job-search/2.jpg" alt="">
                        <div class="media-body">

                            <h6>Expense Details </h6>
                            <hr>
                            <ul>
                                <li>Expense Name : <strong>{{ $expense->name }}</strong> </li>
                                <li>Structure Name : <strong>{{ $expense->structure->name }}</strong> </li>
                                <li>Expense Description : <strong>{{ $expense->description }}</strong> </li>
                                <li>Expense Cost : <strong>{{ number_format($expense->cost,2) }}</strong> </li>
                                <li>Request Date   : <strong>{{ Carbon\Carbon::parse($expense->created_at)->format('Y-m-d')}}</strong> </li>
                                <li>Verification Date:@if(empty($expense->verified_at))
                                    <button type="button" class="btn btn-danger btn-xs">Not Verified</button>
                                    @else
                                <strong>{{ Carbon\Carbon::parse($expense->approved_at)->format('Y-m-d') }}</strong>
                                    @endif </li>
                                <li>Approval Date: @if(empty($expense->approved_at))
                                <button type="button" class="btn btn-secondary btn-xs">Unapproved</button>
                                @else
                            <strong>{{ Carbon\Carbon::parse($expense->approved_at)->format('Y-m-d') }}</strong>
                                @endif
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
    @endsection

    @section('scripts')
    <script>
        $(".delete_icon").on('click', function() {
            var data = $(this).attr("data-id");
            $("#expense_id").val(data);
        });

    </script>

    @endsection
