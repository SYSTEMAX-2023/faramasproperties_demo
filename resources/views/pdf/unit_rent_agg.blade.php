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

        #invoice_view_page td img {
            margin: auto;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        table td, table th {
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
        .uppercase{
            text-transform: uppercase;
        }

    </style>
</head>
<body lang=EN-US link=blue vlink="#954F72" style='word-wrap:break-word'>
    <div class="text-center bold1" style="border: 4px solid #333; margin: 3em; padding: 10em 2em">
        <h1>COMMERCIAL LEASE AGREEMENT</h3>
            <p class="not-bold">(Consisting of the SCHEDULE and General Condition of the lease)</p>
            <p class="bold1" style="margin: 3em 0">made and entered into by and between</p>
            <div>
                <p style="text-transform: uppercase; margin: 2em 0">{{$applicant->fullName ?? ''}}</p>
                <p>(hereinafter called "the LESSEE") of the first part.</p>
                <p>and</p>
                <p>SYSTEMAX LIMITED (Registration No. 91535)</p>
                <p>(hereinafter called "the LESSOR") of the second part.</p>
                <p style="margin: 2em 0">The LESSOR hereby lets to the LESSEE who hereby hires the premises known as <span class="uppercase">{{ $property->name}}</span>
                    on the <span class="uppercase">{{ $property->floor-> name}}</span> of <span class="uppercase">{{ $property->structure->name}}</span>  of all that development on Plot 119 commonly known as " PMS Mall situated along Mwai Kibaki Road- Mikocheni Dar es Salaam.</p>
                <p>This lease agreement has been entered into this day of <span class="uppercase">  {{ Carbon\Carbon::parse($contract->start_date)->format('Y-m-d') }}</span>  </p>
            </div>
    </div>

    <h3>1.0 INTERPRETATION AND PRELIMINARY</h3>
    <p>Unless such meaning is inconsistent with the context the following terms shall throughout this agreement have the meanings respectively ascribed to them. namely: </p>
    <p>1.1 "the SCHEDULE" shall mean the SCHEDULE to this Agreement. </p>
    <p>1.2 "the PREMISES" shall mean the PREMISES as demarcated on the plan marked Annexure A.</p>
    <p>1.3 "the BUILDING" shall mean the building situated on Plot No.119 Mwai Kibaki Road Msasani Area Dar es Salaam – Tanzania.</p>
    <p>1.4 "the LAND" shall mean the immovable property situated on Plot No.119 Mwai Kibaki Road Msasani Area Dar es Salaam – Tanzania.</p>
    <p>1.5 "the LESSEE"S PRO RATA PORTION" shall mean the percentage stated in section 5 of the SCHEDULE and calculated as the proportion which the RENTABLE AREA OF THE PREMISES bears to the RENTABLE AREA OF THE BUILDING.</p>
    <p>1.6 "the RENTABLE AREA OF THE PREMISES" shall mean the rentable area of the PREMISES stated in section 5 of the SCHEDULE.</p>
    <p>1.7 "INVITEES" shall mean the directors. employees. agents. customers. clients. invitees. contractors. suppliers. consultants. visitors. licensees. tenants and/ or sub-tenants of the LESSEE or the LESSOR. as the case may be.</p>
    <p>1.8 "ASSOCIATED PERSON" means in relation to any entity. a person who (by reference to all the relevant circumstances) performs services for or on behalf of that entity in any capacity and including. without limitation. employees. agents. subsidiaries. representatives and subcontractors.</p>
    <h3>
        2.0 LEASE
    </h3>
    <p>The Lessor lets the premises to the Lessee which hires the premises subject to and the terms and conditions set out in this agreement.</p>
    <h3>3.0 COMMENCEMENT AND DURATION OF LEASE</h3>

    <p>3.1This Agreement shall commence on the commencement date and shall continue for the agreed period until the Expiration Date of the lease unless the agreement is renewed by both parties in writing.</p>
    <p>3.2This agreement shall be for a period of  <span class="uppercase bold1">{{ $contract->months*$contract->terms }} MONTH(S) </span> unless the same is earlier terminated by either party prior to its expiry.</p>
    <p>3.3Any occupation by the LESSEE after the expiration of this lease without the consent of the LESSOR shall be construed to be a monthly tenancy at the last monthly rent payable in terms hereof. plus escalation at the rate as applied in the previous lease period and shall otherwise be on the terms and conditions herein specified. as far as may be applicable.</p>
    <p>3.4The parties agree that the LESSEE shall ensure that the business commences on the date of commencement as stated herein and failure to commence business shall be a breach of the terms of this contract and that the Lessor shall have the right to terminate this agreement.</p>
    <p>3.5The parties herein agree that in event of failure by the LESSEE to commence business on the date stated herein being the rent commencement date. the LESSOR shall have the right to terminate the lease subject to a fourteen (14) days notice.</p>
    <h3>
        4.0 RENT AND OTHER PAYMENTS
    </h3>
    <p>4.1The monthly rent payable in terms of this lease is an amount of <span class="uppercase bold1">{{ number_format($contract->term_amount/$contract->months, 2) }} USD </span> exclusive of VAT and that such amount shall be payable in advance for each quarter period of the lease.
        The rent shall be paid subject to the deduction of withholding tax. directly to the bank account of the Lessor as shall be indicated on the formal invoice to be submitted to the Lessee.</p>
    <p>4.2The withholding tax chargeable on the rent shall be an amount equivalent to <b>.0 % </b>of the total rent payable and for the service charge. the withholding tax shall be at the rate of <b>5%.</b>
    </p>
    <p>4.3The rent for the premises shall be chargeable either on the commencement date or then opening date for the business whichever comes earlier.</p>
    <p>4.4The Lessee shall ensure that prior to being handed over the shop and commencement of the fit-out period. to pay a security deposit equivalent to<b> 3 months</b> rent and service charge. That for purposes of clarity. the amount to be paid shall be <span class="uppercase bold1">{{ number_format($contract->term_amount/$contract->months*3 + $contract->monthly_service_charge*3, 2) }} USD </span> as the security deposit for the period of the lease. This amount shall be refundable at the expiry of the lease after the deduction of all expenses for repairs and renovation of the leased premises except for the usual normal wear and tear.</p>
    <p>4.5That in addition to the rent payment. the Lessee shall be required to pay for the Electricity charges for lighting in advance alongside the rent for the leased premises. The Air Condition electricity charge shall be payable at the end of every month after the invoice is provided by the Lessor.</p>
    <p>4.6The parties herein agree that the Unit Price for electricity is .0 0 TZS inclusive of VAT. maintenance fee. generator service charge as well as transformer service charge.</p>
    <p>4.7The lessee will be refunded the security deposit upon the expiry of the lease or if the same is earlier terminated and the leased premises are found not to have any need for repairs. </p>
    <p>4.8The parties herein agree that there will be an annual rent increase for the leased premises at a negotiable rate of <b>3% </b>per year from the date of signing this agreement. </p>
    <div style="color:red">
        <h3>
            5.0 COMMON AREAS. OPERATING AND SERVICE CHARGE
        </h3>
        <p>5.1For the purposes of this clause 5:</p>
        <p>5.1.1Operating and service costs shall mean the reasonable costs (for which the lease is not otherwise liable in terms of this agreement) incurred by the lessor in connection with the management. maintenance. repair and operation of the common areas including but not limited to. the costs of:</p>
        <p>5.1.1.1 Cleaning the shopping Centre and the property.</p>
        <p>5.1.1.2 Providing security in respect of the shopping center and the property.</p>
        <p>5.1.1.3 Maintaining and escalators if any.</p>
        <p>5.1.1.4 Providing electricity. water and other necessary services to the common areas.</p>
        <p>5.1.1.5 Servicing. repairing and maintain the air condition and the air condition installations.</p>
        <p>5.1.1.6 Insurance premiums.</p>
        <p>5.1.1.7 Costs for towel and other toilet services and the cost of maintaining indoor and outdoor plants.</p>
        <p>5.1.1.8 Repairs. maintenance contracts and general maintenance of whatever kind.</p>
        <p>5.1.1.9 Redecorating and painting.</p>
        <p>5.1.1..0 Servicing. repairing and maintaining the fire extinguishing equipment and more particularly the sprinkler system</p>
        <p>5.1.1.11 Maintaining the car park.</p>
        <p>5.2 The lessee"s contribution shall mean the amount stipulated in item 16 of the schedule. it being agreed that this amount shall in the first year of the lease be capped at....% of the rental and shall escalate annually at a rate of....% of the preceding year"s contribution or the lessee"s pro-rata share of the actual increase in operating costs whichever is lower.</p>
        <p>5.3The lessee shall be obliged to contribute towards the operating costs incurred during the period of this agreement. including any renewal thereof. by way of monthly payments to the lessor in the amount of the lessee"s contribution payable in advance together with and in addition to the rental payable in terms of clause 4 hereof.</p>
    </div>
    <h3>6.0 USE OF THE LEASED PREMISES</h3>
    <p>6.1The LESSEE shall not use the leased PREMISES for any purpose other than for................................... Any change of business or use of the leased premises shall be subject to the prior written consent of the Lessor. </p>
    <p>6.2The lessee shall be obliged to have the premises complete. stocked and open for business on the commencement date.</p>
    <p>6.3The LESSEE shall not allow or cause to be allowed any obstruction or interference to the use by others of the common area. which is attributable directly or indirectly to the manner in which the LESSEE makes use of the leased PREMISES. </p>
    <h3>
        7.0 SUBLETTING. TRANSFER OF OWNERSHIP. CESSION AND ASSIGNMENT</h3>
    <p>
        7.1The LESSEE shall not cede or assign or mortgage or pledge any of its rights under this lease or any part hereof. nor sublet the leased PREMISES or any part thereof. nor allow any person. firm. partnership. close corporation. company or any other entity to occupy or possess the PREMISES or any part thereof on any condition whatsoever or for any reason whatsoever. without the LESSOR"s written consent which consent shall not unreasonably be withheld.</p>
    <h3>
        8.0 ADVERTISING AND SIGNS
    </h3>
    <p>8.1The LESSEE shall not be entitled to affix. paint. erect. install or display any advertising or other signs (including neon signs) on the windows. doors. exterior or roof of the leased PREMISES or the building. or anywhere else on the building/land. other than already affixed to the building on the commencement date. without the LESSOR"s prior written consent. which consent shall not be unreasonably withheld or delayed.</p>
    <h3>
        9.0 INSURANCE
    </h3>
    <p>9.1The LESSOR shall insure the building for the replacement value thereof against all standard risks relating to the building. The insurance policy shall cover risks including but not limited to fire. environmental hazards and related risks. The Parties however agree that the Lessee shall at all times keep in place an insurance cover for all its fixtures and fittings within the leased premise.</p>
    <p>9.2The LESSEE shall not do or omit or keep in or on the leased PREMISES anything or allow anything to be done or kept in or on the leased PREMISES which in terms of any fire insurance policy held from time to time by the LESSOR in respect of the building and/or the leased PREMISES may not be done or kept therein. or which may render any policy/ies void or voidable and the LESSEE shall comply in all respects with the terms of any such policy/ies provided that if any premium payable in respect of any such policy/ies is increased. </p>
    <h3>
        10.0 FIXTURES AND FITTINGS
    </h3>
    <p>10.1The LESSEE shall be entitled from time to time to erect in the leased PREMISES. with the written consent of the LESSOR. which consent may not be unreasonably withheld or delayed. such fixtures and fittings (excluding air-conditioning units) as may be required or necessary for the carrying on of the LESSEE"s business. </p>
    <p>10.2 The LESSEE shall be required to provide to the Lessor a full list of all the fixtures and fitting being installed on the leased premises.</p>
    <h3>
        11.0 MAINTENANCE OF THE LEASED PREMISES
    </h3>
    <p>11.1The LESSEE shall:</p>
    <p>11.1.1at its own cost keep and maintain in good order and condition the leased PREMISES. without derogating from the generality hereof. shall include all fixtures and fittings. appurtances. appliances. doors. door handles. locks. keys. entrances and windows and glass as well as any dedicated air conditioning units (on the basis set out in this clause) in or serving the interior of the leased PREMISES and on termination of this lease shall deliver the leased PREMISES to the LESSOR in the same good order and condition as existed at the commencement date. </p>
    <p>11.1.2be responsible for the cleaning of the leased premises. which shall include but not be restricted to. the removal of all refuse from the leased premises to a place in the building designated by the LESSOR.</p>
    <p>11.1.3repair at its cost any damage caused to the leased premises by forcible entry or otherwise;</p>
    <p>
        11.1.4in the event of the LESSEE failing or refusing to maintain or repair the leased PREMISES or part thereof as provided for in terms of this clause and remaining in default for a period of <b>7 (seven) days</b> after dispatch by the LESSOR of a written notice calling on the LESSEE to rectify such default. then without prejudice to any other rights and remedies which the LESSOR may have in law or in terms of this agreement the LESSOR shall be entitled to effect the necessary maintenance or repairs and to claim the reasonable costs so incurred from the LESSEE;
    </p>
    <p>11.1.5ensure that the exterior of its shop fronts or perimeter glass. whichever is applicable. to the full height thereof. including the glass. the interior of the PREMISES and the signs are cleaned and keep the leased PREMISES and all its contents in a clean. orderly and sanitary condition;</p>
    <p>11.1.6not erect aerials on the roof or exterior walls of the leased PREMISES without in each instance the LESSOR"s prior written consent which consent may not be unreasonably withheld or delayed. Any aerial so installed without such written consent may be removed by the LESSOR after reasonable notice. other than DSTV or similar devices;</p>
    <p>11.1.7the LESSEE shall not be responsible to maintain. repair and or replace any structural aspect of the PREMISES. nor shall the LESSEE be responsible to maintain the exterior facade and walls of the PREMISES.</p>
    <h3>
        12.0 LESSOR"S ACCESS TO THE LEASED PREMISES
    </h3>
    <p>12.1The LESSOR shall be entitled:</p>
    <p>at any time within business hours during the currency of this lease. due and reasonable notice having been given subject to the strict security controls of the LESSEE. to effect any such repairs. alterations. improvements and/or additions to the leased PREMISES and/or the building as are required by any competent authority or which the LESSOR may in its discretion decide to carry out (including any maintenance or repair which the LESSOR effects in terms of clause 15 above) and for any such purpose to erect scaffolding. boarding and/or other building equipment in. at. near or in front of the leased PREMISES. and also such devices as may be required by law or which the ARCHITECT may certify to be reasonably necessary for the protection of any person against injury arising out of the building operations. in such manner as may be reasonably necessary for the purpose of any of the works aforesaid. The LESSOR shall further be entitled by itself. its contractors and sub-contractors. its architect. its quantity surveyor. its engineer and all artisans and other workmen engaged on the works. to such rights to the leased PREMISES as may reasonably be necessary for the purpose aforesaid. </p>
    <p>12.2To inspect the leased PREMISES for any purpose whatsoever within business hours with due regard and subject to the LESSEE's security requirements -and reasonable notice being given prior to access.</p>
    <h3>
        13.0 RELOCATION AND RE-DEVELOPMENT
    </h3>
    <p>13.1 In case the LESSOR opts to use the leased premises for another purpose prior to the LESEE commencing business. the LESSOR shall have the right to relocate the LESEE to new premises at no costs on the LESSOR provided that the LESSEE shall be given a rent free period to conduct fit out on the new premises And shall be the same as that which was granted to the LESSEE at the time of start of the Lease. </p>
    <p>13.1In the event of the LESSOR wishing to relocate the LESSEE for redevelopment of the building/complex/centre. or for such other use for the leased premises then:</p>
    <p>
        13.1.1the LESSOR shall give the LESSEE <b>Two (2) months" notice</b> in writing of the intention to relocate the LESSEE if the relocation is to happen after the LESEE has commenced business;
    </p>
    <p>13.1.2the LESSEE will have the option to cancel this Agreement within 2 (two) months of receipt of notice if the proposed PREMISES are considered unsuitable or inferior to the existing PREMISES and shall vacate the PREMISES after the expiry of the two (2) months from the date of the notice.</p>
    <h3>
        14.0 RE-LETTING OR SALE OF THE LEASED PREMISES
    </h3>
    <p>The LESSOR shall have the right during the <b>last 1 (one) month</b> prior to the termination of this lease to exhibit on the leased PREMISES such notices as it may deem desirable for the purpose of letting or otherwise dealing with the leased PREMISES and the LESSEE shall. during this period. or during the period the building may be for sale. afford to the LESSOR or its authorized representatives. agents or any prospective LESSEE the right to inspect the leased PREMISES having due regard to and always subject to the LESSEE's security provisions and provided reasonable notice has been given to the LESSEE.</p>
    <h3>
        15.0 CHANGE OF OWNERSHIP. RENOVATION AND REBUILDING
    </h3>
    <p>15.1Should the LESSOR at any time during the currency of this lease dispose of or sell the property of which the leased premises form part or any part thereof. or should any of the holders of the shares in the LESSOR sell such of those shares with the result that the purchaser/s thereof acquire/s control of the LESSOR. then notwithstanding anything to the contrary elsewhere contained or implied herein; it is specifically agreed that in any of the foregoing circumstances. the LESSEE shall be bound by the LESSOR . and that this lease shall continue in full force and effect. binding the LESSEE to the new LESSOR . To the extent necessary. the LESSEE hereby consents to the assignment of this lease in order to give effect to the aforegoing. </p>
    <h3>
        16.0 BREACH OF THE LEASE
    </h3>

    <p>16.1The following shall constitute events of default (each such event being hereinafter referred to as an "Event of Default"):</p>
    <p>
        16.1.1if the Lessee fails to pay any amount due by it in terms of this Agreement. on due date. and fails to remedy such breach within a period of .0 (thirty) days after the giving of written notice to that effect to it by the other party; or
    </p>
    <p>16.1.2if either party to this Agreement commits any other material breach of any condition of this Agreement and fails to remedy that breach within .0 (thirty) days after the receipt of such notice.</p>
    <p>16.1.3Should the following occur in respect of either party: </p>
    <p>16.1.3.1it carries on business recklessly. with gross negligence. with the intent to defraud or for fraudulent purposes; </p>
    <p>16.1.3.2it carries on business or trades under insolvent circumstances; </p>
    <p>16.1.3.3it receives a notice from the Registrar of Companies to show cause why it should be permitted to continue carrying on its business. or to trade; or </p>
    <p>16.1.3.4an application to court for an administration order against it has been made.</p>
    <p>16.2While for any reason or on any ground the LESSEE occupies the leased PREMISES and the LESSOR disputes its right to do so. then. until the dispute is resolved. whether by settlement. arbitration or litigation. the LESSEE shall (notwithstanding that the LESSOR may contend that this lease is no longer in force) continue to pay (without prejudice to its rights) an amount equivalent to the monthly rent provided for in this lease. </p>
    <h3>17.0 DISPUTE RESOLUTION AND GOVERNING LAW</h3>
    <p>17.1A dispute which arises in regard to:</p>
    <p>
        17.1.1the interpretation of; or
    </p>
    <p>17.1.2the carrying into effect of; or</p>
    <p>17.1.3any of the parties" rights and obligations arising from; or</p>
    <p>17.1.4the termination or purported termination of or arising from the termination of; or</p>
    <p>17.1.5the rectification or proposed rectification of this agreement. or out of or pursuant to this agreement shall be submitted to a court with competent jurisdiction in Tanzania </p>
    <p>17.1.6The law that shall govern any dispute arising from this agreement shall be Tanzanian Law.</p>
    <h3>
        18.0 LOADING ZONES
    </h3>
    <p>18.1All loading. delivery and unloading of goods. merchandise. supplies and fixtures to and from the leased premises shall be done only at such times. in the areas and through the entrances designated for these purposes by the LESSOR from time to time and shall be subject to such rules and regulations as in the discretion of the LESSOR are necessary for the proper administration of the leased premises. the building and / or the property.</p>
    <p>18.2The LESSEE shall ensure that vehicles driven or used by it or its principals. servants. directors. licensees. contractors. suppliers or invitees shall not obstruct the free flow of traffic. the entrances or exits of the driveway(s) or the pedestrian entrances to the property. the building or any premises therein.</p>
    <h3>
        19.0 NOTICES AND COMMUNICATIONS</h3>
    <p>19.1For all purposes of arising out of this Agreement. there shall be two kinds of notices;</p>
    <p>
        <b>19.1.1 notice in respect to default in payment of rent and/or security deposit</b>
    </p>
    <p>In the event the LESSEE does not timely pay the agreed rent and/or the security deposit. the LESSOR shall issue a notice of two (2) weeks (fourteen (14) days) to the LESSEE to rectify such breach and failure of which the LESSOR shall have a right to automatically terminate the agreement without further notice. </p>
    <p>
        <b>19.1.2</b>
        <b>notice in respect to other matters relating to the lease or any other form of breach </b>
    </p>
    <p>Either party may give notice to the other for a period of .0 days for purposes of rectification of such breach and failure of which. either party shall have the right to terminate the agreement. </p>
    <p>19.1.3 Any notices given in terms of this Agreement shall be in writing.</p>
    <p>19.1.4All notices shall be sent to the physical address of each party</p>
    <h3>20.0 PAYMENT OF TAXES</h3>
    <p>20.1Value Added Tax (VAT) shall have the meaning provided under the applicable VAT laws. Any liability for the payment of Value Added Tax shall be borne by the LESSEE. Should the rate at which VAT is leviable alter during the subsistence of this Lease or any renewal thereof. such alteration shall be applied to the basic rental. operating cost and any other relevant charge.</p>
    <p>20.2The Stamp Duty payable in connection with this lease shall be borne by the LESSEE in accordance to the Stamp Duty Act. CAP 189 R.E. .0 06.</p>
    <p>20.3The lessee further undertakes to deduct withholding tax from the rent payable and upon such payment. the Lessee shall provide proof of payment of such payment as well as the withholding tax certificates.</p>
    <p>20.4Future Taxes and Assessments; Each party shall be responsible for the payment of any future taxes and assessments that may be imposed with respect to the lease of the premises provided that payment of such taxes or assessments shall be in accordance with the law introducing such taxes.</p>
    <p>
        <b>21. INTEREST AND DELAYED PAYMENTS</b>
    </p>
    <p>21.1After serving the lessee a .0 days prior notice. the lessee shall be liable for interest on all over due amounts payable under this agreement at the rate of...... per month reckoned from the due dates of such amounts until they are respectively paid.</p>
    <p>21.2The Lessor shall within a period 14 days of any delay by the Lessee to pay for the rent or the service charges. to lock the access doors to the leased premises until such a time when the outstanding rent or service charge is duly paid. Notwithstanding the provisions of this agreement. the rent shall continue to accrue until when the Lessee pays up for the same.</p>
    <p>
        <b>22. LIMITATION OF LIABILITY</b>
    </p>
    <p>The Lessor shall not be responsible for any damage to or loss of any stock- in- trade equipment. machinery. raw materials. papers or other articles kept in the premises. leakages or the interruption of power or services or vandalism or for any other cause whatsoever. nor shall the lessor be responsible for any personal injury which may be sustained in or about the premises by any of the directors. servants. agents. customers or invitees of the lessee or any other person whatsoever . The lessee shall have no claim for damages against the lessor and may not withhold or delay any payment due to the lessor by reason directly or indirectly of breach by the lessor of any of its obligations under this lease.</p>
    <p>
        <b>23.</b>
        <b>TERMINATION AND CONSEQUENCES</b>
    </p>
    <p>23.1Either party may terminate this agreement at any time after the signing of this agreement in accordance with either of the following;</p>
    <p>a)Failure by the LESSEE to commence business on the commencement date as indicated in this agreement.</p>
    <p>b)Failure to timely pay in full the security deposit after the signing of this agreement </p>
    <p>c)Failure to timely pay rent for the lease of the premises.</p>
    <p>d)Uponthe expiration of the duration of the agreement. </p>
    <p>e)Uponthe issuance of <b>a one-month notice</b> by either party indicating theintention to terminate the agreement.</p>
    <p>23.2It is further agreed by both parties that in the event the Lessor for any reason terminates this agreement (except for failure to pay the total rent as stipulated above or a breach of a condition as stipulated under this Lease Agreement. the Lessor herein irrevocably undertakes to refund Rent for the unoccupied period. The refund shall be done within seven (7) days after thehandover of the leased premises to the LESSOR.</p>
    <p>23.3The parties further agree that after the termination of this agreement. the Lessee shall have to reinstate the leased premises to the same good order and condition as the leased premises were during the signing of the lease agreement. That prior to the hand over of the premises. the Lessor shall first inspect the premises to confirm that the same has been restored in its originalcondition as it was at the date of first signing the lease agreement.</p>
    <p>24.<b>GOVERNING LAW AND JURISDICTION</b>
    </p>
    <p>This agreement shall be governed an construed in accordance with the laws of the United Republic of Tanzania. Any dispute that may arise with respect to the performance of this agreement shall be subject to the Court/Tribunal with the necessary Jurisdiction within the United Republic of Tanzania.</p>
    <b>
        <br>
    </b>
    <p>
        <b>IN WITNESS WHEREOF</b>. the parties hereto have caused this Agreement to be signed in their respective names/titles as of the day and year first above appearing.</p>
    <p>SEALED with the COMMON SEAL of )</p>
    <p>
        <b>SYSTEMAX LIMITED</b> )</p>
    <p>and delivered in the presence of us )</p>
    <p>This {{ Carbon\Carbon::now()->format('d') }} day  of {{ Carbon\Carbon::now()->format('F, Y') }} )</p>
    <p>Signature................................................................................:</p>
    <p>Name:...................................................................................</p>
    <p>Address:...............................................................................</p>
    <p>
        <b>Qualification:Director/Authorised Signatory</b>
    </p>
    <p>Signature:........................................................................</p>
    <p>Name:................................................................................</p>
    <p>Address:.........................................................................</p>
    <p>
        <b>Qualification:Director/Authorised Signatory</b>
    </p>
    <p>
        SEALEDwith the COMMON SEAL of )
    </p>
    <p>
        <b>..............................................................</b> )</p>
    <p>and delivered in the presence ofus )</p>
    <p>This {{ Carbon\Carbon::now()->format('d') }} day  of {{ Carbon\Carbon::now()->format('F, Y') }} )</p>
    <p>Signature................................................................................:</p>
    <p>Name:...................................................................................</p>
    <p>Address:...............................................................................</p>
    <p>
        <b>Qualification:Director/Authorised Signatory</b>
    </p>
    <p>Signature:........................................................................</p>
    <p>Name:................................................................................</p>
    <p>Address:.........................................................................</p>
    <p>
        <b>Qualification:Director/Authorised Signatory</b>
    </p>
    <p>
        <b class="text-center">SCHEDULE 1</b>
    </p>

    <table>
        <tr>
            <td>
                <p>
                    <b>1.</b>
                </p>
            </td>
            <td>
                <p>
                    <b>PARTIES</b>
                </p>
            </td>
            <td>
                <p>
                    <b>1.1.</b>
                    <b> <span class="uppercase">  {{ $applicant->fullName }}</span> (LESSEE)</b>
                </p>
                <p> <span class="uppercase">  {{ $applicant->address }}</span></p>
                <p>
                    <b>1.2.</b>
                    <b>SYSTEMAX LIMITED (LESSOR)</b>
                </p>
                <p>
                    <b> Registration No. 91535</b>
                </p>
                <p>P.O Box 10848. Dar es salaam</p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>2.</b>
                </p>
            </td>
            <td>
                <p>
                    <b>BUILDING</b>
                </p>
            </td>
            <td>
                <p>Plot No. 119 MWAI KIBAKI RD</p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>3.</b>
                </p>
            </td>
            <td>
                <p>
                    <b>PROPERTY</b>
                </p>
            </td>
            <td>
                <p>PlotNo. 119 Mwai Kibaki Rd</p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>4.</b>
                </p>
            </td>
            <td>
                <p>
                    <b>PREMISES</b>
                </p>
            </td>
            <td>
                <p>GROUNDFLOOR </p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>5.</b>
                </p>
            </td>
            <td>
                <p>
                    <b>RENTABLE AREA OF THE PREMISES</b>
                </p>
            </td>
            <td>
                <p>Approximately <span class="uppercase">  {{ $property->area }}</span> square meters</p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>6.</b>
                </p>
            </td>
            <td>
                <p>
                    <b>LEASE PERIOD</b>
                </p>
            </td>
            <td>
                <p>a)<span class="uppercase bold1">{{ $contract->months*$contract->terms }} MONTH(S) </span></p>
                <p>b)Beneficial Occupation Date: <span class='bold1' style="color : red;">{{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}</span> </p>
                <p>c)Commencement Date: <span class='bold1' style="color : red;">{{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}</span></p>
                <p>d)Termination Date: <span class='bold1' style="color : red;">{{ Carbon\Carbon::parse($contract->end_date)->format('d F Y') }} </span> </p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>7.</b>
                </p>
            </td>
            <td>
                <p>
                    <b>RENTAL AND SERVICE CHARGE</b>
                </p>
            </td>
            <td>
                <p>Rental andservice fees shall apply as below;</p>
                <p>USD <span class="uppercase bold1">{{ number_format($contract->term_amount/$contract->months, 2) }} USD </span> and USD <span class="uppercase bold1">{{ number_format($contract->monthly_service_charge, 2) }} USD </span> Service charge per month. The total service charge payable shall be USD <span class="uppercase bold1">{{ number_format($contract->monthly_service_charge*$contract->months*$contract->terms, 2) }} USD </span> per month payable in advance yearly.</p>
                <p>Apportion of the actual costs incurred willbe done every six months. An apportionment schedule showing the totalapportionment for each unit will be provided and any difference between theinitial payment and the actuals either credited or debited to the individualaccounts.</p>
                <p>The service charge will be subject toadjustment either up or down at the end of each accounting year following anassessment of the building"s actual outgoings.</p>
                <p>The electricity for the common areas shallbe shared in accordance with the proportion of the space occupied by all thetenants in the building where the leased premises are situated.</p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>8.</b>
                </p>
            </td>
            <td>


                <b>ELECTRICITY CHARGES</b>

            </td>
            <td>
                <p>..........................................</p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>9.</b>
                </p>
            </td>
            <td>


                <b>OTHER COSTS</b>

            </td>
            <td>
                <p>
                    <b>
                    </b>
                </p>
                <p>
                    <b>
                    </b>
                </p>
                <p>
                    <b>
                        Additional Charges
                    </b> (From the commencement date tothe termination date)</p>
                <p>a)<b>10.1Municipal Charges:</b> The LESSEE"s pro ratashare of municipal charges if any.</p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>10.</b>
                </p>
            </td>
            <td>
                <p>
                    <b>PARKING</b>
                </p>
            </td>
            <td>
                <p>a)Numberof open parking: 1</p>
                <p>b)Numberof loading bays: 2</p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>11.</b>
                </p>
            </td>
            <td>


                <b>HOURS OF ACCESS AND EGRESS</b>


            </td>
            <td>
                <p>
                    <b>a)</b>Thepremises will remain accessible within normal business hours.</p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>13.</b>
                </p>
            </td>
            <td>


                <b>LESSOR BANK ACCOUNTNUMBER</b>

            </td>
            <td>
                <p>Account Name: SYSTEMAX LIMITED</p>
                <p>Bank Name: KCB BANK TANZANIA LIMITED</p>
                <p>Account Number:330 124 1670</p>
                <p>Currency (USD)</p>
                <p>Branch: OYSTERBAY</p>
                <p>Swift Code:KCBLTZTZ</p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>15.</b>
                </p>
            </td>
            <td>


                <b>LESSOR VAT NR</b>

            </td>
            <td>
                <p>40-012529-B</p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>16.</b>
                </p>
            </td>
            <td>


                <b>PURPOSE FOR WHICH PREMISES ARE LET</b>

            </td>
            <td>
                <p>.......................................</p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>17.</b>
                </p>
            </td>
            <td>


                <b>COST OF IMPROVEMENT</b>

            </td>
            <td>
                <p>N/A</p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>18.</b>
                </p>
            </td>
            <td>

                <b>DOMICILUM CITANDI ET EXECUTANDI OF LESSOR</b>

            </td>
            <td>
                <p>Address: GROUND FLOOR. PMS Mall. Mwai Kibaki Rd. Dar Es Salaam</p>
                <p>
                    P.O.Box 10848 Dar Es Salaam</p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <b>19.</b>
                </p>
            </td>
            <td>

                <b>ADDRESS OF LESSEE</b>

            </td>
            <td>
                <p>Address:- {{ $applicant->address }}</p>
            </td>
        </tr>
    </table>
    <p>
        <div style="margin-top: 15em;">
            <b>SCHEDULE 2</b>

            <b>LEASE SPACE PLAN LAY OUT AND DRAWING</b>

        </div>

        <div style="margin-top: 15em;">

            <b>SCHEDULE 3</b>
    </p>
    <p>
        <b>RENT PAYABLE PER TERM</b>
    </p>

    <table class="display" id="my_data_table">
        <thead>
            <tr>
                <th>Description</th>
                <th>Due Date</th>
                <th>Schedule Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($contract->payment_schedules()->orderBy('description', 'asc')->get() as $ps)
            @php
            $paid_amount = $ps->payments->sum('amount');
            $invoice_amount = $ps->payment_schedule_items->sum('total_amount');
            @endphp
            <tr>
                <td class="">{{$ps->description}}</td>
                <td class="">{{ Carbon\Carbon::parse($ps->due_date)->format('Y-m-d')}}</td>
                <td class="">{{$invoice_amount}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <p>
        </div>
        <div style="margin-top: 15em;">
            <b>INVENTORY OF THE LEASED PREMISES </b>
    </p>
    </div>
</body>
</html>

