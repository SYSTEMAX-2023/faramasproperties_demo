@extends('index')

@php

$invoice = @$data['invoice'];
$tenant = App\Models\Tenant::find(@$invoice->tenant_id);
$paid_amount = @$invoice->payments->sum('amount');
$due = @$invoice->invoice_items->sum('total_amount') - @$invoice->payments->sum('amount');

if ($invoice->invoice_category_id == 91) {
    $service_bill = App\Models\ServiceBill::where('invoice_id', $invoice->id)->first();
    $structure = $service_bill->property->structure;
    //$landlord = App\Models\Landlord::find($structure->landlord_id);

    $tzs = true;
} else {
    $tzs = false;
    $structure = @$invoice->payment_schedule->contract->property->structure;
     //   $landlord = App\Models\Landlord::find($structure->landlord_id);

}

$exchange_rate = App\Models\Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')
    ->pluck('value')
    ->first();
@endphp

@section('title')
    {{ $invoice->name }}
@endsection

@section('head')
    <style>
        #invoice_view_page table th,
        #invoice_view_page td {
            border: 0.5px solid #14224f3d;
            border-collapse: collapse;
            line-height: 2;
            padding: 0.2em 1em;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Invoice Details</h3>
                </div>
                <div class="col-sm-6 right">



                    <button class="btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right" type="button"><a
                            href="{{ route('invoice_list') }}">
                            <i data-feather="plus-circle"></i>Invoice List </a></button>

                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right; margin: 0 2em"
                        type="button"><a href="{{ route('invoice_edit', $invoice->slug) }}">
                            <i data-feather="edit"></i>Invoice Edit </a></button>

                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="job-search">
            <div class="card-body">
                <div class="media">
                    <img class="img-402 img-fluide m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}" alt="" style="width: 100px !important;">

                    <!--<img class="img-40 img-fluid m-r-20" width="150px" src="{{ url('assets/images/job-search/4.jpg') }}"-->
                    <!--    alt="">-->
                    <div class="media-body">
                        <h6 class="f-w-600"><a href="javascript:void(0)">{{ $invoice->name }}</a></h6>
                        <strong>{{ $invoice->description }}</strong>


                        @can('INVOICE_DOWNLOAD')
                            <button
                                onclick="event.preventDefault();
                    document.getElementById('frm-invoice-pdf').submit();"
                                class=" btn btn-outline-success btn-sm iconic-btn todoitem"
                                style="float: right; margin-left: 1em" type="button">
                                <a href="{{ route('invoice_email') }}"><i data-feather="download"></i>PDF</a></button>
                        @endcan

                        @if ($invoice->void == 0)
                            @can('INVOICE_VOID')
                                <button
                                    onclick="event.preventDefault();
                        document.getElementById('frm-invoice-void').submit();"
                                    class=" btn btn-outline-success btn-sm iconic-btn todoitem"
                                    style="float: right; margin-left: 1em" type="button">
                                    <a href="{{ route('invoice_email') }}"><i data-feather="zap-off"></i>Invoice
                                        Void</a></button>
                            @endcan
                        @endif

                        @if ($due > 0)
                            @can('INVOICE_SEND_EMAIL')
                                <button
                                    onclick="event.preventDefault();
                        document.getElementById('frm-invoice-email').submit();"
                                    class=" btn btn-outline-success btn-sm iconic-btn todoitem"
                                    style="float: right; margin-left: 1em" type="button"><a
                                        href="{{ route('invoice_verify') }}"><i data-feather="send"></i>Send Email</a></button>
                            @endcan

                            @can('PAYMENT_CREATE')
                                <button class=" btn btn-outline-success btn-sm iconic-btn todoitem"
                                    style="float: right; margin-left: 1em" type="button">
                                    <a href="{{ route('payment_create', $invoice->slug) }}">
                                        <i data-feather="layers"></i>Receive Payment</a>
                                </button>
                            @endcan
                        @endif

                        @can('INVOICE_DISCOUNT')
                            <button class=" btn btn-outline-success btn-sm iconic-btn todoitem"
                                style="float: right; margin-left: 1em" type="button"><a
                                    href="{{ route('invoice_discount', $invoice->slug) }}">
                                    <i data-feather="chevrons-down"></i>Discount</a>
                            </button>
                        @endcan


                        <form id="frm-invoice-pdf" action="{{ route('invoice_pdf') }}" method="POST"
                            style="display: none;">
                            {{ csrf_field() }}
                            <input type="hidden" id="invoice_id" name="invoice_id" value="{{ $invoice->id }}">
                        </form>

                        <form id="frm-invoice-email" action="{{ route('invoice_email') }}" method="POST"
                            style="display: none;">
                            {{ csrf_field() }}
                            <input type="hidden" id="invoice_id" name="invoice_id" value="{{ $invoice->id }}">
                        </form>

                        <form id="frm-invoice-void" action="{{ route('invoice_void') }}" method="POST"
                            style="display: none;">
                            {{ csrf_field() }}
                            <input type="hidden" id="invoice_id" name="invoice_id" value="{{ $invoice->id }}">
                        </form>

                    </div>
                </div>
                <hr />


                <div class="row" id="invoice_view_page">

                    @include('includes.invoice_table')

                </div>

            </div>
        </div>
    </div>


    <div class="card">
        <div class="job-search">
            <div class="card-body">
                <div class="media">
                    <div class="media-body">

                        <h6>Invoice Payments Attachments </h6>
                        <hr>

                        <div class="table-responsive">
                            <table class="display" id="my_data_table">
                                <thead>
                                    <tr>
                                        <th>Attachment ID</th>
                                        <th>Description</th>
                                        <th>Date</th>
                                        <th>Attachment Title</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($invoice->payments as $pmt)
                                        @php
                                            $attachments = App\Models\Attachment::where('source_id', $pmt->id)
                                                ->where('source_type', 'PAYMENT')
                                                ->get();
                                        @endphp
                                        @foreach ($attachments as $att)
                                            <tr>
                                                <td class="">{{ $att->id }}</td>
                                                <td class="">{{ $pmt->name }}</td>
                                                <td class="">
                                                    {{ Carbon\Carbon::parse($att->created_at)->format('Y-m-d') }}</td>
                                                <td class="">{{ $att->title }}</td>
                                                <td class="">
                                                    <button class=" btn btn-outline-success btn-sm iconic-btn todoitem"
                                                        style="margin-left: 1em">
                                                        <a href="{{ url($att->file_location) }}"><i
                                                                data-feather="download"></i>Download</a>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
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
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModal"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Invoice Delete</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="delete_modal" action="{{ route('invoice_delete') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                    <input type="hidden" id="invoice_id" name="invoice_id" value="">
                </form>

                <div class="modal-body">
                    <h6 class="font-weight-semibold">Are you sure you want to delete this Invoice?</h6>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary" type="button"
                            onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete
                            Invoice</button>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @section('scripts')
        <script>
            $(".delete_icon").on('click', function() {
                var data = $(this).attr("data-id");
                $("#invoice_id").val(data);
            });
        </script>
    @endsection
