@php
$contract= $data['contract'];
$property= App\Models\Property::find($contract->property_id);
$tenant= App\Models\Tenant::find($contract->tenant_id);
$pfs = App\Models\PropertyFeature::all();
@endphp


<!DOCTYPE html>
<html>
<head>
</head>
<style>
    table {
        border-collapse: collapse;
        margin: 1em auto;
        border: 0.2px solid #14224fcc;
        caption-side: bottom;
        display: table;
        text-indent: initial;
        border-spacing: 2px;
        width: 100%;
    }


    .tr-header td {
        background-color: #14224f0d;
        font-weight: bold;
    }

    hr {
        display: block;
        margin: 1em auto;
        border: 0.2px solid #14224fcc;
    }

    #invoice_view_page td img {
        margin: auto;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }


    table tr,
    table tr td {
        border-collapse: collapse;
        border: 0.2px solid #14224fcc;
        border-collapse: collapse;
        vertical-align: center;
        text-align: left;
    }

    table tr td {
        padding: 0.2em 0.5em;
    }

    html {
        max-width: 100vw;
        overflow-x: hidden;
    }

    body {
        width: 95%;
        display: block;
        overflow-x: hidden;
        font-family: "Montserrat", sans-serif;
        color: #242934;
        font-size: 9px;
        line-height: 1.5;
    }

    ul {
        padding-left: 0px;
        list-style-type: none;
        margin-bottom: 0;
        padding-right: 0px;
    }

    h3 {
        font-weight: 600;
    }

    p {
        font-size: 12px;
        line-height: 1.7;
        letter-spacing: inherit;
    }

    hr {
        background-color: #e6edef;
        opacity: 1;
    }

    .text-center { 
        text-align: center;
    }

</style>
</head>
<body>

    <h1 style="text-align: center; text-transform: uppercase"> {{$contract->name}} CONTRACT SUMMARY </h1>
    <hr>
    <p style="font-weight: bold">Tenant Details</p>
    <hr>
    <table>
        <tr>
            <td colspan="3">
                <ul>
                    <li>Tenant Name : <strong>{{ $tenant->name }}</strong> </li>
                    <li>Tenant Usergroup : <strong> TENANT</strong> </li>
                </ul>
            </td>
            <td colspan="3">
                <ul>
                    <li>Tenant Email : <strong>{{ $tenant->email_personal }}</strong> </li>
                    <li>Tenant Mobile : <strong>{{ $tenant->mobile}}</strong> </li>
                </ul>
            </td>
            <td colspan="3">
                <ul>
                    <li>Registration Date : <strong>{{ $tenant->created_at }}</strong> </li>
                    <li>Application Date : <strong>{{ $contract->created_at}}</strong> </li>
                </ul>
            </td>
        </tr>
    </table>

    <p style="font-weight: bold">Contract Details</p>
    <hr>
    <table>
        <tr class="tr-header">
        <td colspan="1">Contract Details </td>
        <td colspan="1">Property Details </td>
        </tr>
        <tr>
            <td>
                <ul>
                    <li>Contract Name : <strong>{{ @$contract->name }}</strong> </li>
                    <li>Contract Type : <strong>{{@$contract->property->property_category->name}} {{@$contract->lease_type->name}}</strong> </li>
                    <li>Contract Start : <strong>{{ Carbon\Carbon::parse($contract->start_date)->format('Y-m-d')}}</strong> </li>
                    <li>Contract End: <strong>{{ Carbon\Carbon::parse($contract->end_date)->format('Y-m-d')}}</strong> </li>
                    <li>Payment Term: <strong>{{ @$contract->months }} Months</strong> </li>
                    <li>Payment Terms: <strong>{{ @$contract->terms }} Terms</strong> </li>
                    <li>Term Cost: 
                          <strong>
                            @if($contract->lease_type_id == 81)
                                {{ $contract->property->rent_price * $contract->months }} $
                            @elseif($contract->terms && $contract->terms != 0)
                                {{ $contract->property->selling_price / $contract->terms }} $
                            @else
                                N/A
                            @endif
                          </strong>
                        </li>

                    <li>Total Cost: <strong> {{($contract->lease_type_id == 81) ? $contract->property->rent_price*$contract->months*$contract->terms : $contract->property->selling_price}} $</strong> </li>

                </ul>
            </td>
            <td>
                <ul>
                    <li>Property Name : <strong>{{ @$property->name }}</strong> </li>
                    <li>Property Category : <strong>{{ @$property->property_category->name}}</strong> </li>
                    <li>Property Category Type : <strong>{{ @$property->property_category->name}}</strong> </li>
                    <li>Property Lease Type : <strong>{{ @$property->lease_type->name }}</strong> </li>
                    <li>Property Structure : <strong>{{ @$property->structure->name }}</strong> </li>
                    <li>Property Floor : <strong>{{ @$property->floor->name }}</strong> </li>

                    @foreach ($pfs as $pf)
                    <li>Property {{ $pf->name }}: <strong>{{ \App\Models\FeatureValue::where(['property_feature_id'=>$pf->id, 'property_id'=>$property->id ])->pluck('feature_value')->first() }}</strong> </li>
                    @endforeach

                </ul>
            </td>
        </tr>
    </table>


    <p style="font-weight: bold">Contract Payment Schedules </p>
    <hr>
    <table class="display" id="my_data_table">
        <tr class="tr-header">
        <td>Schedule ID</td>
        <td>Description</td>
        <td>Due Date</td>
        <td>Schedule Amount</td>
        <td>Paid Amount</td>
        <td>Status</td>
        </tr>
        @foreach ($contract->payment_schedules()->orderBy('description', 'asc')->get() as $ps)
        @php
        $paid_amount = $ps->payments->sum('amount');
        $invoice_amount = $ps->payment_schedule_items->sum('total_amount');
        @endphp
        <tr>
            <td class="">{{$ps->id}}</td>
            <td class="">{{$ps->description}}</td>
            <td class="">{{ Carbon\Carbon::parse($ps->due_date)->format('Y-m-d')}}</td>
            <td class="">{{$invoice_amount}}</td>
            <td class="">{{$paid_amount}}</td>
            <td class="">
                @if ($paid_amount<=0) Not Paid @elseif($paid_amount< $invoice_amount) Partially @else Full Paid @endif </td>
        </tr>
        @endforeach
    </table>

</body>
</html>
