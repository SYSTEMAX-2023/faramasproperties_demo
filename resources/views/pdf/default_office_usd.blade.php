@php
$property = App\Models\Property::find($contract->property_id);
$structure = $property->structure;
$applicant = App\Models\Tenant::find($contract->tenant_id);
$pfs = App\Models\PropertyFeature::all();
 $landlord = App\Models\Landlord::find($structure->landlord_id);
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
        THIS AGREEMENT IS MADE THIS
        <strong>
            {{ Carbon\Carbon::parse($contract->start_date)->format('d') }}
        </strong> DAY OF <strong>
            {{ Carbon\Carbon::parse($contract->start_date)->format('F Y') }}
        </strong>
    </p>
    <h3 class="text-center" style="margin: 3em 0;">BETWEEN</h3>
    <h2 class="text-center" style="margin: 3em 0 0;">{{ @$landlord->name }}</h2>
    <p class="text-center" style="margin: 1em 0 3em;"> by liability incorporated under the laws operating in Tanzania of
        <strong>{{ @$landlord->address }}</strong> (Hereinafter referred to as a "LESSOR") of the first part;
    </p>
    <h3 class="text-center" style="margin: 1em 0;">AND</h3>
    <h2 class="text-center" style="margin: 3em 0 0;">{{ $applicant->fullName ?? '' }}</h2>
    <p class="text-center" style="margin: 1em 0 3em;"> <strong>
            {{ $applicant->address }}
        </strong> limited by liability incorporated under the laws operating in Tanzania, of Dar es Salaam (Hereinafter
        referred to as "LESSEE")
    </p>

    <p class="" style="margin: 1em 0;">
        Which expression shall where the context so admit include his successors and assigns of the second part.
    </p>

    <h3 class="text-center" style="margin: 0.1em 0;">{{ $structure->name }}</h3>
    <p class="text-center bold1" style="font-weight:bold margin: 3em 0 10em;">{{ $structure->location }}</p>

    <br style="page-break-before: always">
    <p style=""> <strong>WHEREAS</strong>: <br> The Lessor has represented to the Lessee that he is the lawful
        owner of all that premises comprised of a build-up area of office/warehouse, totaling
        <strong>{{ $property->area }},</strong> square meters situated on plot no. <strong>{{ $structure->name }},
            {{ $structure->location }}</strong>.
    </p>

    <table>
        <tr class='bold1 header'>
            <td colspan="1">1. </td>
            <td colspan="3"> NOW THEREFORE THIS AGREEMENT WITNESSETH as follows</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">1.1.</td>
            <td colspan="2">The Lessor hereby demises unto the Lessee the warehouse totaling
                <strong>{{ $property->area }}</strong> square meters together with the right of access, situated on plot
                no. <strong>{{ $structure->name }}, {{ $structure->location }}</strong>(hereinafter referred to as
                "the office/warehouse space") upon the terms and conditions hereinafter appearing;
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">1.2.</td>
            <td colspan="2">This lease shall be for a period of
                <strong>{{ $contract->months * $contract->terms }}</strong> calendar months commencing on the date of
                execution of this subject to renewal or extension as shall be agreed between parties. From
                <strong>{{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}</strong> ending
                <strong>{{ Carbon\Carbon::parse($contract->end_date)->format('d F Y') }}</strong>.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">1.3.</td>
            <td colspan="2">The rent for the premises shall be
                <strong>{{ number_format($contract->term_amount / $contract->months, 2) }}</strong> US Dollars per
                month, total of <strong>{{ number_format($contract->term_amount * $contract->terms, 2) }}</strong> US
                Dollars for <strong>{{ $contract->terms * $contract->months }}</strong> months of the contract term.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">1.4.</td>
            <td colspan="2">1.3. The lessee shall withhold and pay to Tanzania Revenue Authority the statutory
                withholding tax on rent and submit to the Lessor the receipts thereof.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">1.5.</td>
            <td colspan="2">The rent shall become payable immediately upon execution of this lease and the same to be
                paid through a bank deposit on bank particulars as shall be provided by the Lessor.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">1.6.</td>
            <td colspan="2">The Lessor shall handover the demised premises to the Lessee immediately upon execution
                of this lease agreement.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">1.7.</td>
            <td colspan="2">At Any such time not later than six weeks before this lease expires, the Lessee may serve
                a notice to the Lessor signifying its intention to renew its lease term at the time of expiry of this
                lease if it so wishes under terms to be agreed by both parties. If the parties fail to agree on the new
                terms, then the Lessee shall deliver up the vacant possessions to the Lessor."
            </td>
        </tr>
        <tr class='bold1 header'>
            <td colspan="1">2. </td>
            <td colspan="3">THE LESEE CONVENANTS WITH THE LESSOR as follows;</td>
        </tr>

        <tr>
            <td colspan="1"></td>
            <td colspan="1">2.1.</td>
            <td colspan="2">To use the demised space for commercial purposes.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">2.2.</td>
            <td colspan="2">To pay the total of three (3) months' rent exclusive of VAT, as aforementioned,
                payable to lessor on signing of this agreement. This amount is in account of two months grace period
                granted previously in section 1.3.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">2.3.</td>
            <td colspan="2">To pay all water, telephone, lighting charges, sanitary and any other charges whatsoever
                which are now or may hereafter be assessed or any part thereof for the Lessor or Lessee in respect
                thereof.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">2.4.</td>
            <td colspan="2">To permit the Lessor or his agent at all reasonable times and with prior notice during
                the said term of tenancy with or without workmen or other to enter upon and examine the condition of
                demised premises and in the case of the same being found to be defective or out of repair to leave
                notice in writing on the demised plot of such defects of repair to leave notice in writing on the
                demised plot of such defects or maintenance for which the Lessee is liable requiring the Lessee to make
                good the same within one calendar month after every such notice shall have been left as aforesaid.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">2.5.</td>
            <td colspan="2">Not to do or permit or suffer to be done upon the demised office/warehouse space,
                anything which may be a nuisance or annoyance to, or in any way interfere with the quite enjoyment and
                comfort of the neighbors.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">2.6.</td>
            <td colspan="2">To peacefully yield up the demised space at the expiry of the term hereby created or its
                sooner determination in good and tenantable repair and condition in accordance with the covenants herein
                contained save only for the cause of fair wear and tear, accidental fire and tempest.</td>
        </tr>
        <tr class='bold1 header'>
            <td colspan="1">3.</td>
            <td colspan="3">THE LESSOR COVENANTS WITH THE LESSEE as follows;</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">3.1.</td>
            <td colspan="2"> To permit the Lessee performing and observing the covenants and conditions hereby
                contained or implied on his part to be performed and observed peacefully and quietly to possess and
                enjoy the demised office space during the created without any interruption form or by the Lessor.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">3.2.</td>
            <td colspan="2">To submit copies of withholding tax and stamp duty receipt to lessee.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">3.3.</td>
            <td colspan="2"> To maintain the same rent payable to him without increases for the period of two (2)
                years.</td>
        </tr>
        <tr class='bold1 header'>
            <td colspan="1">4.</td>
            <td colspan="3">THE LESSOR AND LESSEE MUTUALLY AGREE AND DECLARE as follows;</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">4.1.</td>
            <td colspan="2">That if the Lessee shall be desirous of taking a new lease of the demised
                office/warehouse space after expiration of the term hereby created, the Lessee shall deliver to the
                Lessor notice in writing of not less than six (6) weeks before expiration of terms hereby created.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">4.2.</td>
            <td colspan="2">That after the expiry of the six weeks aforesaid, if there shall be a subsisting breach
                of the lessee's obligation under this present lease the Lessor may at the cost of the Lessee grant to
                the Lessee a new lease of the demised office space for a further term to commence after the expiration
                of the hereby crated on the terms and conditions and such rent as may be then mutually agreed between
                Lessor and Lessee.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">4.3.</td>
            <td colspan="2">That if the Lessee has no intention of renewing the lease, the lessee shall deliver to
                the Lessor in writing not less than three months a notice of such intention PROVIDED THAT, the Lessee
                may at any time but only upon giving three months notice in writing or paying three months rent in lieu
                thereof terminate the lease.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">4.4.</td>
            <td colspan="2">That all disputes arising out or relating to the performance of this lease which cannot
                be resolved amicably, shall be resolved in accordance with the provisions of the Laws of Tanzania.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">4.5.</td>
            <td colspan="2">That notwithstanding anything to the contrary herein contained, the provisions of this
                lease may (subject to the provisions of any law for the time being in force) be modified by any exchange
                letters between the parties hereto and shall, after any exchange of such letters, read and constructed.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">4.6.</td>
            <td colspan="2">That any notice required to be served by the parties hereto shall be sufficiently served
                on the Lessee if left addressed to him and sent by dispatch or by registered post and be sufficiently
                serviced on Lessor.</td>
        </tr>

    </table>
    <br style="page-break-before: always">

    <p><strong>IN WITNESS HEREOF</strong> the Lessor and Lessee have hereto signed this deed on the day, month, year and
        the manner as hereinafter appearing.</p>


    <table class="seal">
        <tr>
            <td colspan="3">
                SEALED, SIGNED and DELIVERED on behalf of]
            </td>
        </tr>
        <tr>
            <td class="bold1">(LESSOR) by </td>
            <td>]</td>
            <td></td>
        </tr>
        <tr>
            <td>................................................</td>
            <td>]</td>
            <td></td>
        </tr>
        <tr>
            <td>Who is known to me / identified to me by </td>
            <td>]</td>
            <td></td>
        </tr>
        <tr>
            <td> ............................................. </td>
            <td>]</td>
            <td class="text-center"> .......................................... </td>
        </tr>
        <tr>
            <td> This ....... day of ..................................</td>
            <td>]</td>
            <td class="text-center"> LESSOR/ SEAL </td>
        </tr>
        <tr>
            <td> Name ...................................... </td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td> Signature ..................................... </td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td> Address ........................................ </td>
            <td></td>
            <td></td>
        </tr>
    </table>
    <br><br><br>
    <table class="seal" style="">
        <tr>
            <td colspan="3">
                SEALED, SIGNED and DELIVERED on behalf of]
            </td>
        </tr>
        <tr>
            <td class="bold1">(LESSEE) by </td>
            <td>]</td>
            <td></td>
        </tr>
        <tr>
            <td>..........................................................</td>
            <td>]</td>
            <td></td>
        </tr>
        <tr>
            <td>Who is known to me / identified to me by </td>
            <td>]</td>
            <td></td>
        </tr>
        <tr>
            <td> ....................................................... </td>
            <td>]</td>
            <td class="text-center"> .................................................. </td>
        </tr>
        <tr>
            <td> This ...... day of .........................................</td>
            <td>]</td>
            <td class="text-center"> LESSEE/ SEAL </td>
        </tr>
        <tr>
            <td> Name ................................................. </td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td> Signature ............................................. </td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td> Address ............................................... </td>
            <td></td>
            <td></td>
        </tr>
    </table>

</body>

</html>
