@php
use Illuminate\Support\Str;

    
     if (isset($invoice->payment_schedule->contract)) {
        $invoice_currency = $invoice->payment_schedule->contract->invoice_currency;
    } else {
      if (isset($invoice->invoice_items?->first()->currency)) {
       if($invoice->invoice_items?->first()->currency == 'Tsh'){$currency = 'TZS';}else{$currency = 'USD';}
        $invoice_currency = $currency;
    } else {
        $invoice_currency = 'BOTH';
    }
       
    }
    
 
    
    
    if (isset($invoice->payment_schedule_id)) {
        $exchange_rate = $invoice->payment_schedule->contract->usd_ex_rate;

        // Get All contract invoices with due date before today 
        


        
                                
        $start_date = DB::table('invoices')
                                ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                ->where('contracts.id',$invoice->payment_schedule->contract_id)
                                ->where('payment_schedules.due_date','<=', Carbon\Carbon::now())
                                ->select(DB::raw("min(payment_schedules.due_date) as v_date"))
                                ->value('v_date');

                                
        $end_date = DB::table('invoices')
                                ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                ->where('contracts.id',$invoice->payment_schedule->contract_id)
                                ->where('payment_schedules.due_date','<=', Carbon\Carbon::now())
                                ->select(DB::raw("max(payment_schedules.end_date) as v_date"))
                                ->value('v_date');


        $all_dues_usd = DB::table('invoices')
                                ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                ->leftJoin('invoice_items', 'invoice_items.invoice_id', '=', 'invoices.id')
                                ->where('contracts.id',$invoice->payment_schedule->contract_id)
                                ->where('payment_schedules.due_date','<=', Carbon\Carbon::now())
                                ->select(DB::raw("SUM(invoice_items.total_amount) as sum"))
                                ->value('sum');

        $all_dues_tzs = DB::table('invoices')
                                ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                ->leftJoin('invoice_items', 'invoice_items.invoice_id', '=', 'invoices.id')
                                ->where('contracts.id',$invoice->payment_schedule->contract_id)
                                ->where('payment_schedules.due_date','<=', Carbon\Carbon::now())
                                ->select(DB::raw("SUM(invoice_items.total_amount_tzs) as sum"))
                                ->value('sum');

        $all_discounts_tzs = DB::table('invoices')
                                ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                ->where('contracts.id',$invoice->payment_schedule->contract_id)
                                ->where('invoices.void', 0)
                                ->where('payment_schedules.due_date','<=', Carbon\Carbon::now())
                                ->select(DB::raw("SUM(invoices.discount_tzs) as sum"))
                                ->value('sum');


        $all_discounts_usd = DB::table('invoices')
                                ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                ->where('contracts.id',$invoice->payment_schedule->contract_id)
                                ->where('invoices.void', 0)
                                ->where('payment_schedules.due_date','<=', Carbon\Carbon::now())
                                ->select(DB::raw("SUM(invoices.discount) as sum"))
                                ->value('sum');
                                
        // Get All Payments with that invoices
         
        $all_payments_tzs = DB::table('invoices')
                                ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                ->leftJoin('payments','invoices.id','=','payments.invoice_id')
                                ->where('contracts.id',$invoice->payment_schedule->contract_id)
                                ->select(DB::raw("SUM(payments.amount_tzs) as sum"))
                                ->value('sum');
         
         $all_payments_usd = DB::table('invoices')
                                 ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                 ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                 ->leftJoin('payments','invoices.id','=','payments.invoice_id')
                                 ->where('contracts.id',$invoice->payment_schedule->contract_id)
                                 ->select(DB::raw("SUM(payments.amount) as sum"))
                                 ->value('sum');
                                 
        $all_dues_tzs = is_null($all_dues_tzs) ? 0.00 : $all_dues_tzs;
        $all_dues_usd = is_null($all_dues_usd) ? 0.00 : $all_dues_usd;
        $all_payments_tzs = is_null($all_payments_tzs) ? 0.00 : $all_payments_tzs;
        $all_payments_usd = is_null($all_payments_usd) ? 0.00 : $all_payments_usd;

        // Get the debt
        $debt_tzs = $all_dues_tzs - $all_payments_tzs - $all_discounts_tzs;
        $debt_usd = $all_dues_usd - $all_payments_usd - $all_discounts_usd;

    } else {
        $exchange_rate = App\Models\Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')
            ->pluck('value')
            ->first();
    }
    
    if ($invoice->invoice_category_id == 91) {
        // Service Charges
        $tzs = true;
        $invoice_currency == 'TZS';
        $contract = null;
    }else{
        // Lease
        $contract = @$invoice->payment_schedule->contract;
    }
    
    $contract_id = optional($invoice->payment_schedule)->contract_id;


 $landlord = DB::table('landlords')
    ->join('structures', 'structures.landlord_id', '=', 'landlords.id')
    ->join('properties', 'properties.structure_id', '=', 'structures.id')
    ->join('contracts', 'contracts.property_id', '=', 'properties.id')
    ->where('contracts.id', $invoice->contract_id)
    ->select('landlords.*','structures.name as structure_name')
    ->first();
    
     $landlord2 = DB::table('landlords')
    ->join('structures', 'structures.landlord_id', '=', 'landlords.id')
    ->join('properties', 'properties.structure_id', '=', 'structures.id')
    ->join('contracts', 'contracts.property_id', '=', 'properties.id')
    ->where('contracts.id',$contract_id)
    ->select('landlords.*','structures.name as structure_name')
    ->first();
    
