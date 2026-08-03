@extends('index')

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

        @isset($data['records'])

        @php

        $record = $data['records'];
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
                                    <h2 class="text-center"> {{ $data['tenant']->fullName }} PAYMENTS REPORT</h2>
                                </th>
                            </tr>

                            <tr>
                                <td colspan="7" style="padding-top: 1em">
                                    <h3 class="text-left" style="font-weight: bold; font-size: 1em">Tenant Payments</h3>
                                </td>
                            </tr>
                            <tr class="header">
                                <th>ID</th>
                                <th>Invoice No</th>
                                <th>Invoice Desc</th>
                                <th>Type</th>
                                <th>Payment Date</th>
                                <th>Payment Desc</th>
                                <th>Invoice Amount</th>
                                <th>Paid Amount</th>
                                <th>Due Amount</th>
                            </tr>
                            @php
                            $total_invoice_amount = 0;
                            $total_paid_amount = 0;
                            $total_due_amount = 0;
                            @endphp
                            @foreach ($record as $r)
                            @foreach ($r->payments as $payment)
                            @php

                            $invoice_amount=$payment->invoice->invoice_items->sum('total_amount');
                            $paid_amount=$payment->amount;
                            $due_amount=$invoice_amount-$paid_amount;

                            $total_invoice_amount+=$invoice_amount;
                            $total_paid_amount+=$paid_amount;
                            $total_due_amount+=$due_amount;
                            @endphp
                            <tr>

                                <td class="">{{$payment->id}}</td>
                                <td class="">{{$payment->invoice->id ?? ''}}</td>
                                <td class="">{{$payment->invoice->description ?? ''}}</td>
                                <td class="">{{$payment->payment_category->name}}</td>
                                <td class="">{{ Carbon\Carbon::parse($payment->created_at)->format('Y-m-d')}}</td>
                                <td class="">{{$payment->description }}</td>
                                <td class="">{{  number_format($invoice_amount,2) }} </td>
                                <td class="">{{ number_format($total_paid_amount,2) }} </td>
                                <td class="">{{ number_format($due_amount,2) }} </td>
                            </tr>

                            @endforeach

                            @endforeach
                            <tr class="footer">
                                <td colspan="6" class="">Total</td>
                                <td class="">{{number_format($total_invoice_amount,2)}}</td>
                                <td class="">{{number_format($total_paid_amount,2)}}</td>
                                <td class="">{{number_format($total_due_amount,2)}}</td>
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
