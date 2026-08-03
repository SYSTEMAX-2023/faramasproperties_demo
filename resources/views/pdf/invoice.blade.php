@php

$tenant = App\Models\Tenant::find($invoice->tenant_id);
$paid_amount = $invoice->payments->sum('amount');
$due = $invoice->invoice_items->sum('total_amount')  - $invoice->payments->sum('amount');

if ($invoice->invoice_category_id == 91) {
    $service_bill = App\Models\ServiceBill::where('invoice_id', $invoice->id)->first();
    $structure = $service_bill->property->structure;
    $tzs = true;
} else {
    $tzs = false;
    $structure = @$invoice->payment_schedule->contract->property->structure;
}

$exchange_rate = App\Models\Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')
    ->pluck('value')
    ->first();
@endphp

@php
$imagePath = 'https://demo.faramasproperties.co.tz/assets/images/job-search/4.jpg';
$image = base64_encode(file_get_contents($imagePath));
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
        margin: 1em auto;
    }

    #invoice_view_page td img {
        margin: auto;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }

    table td {
        vertical-align: center;
        padding: 0.1em 1em;
    }

    table th,
    td {
        border: 0.5px solid #14224f3d;
        border-collapse: collapse;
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
        font-size: 12px;
        line-height: 1.7;
        letter-spacing: inherit;
    }

    hr {
        background-color: transparent;
        opacity: 0;
        display: none;
    }

    body {
        font-size: 10px;
        line-height: 1.5;
    }

    .text-center {
        text-align: center;
    }

    table {
        caption-side: bottom;
        display: table;
        border-collapse: collapse;
        box-sizing: border-box;
        text-indent: initial;
        border-spacing: 2px;
        border-color: grey;
    }

    table td.logo-cl {
        display: none;
    }
</style>
</head>

<body>
    <div class="row" id="invoice_view_page">
        @include('includes.invoice_table')
    </div>
</body>

</html>
