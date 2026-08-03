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
    <h1 class="text-center" style="margin: 3em 0; float: right;">MKATABA WA UPANGAJI</h1>
    <?php //print_r($landlord); ?>


    <p class="text-center" style="margin: 3em 0;">
        Mkataba huu umefanyika tarehe
        <strong>
            {{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}
        </strong>
    </p>
    <h3 class="text-center" style="margin: 3em 0;">Mkataba unashuhudia makubaliano kati ya</h3>
    <h1 class="text-center" style="margin: 3em 0 0;">{{ @$landlord->name }}</h1>
    <p class="text-center" style="margin: 1em 0 3em;"> wa <strong>{{ @$landlord->address }}</strong><br> (Ambaye
        atajulikana kama mwenye nyumba)</p>
    <h3 class="text-center" style="margin: 1em 0;">na</h3>
    <h1 class="text-center" style="margin: 3em 0 0;">{{ $applicant->fullName ?? '' }}</h1>
    <p class="text-center" style="margin: 1em 0 3em;"> wa
        <strong>
            {{ $applicant->address }}
        </strong>
        <br>(Ambaye atajulikana kama Mpangaji)
    </p>

    <h3 class="text-center" style="margin: 0.1em 0;">{{ $structure->name }}</h3>
    <p class="text-center bold1" style="font-weight:bold margin: 3em 0 10em;">{{ $structure->location }}</p>

    <br style="page-break-before: always">
    <p style="color:white">.</p>
    <table>
        <tr class='bold1 header'>
            <td colspan="1">1: </td>
            <td colspan="3">Mkataba unashuhudia kuwa: </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">A.</td>
            <td colspan="2">Mwenye nyumba aliyetajwa hapo juu ni mmiliki halali wa nyumba No.
                <strong>{{ $structure->name }}</strong>, iliyopo Mtaa wa <strong>{{ $structure->location }}</strong>.
            </td>
        </tr>
        
        @if($properties->count() > 1)
    <tr>
        <td colspan="1"></td>
        <td colspan="1">B.</td>
        <td colspan="2">
            Mwenye nyumba kwa hiyari yake mwenyewe anakubali kumpangishia mpangaji sehemu za makazi zifuatazo kwenye nyumba tajwa hapo juu:
            <ul>
                @foreach($properties as $property)
                    <li>
                        Apartment namba <strong>{{ $property->name }}</strong>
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
            Mwenye nyumba kwa hiyari yake mwenyewe anakubali kumpangishia mpangaji sehemu ya makazi,
            apartment namba <strong>{{ $property->name }}</strong> kwenye nyumba tajwa hapo juu.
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
            <td colspan="2">Mkataba ni wa kipindi cha miezi <strong>{{ $contract->months * $contract->terms }}</strong> <strong>(miaka {{ $contract->years }})</strong> Kwa kodi ya TSH
               <strong>
                @if($contract->months && $contract->months != 0)
                    {{ number_format($contract->term_amount_tzs / $contract->months, 2) }}
                @else
                    N/A
                @endif
            </strong>kwa kila mwezi.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">D.</td>
            <!--<td colspan="2">Mkataba wa kupanga utadumu kwa miezi <strong>{{ $contract->months }}</strong> kuanzia-->
            <!--    tarehe <strong>{{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}</strong> hadi tarehe-->
            <!--    <strong>{{ Carbon\Carbon::parse($contract->end_date)->format('d F Y') }}</strong>.</td>-->

            <td colspan="2">Mkataba wa kupanga utalipwa kwa kila baada ya <strong>miezi {{ $contract->months }} (miaka {{ $contract->years }})</strong>
            kwa mwaka kuanzia tarehe <strong>{{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}</strong> hadi tarehe
            <strong>{{ Carbon\Carbon::parse($contract->end_date)->format('d F Y') }}</strong>.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">E.</td>
            <td colspan="2">Mpangaji analazimika kulipa TSH
                <strong>{{ number_format($contract->term_amount_tzs, 2) }}</strong> kabla ya kuhamia kwenye pango..
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">F.</td>
            <td colspan="2">Mpangaji atalipa ada ya huduma (Service Charge) ya TSH
                    <strong>{{ number_format(@$contract->monthly_service_charge_tzs, 2) }}</strong> kwa Mwezi.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">G.</td>
            <td colspan="2">
                <p>Mpangaji atakabidhi kwa mwenye nyumba kiasi cha fedha TSH
                    <strong>  {{ number_format($contract->security_deposit_tzs, 2) }}</strong> kama
                    dhamana ya uharibifu wowote utakaotokea kwenye pango ndani ya kipindi cha upangishaji. </p>
                <p>Itakapotokea uharibifu wowote ndani ya pango, marekebisho yatafanyika na account ya dhamana itatumika
                    kufanya malipo, na nakala za malipo zitahifhdhiwa. </p>
                <p>Pindi mda wa mkataba utakapo malizika, mpangaji na mwenye nyumba watafanya ukaguzi wa pango, kama
                    kuna uharibifu umetendeka mpangaji atatoa kiasi cha marekebisho kutoka kwenye kiasi cha dhamana, na
                    kiasi kilicho salia kitarudishwa kwa mpangaji. </p>
                <p>Kama mpangaji hajafanya uharibifu wowote ndani ya pango kiasi tajwa hapo juu kitarudishwa kwa
                    mpangaji. </p>
                <p>Mpangaji ni lazima atoe taarifa ya kuhama miezi miwili kabla ya kumalizika mkataba, ili ukaguzi
                    ufanyike mapema bila usumbufu kwa pande zote mbili.</p>
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">H.</td>
            <td colspan="2">Mpangaji anaweza kuongeza muda wa mkataba pale atakapotoa tarifa ya miezi mitatu (3)
                kabla ya kumalizika kwa mkataba wa awali, makubaliano ya mkataba mpya yanaweza kubadilika bei na
                masharti pale utakapo wasilishwa upya.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">Iwapo kutatokea mgogoro wowote kuhusiana na mkataba huu amabao umeshindikana kusuluhishwa
                kwa amani nje ya mahakama, basi sheria za Jamuhuri ya Muungano wa Tanzania zitatumika kutatua mgogoro
                huo.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">J.</td>
            <td colspan="2">Iwapo mpangaji atakiuka masharti ya mkataba huu, mpangishaji atachukua hatua ya kusitisha
                huu mkataba. Mpangaji atapewa siku 30 kuhama katika eneo.
            </td>
        </tr>


        <!-- ------------------------------------------------ -->

        <tr class='bold1 header'>
            <td colspan="1">2: </td>
            <td colspan="3">Mpangaji katika mkataba huu:</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">A.</td>
            <td colspan="2">Atalipa gharama za umeme, maji, ulinzi, na kuzoa taka sehemu aliyopanga.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">B.</td>
            <td colspan="2">Atatunza na kuhifadhi sehemu aliyopanga kwa kipindi chote cha mkataba huu.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">C.</td>
            <td colspan="2">Haruhusiwi kufanya mabadiliko yoyote ya ujenzi katika sehemu aliyopanga au kufanya
                marekebisho bila ya kupata idhini ya mwenye nyumba kwa maandishi.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">D.</td>
            <td colspan="2">Haruhusiwi kupangisha, kuuza au kutoa kwa mtu yeyote sehemu hii aliyopanga bila ya kupata
                idhini ya mwenye nyumba kwa maandishi..</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">E.</td>
            <td colspan="2">Anawajibika kutunza mali na vifaa kama alivyovikuta. </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">F.</td>
            <td colspan="2">Analazimika kurudisha kwa mwenye nyumba sehemu aliyopanga mara baada ya mkataba huu
                kumalizika katika hali isiyokua na uharibifu.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">G.</td>
            <td colspan="2">Hairuhusiwi kufanya kitendo chochote ambacho kitaleta usumbufu kwa wapangaji wenzake
                katika nyumba au jirani.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">H.</td>
            <td colspan="2">Atawajibika kutumia nyumba hii kwa ajili ya makazi tuu na si vinginevyo.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">Hairuhusiwi kwa mpangaji kukaribisha na kuishi pamoja na wageni wasio na vibali halali
                vya kuishi nchini Tanzania.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">J.</td>
            <td colspan="2">Hairuhusiwi kufuga aina ya mnyama yoyote kabla ya kupata idhini ya mwenye nyumba.
            </td>
        </tr>



        <!-- ------------------------------------------------ -->


        <!-- ------------------------------------------------ -->

        <tr class='bold1 header'>
            <td colspan="1">3: </td>
            <td colspan="3">Mwenye nyumba katika mkataba huu: </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">A.</td>
            <td colspan="2">Hatambughudhi mpangaji wala kumsumbua kwa kipindi chote cha mkataba wa kupangisha nyumba,
                isipokuwa pale ambapo mpangaji amekwenda kinyume au kuvunja masharti ya mkataba huu.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">B.</td>
            <td colspan="2">Anawajibika kulipa kodi ya kiwanja na mali kufuatana na sheria na kanuni za ulipaji wa
                kodi hizo.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">C.</td>
            <td colspan="2">Anaruhusiwa kuingia kwenye sehemu hii aliyopangisha mpangaji kwa ajili ya ukaguzi au
                kufanya matengenezo baada ya kuarifiana.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">D.</td>
            <td colspan="2">Hatawajibika kulinda mali na vifaa vya mpangaji katika mkataba huu.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">E.</td>
            <td colspan="2">Atakagua nyumba hii kila baada ya miezi sita (6).</td>
        </tr>
    </table>

    <!-- ------------------------------------------------ -->
    <p>Kama mpangaji wa nyumba hii, ninajukumu la kuhakikisha kuwa nitatekeleza masharti yote ya huu mkataba.
        Nitawasilisha copy ya kitambulisho changu; aidha leseni ya udereva/passport/visa ya kuingia Tanzania (kama sio
        mtanzania).</p>
    <br>
    <p class='bold1'>MALIPO:</p>
    <p>Mpangaji anatakiwa kufanya malipo ya kodi ya pango kabla ya kuanza kwa tarehe ya mkataba, malipo yatafanyika kwa
        njia ya benki (akaunti imeandikwa chini). Pindi mteja atakapo kamilisha malipo ya benki atawakilisha risiti ya
        bank deposit slip kwa mwenye nyumba au wawakilishi wake ili apewe risiti kutoka kwa mwenye nyumba.</p>
    <p>Mpangaji anatakiwa azingatie jukumu lake la kulipa kodi ya withholding tax kwa mamlaka ya mapato Tanzania, TRA,
        kama sheria inavyoelekeza. Nakala za malipo ya withholding tax zikabidhiwe kwa mwenye nyumba.</p>
        <table>
            <tbody>
                  <tr>
                     
                        <td colspan="2">Malipo yote yatafanyika kwenye account ifuatayo;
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
    <p class="bold1">USHAHIDI</p>

    <p>Kwa kuthibitisha kua pande zote mbili zimeridhia na zitafuata vipengele vyote vilivyotajwa hapo juu, pande zote
        mbili zinatia saini kama ifuatavyo;</p>


    <p class="bold1">MPANGISHAJI </p>
    JINA : {{ strtoupper(@$landlord->name) }}<BR />
    SAHIHI :....................................................<BR />
    ANUANI : {{ strtoupper(@$landlord->address) }}<BR />
    CONTACT : {{ @$landlord->mobile }}<BR />
    CHEO : ....................................................<BR />
    TAREHE : ....................................................<BR />
    <br />
    <p class="">SHAHIDI </p>
    JINA : ....................................................<BR />
    SAHIHI : ....................................................<BR />
    ANUANI : ....................................................<BR />
    CHEO : ....................................................<BR />
    TAREHE : ....................................................<BR />
    <br />

    <p class="bold1">MPANGAJI </p>
    JINA : {{ strtoupper(@$applicant->fullName) }}<BR />
    SAHIHI : ....................................................<BR />
    ANUANI : {{ strtoupper(@$applicant->address) }}<BR />
    CONTACT : {{ @$applicant->tel_office }}<BR />
    NATIONAL ID : {{ @$applicant->identity_no }}<BR />
    CHEO : ....................................................<BR />
    TAREHE : ....................................................<BR />
    <br />
    <p class="">SHAHIDI </p>
    JINA : ....................................................<BR />
    SAHIHI : ....................................................<BR />
    ANUANI : ....................................................<BR />
    CHEO : ....................................................<BR />
    TAREHE : ....................................................<BR />

</body>

</html>
