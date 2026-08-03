@php

    // Convert property_id string into an array of IDs
    $ids = explode(',', $contract->property_id);

    // Get all properties belonging to those IDs
    $properties = App\Models\Property::whereIn('id', $ids)->get();

    $structure = $properties->first()->structure ?? null;
    $applicant = App\Models\Tenant::find($contract->tenant_id);
    $pfs = App\Models\PropertyFeature::all();
    $landlord = $structure ? App\Models\Landlord::find($structure->landlord_id) : null;
    $landlord_account = $structure ? App\Models\Account::where('landlord_id', $structure->landlord_id)->first() : null;

    $exchange_rate = App\Models\Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')
        ->pluck('value')
        ->first();
@endphp
<html>


<head>
    <style>
        body{
            line-height: 1.5;
        }
        table {
            width: 95%;
        }

        #invoice_view_page td img {
            margin: auto;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        table td,
        table th {
            vertical-align: top;
            text-align: left;
            line-height: 1.5;
        }

        table th {
            text-transform: uppercase;
            font-weight: bold;
        }

        table th,
        td {
            border: 1px solid #ffffff;
            line-height: 1.5;
        }

        html {
            max-width: 100vw;
            overflow-x: hidden;
        }

        p {
            font-size: 14px;
            line-height: 1.7;
            letter-spacing: inherit;
        }

        body,
        td p,
        p {
            overflow-x: hidden;
            font-family: Calibri;
            color: #242934;
            line-height: 1.5;
            font-size: 1em;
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

        hr {
            background-color: #e6edef;
            opacity: 1;
        }

        .text-center {
            text-align: center;
        }

        .bold1 {
            font-weight: bold !important;
        }


        .not-bold {
            font-weight: normal;
        }

        table {
            caption-side: bottom;
            display: table;
            border-collapse: separate;
            box-sizing: border-box;
            text-indent: initial;
            border-spacing: 2px;
            border-color: #ffffff;
        }

        .uppercase {
            text-transform: uppercase;
        }

        table.table_seal,
        table.table_seal td,
        table.table_seal tr {
            border-color: #ffffff;
        }

        .table_seal {
            margin: 2em 0;

        }

        .table_seal p {
            text-align: center;
        }

        .level-01 {
            margin-left: 2em;
        }

        .level-02 {
            margin-left: 3em;
        }

        .level-03 {
            margin-left: 4em;
        }

        .header,
        p.header,
        td.header,
        tr.header {
            font-size: 1.4em;
            text-transform: uppercase;
            background-color: #ff69b422;
        }
    </style>
</head>

<body>

    <h4 class="text-center" style="margin: 3em 0; float: right;">NO.: {{ $contract->id }}</h4>
    <h1 class="text-center" style="margin: 3em 0; float: right;">LEASE AGREEMENT</h1>
    <?php //print_r($landlord); ?>


    <p class="text-center" style="margin: 3em 0;">
        This agreement was concluded on
        <strong>
            {{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}
        </strong>
    </p>
    <h3 class="text-center" style="margin: 3em 0;">The agreement testifies to the agreement between</h3>
    <h1 class="text-center" style="margin: 3em 0 0;">{{ @$landlord->name }}</h1>
    <p class="text-center" style="margin: 1em 0 3em;"> of <strong>{{ @$landlord->address }}</strong><br> (Who shall be known as the landlord)</p>
    <h3 class="text-center" style="margin: 1em 0;">and</h3>
    <h1 class="text-center" style="margin: 3em 0 0;">{{ $applicant->fullName ?? '' }}</h1>
    <p class="text-center" style="margin: 1em 0 3em;"> of
        <strong>
            {{ $applicant->address }}
        </strong>
        <br>(Who shall be known as the Tenant)
    </p>

    <h3 class="text-center" style="margin: 0.1em 0;">{{ $structure->name }}</h3>
    <p class="text-center bold1" style="font-weight:bold margin: 3em 0 10em;">{{ $structure->location }}</p>

    <br style="page-break-before: always">
    <p style="color:white">.</p>
    <table>
        <tr class='bold1 header'>
            <td colspan="1">1: </td>
            <td colspan="3">The agreement testifies that: </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">A.</td>
            <td colspan="2">The above-mentioned landlord is the legal owner of house No.
                <strong>{{ $structure->name }}</strong>, located on<strong>{{ $structure->location }}</strong>.
            </td>
        </tr>
       @if($properties->count() > 1)
    <tr>
        <td colspan="1"></td>
        <td colspan="1">B.</td>
        <td colspan="2">
            The landlord, of his own free will, agrees to rent to the tenant the following residential units in the above-mentioned building:
            <ul>
                @foreach($properties as $property)
                    <li>
                        Apartment number <strong>{{ $property->name }}</strong>
                    </li>
                @endforeach
            </ul>
        </td>
    </tr>
@else
    @php $property = $properties->first(); @endphp
    <tr>
        <td colspan="1"></td>
        <td colspan="1">B.</td>
        <td colspan="2">
            The landlord, of his own free will, agrees to rent to the tenant a residential unit, 
            apartment number <strong>{{ $property->name }}</strong> in the above-mentioned building.
        </td>
    </tr>
@endif

        <tr>
            <td colspan="1"></td>
            <td colspan="1">C.</td>
{{--            <td colspan="2">Mkataba ni wa kipindi cha miezi <strong>{{ $contract->months }}</strong> Kwa kodi ya TSH--}}
{{--               <strong>--}}
{{--                @if($contract->months && $contract->months != 0)--}}
{{--                    {{ number_format($contract->term_amount_tzs / $contract->months, 2) }}--}}
{{--                @else--}}
{{--                    N/A--}}
{{--                @endif--}}
{{--            </strong>kwa kila mwezi.--}}
{{--            </td>--}}
            <td colspan="2">The contract is for a period of <strong>{{ $contract->months * $contract->terms }}</strong> month(s)  <strong>( {{ $contract->years }} Year(s))</strong>  For a rent of TSH
               <strong>
                @if($contract->months && $contract->months != 0)
                    {{ number_format($contract->term_amount_tzs / $contract->months, 2) }}
                @else
                    N/A
                @endif
            </strong>per month.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">D.</td>
            <!--<td colspan="2">Mkataba wa kupanga utadumu kwa miezi <strong>{{ $contract->months }}</strong> kuanzia-->
            <!--    tarehe <strong>{{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}</strong> hadi tarehe-->
            <!--    <strong>{{ Carbon\Carbon::parse($contract->end_date)->format('d F Y') }}</strong>.</td>-->

            <td colspan="2">he rent agreement will be paid every  <strong> {{ $contract->months }} month ( {{ $contract->years }} year)</strong>
            per year from <strong>{{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}</strong> to
            <strong>{{ Carbon\Carbon::parse($contract->end_date)->format('d F Y') }}</strong>.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">E.</td>
            <td colspan="2">The tenant is required to pay TSH
                <strong>{{ number_format($contract->term_amount_tzs, 2) }}</strong> before moving into the apartment..
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">F.</td>
            <td colspan="2">The tenant will pay a service charge of TSH 
                    <strong>{{ number_format(@$contract->monthly_service_charge_tzs, 2) }}</strong> per month.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">G.</td>
            <td colspan="2">
                <p>The tenant will hand over to the landlord the amount of TSH
                    <strong>  {{ number_format($contract->security_deposit_tzs, 2) }}</strong> as a guarantee for any damage that may
                    occur to the premises during the rental period. </p>
                    
                <p>If any damage occurs inside the rented apartment, repairs will be made and the security deposit account will be used to
                make payments, and copies of payments will be kept. </p>
                
                <p>Once the contract period ends, the tenant and the landlord will conduct a rental inspection, if any damage has occurred the
                tenant will provide the amount for repairs from the security deposit, and the remaining amount will be returned to the tenant. </p>
                
                <p>If the tenant has not caused any damage to the property, the amount mentioned above will be returned to the tenant. </p>
                
                <p>The tenant must give notice of vacating two months before the end of the contract, so that the inspection can be carried 
                out early without inconvenience to both parties. </p>
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">H.</td>
            <td colspan="2">The lessor may extend the term of the contract by providing a three (3) month notice prior to the expiration of the original
            contract. The new contract agreement may change the price and terms when it is resubmitted. 
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">If any dispute arises in connection with this agreement that cannot be resolved amicably outside of court, then the laws of the
            United Republic of Tanzania shall apply to resolve the dispute.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">J.</td>
            <td colspan="2">If the tenant violates the terms of this agreement, the landlord will take action to terminate this agreement. The tenant will be
            given 30 days to vacate the premises.
            </td>
        </tr>


        <!-- ------------------------------------------------ -->

        <tr class='bold1 header'>
            <td colspan="1">2: </td>
            <td colspan="3">The tenant in this contract:</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">A.</td>
            <td colspan="2">The tenant will pay for the costs of electricity, water, security, and garbage collection for the area he has rented.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">B.</td>
            <td colspan="2">The tenant will maintain and preserve the area he has planned for the entire period of this contract.

            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">C.</td>
            <td colspan="2">The tenant is not allowed to make any construction changes to the area he has planned or to make any 
            modifications without obtaining the landlord's written consent.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">D.</td>
            <td colspan="2">The tenant is not permitted to rent, sell or give away this rented space to anyone without obtaining the
            landlord's written consent..</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">E.</td>
            <td colspan="2">The tenant is responsible for maintaining the property and equipment as he found them. </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">F.</td>
            <td colspan="2">The tenant is obliged to return the rented area to the landlord immediately after the end of this
            contract in an undamaged and undamaged condition.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">G.</td>
            <td colspan="2">It is not permitted to do any act that will cause inconvenience to fellow tenants in the house or neighbors.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">H.</td>
            <td colspan="2">The tenant will be responsible for using this house for residential purposes only and for no other purpose.

            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">It is not permitted for a tenant to host and live with guests who do not have valid residence permits in Tanzania.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">J.</td>
            <td colspan="2">It is not permitted to keep any type of animal without obtaining the landlord's permission.
            </td>
        </tr>



        <!-- ------------------------------------------------ -->


        <!-- ------------------------------------------------ -->

        <tr class='bold1 header'>
            <td colspan="1">3: </td>
            <td colspan="3">The landlord in this contract: </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">A.</td>
            <td colspan="2">The landlord will not harass or disturb the tenant throughout the term of the rental agreement, 
            except where the tenant has acted contrary to or violated the terms of this agreement.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">B.</td>
            <td colspan="2">The landlord is responsible for paying property and property taxes in accordance with the laws and r
            egulations governing the payment of such taxes.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">C.</td>
            <td colspan="2">The landlord is allowed to enter this rented space for inspection or maintenance after mutual notification.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">D.</td>
            <td colspan="2">The landlord will not be responsible for protecting the tenant's property and equipment in this contract.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">E.</td>
            <td colspan="2">The landlord will inspect this house every six (6) months.</td>
        </tr>
    </table>

    <!-- ------------------------------------------------ -->
    <p>As the tenant of this house, I am responsible for ensuring that I will comply with all the terms of this contract. I will submit a copy
    of my identification; either a driver's ,National ID license/passport/visa to enter Tanzania (if not a Tanzanian). </p>
    <br>
    <p class='bold1'>PAYMENT:</p>
    <p>The tenant is required to make the rent payment before the start date of the contract, payment will be made through bank transfer
    (account is listed below). Once the client completes the bank transfer, he/she will present the bank deposit slip to the landlord or his/her
    representative for a receipt from the landlord.</p>
    
    <p>The tenant is required to comply with his/her obligation to pay withholding tax to the Tanzania Revenue Authority, TRA, as required by law. 
    Copies of withholding tax payments should be provided to the landlord. </p>
        <table>
            <tbody>
                  <tr>
                     
                        <td colspan="2">All payments will be made to the following account;
                            <div style="padding-left: 2em">
                                <p><strong>Acc Name </strong> : {{ @$landlord_account->acc_name }} <br />
                                    <strong>Bank</strong> : {{ @$landlord_account->fsp_name }}<br />
                                    <strong>Acc No </strong> : {{ @$landlord_account->acc_no }} <br />
                                    <strong>Swift Code</strong> : {{ @$landlord_account->swift_code }}
                                </p>
                            </div>
                        </td>
                    </tr>
            </tbody>
        </table>


    <br style="page-break-before: always">
    <p class="bold1">In witness whereof</p>

    <p>In confirmation that both parties have agreed and will comply with all of the above-mentioned provisions, both parties hereby sign as follows; </p>


    <p class="bold1">lANDLORD </p>
    NAME : {{ strtoupper(@$landlord->name) }}<BR />
    SIGNATURE :....................................................<BR />
    ADDRESS : {{ strtoupper(@$landlord->address) }}<BR />
    CONTACT : {{ @$landlord->mobile }}<BR />
    TITLE : ....................................................<BR />
    DATE : ....................................................<BR />
    <br />
    <p class="">WITNESS </p>
    NAME : ....................................................<BR />
    SIGNATURE : ....................................................<BR />
    ADDRESS : ....................................................<BR />
    TITLE : ....................................................<BR />
    DATE : ....................................................<BR />
    <br />

    <p class="bold1">TENANT </p>
    NAME : {{ strtoupper(@$applicant->fullName) }}<BR />
    SIGNATURE : ....................................................<BR />
    ADDRESS : {{ strtoupper(@$applicant->address) }}<BR />
    CONTACT : {{ @$applicant->tel_office }}<BR />
    NATIONAL ID : {{ @$applicant->identity_no }}<BR />
    TITLE : ....................................................<BR />
    DATE : ....................................................<BR />
    <br />
    <p class="">WITNESS </p>
    NAME : ....................................................<BR />
    SIGNATURE : ....................................................<BR />
    ADDRESS : ....................................................<BR />
    TITLE : ....................................................<BR />
    DATE : ....................................................<BR />

</body>

</html>
