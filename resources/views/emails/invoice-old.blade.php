@php
$tenant= App\Models\Tenant::find($invoice->tenant_id);
$exchange_rate = App\Models\Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')->pluck('value')->first();
$tzs = $invoice->invoice_category_id == 91 ? true :false;
@endphp

<!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<style>
    table {
        width: 90%;
        display: block;
        margin: auto;
    }

    #invoice_view_page td img {
        margin: auto;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }

    table td {
        vertical-align: center;
    }

    table th,
    td {
        border: 1px solid #14224f3d;
    }

    html {
        max-width: 100vw;
        overflow-x: hidden;
    }

    body {
        overflow-x: hidden;
        font-family: "Montserrat", sans-serif;
        color: #242934;
    }

    ul {
        padding-left: 0px;
        list-style-type: none;
        margin-bottom: 0;
        padding-right: 0px;
    }

    h6 {
        font-weight: 600;
    }

    p {
        font-size: 14px;
        line-height: 1.7;
        letter-spacing: inherit;
    }

    hr {
        background-color: #e6edef;
        opacity: 1;
    }

    body {
        font-size: 0.9em;
        line-height: 1.5;
    }

    .text-center {
        text-align: center;
    }

    table {
        caption-side: bottom;
        display: table;
        border-collapse: separate;
        box-sizing: border-box;
        text-indent: initial;
        border-spacing: 2px;
        border-color: grey;
    }

