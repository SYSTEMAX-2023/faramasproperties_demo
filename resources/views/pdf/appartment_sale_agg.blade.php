@php
    $property= App\Models\Property::find($contract->property_id);
    $applicant= App\Models\Tenant::find($contract->tenant_id);
    $pfs = App\Models\PropertyFeature::all();
@endphp

<html>
<head>
    <meta http-equiv=Content-Type content="text/html; charset=windows-1252">
    <meta name=Generator content="Microsoft Word 15 (filtered)">
    <title>Agreement of Lease</title>
    <style>
        table {
            width: 90%;
        }

        .par {
            padding-left: 2em;
        }

        #invoice_view_page td img {
            margin: auto;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        table td,
        table th {
            vertical-align: center;
            text-align: left;
            padding: 0.4em 1em;
        }

        table th {
            text-transform: uppercase;
            font-weight: bold;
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
            font-family: "Helvetica Neue", HelveticaNeue, Helvetica, Arial, sans-serif !important;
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

        .bold1 {
            font-weight: bold;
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

    </style>
</head>
<body lang=EN-US link=blue vlink="#954F72" style='word-wrap:break-word'>
    <div class="text-center bold1" style="border: 4px solid #333; margin: 3em; padding: 10em 2em">
        <h1>RESIDENTIAL SALE AGREEMENT</h1>
        <p class="bold1" style="margin: 3em 0">BETWEEN</p>
        <h2>SYSTEMAX LIMITED</h2>
        <p>and</p>
        <h2 style="text-transform: uppercase; margin: 2em 0">{{$applicant->fullName ?? ''}}</h2>
        <div>
            <p style="margin: 2em 0">FOR THE SALE OF AN UNFINISHED APARTMENT KNOWN AS <span class="uppercase">{{ $property->name}}</span> SITUATED ON THE <span class="uppercase">{{ $property->floor-> name}}</span>
                of <span class="uppercase">{{ $property->structure->name}}</span> of all that development on Plot 119
                commonly known as "PMS Mall" situated along Mwai Kibaki Road- Mikocheni Dar es Salaam.</p>
        </div>
        <h2 style="text-transform: uppercase; margin: 2em 0">{{ Carbon\Carbon::now()->format('F, Y') }}</h2>

    </div>
    <p>THIS AGREEMENT is made this <span class="uppercase"> {{ Carbon\Carbon::parse($contract->start_date)->format('d') }} day of {{ Carbon\Carbon::parse($contract->start_date)->format('F, Y') }}</span></p>

    <p>BETWEEN</p>
    <p><strong>SYSTEMAX LIMITED</strong>, a limited liability company incorporated under the laws of the United Republic of Tanzania, whose address for the purpose of this agreement is of Post Office Box 10848, Dar es Salaam. (Hereinafter called the "VENDOR" which expression shall where the context so admits include and extend to persons deriving title under the Vendor , its successors and assigns) of the one part;</p>
    <p>AND</p>
    <p><span class="uppercase bold1"> {{ $applicant->fullName ?? ''}} </span> a natural person with <span class="uppercase bold1"> {{ $applicant->identity_type->name ?? ''}} </span> No.: <span class="uppercase bold1"> {{ $applicant->identity_no ?? ''}} </span> of<span class="uppercase bold1"> {{ $applicant->address ?? ''}} </span> (Hereinafter called the "PURCHASER" which expression shall where the context so admits include and extend to persons deriving title under the PURCHASER , his successors and assigns) of the other part.</p>
    <h3>WHEREAS</h3>
    <p>The Vendor is the registered owner and Proprietor of the unfinished property known as <span class="uppercase">{{ $property->name}}</span> Situated on the <span class="uppercase">{{ $property->floor-> name}}</span> of <span class="uppercase">{{ $property->structure->name}}</span> of the PMS Complex located on Plot Number 119, Kinondoni Municipality- Dar es Salaam measuring approximately <span class="uppercase">{{ $property->structure->name}} SQM </span> ; further described by the unit plan and floor plan herewith attached and forming part of this agreement, together with all the unexhausted improvements, developments and appurtenances therein contained herein after referred to as " the Property ";</p>
    <p>AND WHEREAS:</p>
    <p>The Vendor is desirous of selling the said unfished Property (shell property) and the Purchaser is desirous and able to purchase the said shell Property from the Vendor at a consideration of <span class="uppercase bold1">{{ number_format($contract->total_amount, 2) }} USD </span> Exclusive of VAT (hereinafter referred to as the " Purchase Price ").</p>
    <p>NOW THIS AGREEMENT WITNESSETH as follows:</p>
    <p>1.0 The Sale:</p>
    <p>That the Vendor hereby sell to the Purchaser and the Purchaser hereby purchase from the Vendor the said shell Property subject to the covenants herein contained and subject to the terms and conditions under which the said shell Property is held by the Vendor prior to this Agreement.</p>
    <h3>2.0 The Consideration:</h3>
    <p>2.1 That in consideration of the Purchase Price of <span class="uppercase bold1">{{ number_format($contract->total_amount, 2) }} USD </span> Exclusive of VAT the Vendor is hereby selling the shell Property to the Purchaser and the Purchaser is hereby purchasing the shell Property from the Vendor subject to the covenants herein contained.</p>
    <p>2.2 The Purchase price does not include the cost of completing the aforesaid shell property as per the specifications in terms of the materials to be used, designs and quality of workmanship demonstrated to the Purchaser during the sight inspection of the said shell property, therefore, will remain as structural frame of shell apartment.</p>
    <p>2.3 The Purchase price indicated herein is the full and final negotiated price between the Vendor and Purchaser and it is hereby agreed to be firm, irreversible and not subject to any fluctuations.</p>
    <p>2.4 The Purchaser shall pay the Purchase Price stipulated herein, to the Vendor in accordance with the provisions of clause 3 herein.</p>
    <h3>3.0 Mode of Payment of Purchase Price:</h3>
    <p>3.1 That the entire purchase price of <span class="uppercase bold1">{{ number_format($contract->total_amount, 2) }} USD </span> exclusive of VAT shall be payable by the Purchaser to the Vendor immediately after signing of this sale agreement. That for avoidance of doubt, the sales price as indicated herein shall be made simultaneously with the signing of this agreement.</p>
    <h2>3.2 Refund upon default in payment</h2>
    <p>3.2.1 In the event this transaction is frustrated by any refund to the Purchaser shall only be refunded the purchase price upon the successful resale of the unit to any other interested Purchaser, less the 10% of the Purchase Price forfeited as administrative charges plus the cost and expenses incurred by the Vendor. Any refund (if any) shall be after a successful resale of the Unit by the Vendor to any interested Purchaser and upon receipt of the sale proceeds in clear funds by the Vendor.</p>
    <p>3.2.2 Any request for a refund as a result of a delay by the Vendor to hand over the shell Property subject of the purchase shall only be effective after the purchaser issuing a 30 days written notice to the Vendor and after such period and if the Vendor has not handed over the shell Property, the Purchaser shall be entitled to claim for a refund and such refund shall be made to the purchaser within a period of not more than 30 days from the date of expiry of the 30 days' notice plus commercial bank dollar account deposit interest rate.</p>
    <p>3.2.3 It is further agreed that any refund as indicated above shall be subject to a further deduction of all the taxes that would have been paid at the time of requesting for the refund. PROVIDED the payment of the taxes or levies occurred prior to the date when the demand by the purchaser is issued to the Vendor.</p>
    <h4>3.3 Bank Account Details</h4>

    <p>All payments towards the purchase price shall be deposited into the Vendor's</p>
    <p>Bank Account whose details are provided below: -</p>
    <p>FOR USD PAYMENTS :</p>

    <div class="par">
        <p>AC NAME: SYSTEMAX LIMITED</p>
        <p>AC NO (USD): 0250303178400</p>
        <p>BANK: CRDB BANK PLC</p>
        <p>BRANCH AND ADDRESS &#65306; MIKOCHENI</p>
        <p>SWIFT CODE: CORUTZTZ</p>
    </div>

    <h3>4.0 TERMS OF PURCHASE</h3>
    <p>4.1 Subject to clause 3, the Vendor shall transfer by way of outright sale, and the</p>
    <p>Purchaser shall acquire and accept the transfer by way of outright purchase of the shell Property in its current condition at the time of purchase.</p>
    <p>4.2 The shell Property is sold and agreed to be transferred subject to the terms and conditions contained in the Certificate of Title (Unit Title) to be processed by the Vendor and issued to the Purchaser.</p>
    <p>4.3 The Purchaser shall pay to the vendor an amount of One Hundred United States Dollars (USD 100) per month as service charge, which shall be levied to cover all expenses relating to management, maintenance, repair and operation of the common areas. The service charge shall be paid at the end of each calendar month from the date of handover of the apartment subject of purchase.</p>
    <p>4.4 The Purchaser shall (in addition to any and all financial obligations owed to the Vendor under this agreement) be solely liable for and shall pay all amounts that may be levied by any competent authority or entities on or with respect to the unit on and after the shell property is handed over to the purchaser.</p>
    <p>4.5 Hand Over of the Property</p>
    <p>4.5.1 The Vendor shall hand over the shell Property to the Purchaser within a period of seven (7) days from the date of receipt of the full purchase price from the Purchase.</p>
    <h3>5.0 PROCESSING OF A CERTIFICATE OF UNIT TITLE</h3>
    <p>5.1 The Vendor has warranted that it is processing the respective Unit Title for the shell Property within which the shell apartment subject of sale is situate and further warrants that the said Certificate of Unit Title shall be acquired within a period of not more than six (6) months from the date of signing this Agreement as well as receipt of the purchase price.</p>
    <h3>6.0. POSSESSION OF THE PROPERTY AND DOCUMENTS OF TITLE PENDING COMPLETION</h3>
    <p>6.1 Upon the Purchaser's payment of the P urchase Price, as stipulated hereinabove, the Vendor undertakes to oversee the process of the issuance of the certificate of Unit Title and thereafter the subsequent transfer of the same to the name of the Purchaser in accordance with the terms of this agreement.</p>
    <p>6.2 The Vendor shall provide Vacant possession for the shell property immediately upon proof of payment of the purchase price as well as the completion structural shell apartment.</p>
    <h2>PARTIES' COVENANTS</h2>
    <h3>7.0 GENERAL COVENANTS</h3>
    <p>7.1 This Agreement constitutes a legal, valid and binding obligation of the parties and is enforceable against each party in accordance with its terms, except as enforceability may be limited by applicable bankruptcy, insolvency, reorganization, moratorium and other similar laws affecting creditors' rights or remedies generally.</p>
    <p>7.2 Nothing in this Agreement shall make the Purchaser liable in respect of anything done or omitted to be done in relation to the shell Property by the Vendor prior to the due transfer of the shell Property to the Purchaser and the Vendor shall indemnify the Purchaser in respect of any liability (which liability shall include, without limitation to all losses, costs, claims, expenses, damages, legal and other professional fees and expenses on a party and party basis) which it may incur as a result of anything so done or omitted to be done.</p>
    <h3>8.0 COVENANTS BY THE VENDOR</h3>
    <p>The Vendor hereby covenants to the Purchaser that:</p>
    <p>8.1 The Vendor has the power to enter into and perform its obligations under this Agreement;</p>
    <p>8.2 Has full authority to sell, transfer and dispose of the land and have the powers of sale derived there from, and that it has a good and subsisting right, title and interest, and has full powers to sell, grant, convey, assign or otherwise dispose the said piece and parcel of land in the manner herein provided;</p>
    <p>8.3 The Vendor shall reasonably endeavor to seek and obtain consents legally required to be obtained in respect of the disposition of the Property, land and/or properties and developments therein contained;</p>
    <p>8.4 The deed of transfer is subject to the consent of the commissioner for lands, however the Vendor shall at its own costs try its best effort to acquire this kind of consent from necessary authorities. If for any reason the consent is not given, the vendor shall hold the shell Property in trust for the Purchaser pending fresh attempts to obtain that consent and if not obtained within a reasonable time, then the agreement shall be frustrated with necessary consequences as provided in clause 19 as well as refund of the already paid purchase price to the Purchaser within a period of not more than 30 days from the date of the notice from the purchaser.</p>
    <p>8.5 The Vendor shall incorporate or appoint a Management Company to manage the project against the service charge agreed between the Vendor and the Management Company. In such event, the Purchaser agrees to abide by any and all rules (including any amendments to the Rules of the Management Company) imposed by the Vendor or its appointed manager with respect to the operation and maintenance of property including without limitation to the payment of the Purchaser's share of the Property Service Charge and other fees and expenses of that may be assessed and payable by the Purchaser with respect to the occupation of the said Property.</p>
    <p>8.6 The entry into and performance of this Agreement and the transactions contemplated hereby, do not conflict with any law or regulation or any official or judicial order to which the Vendor is subject.</p>
    <p>8.7 The entry into and performance of this Agreement does not constitute a breach of any material contractual obligation of the Vendor or require any consent under any agreement or other instrument to which the Vendor is a party or by which they are bound or any judgment, decree or order of any statute, rule or regulation applicable to the Vendor . The transactions provided for in any other material contracts to which the Vendor is a party do not constitute a breach of any of the contractual obligations or provisions of this Agreement;</p>
    <p>8.8 All information that has been made available to the Purchaser or his representatives by the Vendor or any of their representatives in connection with the transaction contemplated herein is complete and correct in all material respects, is not misleading, and does not omit any material fact.</p>
    <p>8.9 Each representation and warranty in clause 8 above shall be a separate representation and warranty and shall be deemed to be material and to have induced the Purchaser to enter into this Agreement. The Vendor acknowledges that the Purchaser has entered into this Agreement relying on these representations and warranties.</p>
    <h3>9.0 COVENANTS BY THE PURCHASER</h3>
    <p>The Purchaser hereby covenants with the Vendor that:</p>
    <p>9.1 He has the power to enter into and perform her obligations under this Agreement;</p>
    <p>9.2 This Agreement constitutes a legal, valid and binding obligation of the parties and is enforceable against each party in accordance with its terms.</p>
    <p>9.3 The transactions contemplated hereby, do not conflict with any law or regulation or any official or judicial order to which the Purchaser is subject;</p>
    <p>9.4 The entry into and performance of this Agreement does not constitute a breach of any material contractual obligation of the Purchaser , or require any consent under any agreement or other instrument to which the Purchaser is a party or by which he is bound or any judgment, decree or order of any statute, rule or regulation applicable to the Purchaser . The transactions provided for in any other material contracts to which the Purchaser is a party do not constitute a breach of any of the contractual obligations or provisions of this Agreement;</p>
    <p>9.5 No litigation, arbitration or administrative proceeding or claim which may by itself or together with any other such proceeding or claim either have a material adverse effect on or materially adversely affect his ability to observe or perform his material obligations under this Agreement and the transactions contemplated thereby, is presently in progress or, to the best of her knowledge and belief after making reasonable enquiries, is pending or threatened against him;</p>
    <p>9.6 The Purchaser has purchased the shell Property for residential use, and free from any encumbrances;</p>
    <p>9.7 All information that has been made available to the Vendor or his representatives by the Purchaser or any of her representatives in connection with the transaction contemplated herein is complete and correct in all material respects, is not misleading, and does not omit any material fact.</p>
    <p>9.8 Each representation and warranty above shall be a separate representation and warranty and shall be deemed to be material and to have induced the Vendor to enter into this Agreement. The Purchaser acknowledges that the Vendor has entered into this Agreement relying on these representations and warranties.</p>
    <h3>10.0 NO ASSIGNMENT OF THIS AGREEMENT</h3>
    <p>This Agreement is personal to the parties and the parties are not obliged to assign, convey or transfer the whole or any part of the Agreement to anyone other than the Parties hereto, without the prior written consent of all the parties hereto.</p>
    <h3>11.0 MISREPRESENTATIONS .</h3>
    <p>Save for the representations and warranties given under clause 8 hereinabove, and what is expressly agreed under this Agreement, the parties acknowledge that no statement or representation, whether oral or written, which may previously have been made to them or any person concerned on their behalf have induced the parties to enter into this Agreement.</p>
    <h3>12.0 COSTS</h3>
    <p>12.1 General costs:</p>
    <p>Each party is responsible for its own professional costs incurred with respect to the preparation and implementation of this Agreement.</p>
    <p>12.2 Specific costs:</p>
    <p>All costs required in the execution of the terms as set forth in this agreement shall be borne by each of the parties in accordance with the Laws of the United Republic of Tanzania. For avoidance of doubt, the Vendor shall be responsible for the Capital Gains Tax for the shell apartment whereas the Purchaser shall be responsible to pay for the stamp duty, as well as registration fees for the Unit Title and the valuation report fees.</p>
    <h3>12.3 Property Tax and Land Rent</h3>
    <p>The Vendor shall be responsible for the payment of the land rent for the apartment subject of sale as well as the property tax. PROVIDED that from the date of hand over of the Shell Property or registration of the Property in Purchaser's names (whichever precedes the other), the Purchaser shall be responsible for the payment of the land rent as well as the property tax.</p>
    <p>12.4 Legal fees:</p>
    <p>That each party shall be responsible for the payment of its lawyer's legal fees with respect to this transaction.</p>
    <h3>13.0 DISPUTE RESOLUTION, GOVERNING LAW AND JURISDICTION</h3>
    <p>13.1 The validity, construction and performance of this Agreement shall be governed by the Laws of the United Republic of Tanzania.</p>
    <p>13.2 This Agreement may be executed in quadruplicate, each of which shall be deemed an original but all of which together shall constitute one and the same Agreement.</p>
    <p>13.3 All disputes, claims or proceedings between the parties relating to this agreement shall first be resolved amicably by the parties within a period of not more than 30 days from the date of such dispute, claim or misunderstanding. Once such matter is not resolved within 30 days, then either party shall have a right to refer the matter to the Court of competent jurisdiction within the United Republic of Tanzania.</p>
    <h3>14.0 FORCE MAJEURE</h3>
    <p>14.1 Neither party shall be in breach of this Agreement if there is any total or partial failure of performance by such parties, duties and obligations under this Agreement occasioned by any act of God, fire, act of government or state, war, civil commotion, insurrection, embargo, terrorists activity preventing any of the parties from or hindering any of the parties' ability to fulfil the obligations hereunder undertaken to be provided.</p>
    <h3>15.0 ILLEGALITY</h3>
    <p>15.1 If any provision or term of this Agreement or any part thereof shall become or be declared illegal, inoperative, invalid or unenforceable for any reason whatsoever including but without limitation by reason of the provisions of any legislation or other provisions having the force of law or by reason of any decision of the Commissioner or any Court or other body or authority having jurisdiction over the parties or this Agreement, such terms or provisions shall be divisible from this Agreement and shall be deemed to be deleted from this Agreement; the parties shall negotiate in good faith to amend and modify the provisions and terms of this Agreement as may be necessary or desirable in the circumstances.</p>
    <h3>16.0 AMENDMENT AND WAIVER</h3>
    <p>16.1 This Agreement shall not be amended, modified, varied or supplemented except in writing and signed by both Parties.</p>
    <p>16.2 No indulgence, extension of time, relaxation, latitude, failure or delay on the part of either party hereto to exercise any right or remedy under this Agreement shall be construed or operate as a waiver thereof nor shall any single or partial exercise of any right or remedy as the case may be. The rights and remedies provided in this Agreement are cumulative and are not exclusive of any rights or remedies provided by law.</p>
    <h3>17.0 NOTICES</h3>
    <p>17.1 Any notice or notification required to be given under this Agreement must be in writing. All notices to be sent by any party to the other shall be sent either by post to the registered address of each party with a copy via email or by way of hand delivery. If such notice is sent by post to the registered address, such service shall be effective from the date of delivery of the notice. The parties further agree that a notice may be served by physically delivering it to the registered address of the other party.</p>
    <p>17.2 The parties further agree that all notices shall be served to the below addresses;</p>
    <h3>Vendor</h3>
    <p>The Managing Director,</p>
    <p>SYSTEMAX Limited,</p>
    <p>Plot 119, Mwai Kibaki Road,</p>
    <p>P.O Box 10848,</p>
    <p>Dar es Salaam</p>
    <p>Email: info@pms.co.tz</p>
    <h3>Purchaser</h3>
    <p class="uppercase bold1"> {{ $applicant->fullName ?? ''}} </p>

    <p class="uppercase bold1"> {{ $applicant->address ?? ''}} </p>
    <p>Mobile : <span class="uppercase bold1"> {{ $applicant->mobile ?? ''}} </span></p>
    <p>Email : <span class="uppercase bold1"> {{ $applicant->email_personal ?? ''}} </span></p>

    <h3>18.0 CONFIDENTIALITY</h3>
    <p>18.1 Both parties to this Agreement hereby undertake to keep all information (whether written, oral, and/or electronic, and/or otherwise) arising from or in connection with this Agreement strictly confidential and to treat such information with the highest standard of care.</p>
    <p>18.2 Neither party may disclose information arising from or in connection with this Agreement to any third party without the prior written consent of the other party.</p>
    <p>18.3 Notwithstanding the above, either party and or any person controlled by it may disclose information which would otherwise be confidential if and to the extent:</p>
    <p>18.3.1 Required by law;</p>
    <p>18.3.2 Disclosed to professional advisers, auditors and bankers of each party;</p>
    <p>18.4 Any party that breaches this confidentiality clause shall indemnify the aggrieved party for any losses and/or damages incurred as a result.</p>
    <h3>19.0 TERMINATION</h3>
    <p>19.1 This agreement may be terminated upon the breach of any fundamental covenant or obligation as stated herein and such instances shall include but are not limited to:-</p>
    <p>19.2 Failure to have the Unit Title registered in favor of the Purchaser.</p>
    <p>19.3 Upon the occurrence of instances of Force Majeure as stipulated herein.</p>
    <p>19.4 Upon execution of all obligations as stipulated in this agreement.</p>
    <p>19.5 Upon the failure by the parties to perform their contractual obligations.</p>
    <p>IN WITNESS WHEREOF , the Undersigned have executed this Agreement as of the day and year first written above.</p>
    <p>


        <table class="table_seal">
            <tr>
                <td colspan="2">
                    <h3>VENDOR</h3>
                </td>
            </tr>
            <tr>
                <td>
                    <p><strong>SEALED </strong>with a<strong> COMMON SEAL</strong> of<br />
                        <p><strong>SYSTEMAX LIMITED</strong><br />
                            <p>in our presence this {{ Carbon\Carbon::now()->format('d') }} day of {{ Carbon\Carbon::now()->format('F, Y') }}</p>
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    <p  style="line-height: 1.5">Full Name : <br />
                        Postal Address: <br />
                        Qualification: </p>
                </td>
                <td style="vertical-align: bottom;"> Signature : </td>
            </tr>
        </table>
        <hr>

        <table class="table_seal">
            <tr>
                <td colspan="2">
                    <h3>PURCHASER</h3>
                </td>
            </tr>
            <tr>
                <td>
                    <p> SIGNED and DELIVERED by the said .................................................................. <br />who is known to me personally/identified to me by .............................................................. <br />The latter being known to me personally, in my presence {{ Carbon\Carbon::now()->format('d') }} day of {{ Carbon\Carbon::now()->format('F, Y') }}</p>
                </td>
                <td></td>
            </tr>
            <tr>
                <td style="line-height: 1.5">

                    <p class="bold1">BEFORE ME:</p>
                    Full Name : .................................................................. <br />
                    Postal Address : ..................................................................<br />
                    Designation : ..................................................................<br />
                <td style="vertical-align: bottom;"> Signature : </td>
            </tr>
        </table>

</body>
</html>
