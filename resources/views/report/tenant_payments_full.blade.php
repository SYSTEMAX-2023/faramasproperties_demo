@extends('index')

@php

@endphp

@section('title')
Finance Report
@endsection

@section('head')
<style>
    th,
    td {
        padding: 0.4em 1em;
    }

    .tb_item {
        margin: 3em 0;
    }

    @media print {
        body {
            zoom: 50%;
        }
    }

</style>
@endsection
@section('content')

<div class="container">
    <div class="row">
        <div class="col-sm-12 card">
            <div class="card-header pb-0">
                <h5>Tenants Report</h5>
            </div>
            <hr>
        </div>


        @isset($data['records'])

        @php

        $records = $data['records'];
        @endphp
        <div class="col-sm-12 card">
            <div class="card-body">

                @if ($data['records']->count() < 1) <p style="padding: 2em" class="text-center">
                    No data to display
                    </p>

                    @else

                    <div class="row">
                        <div>
                            <button data-id="tb_tenants" onclick="printContent('tb_tenants');" class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button" style="float: right; margin-left: 2em" type="button"><i data-feather="printer"></i>Print</a></button>
                            <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" onclick="fnExcelReport1('tb_tenants');" style="float: right; margin-left: 2em" type="button"><i data-feather="file-text"></i>Dowload Excel</a></button>

                        </div>
                    </div>
                    <hr>

                    <div class="table-responsive">
                        <table id="tb_tenants" class="table ">
                            <tr>
                                <th colspan="7">
                                    <h1 class="text-center"> {{ $data['report_name'] }}</h2>
                                </th>
                            </tr>

                            <tr>
                                <td colspan="7" style="padding-top: 1em">
                                    <h3 class="text-left" style="font-weight: bold; font-size: 1em">Rent Schedules</h3>
                                </td>
                            </tr>
                            <tr class="header">
                                <th>Schedule ID</th>
                                <th>Description</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Schedule Amount</th>
                                <th>Paid Amount</th>
                                <th>Balance Due</th>
                            </tr>
                            @php
                            $total_paid_amount = 0;
                            $total_invoice_amount = 0;
                            $total_balance_due = 0;
                            @endphp
                            @foreach ($records as $record)
                            @foreach ($record->payment_schedules as $ps)

                            @if(isset($ps->invoice) && $ps->invoice->invoice_category_id != 95)
                            @php
                            $paid_amount = $ps->payments->sum('amount');
                            $invoice_amount = $ps->payment_schedule_items->sum('total_amount');
                            $balance_due = $invoice_amount - $paid_amount;
                            $total_paid_amount+=$paid_amount;
                            $total_invoice_amount+=$invoice_amount;
                            $total_balance_due += $balance_due;
                            @endphp

                            <tr>
                                <td class="">{{$ps->id}}</td>
                                <td class="">{{$ps->description}}</td>
                                <td class="">{{ Carbon\Carbon::parse($ps->due_date)->format('Y-m-d')}}</td>
                                <td class=""> @if ($paid_amount<=0) <button type="button" class="btn btn-danger btn-xs">Not Paid</button>
                                        @elseif($paid_amount< $invoice_amount) <button type="button" class="btn btn-secondary btn-xs">Partially</button>
                                            @else
                                            <button type="button" class="btn btn-primary btn-xs">Full Paid</button>
                                            @endif</td>
                                <td class="">{{number_format($invoice_amount,2)}}</td>
                                <td class="">{{number_format($paid_amount,2) }}</td>
                                <td class="">{{number_format($balance_due,2) }}</td>
                            </tr>
                            @endif
                            @endforeach
                            @endforeach
                            <tr class="footer">
                                <td colspan="4" class="">Total</td>
                                <td class="">{{number_format($total_invoice_amount,2)}}</td>
                                <td class="">{{number_format($total_paid_amount,2) }}</td>
                                <td class="">{{number_format($total_balance_due,2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="7" style="padding-top: 1em">
                                    <h3 class="text-left" style="font-weight: bold; font-size: 1em">Service Charges Schedules</h3>
                                </td>
                            </tr>
                            <tr class="header">
                                <th>Schedule ID</th>
                                <th>Description</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Schedule Amount</th>
                                <th>Paid Amount</th>
                                <th>Balance Due</th>
                            </tr>
                            @php
                            $total_paid_amount = 0;
                            $total_invoice_amount = 0;
                            $total_balance_due = 0;
                            @endphp
                            @foreach ($records as $record)
                            @foreach ($record->payment_schedules as $ps)
                            @if(isset($ps->invoice) && $ps->invoice->invoice_category_id == 95)
                            @php
                            $paid_amount = $ps->payments->sum('amount');
                            $invoice_amount = $ps->payment_schedule_items->sum('total_amount');
                            $balance_due = $invoice_amount - $paid_amount;
                            $total_paid_amount+=$paid_amount;
                            $total_invoice_amount+=$invoice_amount;
                            $total_balance_due += $balance_due;
                            @endphp

                            <tr>
                                <td class="">{{$ps->id}}</td>
                                <td class="">{{$ps->description}}</td>
                                <td class="">{{ Carbon\Carbon::parse($ps->due_date)->format('Y-m-d')}}</td>
                                <td class=""> @if ($paid_amount<=0) <button type="button" class="btn btn-danger btn-xs">Not Paid</button>
                                        @elseif($paid_amount< $invoice_amount) <button type="button" class="btn btn-secondary btn-xs">Partially</button>
                                            @else
                                            <button type="button" class="btn btn-primary btn-xs">Full Paid</button>
                                            @endif</td>
                                <td class="">{{number_format($invoice_amount,2)}}</td>
                                <td class="">{{number_format($paid_amount,2) }}</td>
                                <td class="">{{number_format($balance_due,2) }}</td>
                            </tr>
                            @endif

                            @endforeach
                            @endforeach
                            <tr class="footer">
                                <td colspan="4" class="">Total</td>
                                <td class="">{{number_format($total_invoice_amount,2)}}</td>
                                <td class="">{{number_format($total_paid_amount,2) }}</td>
                                <td class="">{{number_format($total_balance_due,2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="7" style="padding-top: 1em">
                                    <h3 class="text-left" style="font-weight: bold; font-size: 1em">Rent Payments</h3>
                                </td>
                            </tr>
                            <tr class="header">
                                <th>ID</th>
                                <th>Invoice No</th>
                                <th>Invoice Desc</th>
                                <th>Type</th>
                                <th>Payment Date</th>
                                <th>Payment Desc</th>
                                <th>Amount</th>
                            </tr>
                            @php
                            $total_paid_amount = 0;
                            @endphp
                            @foreach ($records as $record)
                            @foreach ($record->payment_schedules as $ps)
                            @if(isset($ps->invoice) && $ps->invoice->invoice_category_id != 95)
                            @foreach ($ps->payments as $payment)
                            @php
                                $total_paid_amount+=$payment->amount
                            @endphp
                            <tr>

                                <td class="">{{$payment->id}}</td>
                                <td class="">{{$payment->invoice->id ?? ''}}</td>
                                <td class="">{{$payment->invoice->description ?? ''}}</td>
                                <td class="">{{$payment->payment_category->name}}</td>
                                <td class="">{{ Carbon\Carbon::parse($payment->created_at)->format('Y-m-d')}}</td>
                                <td class="">{{$payment->description }}</td>
                                <td class="">{{$payment->amount }} </td>
                            </tr>

                            @endforeach
                            @endif
                            @endforeach
                            @endforeach
                            <tr class="footer">
                                <td colspan="6" class="">Total</td>
                                <td class="">{{number_format($total_paid_amount,2)}}</td>
                            </tr>
                            <tr>
                                <td colspan="7" style="padding-top: 1em">
                                    <h3 class="text-left" style="font-weight: bold; font-size: 1em">Service Charges Payments</h3>
                                </td>
                            </tr>
                            <tr class="header">
                                <th>ID</th>
                                <th>Invoice No</th>
                                <th>Invoice Desc</th>
                                <th>Type</th>
                                <th>Payment Date</th>
                                <th>Payment Desc</th>
                                <th>Amount</th>
                            </tr>
                            @php
                            $total_paid_amount = 0;
                            @endphp
                            @foreach ($records as $record)
                            @foreach ($record->payment_schedules as $ps)
                            @if(isset($ps->invoice) && $ps->invoice->invoice_category_id == 95)
                            @foreach ($ps->payments as $payment)
                            @php
                                $total_paid_amount+=$payment->amount
                            @endphp
                            <tr>

                                <td class="">{{$payment->id}}</td>
                                <td class="">{{$payment->invoice->id ?? ''}}</td>
                                <td class="">{{$payment->invoice->description ?? ''}}</td>
                                <td class="">{{$payment->payment_category->name}}</td>
                                <td class="">{{ Carbon\Carbon::parse($payment->created_at)->format('Y-m-d')}}</td>
                                <td class="">{{$payment->description }}</td>
                                <td class="">{{$payment->amount }} </td>
                            </tr>

                            @endforeach
                            @endif
                            @endforeach
                            @endforeach
                            <tr class="footer">
                                <td colspan="6" class="">Total</td>
                                <td class="">{{number_format($total_paid_amount,2)}}</td>
                            </tr>
                        </table>
                    </div>
                    @endif
            </div>
        </div>
        @endisset
    </div>
</div>
@endsection

@section('scripts')
<script>
    function fnExcelReport1(x) {
        var tab_text = "<table border='2px'><tr bgcolor='#87AFC6'>";
        var textRange;
        var j = 0;
        tab = document.getElementById(x); // id of table

        for (j = 0; j < tab.rows.length; j++) {
            tab_text = tab_text + tab.rows[j].innerHTML + "</tr>";
            //tab_text=tab_text+"</tr>";
        }

        tab_text = tab_text + "</table>";
        tab_text = tab_text.replace(/<A[^>]*>|<\/A>/g, ""); //remove if u want links in your table
        tab_text = tab_text.replace(/<img[^>]*>/gi, ""); // remove if u want images in your table
        tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // reomves input params

        var ua = window.navigator.userAgent;
        var msie = ua.indexOf("MSIE ");

        if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./)) // If Internet Explorer
        {
            txtArea1.document.open("txt/html", "replace");
            txtArea1.document.write(tab_text);
            txtArea1.document.close();
            txtArea1.focus();
            sa = txtArea1.document.execCommand("SaveAs", true, "Say Thanks to Sumit.xls");
        } else //other browser not tested on IE 11
            sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));

        return (sa);
    }

</script>
<script>
    function printContent(el) {
        var restorepage = $('body').html();
        var printcontent = $('#' + el).clone();
        $('body').empty().html(printcontent);
        window.print();
        $('body').html(restorepage);
    }

</script>

<script>
    $('#tenant_id').on('change', function() {
        var pcname = $(this).find(':selected').attr('data-pcname');
        $("#tenant_type_id option").show();
        $("#contract_id option").show();
        $("#contract_id option").not(`[data-tenant-id='${this.value}']`).hide();
    });

</script>

@endsection
