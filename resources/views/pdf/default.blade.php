@php
$property = App\Models\Property::find($contract->property_id);
$structure = $property->structure;
$applicant = App\Models\Tenant::find($contract->tenant_id);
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
    </style>
</head>

<body>

    <h4 class="text-center" style="margin: 3em 0; float: right;">NO.: {{ $contract->id }}</h4>
    <h1 class="text-center" style="margin: 5em 0;">MKATABA WA UPANGAJI</h1>
    <h3 class="text-center" style="margin: 3em 0;">kati ya</h3>
    <h2 class="text-center" style="margin: 3em 0 0;">....................................................</h2>
    <p class="text-center" style="margin: 1em 0 3em;">(Ambaye atajulikana kama mwenye nyumba)</p>
    <h3 class="text-center" style="margin: 1em 0;">na</h3>
    <h1 class="text-center" style="margin: 3em 0 0;">{{ $applicant->fullName ?? '' }}</h1>
    <p class="text-center" style="margin: 1em 0 3em;">(Ambaye atajulikana kama mpangaji)</p>

    <h3 class="text-center" style="margin: 0.1em 0;">{{ $structure->name }}</h3>
    <p class="text-center bold1" style="font-weight:bold margin: 3em 0 10em;">{{ $structure->location }}</p>

    <br style="page-break-before: always">
    <p style="color: white"> Hello</p>

    <table>
        <tr class='bold1'>
            <td colspan="1">I: </td>
            <td colspan="3"> Mkataba unashuhudia kuwa: </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">A.</td>
            <td colspan="2">Mwenye nyumba aliyetajwa hapo juu ni mmiliki halali wa nyumba No.
                {{ $structure->name }}, iliyopo Mtaa wa {{ $structure->location }}
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">B.</td>
            <td colspan="2">Mwenye nyumba kwa hiyari yake mwenyewe anakubali kumpangishia mpangaji sehemu ya makazi,
                apartment namba {{ $property->name }} kwenye nyumba tajwa hapo juu.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">C.</td>
{{--            <td colspan="2">Mkataba ni wa kipindi cha miezi {{ $contract->months * $contract->terms }} Kwa kodi ya--}}
{{--                TSH {{ number_format(($exchange_rate * $contract->term_amount) / $contract->months, 2) }} kwa kila--}}
{{--                mwezi.--}}
{{--            </td>--}}
            <td colspan="2">Mkataba ni wa kipindi cha miezi {{ $contract->months * $contract->terms }} (miaka {{ $contract->years }}) Kwa kodi ya
                TSH {{ number_format(($exchange_rate * $contract->term_amount) / $contract->months, 2) }} kwa kila
                mwezi.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">D.</td>
            <td colspan="2">Mkataba wa kupanga utadumu kwa miezi {{ $contract->months * $contract->terms }} kuanzia
                tarehe {{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }} hadi tarehe
                {{ Carbon\Carbon::parse($contract->end_date)->format('d F Y') }}.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">E.</td>
            <td colspan="2">Mpangaji analazimika kulipa TSH
                {{ number_format($exchange_rate * $contract->term_amount, 2) }} kabla ya kuhamia
                kwenye pango.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">F.</td>
            <td colspan="2">
                <ul>
                    <li>Mpangaji atakabidhi kwa mwenye nyumba kiasi cha fedha TSH
                        {{ number_format(($exchange_rate * $contract->term_amount) / $contract->months, 2) }} kama
                        dhamana ya uharibifu wowote utakaotokea kwenye pango ndani ya kipindi cha upangishaji. </li>
                    <li>Itakapotokea uharibifu wowote ndani ya pango, marekebisho yatafanyika na account ya dhamana
                        itatumika kufanya malipo, na nakala za malipo zitahifhdhiwa. </li>
                    <li>Pindi mda wa mkataba utakapo malizika, mpangaji na mwenye nyumba watafanya ukaguzi wa pango,
                        kama kuna uharibifu umetendeka mpangaji atatoa kiasi cha marekebisho kutoka kwenye kiasi cha
                        dhamana, na kiasi kilicho salia kitarudishwa kwa mpangaji. </li>
                    <li>Kama mpangaji hajafanya uharibifu wowote ndani ya pango kiasi tajwa hapo juu kitarudishwa kwa
                        mpangaji. </li>
                    <li>Mpangaji ni lazima atoe taarifa ya kuhama miezi miwili kabla ya kumalizika mkataba, ili ukaguzi
                        ufanyike mapema bila usumbufu kwa pande zote mbili. </li>
                </ul>
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">G.</td>
            <td colspan="2"> Mpangaji anaweza kuongeza muda wa mkataba pale atakapotoa tarifa ya miezi mitatu (3)
                kabla ya kumalizika kwa mkataba wa awali, makubaliano ya mkataba mpya yanaweza kubadilika bei na
                masharti pale utakapo wasilishwa upya.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">H.</td>
            <td colspan="2"> Iwapo kutatokea mgogoro wowote kuhusiana na mkataba huu amabao umeshindikana
                kusuluhishwa kwa amani nje ya mahakama, basi sheria za Jamuhuri ya Muungano wa Tanzania zitatumika
                kutatua mgogoro huo.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">Iwapo mpangaji atakiuka masharti ya mkataba huu, mpangishaji atachukua hatua ya kusitisha
                huu mkataba. Mpangaji atapewa siku 30 kuhama katika eneo. </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">J.</td>
            <td colspan="2">Iwapo mpangaji atakiuka masharti ya mkataba huu, mpangishaji atachukua hatua ya kusitisha
                huu mkataba. Mpangaji atapewa siku 30 kuhama katika eneo.
            </td>
        </tr>

        <tr class='bold1'>
            <td colspan="1">II: </td>
            <td colspan="3"> Mpangaji katika mkataba huu:</td>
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
                idhini ya mwenye nyumba kwa maandishi.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">E.</td>
            <td colspan="2">Anawajibika kutunza mali na vifaa kama alivyovikuta.
            </td>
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
                vya kuishi nchini Tanzania. </td>
        </tr>

        <tr class='bold1'>
            <td colspan="1">III: </td>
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
            <td colspan="2">Anawajibika kulipa kodi y akiwanja na mali kufuatana na sharia na kanuni za ulipaji wa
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
            <td colspan="2">Hatawajibika kulinda mali na vifaa vya mpangaji katika mkataba huu.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">E.</td>
            <td colspan="2">Atakagua nyumba hii kila baada ya miezi sita (6).</td>
        </tr>

        <tr>
            <td colspan="4">
                <p>Kama mpangaji wa nyumba hii, ninajukumu la kuhakikisha kuwa nitatekeleza masharti yote ya huu
                    mkataba. Nitawasilisha copy ya kitambulisho changu; aidha leseni ya udereva/passport/visa ya kuingia
                    Tanzania (kama sio mtanzania).</p>

                <p><strong>MALIPO:</strong></p>
                <p>Mpangaji anatakiwa kufanya malipo ya kodi ya pango kabla ya kuanza kwa tarehe ya mkataba, malipo
                    yatafanyika kwa njia ya benki (akaunti imeandikwa chini). Pindi mteja atakapo kamilisha malipo ya
                    benki atawakilisha risiti ya bank deposit slip kwa mwenye nyumba au wawakilishi wake ili apewe
                    risiti kutoka kwa mwenye nyumba.</p>
                <p>Mpangaji anatakiwa azingatie jukumu lake la kulipa kodi ya withholding tax kwa mamlaka ya mapato
                    Tanzania, TRA, kama sheria inavyoelekeza. Nakala za malipo ya withholding tax zikabidhiwe kwa mwenye
                    nyumba.</p>
            </td>
        </tr>


    </table>
    <br style="page-break-before: always">

    <p>Mkataba huu umeafikiwa na pande zote mbili, na imehakikiwa ifuatavyo;</p>



    <table class="table_seal">
        <tr>
            <td>
                <p> .................................................... <br /></p>
                <p> .................................................... <br /></p>
                <p> .................................................... <br /></p>
                <p> .................................................... <br /></p>
            </td>
            <td>
                <p><br /></p>
                <p> .................................................... <br /></p>
                <p style="text-align: center;"> MWENYE NYUMBA <br /></p>
                <p><br /></p>
            </td>
        </tr>
        <tr>
            <td style="padding: 2em 0;">
                <p>JINA .................................................... <br /></p>
                <p>SAHIHI .................................................... <br /></p>
                <p>ANUANI .................................................... <br /></p>
                <p>WADHIFA .................................................... <br /></p>
            </td>
            <td>
            </td>
        </tr>
    </table>
    <table class="table_seal">
        <tr>
            <td>
                <p> .................................................... <br /></p>
                <p> .................................................... <br /></p>
                <p> .................................................... <br /></p>
                <p> .................................................... <br /></p>
            </td>
            <td>
                <p><br /></p>
                <p> .................................................... <br /></p>
                <p style="text-align: center;"> MPANGAJI <br /></p>
                <p><br /></p>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 2em;">
                <p>JINA .................................................... <br /></p>
                <p>SAHIHI .................................................... <br /></p>
                <p>ANUANI .................................................... <br /></p>
                <p>WADHIFA .................................................... <br /></p>
            </td>
            <td>
            </td>
        </tr>
    </table>
</body>

</html>