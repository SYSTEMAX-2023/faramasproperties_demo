@php
    $property = App\Models\Property::find($contract->property_id);
    $applicant = App\Models\Tenant::find($contract->tenant_id);
    $structure = $property->structure;
    $pfs = App\Models\PropertyFeature::all();
    $exchange_rate = App\Models\Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')
        ->pluck('value')
        ->first();
@endphp
<html>

<head>
    <style>
        table {
            width: 90%;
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
            border: 1px solid #14224f3d;
            line-height: 1.5;
        }

        html {
            max-width: 100vw;
            overflow-x: hidden;
        }

        body {
            overflow-x: hidden;
            font-family: "Helvetica Neue", HelveticaNeue, Helvetica, Arial, sans-serif !important;
            color: #242934;
            line-height: 1.5;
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
            font-family: Calibri;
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
            border-color: grey;
        }

        .uppercase {
            text-transform: uppercase;
        }

        table.table_seal,
        table.table_seal td,
        table.table_seal tr {
            border-color: #e5e5e555;
        }

        .table_seal {
            margin: 2em 0;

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

        body,
        td,
        td p,
        p {
            overflow-x: hidden;
            font-family: Calibri;
            color: #242934;
            line-height: 1.5;
            font-size: 1em;
        }
    </style>

    <style type="text/css">
        @page Section1 {
            margin: 0.75in 0.75in 1in 0.75in;
            mso-header-margin: 0.5in;
            mso-header: h1;
            mso-footer-margin: 0.5in;
            mso-footer: f1;
        }

        div.Section1 {
            page: Section1;
        }

        p.headerFooter {
            margin: 0in;
            text-align: left;
        }
    </style>
</head>

<body>
    <div class=Section1>    <table style='margin-left:50in;'>
        <tr style='height:1pt;mso-height-rule:exactly'>
            <td>
                <div style='mso-element:header' id=h1>
                    <p class=headerFooter> </p>
                </div>
                &nbsp;
            </td>

            <td>
                <div style='mso-element:footer' id=f1> 
                    
                    <table>
                        <tr>
                            <td><p class=headerFooter>Lessor Signature ..........................</ </p></td>
                            <td style="float: right; text-align:right"><p class="">Lessee Signature ..........................</ </p></td>
                        </tr>
                    </table>
                </div>
                &nbsp;
            </td>
        </tr>
    </table>
    <h4 class="text-center" style="margin: 3em 0;">THE REGISTRATION OF DOCUMENTS ORDINANCE (CAP 117)</h4>
    <h1 class="text-center" style="margin: 5em 0;">LEASE AGREEMENT</h1>
    <h3 class="text-center" style="margin: 3em 0;">BETWEEN</h3>
    <h2 class="text-center" style="margin: 3em 0;">ASHA BADI NKYA</h2>
    <h3 class="text-center" style="margin: 1em 0;">AND</h3>
    <h1 class="text-center" style="margin: 3em 0;">{{ $applicant->fullName ?? '' }}</h1>
    <h3 class="text-center" style="margin: 1em 0;">Suite No. {{ $property->name }}</h3>
    <h3 class="text-center" style="margin: 0.1em 0;">NYUKI HOUSE</h3>
    <p class="text-center bold1" style="font-weight:bold margin: 3em 0;">PLOT 200 BLOCK E<br />
        TEGETA KIBAONI<br />
        DAR ES SALAAM
    </p>
    <br style="page-break-before: always">




        <p class="level-00" style="">This Lease Agreement is made this
            <STRong>{{ Carbon\Carbon::now()->format('d') }} day of {{ Carbon\Carbon::now()->format('F, Y') }}</STRong>
            by and between
        </p>
        <p class="level-01" style="">1. ASHA BADI NKYA of P.O.BOX 34370 DAR ES SALAAM (herein after referred to as
            "the Lessor"):</p>
        <p class="level-01" style="">AND</p>
        <p class="level-01" style="">2. <strong>{{ $applicant->fullName ?? '' }}</strong> of
            {{ $applicant->address ?? '' }} (herein after referred to as "the Lessee")</p>
        <p class="level-00" style="">WHEREAS:</p>
        <p class="level-01" style="">A. The Lessor is the legal and beneficial owner of the parcel of land
            together
            with buildings and improvements thereon situated on Plot Number 200 BLOCK E,TEGETA KIBAONI, Dar es Salaam
            commonly known as NYUKI HOUSE (herein after referred to as the "Building")</p>
        <p class="level-01" style="">B. The Lessor has agreed to make available for lease a portion of the
            Building
            Suite {{ $property->name }} measuring approximately {{ $property->area }} sq.mt. and located on the
            {{ $property->floor->name }} (herein after referred to as the "Premises")</p>
        <p class="level-01" style="">C. The Lessor desires to lease the Premises to Lessee, and Lessee desires to
            lease the Premises from Lessor for the term, at the rental and upon the covenants, conditions and provisions
            herein set forth.</p>

        <p class="level-00" style="">THEREFORE, in consideration of the mutual promises herein, contained and
            other
            good and valuable considerations, it is agreed:</p>

        <table>
            <tr class='bold1'>
                <td colspan="1">1.</td>
                <td colspan="3"> Term </td>
            </tr>
            <tr>
                <td colspan="1"></td>
                <td colspan="1">1.1.</td>
                <td colspan="2"> The Lessor represents and warrants that it has good title to the Premises and has
                    the
                    right and full power to lease to the Lessee the Premises in the manner set out in this Lease. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">1.2.</td>
                <td colspan="2"> The Lessor hereby leases the Premises to the Lessee, and the Lessee hereby leases
                    the
                    Premises from Lessor, for a period of <span class="uppercase bold1"
                        style="font-weight:bold">{{ $contract->months * $contract->terms }} MONTH(S) </span> beginning and
                    including <span class="uppercase bold1"
                        style="font-weight:bold">{{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}
                    </span> and ending <span class="uppercase bold1"
                        style="font-weight:bold">{{ Carbon\Carbon::parse($contract->end_date)->format('d F Y') }}
                    </span>
                </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">1.3.</td>
                <td colspan="2"> The Lessee may renew the Lease for a further term. The Lessee shall exercise such
                    renewal option, by giving written notice to the Lessor not less than sixty (60) days prior to the
                    expiration of the Term herein created. The renewal term shall be at mutually agreed rentals but
                    otherwise upon the same covenants, conditions and provisions as provided in this Lease.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">2.</td>
                <td colspan="3"> Rental </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">2.1.</td>
                <td colspan="2"> The Lessee shall pay the Lessor during the Term rent of
                    {{ $contract->contract_currency }} <span class="uppercase bold1"
                        style="font-weight:bold">{{ number_format(($contract->contract_currency == 'USD' ? $contract->term_amount : $contract->term_amount_tzs) / $contract->months, 2) }}
                    </span> per month payable <span class="uppercase bold1"
                        style="font-weight:bold">{{ number_format($contract->months, 2) }} </span> months in advance
                    totaling <span class="uppercase bold1"
                        style="font-weight:bold">{{ number_format($contract->contract_currency == 'USD' ? $contract->term_amount : $contract->term_amount_tzs, 2) }}
                    </span> exclusive of
                    VAT. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">2.2.</td>
                <td colspan="2"> The rental payment amount for any partial calendar months included in the lease term
                    shall be prorated on a daily basis.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">3.</td>
                <td colspan="3"> Service Charge: </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">3.1.</td>
                <td colspan="2"> In addition to the rent, a service charges payable {{ $contract->months }} months in advance will be
                    levied to cover all outgoings, operational costs and over heads relating to the building. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">3.2.</td>
                <td colspan="2"> The service charge will be based on the initial assessment of the approximately
                    {{ $contract->contract_currency }}
                    <span class="uppercase bold1" style="font-weight:bold">
                        {{ number_format($contract->contract_currency == 'USD' ? $contract->monthly_service_charge  : $contract->monthly_service_charge_tzs, 2) }}
                    </span> per month payable ({{ $contract->months }}
                    Months) in advance totaling <span class="uppercase bold1" style="font-weight:bold">
                        {{ number_format($contract->contract_currency == 'USD' ? $contract->monthly_service_charge*$contract->months : $contract->monthly_service_charge_tzs*$contract->months, 2) }}</span>
                    exclusive of VAT.
                </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">3.3.</td>
                <td colspan="2"> Apportionment of the actual costs incurred will be done every 6 months. An
                    apportionment schedule showing the total apportionment for each unit will be provided and any
                    difference between the initial payments and the actuals either credited or debited to individual
                    accounts. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">3.4.</td>
                <td colspan="2"> The Service charge will be subject to adjustment either up or down at the end of
                    each
                    accounting year following an annual assessment of the building's actual outgoings.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">4.</td>
                <td colspan="3"> Value Added Tax </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">4.1.</td>
                <td colspan="2"> In addition to the above rental and service charges, the Lessee will be liable to
                    pay
                    all Value Added Taxes and other taxes levied from time to time in law in respect of any amounts
                    payable
                    by the Lessee except Withholding Tax which is borne by the Lessor.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">5.</td>
                <td colspan="3"> Security Deposit </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">5.1.</td>
                <td colspan="2"> To maintain a deposit of <span class="uppercase bold1"
                        style="font-weight:bold">{{ $contract->contract_currency }}
                        {{ number_format($contract->contract_currency == 'USD' ? $contract->security_deposit : $contract->security_deposit_tzs, 2) }}</span>
                    equivalent to one month's rent,
                    service charge with the Lessor which deposit shall be refundable at the end of the term hereby
                    created,
                    subject to deductions for all charges for repairs and redecoration of the Premises. The deposit
                    shall
                    act as security for the due performance of the tenancy and the Lessor shall be entitled to apply the
                    same to remedy any default of the Lessee hereunder. </td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">6.</td>
                <td colspan="3"> Withholding Tax </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">6.1.</td>
                <td colspan="2"> The Lessee shall deduct from the Rent payable the requisite withholding tax in
                    respect
                    of the Premises, remit the said sum to the Commissioner of Income Tax and provide the Lessor with a
                    receipt and requisite payment schedule from the Commissioner of Income Tax as proof of payment
                    within
                    14 days of paying the Rent to the Lessor.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">7.</td>
                <td colspan="3"> Permitted User </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">7.1.</td>
                <td colspan="2"> The Lessee shall use the Leases Premises as Office space. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">7.2.</td>
                <td colspan="2"> Notwithstanding the forgoing, the Lessee shall not use the Premises for the
                    purposes
                    of storing, manufacturing or selling any explosives, flammables or other inherently dangerous
                    substance, chemical.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">8.</td>
                <td colspan="3"> Quiet Possession </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">8.1.</td>
                <td colspan="2"> The Lessor covenants and warrants so long as the Lessee pays rent and performs and
                    observes the covenant the conditions contained or implied in the Lease, that the Lessee shall have
                    exclusive, quiet, peaceable and undisturbed and uninterrupted possession of the Premises during the
                    term of this Lease, without any interruption from or by the Lessor or any person rightfully,
                    claiming
                    from or under him. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">8.2.</td>
                <td colspan="2"> The Lessor shall upon issuing a reasonable notice to lessee have the right to enter
                    upon the Premises at reasonable hours to inspect the same, provided Lessor shall not thereby
                    unreasonably interfere with Lessees business on the Premises.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">9.</td>
                <td colspan="3"> Parking </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">9.1.</td>
                <td colspan="2"> The Lessee will be allocated <span class="bold1" style="font-weight:bold">
                        {{ $contract->parking_spaces ?: 2 }} onsite parking bays </span> for the duration of the Term
                </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">9.2.</td>
                <td colspan="2"> The Lessor reserves the right to designate parking areas within the Building or in
                    reasonable proximity thereto.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">10.</td>
                <td colspan="3"> Signs </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">10.1.</td>
                <td colspan="2"> Following the Lessor's consent which shall not be unreasonably withheld, the Lessee
                    shall have the right to place on the Premises, at locations selected by Lessee which are permitted
                    by
                    applicable zoning ordinances and private restrictions, any signs displaying the name and logo of the
                    Lessee. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">10.2.</td>
                <td colspan="2"> The Lessor may refuse consent to any proposed signage that is in the Lessor's
                    reasonable opinion too large, deceptive, unattractive or otherwise inconsistent with or
                    inappropriate
                    to the Premises or use of any other Lessee.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">11.</td>
                <td colspan="3"> Utilities </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">11.1.</td>
                <td colspan="2"> The Lessee hereby agrees to apply to the relevant authorities and/or supplier,
                    services relating to its business and all other services to be supplied and metered separately to
                    the
                    Premises and to pay all application, turning on and all other incidental charges in relation thereto
                    including any tax now or in future imposed in respect of such charges during the entire Term. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">11.2.</td>
                <td colspan="2"> The Lessee hereby agrees to pay all charges including any tax now or in future
                    imposed
                    in respect of water and electricity and any other services supplied and metered separately to the
                    Premises and to pay all necessary installation, hire and all other incidental charges for any
                    equipment
                    or appliances supplied to the Premises by the relevant authorities or service provider. In the event
                    of
                    such water, electricity and any other services are not being metered separately to the Premises
                    during
                    the Term including the Fitting-out Period, to pay to the Lessor a proportionate part of the cost
                    thereof including any tax, such costs shall be calculated by the Lessor and notified to the Lessee
                    by a
                    statement in writing, such statement shall be conclusive as to the amount thereof. The Lessee shall
                    pay
                    such costs to the Lessor within seven (7) days of receipt of such statement.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">12.</td>
                <td colspan="3"> Repairs </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">12.1.</td>
                <td colspan="2"> During the Lease term, the Lessee shall keep the Premises clean and tidy and in
                    good
                    repair save from damage arising from reasonable wear and tear. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">12.2.</td>
                <td colspan="2"> During the Lease term, the Lessor shall keep the roof, main walls of the Building ,
                    the drains and plumbing, septic tanks and supply and the pipes carrying the same to the Building,
                    the
                    exterior of the Building and including the perimeter fence or wall, gates main walls and roof of any
                    buildings, gutter, down-pipes and drains and the plumbing and electrical wiring within the structure
                    of
                    the Building and the Premises in good and tenantable condition before handing over the Premises to
                    the
                    Lessee and at all times during the Term subject to normal wear and tear. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">12.3.</td>
                <td colspan="2"> The Lessee shall permit the Lessor or its agent, at all reasonable times during the
                    Term with or without workmen with notice to enter upon and examine the condition of the Building or
                    the
                    Premises and in case the Premises shall be found to be defective or out of repair to leave notice in
                    writing at the Premises of such defects or maintenance of which the Lessee is liable under the
                    provisions of this lease requiring the Lessee to make good the same in a proper manner to the
                    satisfaction of the Lessor within the space of 1 (one) calendar month next after service to the
                    Lessee
                    of every notice. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">12.4.</td>
                <td colspan="2"> The Lessee shall at the expiry date of the Lease, yield up the Lease Premises in
                    such
                    repair and condition as at the start of the Lease, fair wear and tear accepted. For the avoidance of
                    doubt the Lessee shall paint the Premises in two coat paint only if the Premises is damaged by acts
                    which are not a result of normal wear and tear. </td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">13.</td>
                <td colspan="3"> Alterations and Improvements </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">13.1</td>
                <td colspan="2">The Lessee, shall at Lessee's expenses, have the right, following the Lessor's
                    consent
                    (which consent shall not to be unreasonably withheld or delayed), to remodel, redecorate, and make
                    internal improvements and replacements of any part of the Premises from time to time as the Lessee
                    may
                    deem desirable, provided the same are made in workmanlike manner and utilizing good quality
                    materials.
                </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">13.2</td>
                <td colspan="2">The Lessee shall have the right to place and install personal property, trade
                    fixtures,
                    equipment and other temporary installations in and upon the Premises, and fasten the same to the
                    premises. All personal property, equipment, machinery, trade fixtures and temporary installations,
                    whether acquired by the Lessee at that commencement of the Lease term or placed or installed on the
                    Premises by the Lessee thereafter, shall remain the Lessee's property free and clear of any claim by
                    Lessor. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">13.3.</td>
                <td colspan="2">The Lessee shall have the right to remove the same at any time during the term of
                    this
                    Lease provided that all damage to the Premises caused by such removal shall be repaired by the
                    Lessee
                    at Lessee's expense. The Lessee shall provide a copy of the final floor plan for their space to the
                    Lessor for his approval prior to commencing works.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">14.</td>
                <td colspan="3"> Sublease and Assignment </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">14.1.</td>
                <td colspan="2">The Lessee shall have the right with the Lessor's consent, to assign this Lease to a
                    corporation with which the Lessee may merge or consolidate, to any subsidiary or Lessee to any
                    corporation under common control with the Lessee, or to a purchaser of substantially all of Lessee's
                    assets.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">15.</td>
                <td colspan="3"> Property Taxes </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">15.1.</td>
                <td colspan="2">The Lessor shall pay, all general real estate taxes and instalments of special
                    assessments becoming due during the Lease term on the Premises and Building, and all personal
                    property
                    taxes with respect to the Lessor's personal property, if any, on the Premises. The Lessee shall be
                    responsible for paying all personal property taxes with respect to Lessees personal property at the
                    Premises. The Lessor shall promptly pay to the concerned authorities all property rates, taxes and
                    dues
                    pertaining to the property or any similar tax replacing it or pertaining a similar fiscal function.
                </td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">16.</td>
                <td colspan="3"> Insurance </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">16.1.</td>
                <td colspan="2">The Lessor shall insure at all times during the term of the lease and keep insured
                    the
                    Premises (but not the Lessees fixtures and fittings) against loss or damage by fire, lightning,
                    earthquake, flood and such other risks as the Lessor may from time to time in his absolute
                    discretion
                    shall insure against, and shall maintain fire and extended coverage insurance on the Building and
                    the
                    Premises in such amounts as Lessor shall deem appropriate, and shall provide the Lessee with proof
                    of
                    such insurance. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">16.2</td>
                <td colspan="2">The Lessee shall be responsible for insuring all of its personal property, including
                    removable trade fixtures, located in the Premises. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">16.3</td>
                <td colspan="2">The Lessor shall not be liable for any injury to the Lessee, invitee servants or
                    visitors of any kind and wherever on the Premises, including tradesman caused by diligent working of
                    any machinery in the Premises. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">16.4</td>
                <td colspan="2">If the Premises or any other part of the Building is damaged by fire or other event
                    resulting from any act or negligence of Lessee or any of Lessee's agents, employees or invitees,
                    rent
                    shall not be diminished or abated while such damages are under repair, and the Lessee shall be
                    responsible for the costs of repair not covered by insurance. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">16.5</td>
                <td colspan="2">If Premises or any part thereof or any appurtenance thereto is so damaged or
                    destroyed
                    by fire, structural defects or any insurable risk so that the same cannot be used for the Lessee's
                    purposes, then the Lessee shall have the right within ninety (90) days following damage to the
                    Premises, to elect by written notice to the Lessor to terminate the Lease as of the date of such
                    damage. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">16.6</td>
                <td colspan="2">In the event of minor damage to any part of the Premises, and if such damage does
                    not
                    render the Premises unfit for the Lessee's purposes, the Lessor shall promptly repair such damage at
                    the cost of the Lessor. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">16.7</td>
                <td colspan="2">In making the repairs called for in this clause, the Lessor shall not be liable for
                    any
                    delays resulting from strikes, governmental restrictions, inability to obtain necessary materials or
                    labor or other matters which are beyond the reasonable control of the Lessor. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">16.8</td>
                <td colspan="2">The Lessee shall be relieved from paying rent and other charges during any portion
                    of
                    the Lease term that the Premises are inoperable or unfit for occupancy, or use, in whole or in part,
                    for the Lessee's purposes. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">16.9</td>
                <td colspan="2">Rentals and other charges paid in advance for any such periods shall be credited on
                    the
                    next ensuing payments, if any, but if no further payments are to be made, any such advance payments
                    shall be refunded to Lessee. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">16.10</td>
                <td colspan="2">The provisions of this clause extended not only to the matters aforesaid, but also
                    to
                    any occurrence which is beyond the Lessee's reasonable control and which renders the Premises, or
                    any
                    appurtenance thereto, inoperable or unfit for occupancy or use, in whole or in part, for the
                    Lessee's
                    purposes. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">16.11</td>
                <td colspan="2">Any notice to terminate this lease by either the Lessor or the Lessee under this
                    clause
                    shall be without prejudice to the rights of either party for breach of any of the covenants in the
                    lease.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">17.</td>
                <td colspan="3"> Legal Documents: </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">17.1</td>
                <td colspan="2">The Lessee shall provide copies of the following documents for the Lessor's records
                    </p>
                    <p class="level-03" style="">i. Certificate of Incorporation</p>
                    <p class="level-03" style="">ii. BRELA Registration Extract</p>
                    <p class="level-03" style="">iii. TIN & VAT Certificate.</p>
                    <p class="level-03" style="">iv. Valid Business License</p>
                    <p class="level-03" style="">v. For lease signatory: -</p>
                    <p class="level-03" style="">i. Two passport size photos</p>
                    <p class="level-03" style="">ii. Identification documents (passport/NIDA)</p>
                </td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">18.</td>
                <td colspan="3"> Termination </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">18.1.</td>
                <td colspan="2">Either party to this agreement shall be entitled upon giving the other party Two
                    (02)
                    calendar months' notice in writing of his intention to do so terminate the said term and shall until
                    the time of such termination perform and observe all the covenants and agreement herein contained.
                    Immediately after expiration of the said notice this present lease and everything here contained
                    shall
                    cease and be void without prejudice to any claim either party may have against the other, in respect
                    of
                    any antecedent breach of any covenant or condition herein contained. The allocation of rent paid
                    will
                    be calculated on a proportional basis up to the date on which the said notice expires and the Lessor
                    shall refund to the Lessee any rent paid in advance covering any period after the date of the expiry
                    of
                    the said notice. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">18.2.</td>
                <td colspan="2">The Lessee may opt to pay two months' rent in lieu of notice and also pay the agency
                    re-letting fees equivalent to one month's rent. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">18.3.</td>
                <td colspan="2">Termination of this lease shall not affect any other right or remedy that either
                    party
                    may have in relation to any earlier breach of this lease.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">19.</td>
                <td colspan="3"> Default Interest. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">19.1</td>
                <td colspan="2">If there is Default with respect to any of the Lessor's covenants, warranties or
                    representations under this Lease, and if the default continues more than fifteen (15) days after
                    notice
                    in writing from the Lessee to Lessor specifying the default, the Lessee may, at its option and
                    without
                    affecting any other remedy hereunder, cure such default and deduct the cost thereof from the next
                    accruing instalment or instalments of rent payable hereunder until the Lessee shall have been fully
                    reimbursed for such expenditure, together with interest thereon at a rate equal to prevailing
                    Interbank
                    lending rate. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">19.2.</td>
                <td colspan="2">If this Lease terminates prior to Lessee's receiving full reimbursement, Lessor
                    shall
                    pay the unreimbursed balance plus accrued interest to Lessee on demand</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">20.</td>
                <td colspan="3"> Yielding up at the end of the Term </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">20.1. </td>
                <td colspan="2">At the end or sooner determination of the Term hereby created:-</p>
                    <p class="level-03" style="">a) To surrender to the Lessor all keys giving access to all
                        parts
                        of the Premises irrespective of whether or not the same have been supplied by the Lessor;</p>
                    <p class="level-03" style="">b) Quietly to yield up the Premises and the Lessor's fittings
                        and
                        fixtures the reasonable satisfaction of the Lessor (after removal of all tenant's fittings which
                        during the Term and with the Premises repaired and cleaned in accordance with the Lessee's
                        covenants contained in this Agreement).</p>
                    <p class="level-03" style="">c) Without prejudice to the generality of the foregoing
                        provisions, to reinstate all air-conditioning installations, sprinkler system and other
                        electrical
                        and electronic installations therein to its original condition to the reasonable satisfaction of
                        the Lessor, such reinstatement work and all other reinstatement works as required under this
                        Agreement shall be carried out at the Lessee's costs and expense by a contractor appointed by
                        the
                        Lessee and approved by the Lessor.</p>
                    <p class="level-03" style="">d) To redecorate the Premises to the reasonable satisfaction of
                        the Lessor, with two coats of good quality oil paint or emulsion paint and with wall paper for
                        those part normally wall papered and other appropriate treatment of all internal parts of the
                        Premises including the ceiling and floor in a good workmanlike manner using suitable and
                        appropriate materials as the Lessor may reasonably and properly require if the destruction is
                        not
                        from normal wear and tear of the building.</p>
                    <p class="level-03" style="">e) At any time upon the written request of the Lessor, to
                        remove
                        any signs, names, advertisements or notices erected upon or affixed to, within or outside the
                        Premises or the exterior walls of the Building and to make good any damage or disfigurement
                        caused
                        by reason of such erection, affixing and/or removal thereof </p>
                </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">20.2. </td>
                <td colspan="2">If the Lessee shall be in breach of Clause 20.1(d) the Lessor may reinstate the
                    Premises in accordance with the provisions contained herein at the Lessee's cost and expense and
                    such
                    costs and expense thereby incurred together with Rent and Service Charge which the Lessor shall be
                    entitled to claim and such amount shall be paid by the Lessee within seven (7) days of demand from
                    the
                    Lessor, and in this connection, a certificate from the Lessor as to the amount of cost and expenses
                    incurred shall be conclusive and binding on the Lessee. The rights of the Lessor contained herein
                    shall
                    be without prejudice to any other rights or remedies which the Lessor may be entitled to. Provided
                    Always that nothing herein contained shall mean that it is obligatory on the Lessor to reinstate the
                    Premises as aforesaid. </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">20.3 </td>
                <td colspan="2">For the avoidance of doubt rent will be payable until the final handover date when
                    all
                    the repair works and paintings have been finished.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">21.</td>
                <td colspan="3"> Notice </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">21.1</td>
                <td colspan="2">Any notice required or permitted under this Lease shall be deemed sufficiently given
                    or
                    served if sent by delivered certificate mail, return receipt requested, or by email, provided that
                    the
                    sender had received receipt indicating proper transmission and that a hard copy of such notice or
                    communication is forthwith sent by prepaid post, to the relevant party at his or its address for
                    services set out in clause 21.2 below or at such other address for service as that party may have
                    notified the other parties in accordance with this clause</p>
                    <p class="level-03" style="">The addresses referred to in clause:-</p>
                    <p class="level-03" style="">In case of a notice given to the Lessor: </p>
                    <p class="level-03" style="">The Managing Agent:-</p>
                    <p class="level-03" style="">SHINAR LIMITED</p>
                    <p class="level-03" style="">P.O. Box 105069, Dar es Salaam, Tanzania </p>
                    <p class="level-03" style="">Email: shinar@shinar.co.tz</p>
                    <p class="level-03" style="">Mobile: 0783 944 114</p>
                    <br />
                    <p class="level-03" style="">In case of a notice given to the Lessee,</p>
                    <p class="level-03" style=""> {{ $applicant->fullName ?? '' }}</p>
                    <p class="level-03" style=""> {{ $applicant->address ?? '' }}</p>
                    <p class="level-03" style="">Dar es Salaam, Tanzania </p>
                    <p class="level-03" style="">Contact Person Name:
                        {{ $applicant->ref_2_name ?? $applicant->fullName }}</p>
                    <p class="level-03" style="">Email: {{ $applicant->ref_2_email ?? $applicant->email }}</p>
                    <p class="level-03" style="">Mob: {{ $applicant->ref_2_mobile ?? $applicant->mobile }} </p>
                </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">21.2.</td>
                <td colspan="2">The Lessor and Lessee shall have the right from time to time to change the addresses
                    given under the paragraph by written notice thereof to the other party.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">22.</td>
                <td colspan="3"> Condemnation </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">22.1.</td>
                <td colspan="2">If any legally, constituted authority condemns the Building or such part thereof
                    which
                    shall make the Premises unsuitable for Leasing, this Lease shall cease when the public authority
                    takes
                    possession, and Lessor and Lessee shall account for rental as of that date. Such termination shall
                    be
                    without prejudice to the rights of either party to recover compensation from the condemning
                    authority
                    for any loss or damage caused by the condemnation. Neither party shall have any rights in or to any
                    award made to the other by the condemning authority.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">23.</td>
                <td colspan="3"> Registration and enforcement of Lease </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">23.1.</td>
                <td colspan="2">Stamp duty payable to the revenue authority on the lease agreement will be paid by
                    the
                    Lessee.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">24.</td>
                <td colspan="3"> Headings </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">24.1.</td>
                <td colspan="2">The Headings used in this Lease are for convenience for the parties only and shall
                    not
                    be considered in interpreting the meaning of any provision of this Lease.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">25.</td>
                <td colspan="3"> Successors </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">25.1.</td>
                <td colspan="2">The provisions of the Lease shall extend to and be binding upon the Lessor and the
                    Lessee and their respective legal representatives, successors and assigns.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">26.</td>
                <td colspan="3"> Consent </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">26.1.</td>
                <td colspan="2">The Lessor shall not unreasonably withhold or delay its consent with respect to any
                    matter for which the Lessor's consent is required or desirable under this Lease.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">27.</td>
                <td colspan="3"> Compliance with Law </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">27.1.</td>
                <td colspan="2">The Lessee shall comply with all laws, orders, ordinances and other public
                    requirements
                    now or hereafter pertaining to the Lessee's use of the Premises(Including but not limited to
                    Withholding Taxes against amounts payable to the Lessor as shall be determined by the relevant
                    revenue
                    and other authorities). The Lessor shall comply with all laws, orders, ordinances and other public
                    requirements now or hereafter affecting the Premises.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">28.</td>
                <td colspan="3"> Final Agreement </td>
            </tr>
            <tr>
                <td colspan="1">
                </td>
                <td colspan="1">28.1.</td>
                <td colspan="2">The Agreement terminates and supersedes all prior understanding or agreements on the
                    subject matter hereof. This agreement may be modified only by a further writing that is duly
                    executed
                    by both parties.</td>
            </tr>
            <tr class='bold1'>
                <td colspan="1">29.</td>
                <td colspan="3"> Governing Law </td>
            </tr>
            <tr>
                <td colspan="1"></td>
                <td colspan="1">29.1.</td>
                <td colspan="2">This Lease shall be governed by and construed in accordance with the laws of the
                    United
                    Republic of Tanzania.</td>
            </tr>
        </table>
    </div>
    <br style="page-break-before: always">

    <p><strong>IN WITNESS HEREOF</strong> the Lessor and Lessee have hereto signed this deed on the day, month, year and
        the manner as hereinafter appearing.</p>


    <table class="table_seal">
        <tr>
            <td colspan="2">
                <h3>SIGNED by the said LESSOR</h3>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <strong>ASHA BADI NKYA</strong>
                    <br />
                <p>This {{ Carbon\Carbon::now()->format('d') }} day of
                    {{ Carbon\Carbon::now()->format('F, Y') }}</p>
            </td>
            <td>
                } <br /> }
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <strong>Witness: <br />
                    </strong>
                </p>
                <p>Full Name : <br />
                </p>
                <p>Postal Address: <br />
                </p>
                <p>Signature: </p>
            </td>
            <td style="vertical-align: bottom;">
                <p>--------------------------------------------------------- <br /></p>
                <p>--------------------------------------------------------- <br /></p>
                <p>--------------------------------------------------------- <br /></p>
            </td>
        </tr>
    </table>

    <table class="table_seal">
        <tr>
            <td colspan="2">
                <h3>SIGNED and SEALED by the said LESSEE</h3>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <p>---------------------------------------------------------<br />
                <p class="uppercase bold1" style="font-weight:bold"> {{ $applicant->fullName ?? '' }}<br />
                <p>This {{ Carbon\Carbon::now()->format('d') }} day of
                    {{ Carbon\Carbon::now()->format('F, Y') }}</p>
            </td>
        </tr>

        <tr>
            <td>
                <p>
                    <strong>
                        <br />
                    </strong>
                </p>
                <p>
                    <strong>By : <br />
                    </strong>
                </p>
                <p>Full Name : <br />
                </p>
                <p>Position : <br />
                </p>
                <p>Signature: </p>
            </td>
            <td style="vertical-align: bottom;">
                <p>--------------------------------------------------------- </p>
                <p>--------------------------------------------------------- </p>
                <p>--------------------------------------------------------- </p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <strong>
                        <br />
                    </strong>
                </p>
                <p>
                    <strong>Witness: <br />
                    </strong>
                </p>
                <p>Full Name : <br />
                </p>
                <p>Postal Address: <br />
                </p>
                <p>Signature: </p>
            </td>
            <td style="vertical-align: bottom;">
                <p>--------------------------------------------------------- <br />
                <p>--------------------------------------------------------- <br />
                <p>--------------------------------------------------------- <br />
            </td>
        </tr>
    </table>
    </div>
</body>

</html>