</style>
</head>
<body>


    <div class="row mt-10" id="invoice_view_page" style="margin-top: 4em">
        <table>
            <tr>
                <td colspan="5">
                    <h5 class="text-center">SYSTEMAX LIMITED</h5>
                    <h1 class="text-center">INVOICE</h1>
                </td>
                <td colspan="4" style="padding-left: 2em">
                    <ul>
                        <li>DATE: <strong>{{ Carbon\Carbon::parse($invoice->created_at)->format('d-m-Y')}}</strong> </li>
                        <li>INVOICE NO: <strong>INV{{ $invoice->id}}</strong> </li>
                        <li>VAT NO : <strong>40-012529-B</strong> </li>
                        <li>TIN NO : <strong>117-669-874</strong> </li>
                    </ul>
                </td>
            </tr>
        </table>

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
                <td colspan="1" style="padding: 1em">
                    <ul>
                        <li><strong> SYSTEMAX LIMITED</strong> </li>
                        <li><strong>ADDRESS </strong>: P.O BOX 10848, DAR ES SALAAM, TANZANIA</li>
                        <li><strong>OFFICE TEL </strong>: +255-4317387</li>
                        <li><strong>MOBILE </strong>: +255-65-980-0800</li>
                        <li><strong>OFFICE FAX </strong>: 255-22-2700612</li>
                    </ul>
                </td>
                <td colspan="1" style="padding: 1em">
                    <ul>
                        <li><strong> {{ strtoupper($tenant->full_name) }}</strong> </li>
                        <li><strong>ADDRESS </strong>:{{ $tenant->address }} </li>
                        <li><strong>MOBILE </strong>: {{ $tenant->mobile }} </li>
                        <li><strong>TELEPHONE </strong>: {{ $tenant->telephone }} </li>
                        <li><strong>EMAIL</strong>: {{ $tenant->email_personal }} </li>
                    </ul>
                </td>
            </tr>
        </table>


        <table style="">
            <tr style="">
                <td colspan="3" class="text-center" style="font-weight: bold">
                    INVOICE DESCRIPTION
                </td>
                <td colspan="5" class="text-left">
                    {{ $invoice->description}}
                </td>
            </tr>
        </table>

        <table style="">
            <tr style="background-color: #14224f0d">
                <td colspan="1" class="text-center">
                    <strong class="text-center">NO</strong>
                </td>
                <td colspan="4" class="text-center">
                    <strong class="text-center">ITEM</strong>
                </td>
                <td colspan="2" class="text-center">
                    <strong class="text-center">QUANTITY</strong>
                </td>
                <td colspan="2" class="text-center">
                    <strong class="text-center">UNIT PRICE {{ $tzs == true ? '(TZS)' : '(USD)'}}</strong>
                </td>
                <td colspan="2" class="text-center">
                    <strong>TOTAL {{ $tzs == true ? '(TZS)' : '(USD)'}}</strong>
                </td>
            </tr>

            @php
            $total_price =0;
            @endphp
            @foreach ( $invoice->invoice_items as $it )
            <tr style="">
                <td class="text-center">
                    {{$it->id}}
                </td>
                <td colspan="4" class="text-center">
                    {{$it->item_name}}
                </td>
                <td colspan="2" class="text-center">
                    {{$it->quantity}}
                </td>
                <td colspan="2" class="text-center">
                    {{$it->unit_amount}}
                </td>
                <td colspan="2" class="text-center">
                    {{ number_format($it->total_amount, 2) }}
                    @unless($tzs)
                    (TZS {{ number_format($exchange_rate*$it->total_amount, 2) }})
                    @endunless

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
                        {{ number_format($invoice->invoice_items->sum('total_amount') , 2) }}

                        @unless($tzs)
                        (TZS {{ number_format($exchange_rate*$invoice->invoice_items->sum('total_amount') , 2) }} )
                        @endunless

                    </td>
                </tr>
                <tr style="">
                    <td colspan="9" class="text-center">
                        <strong style="float: right; margin-right: 2em">Tax (18 Percent)</strong>
                    </td>
                    <td colspan="2" class="text-center">
                        {{ number_format($invoice->invoice_items->sum('total_amount') , 2) }}

                        @unless($tzs)
                        (TZS {{ number_format($exchange_rate*$invoice->invoice_items->sum('total_amount'), 2) }} )
                        @endunless
                    </td>
                </tr>
                <tr style="">
                    <td colspan="9" class="text-center">
                        <strong style="float: right; margin-right: 2em">Invoice Amount</strong>
                    </td>
                    <td colspan="2" class="text-center" style="font-weight: bold">
                        {{ number_format($invoice->invoice_items->sum('total_amount') , 2) }}

                        @unless($tzs)
                        (TZS {{ number_format($exchange_rate*$invoice->invoice_items->sum('total_amount'), 2) }} )
                        @endunless
                    </td>
                </tr>
                <tr style="">
                    <td colspan="9" class="text-center">
                        <strong style="float: right; margin-right: 2em">Paid Amount</strong>
                    </td>
                    <td colspan="2" class="text-center">
                        {{ number_format($invoice->payments->sum('amount'), 2) }}

                        @unless($tzs)
                        (TZS {{ number_format($exchange_rate*$invoice->payments->sum('amount'), 2) }} )
                        @endunless
                    </td>
                </tr>
                <tr style="">
                    <td colspan="9" class="text-center">
                        <strong style="float: right; margin-right: 2em">Discount Amount</strong>
                    </td>
                    <td colspan="2" class="text-center">
                        {{ number_format($invoice->discount, 2) }}

                        @unless($tzs)
                        (TZS {{ number_format($exchange_rate*$invoice->discount, 2) }} )
                        @endunless
                    </td>
                </tr>
                <tr style="background-color: #14224f0d">
                    <td colspan="9" class="text-center">
                        <strong style="float: right; margin-right: 2em">Balance Total Amount</strong>
                    </td>
                    <td colspan="2" class="text-center" style="font-weight: bold">
                        {{ number_format(max($invoice->invoice_items->sum('total_amount')  -
                        $invoice->payments->sum('amount')- $invoice->discount,0), 2) }}

                        @unless($tzs)
                        (TZS {{ number_format(max($exchange_rate*$invoice->invoice_items->sum('total_amount')  -
                                    $exchange_rate*$invoice->payments->sum('amount')-$invoice->discount,0), 2) }} )
                        @endunless

                    </td>
                </tr>
        </table>
        <table style="">
            <tr style="">
                <td colspan="1" style="padding-left: 1em">
                    <ul>
                        <li><strong> BANK : CRDB BANK PLC NIKOCHENI BRANCH</strong> </li>
                        <li><strong>A/C NO (USD) </strong>: 0250303178400</li>
                        <li><strong>ACC NAME </strong>: SYSTEMAX LIMITED</li>
                        <li><strong>SWIFT CODE </strong>: CORUTZTZ</li>
                    </ul>
                    <ul style="margin: 3em 0">
                        <li style="margin: 2em"> </li>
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
</body>
</html>
