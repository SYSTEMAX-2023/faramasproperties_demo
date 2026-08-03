@extends('index')

@php
$service_bills = App\Models\ServiceBill::all();
@endphp

@section('title')
Service Bill List
@endsection

@section('head')
@endsection

@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Service Bill List</h3>
            </div>
            <div class="col-sm-6 right">
                @can('SERVICE_BILL_CREATE')
                    <!-- Bookmark Start-->
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('service_bill_create') }}"><i data-feather="plus-circle"></i>New Service Bill</a></button>
                <!-- Bookmark Ends-->
                @endcan
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="my_data_table" class="display table table-bordernone">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Tenant</th>
                        <th>Type</th>
                        <th>Property</th>
                        <th>Units</th>
                        <th>Unit Price</th>
                        <th>Total Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($service_bills as $service_bill)
                    @php

                    $inv_amount = 0;
                    $paid_amount = 0;
                    if(!empty($service_bill->invoice_id)){
                    $inv_amount = $service_bill->invoice_item->invoice->invoice_items->sum('total_amount');
                    $paid_amount = $service_bill->invoice_item->invoice->payments->sum('amount');
                    }
                    @endphp

                    @if($inv_amount > $paid_amount ||  $paid_amount == 0)
                    <tr>
                        <td class="">{{$service_bill->id}}</td>
                        <td class="">{{$service_bill->name}}</td>
                        <td class="">{{$service_bill->tenant->name}}</td>
                        <td class="">{{$service_bill->service_bill_category->name}}</td>
                        <td class="">{{$service_bill->property->name }}</td>
                        <td class="">{{$service_bill->units }} </td>
                        <td class="">{{$service_bill->unit_price }} </td>
                        <td class="">{{$service_bill->cost_tzs }} </td>
                        <td class=""> @if ($paid_amount <= 0)
                            Unpaid
                        @else
                            Partial Paid
                        @endif </td>
                        <td class="">
                            @if($service_bill->status != 1)
                            Not Verified
                            @elseif(empty($service_bill->invoice_id))
                            Pending
                            @else
                            Invoice Created
                            @endif
                        </td>
                        <td class="">{{ Carbon\Carbon::parse($service_bill->created_at)->format('Y-m-d')}}</td>
                        {{-- <td class="">
                        @if (empty($service_bill->verified_by))
                            <button type="button" class="btn btn-danger btn-xs">Unauthorized</button>
                        @elseif(empty($service_bill->approved_by))
                            <button type="button" class="btn btn-secondary btn-xs">Unapproved</button>
                        @else
                            <button type="button" class="btn btn-primary btn-xs">Approved</button>
                        @endif
                        </td> --}}
                        <td class="">
                            <a href="{{ route('service_bill_view', $service_bill->slug)}}" data-container="body" data-bs-toggle="tooltip" data-bs-placement="top" title="Popover title"><i data-feather="eye" class="icon-edit"></i></a>

                            @can('SERVICE_BILL_EDIT')
                            <a href="{{ route('service_bill_edit', $service_bill->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                            @endcan
                            @can('SERVICE_BILL_DELETE')
                            <a href="#" class="delete_icon" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$service_bill->id}}"> <i data-feather="delete" class="icon-delete"></i></a>
                        @endcan
                        </td>
                    </tr>


                    @endif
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
                <h5 class="modal-title">Service Bill Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('service_bill_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="service_bill_id" name="service_bill_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Service Bill?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Service Bill</button>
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
        $("#service_bill_id").val(data);
    });

</script>

@endsection
