
@extends('index')

@php
$invoice= $data['invoice'];
$tenant= App\Models\Tenant::find($invoice->tenant_id);
@endphp

@section('title')
{{ $invoice->name }}
@endsection

@section('head')

@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Invoice Details</h3>
            </div>
            <div class="col-sm-6 right">
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('invoice_list') }}">
                        <i data-feather="plus-circle"></i>Invoice List</a></button>

            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="job-search">
        <div class="card-body">
            <div class="media">
                  <img class="img-402 img-fluide m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}" alt="" style="width: 100px !important;">
                <!--<img class="img-40 img-fluid m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}" alt="">-->
                <div class="media-body">
                    <h6 class="f-w-600"><a href="javascript:void(0)">{{$invoice->name}}</a></h6>
                    <strong>{{ $invoice->description}}</strong>

                    @can('INVOICE_DOWNLOAD')
                    <button onclick="event.preventDefault();
                    document.getElementById('frm-invoice-pdf').submit();" class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('invoice_email') }}"><i data-feather="download"></i>Invoice PDF</a></button>
                    @endcan

                    @can('INVOICE_SEND_EMAIL')
                    <button onclick="event.preventDefault();
                    document.getElementById('frm-invoice-email').submit();" class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('invoice_verify') }}"><i data-feather="send"></i>Send Email</a></button>
                    @endcan

                    @can('PAYMENT_CREATE')
                    <button class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('payment_create',$invoice->slug) }}">
                            <i data-feather="layers"></i>Receive Payment</a>
                    </button>
                    @endcan


                <form id="frm-invoice-pdf" action="{{ route('invoice_pdf') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                    <input type="hidden" id="invoice_id" name="invoice_id" value="{{$invoice->id }}">
                </form>


                </div>
            </div>
            <hr />


            <div class="row" id="invoice_view_page">
                <table>
                    <tr>
                        <td colspan="2"><img class="img-fluid text-center" src="{{ url('assets/images/logo/logo.png') }}" alt="">
                        </td>
                        <td colspan="5">
                            <h5 class="text-center">SYSTEMAX LIMITED</h5>
                            <h1 class="text-center">INVOICE</h1>
                        </td>
                        <td colspan="2" style="padding-left: 2em">
                            <ul>
                                <li>DATE: <strong>{{ Carbon\Carbon::parse($invoice->created_at)->format('d-m-Y')}}</strong> </li>
                                <li>INVOICE NO: <strong>INV{{ $invoice->id}}</strong> </li>
                                <li>VAT NO : <strong>40-012529-B</strong> </li>
                                <li>TIN NO : <strong>117-669-874</strong> </li>
                            </ul>
                        </td>
                    </tr>
                </table>
                <hr>
                <table style="">
                    <tr style="background-color: #14224f0d">
                        <td colspan="1">
                            <h5 class="text-center">LESSOR</h5>
                        </td>
                        <td colspan="1">
                            <h5 class="text-center">LESSEE</h5>
                        </td>
                    </tr>
                    <tr style="">
                        <td colspan="1" style="padding-left: 1em">
                            <ul>
                                <li><strong> SYSTEMAX LIMITED</strong> </li>
                                <li><strong>ADDRESS </strong>: STRONG.O BOX 10848, DAR ES SALAAM, TANZANIA</li>
                                <li><strong>OFFICE TEL </strong>: +255-4317387</li>
                                <li><strong>MOBILE </strong>: +255-65-980-0800</li>
                                <li><strong>OFFICE FAX </strong>: 255-22-2700612</li>
                            </ul>
                        </td>
                        <td colspan="1" style="padding-left: 1em">
                            <ul>
                                <li><strong> {{ strtoupper($tenant->full_name) }}</strong> </li>
                                <li><strong>ADDRESS </strong>:{{ $tenant->address }} </li>
                                <li><strong>MOBILE </strong>: {{ $tenant->mobile }} </li>
                                <li><strong>TELEPHONE </strong>: {{ $tenant->telephone }} </li>
                                <li><strong>EMAIL</strong>: {{ $tenant->email }} </li>
                            </ul>
                        </td>
                    </tr>
                </table>
                <hr>
                <table style="">
                    <tr style="background-color: #14224f0d">
                        <td colspan="1" class="text-center">
                            <strong class="text-center">NO</strong>
                        </td>
                        <td colspan="4" class="text-center">
                            <strong class="text-center">PROJECT</strong>
                        </td>
                        <td colspan="2" class="text-center">
                            <strong class="text-center">QUANTITY <BR /> IN MONTH(S)</strong>
                        </td>
                        <td colspan="2" class="text-center">
                            <strong class="text-center">UNIT PRICE <BR>USD/MONTH</strong>
                        </td>
                        <td colspan="2" class="text-center">
                            <strong>TOTAL<BR>(USD)</strong>
                        </td>
                    </tr>

                    @php
                    $total_price =0;
                    @endphp
                    @foreach ( $invoice->invoice_items as $it )
                    @php
                    $total_price = $total_price + $it->contract->months * $it->contract->terms * $it->contract->property->rent_price;
                    @endphp
                    <tr style="">
                        <td class="text-center">
                            {{$it->id}}
                        </td>
                        <td colspan="4" class="text-center">
                            @if($it->invoice_item_category_id == 92)
                            {{$it->contract->property->property_category->name}} {{$it->contract->lease_type->name}} (
                            {{$it->contract->property->id}} - {{$it->contract->property->name}} ) |
                            ( {{ Carbon\Carbon::parse($it->contract->start_date)->format('Y-m-d')}} - {{ Carbon\Carbon::parse($it->contract->end_date)->format('Y-m-d')}})
                            @else
                            {{$it->service_bill->name}}
                            @endif
                        </td>
                        <td colspan="2" class="text-center">
                            {{ $it->contract->months * $it->contract->terms }}
                        </td>
                        <td colspan="2" class="text-center">
                            {{ number_format($it->contract->property->rent_price, 2) }}
                        </td>
                        <td colspan="2" class="text-center">
                            {{ number_format($it->contract->months * $it->contract->terms * $it->contract->property->rent_price, 2) }}
                        </td>
                    </tr>
                    @endforeach


                    @for ($i = 1; $i <= 5; $i++) <tr style="">
                        <td class="text-center">
                            <div style="height: 1.7em"></div>
                        </td>
                        <td colspan="4" class="text-center">

                        </td>
                        <td colspan="2" class="text-center">
                        </td>
                        <td colspan="2" class="text-center">

                        </td>
                        <td colspan="2" class="text-center">

                        </td>
                        </tr>
                        @endfor
                        <tr style="">
                            <td colspan="9">
                                <strong style="float: right; margin-right: 2em">Sub Total Amount</strong>
                            </td>
                            <td colspan="2" class="text-center">
                                {{ number_format($total_price, 2) }}
                            </td>
                        </tr>
                        <tr style="">
                            <td colspan="9" class="text-center">
                                <strong style="float: right; margin-right: 2em">Tax (0.18 Percent)</strong>
                            </td>
                            <td colspan="2" class="text-center">
                                {{ number_format($total_price, 2) }}
                            </td>
                        </tr>
                        <tr style="">
                            <td colspan="9" class="text-center">
                                <strong style="float: right; margin-right: 2em">Invoice Total Amount</strong>
                            </td>
                            <td colspan="2" class="text-center">
                                {{ number_format($total_price, 2) }}
                            </td>
                        </tr>
                </table>
                <hr>
                <table style="">
                    <tr style="">
                        <td colspan="1" style="padding-left: 1em">
                            <ul>
                                <li><strong> BANK : CRDB BANK PLC NIKOCHENI BRANCH</strong> </li>
                                <li><strong>A/C NO (USD) </strong>: 0250303178400</li>
                                <li><strong>ACC NAME </strong>: SYSTEMAX LIMITED</li>
                                <li><strong>SWIFT CODE </strong>: CORUTZTZ</li>
                                <li> </li>
                                <li><strong>Customer Signature/Stamp </strong></li>
                                <li><strong>Date : </strong></li>
                            </ul>
                        </td>
                        <td colspan="1" style="padding-left: 1em">
                            <ul>
                                <li><strong>Approved By: </strong></li>
                                <li><strong>Date : </strong></li>
                            </ul>
                        </td>
                    </tr>
                </table>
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
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Invoice</button>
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
