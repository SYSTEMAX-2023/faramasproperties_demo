@extends('index')

@php
$discounts = App\Models\Discount::all();
@endphp

@section('title')
Discount List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Discount List</h3>
            </div>
            <div class="col-sm-6 right">
                {{-- <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('discount_create') }}"><i data-feather="plus-circle"></i>New Discount</a></button>
                <!-- Bookmark Ends--> --}}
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
                        <th>Invoice No</th>
                        <th>Tenant</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Created</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($discounts as $discount)
                    <tr>
                        <td class="">{{$discount->id}}</td>
                        <td class="">{{$discount->invoice->id ?? ''}}</td>
                        <td class="">{{$discount->invoice->tenant->name ?? ''}}</td>
                        <td class="">{{$discount->discount_category->name}}</td>
                        <td class="">{{$discount->description }}</td>
                        <td class="">{{$discount->amount }} </td>
                        <td class="">{{ Carbon\Carbon::parse($discount->created_at)->format('Y-m-d')}}</td>
                        {{-- <td class="">
                        @if (empty($discount->verified_by))
                            <button type="button" class="btn btn-danger btn-xs">Unauthorized</button>
                        @elseif(empty($discount->approved_by))
                            <button type="button" class="btn btn-secondary btn-xs">Unapproved</button>
                        @else
                            <button type="button" class="btn btn-primary btn-xs">Approved</button>
                        @endif
                        </td> --}}
                        <td class="">
                            <a href="{{ route('invoice_view', $discount->invoice->slug?? '') }}" data-container="body" data-bs-toggle="tooltip" data-bs-placement="top" title="Popover title"><i data-feather="eye" class="icon-edit"></i></a>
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
                <h5 class="modal-title">Discount Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('discount_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="discount_id" name="discount_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Discount?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Discount</button>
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
        $("#discount_id").val(data);
    });

</script>

@endsection
