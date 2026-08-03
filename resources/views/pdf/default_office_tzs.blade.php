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
    <h1 class="text-center" style="margin: 3em 0; float: right;">UPANGISHAJI</h1>



    <p class="text-center" style="margin: 3em 0;">
        Huu mkataba wa upangishaji tarehe hii ya
        <strong>
            {{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}
        </strong>
    </p>
    <h3 class="text-center" style="margin: 3em 0;">kati ya</h3>
     <h2 class="text-center" style="margin: 3em 0 0;">{{ @$landlord->name }}</h2>
    <p class="text-center" style="margin: 1em 0 3em;"> wa <strong>{{ @$landlord->address }}</strong> (Ambaye
        atajulikana kama mwenye nyumba)</p>
    <h3 class="text-center" style="margin: 1em 0;">na</h3>
    <h1 class="text-center" style="margin: 3em 0 0;">{{ $applicant->fullName ?? '' }}</h1>
    <p class="text-center" style="margin: 1em 0 3em;"> wa
        <strong>
            {{ $applicant->address }}
        </strong>
        (Ambaye atajulikana kama mpangaji)
    </p>

    <h3 class="text-center" style="margin: 0.1em 0;">{{ $structure->name }}</h3>
    <p class="text-center bold1" style="font-weight:bold margin: 3em 0 10em;">{{ $structure->location }}</p>

    <br style="page-break-before: always">
    <p style=""> <strong>AMBAPO</strong>, mpangishaji ni mmiliki halali wa jengo la biashara na eneo lililopo Plot
        Namba <strong>{{ $structure->name }}, {{ $structure->location }},</strong>. Mpangishaji kwa hiari yake amekubali
        kupangisha eneo la ofisi iliyopo ndani ya jengo husika kulingana na masharti ya vipengele ndani ya huu mkataba.
        Na Mpangaji kwa hiyari yake ana ridhia kupanga eneo la ofisi ndani ya jengo husika kwa kulingana na masharti ya
        vipengele ndani ya huu mkataba.</p>

    <table>
        <tr class='bold1 header'>
            <td colspan="1">1: </td>
            <td colspan="3"> Mkataba huu unashudhudia masharti yafuatayo </td>
        </tr>
        
        @if($properties->count() > 1)
    <tr>
        <td colspan="1"></td>
        <td colspan="1">I.</td>
        <td colspan="2">
            Mpangaji atapanga kwenye ofisi zifuatazo ndani ya jengo husika ambalo ni mali halali ya mpangishaji:
            <ul>
                @foreach($properties as $property)
                    <li>
                        Ofisi Na. <strong>{{ $property->name }}</strong>
                    </li>
                @endforeach
            </ul>
        </td>
    </tr>

    <tr>
        <td colspan="1"></td>
        <td colspan="1">II.</td>
        <td colspan="2">
            Ofisi zilizopangishwa zina ukubwa ufuatao:
            <ul>
                @foreach($properties as $property)
                    <li>
                        <strong>{{ $property->area }}</strong> mita za mraba (Ofisi Na. {{ $property->name }})
                    </li>
                @endforeach
            </ul>
        </td>
    </tr>
@else
    @php $property = $properties->first(); @endphp
    <td colspan="2">
        Mpangaji atapanga kwenye ofisi namba <strong>{{ $property->name }}</strong> iliyopo
        ndani ya jengo husika ambalo ni mali halali ya mpangishaji.
    </td>
    </tr>

    <tr>
        <td colspan="1"></td>
        <td colspan="1">II.</td>
        <td colspan="2">
            Ofisi husika ina ukubwa wa mita mraba <strong>{{ $property->area }}</strong>
        </td>
    </tr>
@endif


       
        <tr>
            <td colspan="1"></td>
            <td colspan="1">III.</td>
            <td colspan="2">Mpangishaji hatoruhusu biashara za aina zifuatazo katika eneo husika;
                <ol type="a">
                    <li>Biashara ya aina yoyote ya pombe</li>
                    <li>Biashara ya aina yoyote ya Kamari</li>
                    <!--<li>Biashara ya saluni</li>-->
                    <!--<li>Shughuli za mgahawa wa chakula </li>-->
                    <li>Shughuli au kumbi za sinema</li>
                    <li>Biashara au kumbi za muziki</li>
                </ol>
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">IV.</td>
            <td colspan="2">Ofisi itatumika kwa shughuli za kibiashara tuu. Shughuli ya mpangaji inajulikana rasmi
                kama <strong> {{ $applicant->employer_name }}</strong> na haitoruhusiwa kwa mpangaji kubadili shughuli
                tajwa au kufanya shughuli tofauti na ilivyo ainishwa ndani ya kipindi cha huu mkataba.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">V.</td>
            <td colspan="2">Hairuhusiwi mpangaji kufanya shughuli za kidini au kisiasa katika sehemu aliyopangishiwa
                au eneo la jengo la mpangishaji.
            </td>
        </tr>

         <tr>
            <td colspan="1"></td>
            <td colspan="1">VI.</td>
            <td colspan="2">
                  <p>Mpangaji atakabidhi kwa mwenye nyumba kiasi cha fedha TSH
                    <strong>{{ number_format(@$contract->security_deposit_tzs, 2) }}</strong> kama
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

        <tr class='bold1 header'>
            <td colspan="1">2: </td>
            <td colspan="3">Kodi ya Pango na Malipo</td>
        </tr>

        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">I. Kodi ya ofisi tajwa hapo juu ni TSH
                <strong>{{ number_format(($contract->term_amount_tzs) / $contract->months, 2) }}</strong>
                tuu kwa mwezi, ambayo ni sawa sawa na TSH
                <strong>{{ number_format((($contract->term_amount_tzs) / $contract->months) * 12, 2) }}</strong>
                Kwa mwaka (miezi 12).
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">II.</td>
            <td colspan="2">Kodi tajwa hapo juu ni withholding tax inclusive.
            </td>
        </tr>
         <tr>
            <td colspan="1"></td>
            <td colspan="1">III.</td>
            <td colspan="2">Mkataba wa kupanga utalipwa kwa kila baada ya <strong>miezi {{ $contract->months }}</strong>
                kwa mwaka kuanzia tarehe <strong>{{ Carbon\Carbon::parse($contract->start_date)->format('d F Y') }}</strong> hadi tarehe
                <strong>{{ Carbon\Carbon::parse($contract->end_date)->format('d F Y') }}</strong>.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">IV.</td>
            <td colspan="2">Mpangaji analazimika kulipa TSH
                <strong>{{ number_format($contract->term_amount_tzs, 2) }}</strong> kabla ya kuhamia kwenye pango..
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">V.</td>
            <td colspan="2">Mpangaji atawasilisha mkataba wake kwa TRA na kufanyiwa makadirio ya kodi, atalipa kodi
                ya mkataba kwa mamlaka husika na kuwasilisha nakala ya malipo husika kwa mpangishaji.
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">VI.</td>
            <td colspan="2">Mpangaji atalipa kodi ya pango kabla ya tarehe ya upangaji kuanza
            </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">VII.</td>
            <td colspan="2"> <p>Mpangaji atalipa ada ya huduma (Service Charge) ya TSH
                    <strong>{{ number_format(@$contract->monthly_service_charge_tzs, 2) }}</strong> kwa Mwezi. </p>

            </td>
        </tr>
         <tr>
            <td colspan="1"></td>
            <td colspan="1">VIII.</td>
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
        <tr class='bold1 header'>
            <td colspan="1">3: </td>
            <td colspan="3">Kipindi na Muda wa mkataba;</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">Mkataba wa kupanga utadumu kwa miezi {{ $contract->months * $contract->terms }} (miaka {{ $contract->years }}).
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
            <td colspan="1">IV.</td>
            <td colspan="2">Mpangaji anaweza kuongeza muda wa mkataba pale atakapo toa taarifa miezi mitatu (3) kabla
                ya kumalizika kwa mkataba wa awali; makubaliano ya mkataba mpya yanaweza kubadilika bei na masharti pale
                utakapo wasilishwa upya.
            </td>
        </tr>

        <tr class='bold1 header'>
            <td colspan="1">4: </td>
            <td colspan="3">Mpangaji katika mkataba huu</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">Atalipia gharama za umeme, maji, ulinzi na kuzoa taka sehemu alipopanga.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">II.</td>
            <td colspan="2">Ata tunza na kuhifadhi sehemu aliyopanga kwakipindi chote cha mkataba.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">III.</td>
            <td colspan="2">Haruhusiwi kupangisha, kuuza au kutoa kwa mtu yeyote sehemu husika aliyopanga bila kupata
                idhini ya mpangishaji, kwa maandishi.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">IV.</td>
            <td colspan="2">Haruhusiwi kufanya mabadiliko yoyote ya ujenzi katika sehemu aliyopanga, au kufanya
                marekebisho bila kupata idhini ya mpangishaji kwa maandishi.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">V.</td>
            <td colspan="2">Anawajibika kutunza mali na vifaa alivyovikuta.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">VI.</td>
            <td colspan="2">Analazimika kurudisha kwa mpangishaji sehemu aliyopanga mara baada ya mkataba huu
                kumalizika katika hali nzuri na isiyokua na uharibifu.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">VII.</td>
            <td colspan="2">Haruhusiwi kufanya kitendo chochote ambacho kitaleta usumbufu kwa wapangaji wenzake
                katika jengo au majirani.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">VIII.</td>
            <td colspan="2">Atawajibika kutumia nyumba hii kwa shughuli ya biashara iliyo ainishwa hapo juu, na si
                vinginevyo.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">IX.</td>
            <td colspan="2">Mpangaji atatakiwa kuwasilisha copy ya kitambulisho chake na leseni ya biashara. Copy
                passport yakuingia Tanzania itatakiwa kuwasilishwa kama mpangaji sio mtanzania.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">X.</td>
            <td colspan="2">Mpangaji wa nyumba hii ana jukumu la kuhakikisha kua ata tekeleza masharti yote ya
                mkataba huu.</td>
        </tr>

        <tr class='bold1 header'>
            <td colspan="1">5: </td>
            <td colspan="3">Mpangishaji kwenye huu mkataba;</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">Hata mbughudhi mpangaji wala kumsumbua kwa kipindi chote cha mkataba wa kupangisha
                ofisi, pale mpangaji anapotimiza masharti ya huu mkataba kama ipasavyo. </td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">II.</td>
            <td colspan="2">Atalazimika kudai haki zake za kimkatab pale mpangaji atakapo kua amekwenda kinyume na
                masharti ya mkataba huu.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">III.</td>
            <td colspan="2">Anawajibika kulipa kodi ya kiwanja na jengo kufatana na sharia za ulipaji kodi.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">IV.</td>
            <td colspan="2">Anaruhusiwa kuingia kwenye ofisi aliyo mpangisha mpangaji kwaajili ya ukaguzi au kufanya
                marekebisho baada yakuarifiana na mpangaji.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">V.</td>
            <td colspan="2">Hatawajibika kulinda mali na vifaa vya mpangaji katika mkataba huu.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">VI.</td>
            <td colspan="2">Atakagua ene la ofisi husika kila baada ya miezi sita (6) ya mkataba huu.</td>
        </tr>

        <tr class='bold1 header'>
            <td colspan="1">6: </td>
            <td colspan="3">Suluhu</td>
        </tr>

        <tr>
            <td colspan="1"></td>
            <td colspan="1">I.</td>
            <td colspan="2">Iwapo kutatokea mgogoro wowote kuhusiana na mkataba huu amabao umeshindikana
                kusuluhishwa kwa amani nje ya mahakama, basi sheria za Jamuhuri ya Muungano wa Tanzania zitatumika
                kutatua mgogoro huo.</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="1">II.</td>
            <td colspan="2">Iwapo mpangaji atakiuka masharti ya mkataba huu, mpandishaji atachukua hatua ya
                kusitisha huu mkataba. </td>
        </tr>


    </table>
    <br style="page-break-before: always">
    <p class="header">USHAHIDI</p>

    <p>Kwa kuthibitisha kua pande zote mbili zimeridhia na zitafuata vipengele vyote vilivyotajwa hapo juu, pande zote
        mbili zinatia saini kama ifuatavyo;</p>


    <p class="header">MPANGISHAJI </p>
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

    <p class="header">MPANGAJI </p>
    JINA : {{ strtoupper(@$applicant->fullName) }}<BR />
    SAHIHI : ....................................................<BR />
    ANUANI : {{ strtoupper(@$applicant->address) }}<BR />
    CONTACT : {{ @$applicant->tel_office }}<BR />
    NATIONAL ID : {{ @$applicant->identity_no }}<BR />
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
