@php
$contractId = $payment->invoice->contract_id;
$contract = \App\Models\Contract::find($contractId);

if (!$contract) {
    $contract = optional($payment->invoice->payment_schedule)->contract;
}

$tenant = optional($contract)->tenant;

// Handle multiple properties
$propertyIds = array_filter(explode(',', optional($contract)->property_id));
$properties = \App\Models\Property::with(['structure', 'floor', 'property_category'])
    ->whereIn('id', $propertyIds)
    ->get();

$imagePath = 'https://demo.faramasproperties.co.tz/assets/images/job-search/4.jpg';
$image = base64_encode(file_get_contents($imagePath));
@endphp


<!DOCTYPE html>
<html>

<head>
    <title>Payment Receipt</title>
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
            font-size: 14px;
            line-height: 1.5;
        }

        ul {
            padding-left: 0px;
            list-style-type: none;
            margin-bottom: 0;
            padding-right: 0px;
        }

        li {
            margin: 5px;
        }

        h6 {
            font-weight: 600;
        }

        p {
            font-size: 14px;
            line-height: 1.7;
        }

        hr {
            background-color: transparent;
            opacity: 0;
            display: none;
        }

        .text-center {
            text-align: center;
        }

        table {
            caption-side: bottom;
            display: table;
            border-collapse: collapse;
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
        <table>
            <tr>
                <td>
                    <img src="data:image/jpeg;base64,{{ $image }}" style="width:100px; padding:5px;" />
                </td>
                <td colspan="" style="padding-left: 2em">
                    <h3 class="text-center">PAYMENT RECEIPT</h3>
                </td>
            </tr>
            <tr>
                <td colspan="2"><h4 class=""> PROPERTY DETAILS: {{ $properties->pluck('name')->implode(' & ') }}</h4>    </td>
            </tr>
        </table>

        <table>
            <tr style="background-color: #14224f0d">
                <td colspan="2">
                    <h5 class="">PAYMENT DETAILS</h5>
                </td>
            </tr>
            <tr>
                <td>Payment</td>
                <td>{{ $payment->name }}</td>
            </tr>
            <tr>
                <td>Invoice</td>
                <td>{{ $payment->invoice->description }}</td>
            </tr>
            <tr>
                <td>Payment Description</td>
                <td>{{ $payment->description }}</td>
            </tr>
            <tr>
                <td>Payment Amount</td>
                <td>{{ $payment->currency == 'TZS' ? number_format($payment->amount_tzs,2) : number_format($payment->amount,2) }} {{$payment->currency}}</td>
            </tr>
            <tr>
                <td>Payment Category</td>
                <td>{{ $payment->payment_category->name }}</td>
            </tr>
            <tr>
                <td>Bank Reference</td>
                <td>{{ $payment->bank_ref }}</td>
            </tr>
            <tr>
            <tr>
    <td>Properties</td>
    <td>
        <ul style="margin:0; padding-left:1.2em; list-style-type: disc;">
            @foreach($properties as $prop)
                <li>
                    <strong>{{ $prop->name }}</strong> ({{ optional($prop->property_category)->name }})
                    <ul style="margin:0; padding-left:1.2em; list-style-type: circle;">
                        <li>Structure: {{ optional($prop->structure)->name }}</li>
                        <li>Floor: {{ optional($prop->floor)->name }}</li>
                    </ul>
                </li>
            @endforeach
        </ul>
    </td>
</tr>

            <tr>
                <td>Payment Date</td>
                <td>{{ Carbon\Carbon::parse($payment->created_at)->format('Y-m-d') }}</td>
            </tr>

            <tr style="background-color: #14224f0d">
                <td colspan="2">
                    <h5 class="">TENANT DETAILS</h5>
                </td>
            </tr>
            <tr>
                <td style="padding-left: 1em;width:50%">
                    <ul>
                        <li>Tenant Name :</li>
                        <li>Telephone :</li>
                        <li>Email :</li>
                        <li>Address :</li>
                    </ul>
                </td>
                <td style="padding-left: 1em">
                    <ul>
                        <li>{{ optional($tenant)->first_name }} {{ optional($tenant)->last_name }}</li>
                        <li>{{ optional($tenant)->mobile }}</li>
                        <li>{{ optional($tenant)->email_personal }}</li>
                        <li>{{ optional($tenant)->address }}</li>
                    </ul>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