@endphp

@php
if (!function_exists('curl_get_contents')) {
    function curl_get_contents($url) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $data = curl_exec($ch);
        curl_close($ch);
        return $data;
    }
}

$imageData = curl_get_contents('https://demo.faramasproperties.co.tz/assets/images/job-search/4.jpg');
$image = $imageData ? base64_encode($imageData) : null;
@endphp



<table>
    <tr>
        <td class="logo-cl22" colspan="2">
            <!--<img class="img-fluid text-center"-->
            <!--    src="{{ url('assets/images/logo/logo.png') }}" alt="">-->
             <img src="data:image/jpeg;base64,{{ @$image }}" style="width:100px;padding:5px" />
            <!--<img class="img-402 img-fluide m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}" alt="" style="width: 100px !important;">-->
        </td> 
        <td colspan="5">
            <h5 class="text-center" style="text-transform:uppercase">{{ @$landlord2->structure_name ?? @$landlord->structure_name }}</h5>
            <h1 class="text-center">INVOICE</h1>
        </td>
        <td colspan="2" style="padding-left: 2em">
            <ul>
                <li>Date:
                    <strong>{{ Carbon\Carbon::parse($invoice->created_at)->format('d-m-Y') }}</strong>
                </li>
                <li>Invoice NO: <strong>{{ $invoice->id }}</strong> </li>
            </ul>
        </td>
    </tr>
</table>
<hr>
<table style="">
    <tr style="background-color: #14224f0d">
        <td colspan="1">
            <h5 class="">LANDLORD  </h5>
        </td>
        <td colspan="1">
            <h5 class="">TENANT </h5>
        </td>
    </tr>
    <tr style="">
        <td colspan="1" style="padding-left: 1em">
            <ul>
                  <?php //echo $it->payment_schedule_id;
    //  $schedule = DB::table('payment_schedules')
    // ->join('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
    // ->where('payment_schedules.id', $it->payment_schedule_id)
    // ->select('contracts.*')
    // ->first(); 
    
    ?>
                
                @if($contract == null || $contract->property->structure->landlord_id == null)
                <li style="text-transform: uppercase"><strong> {{ @$landlord->name }}
              
                </strong></li>
                <li><strong>Address </strong> : {{ @$landlord->address }}</li>
                <li><strong>Email </strong> : {{ @$landlord->email }}</li>
                <li><strong>Mobile </strong> : {{ @$landlord->mobile }} </li>
                <li><strong>TIN NO </strong> : {{ @$landlord->tin }} </li>
                <li><strong>VAT NO </strong> : {{ @$landlord->vrn }} </li>
            @else
                <li style="text-transform: uppercase"><strong> {{ @$landlord2->name }} </strong></li>
                <li><strong>Address </strong> : {{ @$landlord2->address }}</li>
                <li><strong>Email </strong> : {{ @$landlord2->email }}</li>
                <li><strong>Mobile </strong> : {{ @$landlord2->mobile }} </li>
                <li><strong>TIN NO </strong> : {{ @$landlord2->tin }} </li>
                <li><strong>VAT NO </strong> : {{ @$landlord2->vrn }} </li>

            @endif 
                <li>{{ @$structure->other_details }} </li>
            </ul>
        </td>
        <td style="padding-left: 1em">
            <ul>
                <li><strong> {{ strtoupper($tenant->full_name) }}</strong> </li>
                <li><strong>Address </strong> : {{ $tenant->address ?: $tenant->ref_2_address }} </li>
                <li><strong>Mobile </strong> : {{ $tenant->mobile }} </li>
                <li><strong>Telephone </strong>: {{ $tenant->tel_office ?: $tenant->tel_home }} </li>
                <li><strong>Email</strong>: {{ $tenant->email_personal }} </li>
                <li> <strong> TIN</strong> : {{ $tenant->tin }}</li>
                <li><strong> VRN </strong> : {{ $tenant->vrn }}</li>
            </ul>
        </td>
    </tr>
