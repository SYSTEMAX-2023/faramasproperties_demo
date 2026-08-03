@php
$tenant= App\Models\Tenant::find($invoice->tenant_id);
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="viho admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, viho admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    <title>PMS | {{ $invoice->name }}  </title>
    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <!-- Font Awesome-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/fontawesome.css') }}">
    <!-- ico-font-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/icofont.css') }}">
    <!-- Themify icon-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/themify.css') }}">
    <!-- Flag icon-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/flag-icon.css') }}">
    <!-- Feather icon-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/feather-icon.css') }}">
    <!-- Plugins css start-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/chartist.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/date-picker.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/prism.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/vector-map.css') }}">
    <!-- Plugins css Ends-->
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/bootstrap.css') }}">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/style.css') }}">
    <link id="color" rel="stylesheet" href="{{ url('assets/css/color-1.css') }}" media="screen">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/responsive.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/custom.css') }}">
    <style>
        table {
            width: 100%;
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
            font-size: 0.65em;
            line-height: 1.5;
        }
        .text-center{
            text-align: center;
        }

    </style>
</head>
<body>


    <div class="row mt-10" id="invoice_view_page" style="margin-top: 4em">
        <table>
            <tr>
                <td colspan="5">
                    <h4 class="text-center">SYSTEMAX LIMITED</h4>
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
                        <li><strong>ADDRESS </strong>: P.O BOX 10848, DAR ES SALAAM, TANZANIA</li>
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
                    {{$it->contract->property->property_category->name}} {{$it->contract->lease_type->name}} (
                    {{$it->contract->property->id}} - {{$it->contract->property->name}} ) |
                    ( {{ Carbon\Carbon::parse($it->contract->start_date)->format('Y-m-d')}} - {{ Carbon\Carbon::parse($it->contract->end_date)->format('Y-m-d')}})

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
                        {{ number_format($it->contract->months * $it->contract->terms * $it->contract->property->rent_price, 2) }}
                    </td>
                </tr>
                <tr style="">
                    <td colspan="9" class="text-center">
                        <strong style="float: right; margin-right: 2em">Tax (0.18 Percent)</strong>
                    </td>
                    <td colspan="2" class="text-center">
                        {{ number_format($it->contract->months * $it->contract->terms * $it->contract->property->rent_price, 2) }}
                    </td>
                </tr>
                <tr style="">
                    <td colspan="9" class="text-center">
                        <strong style="float: right; margin-right: 2em">Invoice Total Amount</strong>
                    </td>
                    <td colspan="2" class="text-center">
                        {{ number_format($it->contract->months * $it->contract->terms * $it->contract->property->rent_price, 2) }}
                    </td>
                </tr>
        </table>
        <hr>
        <table style="border: transparent">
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


    <!-- latest jquery-->
    <script src="{{ url('assets/js/jquery-3.5.1.min.js') }}"></script>

    <!-- feather icon js-->
    <script src="{{ url('assets/js/icons/feather-icon/feather.min.js') }}"></script>
    <script src="{{ url('assets/js/icons/feather-icon/feather-icon.js') }}"></script>
    <!-- Sidebar jquery-->
    <script src="{{ url('assets/js/sidebar-menu.js') }}"></script>
    <script src="{{ url('assets/js/config.js') }}"></script>
    <!-- Bootstrap js-->
    <script src="{{ url('assets/js/bootstrap/popper.min.js') }}"></script>
    <script src="{{ url('assets/js/bootstrap/bootstrap.min.js') }}"></script>
    <!-- Plugins JS start-->
    <script src="{{ url('assets/js/chart/chartist/chartist.js') }}"></script>
    <script src="{{ url('assets/js/chart/chartist/chartist-plugin-tooltip.js') }}"></script>
    <script src="{{ url('assets/js/chart/knob/knob.min.js') }}"></script>
    <script src="{{ url('assets/js/chart/knob/knob-chart.js') }}"></script>
    <script src="{{ url('assets/js/chart/apex-chart/apex-chart.js') }}"></script>
    <script src="{{ url('assets/js/chart/apex-chart/stock-prices.js') }}"></script>
    <script src="{{ url('assets/js/prism/prism.min.js') }}"></script>
    <script src="{{ url('assets/js/clipboard/clipboard.min.js') }}"></script>
    <script src="{{ url('assets/js/counter/jquery.waypoints.min.js') }}"></script>
    <script src="{{ url('assets/js/counter/jquery.counterup.min.js') }}"></script>
    <script src="{{ url('assets/js/counter/counter-custom.js') }}"></script>
    <script src="{{ url('assets/js/custom-card/custom-card.js') }}"></script>
    <script src="{{ url('assets/js/notify/bootstrap-notify.min.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/jquery-jvectormap-2.0.2.min.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/map/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/map/jquery-jvectormap-us-aea-en.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/map/jquery-jvectormap-uk-mill-en.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/map/jquery-jvectormap-au-mill.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/map/jquery-jvectormap-chicago-mill-en.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/map/jquery-jvectormap-in-mill.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/map/jquery-jvectormap-asia-mill.js') }}"></script>
    <script src="{{ url('assets/js/dashboard/default.js') }}"></script>
    <script src="{{ url('assets/js/notify/index.js') }}"></script>
    <script src="{{ url('assets/js/datepicker/date-picker/datepicker.js') }}"></script>
    <script src="{{ url('assets/js/datepicker/date-picker/datepicker.en.js') }}"></script>
    <script src="{{ url('assets/js/datepicker/date-picker/datepicker.custom.js') }}"></script>
    <script src="{{ url('assets/js/tooltip-init.js') }}"></script>

    @yield('scripts')


    <!-- Plugins JS Ends-->
    <!-- Theme js-->
    <script src="{{ url('assets/js/script.js') }}"></script>
    <!-- login js-->
    <!-- Plugin used-->

</body>
</html>
