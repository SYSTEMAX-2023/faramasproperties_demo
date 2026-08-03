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



    <p class="text-center" style="margin: 3em 0;">
        This lease agreement is dated
        <strong>
            {{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}
        </strong>
    </p>
    <h3 class="text-center" style="margin: 3em 0;">between</h3>
     <h2 class="text-center" style="margin: 3em 0 0;">{{ @$landlord->name }}</h2>
    <p class="text-center" style="margin: 1em 0 3em;"> of <strong>{{ @$landlord->address }}</strong> (Who shall be known as the landlord)</p>
    <h3 class="text-center" style="margin: 1em 0;">and</h3>
    <h1 class="text-center" style="margin: 3em 0 0;">{{ $applicant->fullName ?? '' }}</h1>
    <p class="text-center" style="margin: 1em 0 3em;"> of
        <strong>
            {{ $applicant->address }}
        </strong>
        (Who shall be known as the tenant)
    </p>

    <h3 class="text-center" style="margin: 0.1em 0;">{{ $structure->name }}</h3>
    <p class="text-center bold1" style="font-weight:bold margin: 3em 0 10em;">{{ $structure->location }}</p>

    <br style="page-break-before: always">
    <p style=""> <strong>WHEREAS</strong>,  the lessor is the legal owner of the commercial building and premises situated at Plot No. 
    <strong>{{ $structure->name }}, {{ $structure->location }},</strong>. The lessor has voluntarily agreed to lease the office space within the said 
    building in accordance with the terms and conditions of this agreement. And the lessee has voluntarily agreed to lease the office space within the
    said building in accordance with the terms and conditions of this agreement.</p>

    <table>
        <tr class='bold1 header'>
            <td colspan="1">1: </td>
            <td colspan="3"> This agreement stipulates the following terms:  </td>
        </tr>
       
       
       @if($properties->count() > 1)
    <tr>
        <td colspan="1"></td>
        <td colspan="1">I.</td>
        <td colspan="2">
            The tenant will rent the following office spaces located within the relevant building, 
            which is the legal property of the landlord:
            <ul>
                @foreach($properties as $property)
                    <li>
                        Office No. <strong>{{ $property->name }}</strong>
                    </li>
                @endforeach
            </ul>
        </td>
    </tr>
    <tr>
        <td colspan="1"></td>
        <td colspan="1">II.</td>
        <td colspan="2">
            The rented office spaces have the following sizes:
            <ul>
                @foreach($properties as $property)
                    <li>
                        <strong>{{ $property->area }}</strong> square meters (Office No. {{ $property->name }})
                    </li>
                @endforeach
            </ul>
        </td>
    </tr>
@else
    @php $property = $properties->first(); @endphp
    <tr>
        <td colspan="1"></td>
        <td colspan="1">I.</td>
        <td colspan="2">
            The tenant will rent office space at <strong>{{ $property->name }}</strong>, 
            located within the relevant building which is the legal property of the landlord.
        </td>
    </tr>
    <tr>
        <td colspan="1"></td>
        <td colspan="1">II.</td>
        <td colspan="2">
            <strong>{{ $property->area }}</strong> square meters in size.
        </td>
    </tr>
@endif



           


          
        <tr>
            <td colspan="1"></td>
            <td colspan="1">III.</td>
            <td colspan="2">The landlord will not allow the following types of businesses in the relevant area;
                <ol type="a">
                    <li>Any type of alcohol business</li>
                    <li>Any type of Gambling business</li>
                    <!--<li>Biashara ya saluni</li>-->
                    <!--<li>Shughuli za mgahawa wa chakula </li>-->
                    <li>Activities related to cinema theaters</li>
                    <li>Business related to music venues</li>
                </ol>
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">IV.</td>
            <td colspan="2">The office will be used for commercial purposes only. The tenant's activity is officially known as
             <strong> {{ $applicant->employer_name }}</strong> and the tenant is not permitted to change the said activity or carry 
             out activities other than those specified within the term of this agreement.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">V.</td>
            <td colspan="2">The tenant is not permitted to conduct religious or political activities in the rented space or the premises of the landlord's building.
            </td>
        </tr>

         <tr>
            <td colspan="1"></td>
            <td colspan="1">VI.</td>
            <td colspan="2">
                  <p>The tenant will hand over to the landlord the amount of TSH
                    <strong>{{ number_format(@$contract->security_deposit_tzs, 2) }}</strong> as a guarantee for any damage that may occur to the premises
                    during the rental period. </p>
                    
                <p>If any damage occurs inside the rented office space, repairs will be made and the security deposit account will be used to make payments,
                and copies of payments will be kept. </p>
                
                <p>Once the contract period ends, the tenant and the landlord will conduct a rental inspection, if any damage has occurred the tenant will
                provide the amount for repairs from the security deposit, and the remaining amount will be returned to the tenant. </p>
                
                <p>If the tenant has not caused any damage to the property, the amount mentioned above will be returned to the tenant. </p>
                
                <p>The tenant must give notice of vacating two months before the end of the contract, so that the inspection can be carried out early
                without inconvenience to both parties.</p>
            </td>
        </tr>

        <tr class='bold1 header'>
            <td colspan="1">2: </td>
            <td colspan="3">Premises Rent and Payment</td>
        </tr>

        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">I. The rent for the office mentioned above is only TSH 
                <strong>{{ number_format(($contract->term_amount_tzs) / $contract->months, 2) }}</strong>
                per month, which is equivalent to TSH
                <strong>{{ number_format((($contract->term_amount_tzs) / $contract->months) * 12, 2) }}</strong>
                per year (12 months).
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">II.</td>
            <td colspan="2">The tax mentioned above is inclusive of withholding tax.
            </td>
        </tr>
         <tr>
            <td colspan="1"></td>
            <td colspan="1">III.</td>
            <td colspan="2">The rent agreement will be paid every <strong> {{ $contract->months }} months </strong>
                 per year from  <strong>{{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}</strong> to
                <strong>{{ Carbon\Carbon::parse($contract->end_date)->format('d F Y') }}</strong>.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">IV.</td>
            <td colspan="2">The tenant is required to pay TSH
                <strong>{{ number_format($contract->term_amount_tzs, 2) }}</strong> before moving into the premises.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">V.</td>
            <td colspan="2">The tenant will submit his contract to TRA and undergo a tax assessment, pay the contract
            tax to the relevant authority and submit a copy of the relevant payment to the landlord.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">VI.</td>
            <td colspan="2">The tenant will pay the rent before the tenancy starts.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">VII.</td>
            <td colspan="2"> <p>The tenant will pay a service charge of TSH 
                    <strong>{{ number_format(@$contract->monthly_service_charge_tzs, 2) }}</strong> per month. </p>

            </td>
        </tr>
         <tr>
            <td colspan="1"></td>
            <td colspan="1">VIII.</td>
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
        <tr class='bold1 header'>
            <td colspan="1">3: </td>
            <td colspan="3">Contract Period and Duration;</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">The planning agreement will last for {{ $contract->months * $contract->terms }} months ( {{ $contract->years }} year).
            </td>
        </tr>
        <!--<tr>-->
        <!--    <td colspan="1"></td>-->
        <!--    <td colspan="1">II.</td>-->
        <!--    <td colspan="2">Mkataba wa kupanga utalipwa kwa kila baada ya <strong>miezi {{ $contract->months }}</strong>-->
        <!--        kwa mwaka kuanzia tarehe <strong>{{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}</strong> hadi tarehe-->
        <!--        <strong>{{ Carbon\Carbon::parse($contract->end_date)->format('d F Y') }}</strong>.-->
        <!--    </td>-->
        <!--</tr>-->
        <!--<tr>-->
        <!--    <td colspan="1"></td>-->
        <!--    <td colspan="1">III.</td>-->
        <!--    <td colspan="2">Mpangaji analazimika kulipa TSH-->
        <!--        <strong>{{ number_format($contract->term_amount_tzs, 2) }}</strong> kabla ya kuhamia kwenye pango..-->
        <!--    </td>-->
        <!--</tr>-->
        <tr>
            <td colspan="1"></td>
            <td colspan="1">II.</td>
            <td colspan="2">The tenant may extend the term of the contract by giving three (3) months' notice before the end of the original contract;
            the new contract agreement may change the price and terms when it is resubmitted..
            </td>
        </tr>

        <tr class='bold1 header'>
            <td colspan="1">4: </td>
            <td colspan="3">Tenant in this contract</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">The tenant will pay for the costs of electricity, water, security and garbage collection at the location he has arranged.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">II.</td>
            <td colspan="2">The tenant will maintain and preserve the area he has planned for the entire period of the contract.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">III.</td>
            <td colspan="2">It is not permitted to rent, sell or give to anyone the relevant part of the rented space without obtaining 
            the landlord's written consent.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">IV.</td>
            <td colspan="2">The tenant is not allowed to make any construction changes to the rented space, or make any modifications
            without obtaining the landlord's written consent.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">V.</td>
            <td colspan="2">The tenant is responsible for taking care of the property and equipment he has found. </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">VI.</td>
            <td colspan="2">The tenant is obliged to return the rented space to the landlord immediately after the end of this contract in good 
            condition and without damage.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">VII.</td>
            <td colspan="2">The tenant is not allowed to do any act that will cause inconvenience to his fellow tenants in the building or neighbors.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">VIII.</td>
            <td colspan="2">The tenant will be responsible for using this house for the business activity specified above, and nothing else.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">IX.</td>
            <td colspan="2">The tenant will be required to submit a copy of their ID and business license. A copy of the passport used to enter Tanzania 
            will be required if the tenant is not a Tanzanian.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">X.</td>
            <td colspan="2">The tenant of this house is responsible for ensuring that he or she complies with all the terms of this contract.</td>
        </tr>

        <tr class='bold1 header'>
            <td colspan="1">5: </td>
            <td colspan="3">The landlord in this contract;</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">Neither harass nor disturb the tenant throughout the term of the office rental agreement, when the tenant fulfills the terms 
            of this agreement properly.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">II.</td>
            <td colspan="2">The landlord He will be forced to assert his contractual rights when the tenant has violated the terms of this contract.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">III.</td>
            <td colspan="2">The landlord is responsible for paying property and building taxes in accordance with tax payment laws.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">IV.</td>
            <td colspan="2">The landlord is allowed to enter the office rented by the tenant for inspection or to make adjustments after informing the tenant.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">V.</td>
            <td colspan="2">The landlord will not be responsible for protecting the tenant's property and equipment in this contract.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">VI.</td>
            <td colspan="2">The landlord will inspect the relevant office area every six (6) months of this contract.</td>
        </tr>

        <tr class='bold1 header'>
            <td colspan="1">6: </td>
            <td colspan="3">Solution</td>
        </tr>

        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">f any dispute arises in connection with this agreement that cannot be resolved amicably outside of court, 
            then the laws of the United Republic of Tanzania shall apply to resolve the dispute.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">II.</td>
            <td colspan="2">If the tenant violates the terms of this agreement, the landlord will take action to terminate this agreement. </td>
        </tr>


    </table>
    <br style="page-break-before: always">
    <p class="header">In witness whereof</p>

    <p>In confirmation that both parties have agreed and will comply with all of the above-mentioned provisions, both parties hereby sign as follows;</p>


    <p class="header">lANDLORD </p>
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

    <p class="header">TENANT </p>
    NAME : {{ strtoupper(@$applicant->fullName) }}<BR />
    SIGNATURE : ....................................................<BR />
    ADDRESS : {{ strtoupper(@$applicant->address) }}<BR />
    CONTACT : {{ @$applicant->tel_office }}<BR />
    NATIONAL ID : {{ @$applicant->identity_no }}<BR />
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