</table>

<hr>
<table style="">
    <tr style="background-color: #14224f0d">
        <td colspan="1" class="text-center">
            <strong class="text-center">No</strong>
        </td>
        <td colspan="4" class="text-left">
            <strong class="text-center">Description</strong>
        </td>
        <td colspan="2" class="text-center">
            <strong class="text-center"> {{ $invoice->invoice_category_id == 92 ? 'Months' : 'Unit(s)' }} </strong>
        </td>
        <td colspan="2" class="text-right" style="text-align:right">
            <strong class="text-right" style="text-align:right">
                {{ $invoice->invoice_category_id == 92 ? 'Rent/Month' : 'Unit Price' }}
                {{ $tzs == true || $invoice_currency == 'TZS' ? '(TZS)' : '(USD)' }}</strong>
        </td>
        <td colspan="2" class="text-right" style="text-align:right">
            <strong>Total{{ $tzs == true || $invoice_currency == 'TZS' ? '(TZS)' : '(USD)' }}</strong>
        </td>
    </tr>

    @php 
        $total_price = 0; 
    @endphp
    <?php //print_r($invoice->invoice_items);?>
    @foreach ($invoice->invoice_items as $it)
    <?php //echo $it->payment_schedule_id;
     $schedule = DB::table('payment_schedules')
    ->join('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
    ->where('payment_schedules.id', $it->payment_schedule_id)
    ->select('contracts.*')
    ->first(); 

    $propertyIds = explode(',', $schedule->property_id);
    //print_r($schedule);

    if (count($propertyIds) > 1) {
        // Multiple IDs
        // $property_data2 = Property::whereIn('id', $propertyIds)->get();
           $property_data = DB::table('contract_property')->join('properties', 'properties.id', '=', 'contract_property.property_id')
           ->where('contract_property.contract_id', $schedule->id)->select('contract_property.*','properties.name as property_name')->get();
           
      foreach($property_data as $data){ ?>
        <tr style="">
            <td class="text-center">
                {{ $it->id }}-{{ $data->property_id}} 
            </td>
            <td colspan="4" class="text-left">
               
                <?php 
                $text = $it->item_name;
                $keywords = ['RENT', 'SECURITY', 'SERVICE'];

                $foundPart = null;
                
                foreach ($keywords as $keyword) {
                    if (Str::contains($text, $keyword)) {
                        $foundPart = Str::after($text, $keyword);
                        $foundPart = $keyword . $foundPart; // put keyword back
                        break;
                    }
                }
                
                echo $data->property_name."- ". $foundPart;
                
                ?>

                @if ($invoice->invoice_category_id == 91)
                    <br>Meter No : {{ $it->service_bill->metre_no }} | Token : {{ $it->service_bill->token }}
                @endif
            </td>
            <td colspan="2" class="text-center">
                {{ $it->quantity }}
            </td> 
            <td colspan="2" class="text-right" style="text-align:right">
                <?php if($invoice->invoice_category_id == 92 || $invoice->invoice_category_id == 94){ ?>
                @if ($tzs == true || $invoice_currency == 'TZS')
                    {{ number_format($data->security_deposit_tzs, 2) }}
                @else
                    {{ number_format($data->security_deposit, 2) }}
                @endif
                <?php } ?>
                  <?php if($invoice->invoice_category_id == 95){ ?>
                @if ($tzs == true || $invoice_currency == 'TZS')
                    {{ number_format($data->monthly_service_charge_tzs, 2) }}
                @else
                    {{ number_format($data->monthly_service_charge, 2) }}
                @endif
                <?php } ?>
            </td>
            <td colspan="2" class="text-right" style="text-align:right">
                 <?php  if($invoice->invoice_category_id == 94){ ?>
                @if ($tzs == true || $invoice_currency == 'TZS')
                    {{ number_format($data->security_deposit_tzs, 2) }}
                @else
                    {{ number_format($data->security_deposit, 2) }}
                @endif
                <?php }elseif($invoice->invoice_category_id == 95){ ?>
                @if ($tzs == true || $invoice_currency == 'TZS')
                    {{ number_format($it->quantity*$data->monthly_service_charge_tzs, 2) }}
                @else
                    {{ number_format($it->quantity*$data->monthly_service_charge, 2) }}
                @endif
                <?php }else{ ?>
                @if ($tzs == true || $invoice_currency == 'TZS')
                    {{ number_format($data->term_amount_tzs, 2) }}
                @else
                    {{ number_format($data->term_amount, 2) }}
                @endif
                <?php } ?>
                

            </td>
        </tr>
        
        <?php }}else{?>
         <tr style="">
            <td class="text-center">
                {{ $it->id }} 
            </td>
            <td colspan="4" class="text-left">
                {{ $it->item_name }}

                @if ($invoice->invoice_category_id == 91)
                    <br>Meter No : {{ $it->service_bill->metre_no }} | Token : {{ $it->service_bill->token }}
                @endif
            </td>
            <td colspan="2" class="text-center">
                {{ $it->quantity }}
            </td>
            <td colspan="2" class="text-right" style="text-align:right">
                @if ($tzs == true || $invoice_currency == 'TZS')
                    {{ number_format($it->unit_amount_tzs, 2) }}
                @else
                    {{ number_format($it->unit_amount, 2) }}
                @endif
            </td>
            <td colspan="2" class="text-right" style="text-align:right">
                @if ($tzs == true || $invoice_currency == 'TZS')
                    {{ number_format($it->subtotal_tzs, 2) }}
                @else
                    {{ number_format($it->subtotal, 2) }}
                @endif

            </td>
        </tr>
        <?php } ?>
    @endforeach


    @for ($i = 1; $i <= 5; $i++)
        <tr style="">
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
        <td colspan="7">
            <span style="float: right; margin-right: 2em"><strong>Exchange Rate : </strong>
                {{ number_format($exchange_rate, 2) }}</span>
        </td>
        <td colspan="2">
        </td>
        <td colspan="2" class="text-right" style="text-align:right;">
        </td>
    </tr>
    @if ($invoice_currency == 'BOTH2')
        <tr style="">
            <td colspan="9">
                <strong style="float: right; margin-right: 2em">Sub Total</strong>
            </td>
            <td colspan="2" class="text-right" style="text-align:right;">
                {{ number_format($invoice->invoice_items->sum('subtotal'), 2) }}

            </td>
        </tr>

        <!-- <tr style="">
            <td colspan="9" class="text-right" style="text-align:right;">
                <strong style="float: right; margin-right: 2em">WHT(10%)</strong>
            </td>
            <td colspan="2" class="text-right" style="text-align:right;">
                {{ number_format($invoice->invoice_items->sum('wht'), 2) }}
            </td>
        </tr> -->

        <tr style="">
            <td colspan="9" class="text-right" style="text-align:right;">
                <strong style="float: right; margin-right: 2em">Tax Total(18%)</strong>
            </td>
            <td colspan="2" class="text-right" style="text-align:right;">
                {{ number_format($invoice->invoice_items->sum('vat'), 2) }}
            </td>
        </tr>
        <tr style="">
            <td colspan="9" class="text-right" style="text-align:right;">
                <strong style="float: right; margin-right: 2em">Invoice Total</strong>
            </td>
            <td colspan="2" class="text-right" style="text-align:right; font-weight: bold">
                {{ number_format($invoice->invoice_items->sum('total_amount'), 2) }}
            </td>
        </tr>
    @endif
    <!--<tr style="">-->
    <!--    <td colspan="9">-->
    <!--        <strong style="float: right; margin-right: 2em">Sub Total (TZS)</strong>-->
    <!--    </td>-->
    <!--    <td colspan="2" class="text-right" style="text-align:right;">-->
    <!--        {{ number_format($invoice->invoice_items->sum('subtotal_tzs'), 2) }}-->
    <!--    </td>-->
    <!--</tr>-->

 
    
    
    @if ($invoice_currency == 'TZS' )

  <tr style="">
        <td colspan="9">
            <strong style="float: right; margin-right: 2em">Sub Total (TZS)</strong>
        </td>
        <td colspan="2" class="text-right" style="text-align:right;">
            {{ number_format($invoice->invoice_items->sum('subtotal_tzs'), 2) }}
        </td>
    </tr>
    <tr style="">
        <td colspan="9" class="text-right" style="text-align:right;">
            <strong style="float: right; margin-right: 2em">Tax Total(18%) (TZS)</strong>
        </td>
        <td colspan="2" class="text-right" style="text-align:right;">
            {{ number_format($invoice->invoice_items->sum('vat_tzs'), 2) }}
        </td>
    </tr>
    <tr style="">
        <td colspan="9" class="text-right" style="text-align:right;">
            <strong style="float: right; margin-right: 2em">Invoice Total (TZS)</strong>
        </td>
        <td colspan="2" class="text-right" style="text-align:right; font-weight: bold">
            {{ number_format($invoice->invoice_items->sum('total_amount_tzs'), 2) }}
        </td>
    </tr>
    <tr style="">
        <td colspan="9" class="text-right" style="text-align:right;">
            <strong style="float: right; margin-right: 2em">Paid Amount (TZS)</strong>
        </td>
        <td colspan="2" class="text-right" style="text-align:right;">
            {{ number_format($invoice->payments->sum('amount_tzs'), 2) }}
        </td>
    </tr>
    <tr style="">
        <td colspan="9" class="text-right" style="text-align:right;">
            <strong style="float: right; margin-right: 2em">Discount Amount (TZS)</strong>
        </td>
        <td colspan="2" class="text-right" style="text-align:right;">
            {{ number_format($invoice->discount_tzs, 2) }}
        </td>
    </tr>
    <tr style="background-color: #14224f0d">
        <td colspan="9" class="text-right" style="text-align:right;">
            <strong style="float: right; margin-right: 2em">Balance Total Amount (TZS)</strong>
        </td>
        <td colspan="2" class="text-right" style="text-align:right; font-weight: bold">
            {{ number_format(
                max(
                    $invoice->invoice_items->sum('total_amount_tzs') -
                        $invoice->payments->sum('amount_tzs') -
                        $invoice->discount_tzs,
                    0,
                ),
                2,
            ) }}
        </td>
    </tr>
    @endif
    
     @if ($invoice_currency == 'USD' || $invoice_currency == 'BOTH')
      <tr style="">
        <td colspan="9">
            <strong style="float: right; margin-right: 2em">Sub Total (USD)</strong>
        </td>
        <td colspan="2" class="text-right" style="text-align:right;">
            {{ number_format($invoice->invoice_items->sum('subtotal'), 2) }}
        </td>
    </tr>
    
     <tr style="">
        <td colspan="9" class="text-right" style="text-align:right;">
            <strong style="float: right; margin-right: 2em">Tax Total(18%) (USD)</strong>
        </td>
        <td colspan="2" class="text-right" style="text-align:right;">
            {{ number_format($invoice->invoice_items->sum('vat'), 2) }}
        </td>
    </tr>
    <tr style="">
        <td colspan="9" class="text-right" style="text-align:right;">
            <strong style="float: right; margin-right: 2em">Invoice Total (USD)</strong>
        </td>
        <td colspan="2" class="text-right" style="text-align:right; font-weight: bold">
            {{ number_format($invoice->invoice_items->sum('total_amount'), 2) }}
        </td>
    </tr>
    <tr style="">
        <td colspan="9" class="text-right" style="text-align:right;">
            <strong style="float: right; margin-right: 2em">Paid Amount (USD)</strong>
        </td>
        <td colspan="2" class="text-right" style="text-align:right;">
            {{ number_format($invoice->payments->sum('amount'), 2) }}
        </td>
    </tr>
    <tr style="">
        <td colspan="9" class="text-right" style="text-align:right;">
            <strong style="float: right; margin-right: 2em">Discount Amount (USD)</strong>
        </td>
        <td colspan="2" class="text-right" style="text-align:right;">
            {{ number_format($invoice->discount, 2) }}
        </td>
    </tr>
    <tr style="background-color: #14224f0d">
        <td colspan="9" class="text-right" style="text-align:right;">
            <strong style="float: right; margin-right: 2em">Balance Total Amount (USD)</strong>
        </td>
        <td colspan="2" class="text-right" style="text-align:right; font-weight: bold">
            {{ number_format(
                max(
                    $invoice->invoice_items->sum('total_amount') -
                        $invoice->payments->sum('amount') -
                        $invoice->discount,
                    0,
                ),
                2,
            ) }}
        </td>
    </tr>
    @endif
    
    
    <tr style="background-color: #8c97bd33">
        <td colspan="11" class="text-right" style="text-align:right;">
            YOUR BALANCE DUE FOR THE PREVIOUS TERMS FROM {{ Carbon\Carbon::parse(@$start_date)->format('d-m-Y') }} to 
            {{ Carbon\Carbon::parse(@$end_date)->format('d-m-Y') }} IS 
            <strong style=""> 
                @if($invoice_currency == 'USD')
                 {{ number_format(
                max(
                    $invoice->invoice_items->sum('total_amount') -
                        $invoice->payments->sum('amount') -
                        $invoice->discount,
                    0,
                ),
                2,
            ) }} USD
                @else
                 {{ number_format(
                max(
                    $invoice->invoice_items->sum('total_amount_tzs') -
                        $invoice->payments->sum('amount_tzs') -
                        $invoice->discount_tzs,
                    0,
                ),
                2,
            ) }} TZS
                @endif
            </strong>
        </td>
    </tr>


</table>
<hr>
<table style="">
    <tr style="">

        {{-- lld_acc_no
    lld_acc_name
    lld_acc_bank_name --}}


    <?php 
    $csc_invoice_info = DB::table('accounts')
    ->where('id', @$contract->account_id)
    ->first();

    $sc_invoice_info = DB::table('accounts')
    ->where('id', @$contract->sc_account_id)
    ->first();

    //print_r($csc_invoice_info);

    ?>

        <td colspan="1" style="padding-left: 1em">
            <ul>               
                
                @if($contract == null || $contract->property->structure->landlord_id == null || $contract->account_id == null)
                    @if ($invoice->invoice_category_id == 92)
                        <li><strong>Bank</strong> : {{ $structure->lld_acc_bank_name }}</li>
                        <li><strong>Acc No </strong> : {{ $structure->lld_acc_no }} </li>
                        <li><strong>Acc Name </strong> : {{ $structure->lld_acc_name }} </li>
                        <li><strong>Swift Code</strong> : {{ $structure->swift_code }} </li>
                    @else
                        <li><strong>Bank</strong> : CRDB Bank</li>
                        <li><strong>Acc No </strong> : 0150651255300</li>
                        <li><strong>Acc Name </strong> : Natai Plaza </li>
                        <li><strong>Swift Code</strong> : CORUTZTZ</li>
                    @endif
                @else 

                 @if ($invoice->invoice_category_id == 95)
                    <li><strong>Bank</strong> : {{ @$sc_invoice_info->fsp_name }}</li>
                    <li><strong>Acc No </strong> : {{ @$sc_invoice_info->acc_no }} </li>
                    <li><strong>Acc Name </strong> : {{ @$sc_invoice_info->acc_name }} </li>
                    <li><strong>Swift Code</strong> : {{ @$sc_invoice_info->swift_code }} </li>
                   @else
                    <li><strong>Bank</strong> : {{ @$csc_invoice_info->fsp_name }}</li>
                    <li><strong>Acc No </strong> : {{ @$csc_invoice_info->acc_no }} </li>
                    <li><strong>Acc Name </strong> : {{ @$csc_invoice_info->acc_name }} </li>
                    <li><strong>Swift Code</strong> : {{ @$csc_invoice_info->swift_code }} </li>
                     @endif

                @endif

            </ul>
            <ul style="margin: 3em 0">
                <li style="margin: 2em"> </li>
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
