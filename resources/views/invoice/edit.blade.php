@extends('index')

@php
    $invoice = $data['invoice'];
    $tenant = App\Models\Tenant::find($invoice->tenant_id);
    $paid_amount = $invoice->payments->sum('amount');
    $paid_amount_tzs = $invoice->payments->sum('amount_tzs');
    $due = $invoice->invoice_items->sum('total_amount') - $invoice->payments->sum('amount');
    $due_tzs = $invoice->invoice_items->sum('total_amount_tzs') - $invoice->payments->sum('amount_tzs');
    
    if ($invoice->invoice_category_id == 91) {
        $service_bill = App\Models\ServiceBill::where('invoice_id', $invoice->id)->first();
        $structure = @$service_bill->property->structure;
        $tzs = true;
    } else {
        $tzs = false;
        $structure = @$invoice->payment_schedule->contract->property->structure;
    }
    
    $exchange_rate = App\Models\Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')
        ->pluck('value')
        ->first();
    
@endphp

@section('title')
    Edit Invoice
@endsection


@section('head')
    <style>
        table th,
        td {
            border: 0.5px solid #14224f3d !important;
            border-collapse: collapse;
            line-height: 2;
            padding: 0.2em 1em;
        }

        table {
            width: 100%;
        }

        input {
            border: transparent;
            text-align: right
        }

        textarea {
            border: transparent;
            width: 100%;
            overflow: auto;
        }

        .btn.delete-row {
            padding: 0.5em 0.9em !important;
        }

        input,
        tr {
            transition: all 1s ease-in-out;
            /* changed the timing to show the effect */
        }
    </style>
@endsection
@section('content')
    <div class="card">
        <div class="card-header pb-0">
            <h5>Invoice Edit</h5>
        </div>
        <form class="form theme-form" method="POST" action="{{ route('invoice_update') }}" enctype="multipart/form-data">
            {{ csrf_field() }}

            <input type="hidden" id="invoice_id" name="invoice_id" value="{{ $invoice->id }}">

            <div class="card-body">
                @php
                    
                    if (isset($invoice->payment_schedule->contract)) {
                        $invoice_currency = $invoice->payment_schedule->contract->invoice_currency;
                    } else {
                        $invoice_currency = 'BOTH';
                    }
                    
                    if (isset($invoice->payment_schedule_id)) {
                        $exchange_rate = $invoice->payment_schedule->contract->usd_ex_rate;
                    } else {
                        $exchange_rate = App\Models\Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')
                            ->pluck('value')
                            ->first();
                    }

                    if ($invoice->invoice_category_id == 91){
                        $tzs = true;
                        $invoice_currency == 'TZS';
                    }
                    
                @endphp

                <input type="hidden" id="ccy" name="ccy"
                    value="{{ $tzs == true || $invoice_currency == 'TZS' ? 'TZS' : 'USD' }}">

                <table style="" id="table-items">
                    <tr style="background-color: #14224f0d">
                        <td colspan="5" class="text-left" width="40%">
                            <strong class="text-center">Description</strong>
                        </td>
                        <td colspan="1" class="text-right" style="text-align:right">
                            <strong class="text-right">{{ $invoice->invoice_category_id == 92 ? 'Months' : 'Unit(s)' }}</strong>
                        </td>
                        <td colspan="2" class="text-right" style="text-align:right">
                            <strong class="text-right"
                                style="text-align:right">{{ $invoice->invoice_category_id == 92 ? 'Rent/Month' : 'Unit Price' }}
                                {{ $tzs == true || $invoice_currency == 'TZS' ? '(TZS)' : '(USD)' }}</strong>
                        </td>
                        <td colspan="2" class="text-right" style="text-align:right">
                            <strong>SubTotal {{ $tzs == true || $invoice_currency == 'TZS' ? '(TZS)' : '(USD)' }}</strong>
                        </td>
                        <td colspan="2" class="text-right" style="text-align:right">
                            <strong>VAT {{ $tzs == true || $invoice_currency == 'TZS' ? '(TZS)' : '(USD)' }}</strong>
                        </td>
                        <td colspan="2" class="text-right" style="text-align:right">
                            <strong>Total {{ $tzs == true || $invoice_currency == 'TZS' ? '(TZS)' : '(USD)' }}</strong>
                        </td>
                        <td colspan="1" class="text-right" style="text-align:right">
                            <strong>Delete</strong>
                        </td>

                    </tr>

                    @php
                        $total_price = 0;
                    @endphp
                    @foreach ($invoice->invoice_items as $it)
                        <tr style="" class="invoice_item">
                            <td colspan="5" class="text-right">
                                <textarea class="item_name" id="item_name[]" name="item_name[]">{{ $it->item_name }}</textarea>
                            </td>
                            <td colspan="1" class="text-right" style="text-align:right">
                                <input class="quantity" type="text" id="quantity[]" name="quantity[]"
                                    value="{{ $it->quantity }}">
                            </td>
                            <td colspan="2" class="text-right" style="text-align:right">
                                <input class="item_price" type="text" id="item_price[]" name="item_price[]"
                                    value="@if ($tzs == true || $invoice_currency == 'TZS') {{ number_format($it->unit_amount_tzs, 2) }}
                        @else
                        {{ number_format($it->unit_amount, 2) }} @endif">
                            </td>

                            <td colspan="2" class="text-right" style="text-align:right">
                                <input class="subtotal" type="text" id="subtotal[]" name="subtotal[]" disabled
                                    value="@if ($tzs == true ||  $invoice_currency == 'TZS') {{ number_format($it->subtotal_tzs, 2) }}
                                    @else
                                    {{ number_format($it->subtotal, 2) }} @endif">

                            </td>
                            <td colspan="2" class="text-right" style="text-align:right">
                                <input class="vat" type="text" id="vat[]" name="vat[]"
                                    value="@if ($tzs == true ||  $invoice_currency == 'TZS') {{ number_format($it->vat_tzs, 2) }}
                                    @else
                                    {{ number_format($it->vat, 2) }} @endif">
                            </td>

                            <td colspan="2" class="text-right" style="text-align:right">
                                <input class="total" type="text" id="total[]" name="total[]" disabled
                                    value="@if ($tzs == true ||  $invoice_currency == 'TZS') {{ number_format($it->total_tzs, 2) }}
                                    @else
                                    {{ number_format($it->total, 2) }} @endif">

                            </td>

                            <td colspan="1" class="text-right" style="text-align:right">
                                <button class="btn btn-pill btn-danger btn-air-danger btn-sm delete-row" type="button"
                                    title="Delete Item">X</button>

                            </td>
                        </tr>
                    @endforeach






                    <tr style="" id="ex_rate_row">
                        <td colspan="4">
                            <button id="add-item" class="btn btn-outline-primary btn-sm" style="margin: 0.5em 1em"
                                type="button"> Add
                                Item</button>
                        </td>
                        <td colspan="4">
                            <span style="float: right; margin-right: 2em"><strong>Exchange Rate : </strong>
                                {{ number_format($exchange_rate, 2) }}</span>
                        </td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                        <td colspan="3" class="text-right" style="text-align:right;"></td>
                    </tr>
                    @if ($invoice_currency == 'BOTH')
                        <tr style="">
                            <td colspan="11">
                                <strong style="float: right; margin-right: 2em">Sub Total</strong>
                            </td>
                            <td colspan="3" class="text-right" style="text-align:right;">
                                <span id="sub_total_usd"></span>
                            </td>
                            <td colspan="1"></td>
                        </tr>
                        <tr style="">
                            <td colspan="11" class="text-right" style="text-align:right;">
                                <strong style="float: right; margin-right: 2em">Tax Total(18%)</strong>
                            </td>
                            <td colspan="3" class="text-right" style="text-align:right;">
                                <span id="vat_usd"></span>
                            </td>
                            <td colspan="1"></td>
                        </tr>
                        <tr style="">
                            <td colspan="11" class="text-right" style="text-align:right;">
                                <strong style="float: right; margin-right: 2em">Invoice Total</strong>
                            </td>
                            <td colspan="3" class="text-right" style="text-align:right; font-weight: bold">
                                <span style="font-weight: bold" id="invoice_total_usd"></span>
                            </td>
                            <td colspan="1"></td>
                        </tr>
                    @endif
                    <tr style="">
                        <td colspan="11">
                            <strong style="float: right; margin-right: 2em">Sub Total (TZS)</strong>
                        </td>
                        <td colspan="3" class="text-right" style="text-align:right;">
                            <span id="sub_total_tzs"></span>
                        </td>
                        <td colspan="1"></td>
                    </tr>
                    <tr style="">
                        <td colspan="11" class="text-right" style="text-align:right;">
                            <strong style="float: right; margin-right: 2em">Tax Total(18%) (TZS)</strong>
                        </td>
                        <td colspan="3" class="text-right" style="text-align:right;">
                            <span id="vat_tzs"></span>
                        </td>
                        <td colspan="1"></td>
                    </tr>
                    <tr style="">
                        <td colspan="11" class="text-right" style="text-align:right;">
                            <strong style="float: right; margin-right: 2em">Invoice Total (TZS)</strong>
                        </td>
                        <td colspan="3" class="text-right" style="text-align:right; font-weight: bold">
                            <span style="font-weight: bold" id="invoice_total_tzs"></span>
                        </td>
                        <td colspan="1"></td>
                    </tr>
                    <tr style="">
                        <td colspan="11" class="text-right" style="text-align:right;">
                            <strong style="float: right; margin-right: 2em">Paid Amount (TZS)</strong>
                        </td>
                        <td colspan="3" class="text-right" style="text-align:right;">
                            <span id="paid_tzs"></span>
                        <td colspan="1"></td>
                        </td>
                    </tr>
                    <tr style="">
                        <td colspan="11" class="text-right" style="text-align:right;">
                            <strong style="float: right; margin-right: 2em">Discount Amount (TZS)</strong>
                        </td>
                        <td colspan="3" class="text-right" style="text-align:right;">
                            <span id="discount_tzs"></span>
                        </td>
                        <td colspan="1"></td>
                    </tr>
                    <tr style="background-color: #14224f0d">
                        <td colspan="11" class="text-right" style="text-align:right;">
                            <strong style="float: right; margin-right: 2em">Balance Total Amount (TZS)</strong>
                        </td>
                        <td colspan="3" class="text-right" style="text-align:right; font-weight: bold">
                            <span style="font-weight: bold" id="balance_tzs"></span>
                        </td>
                        <td colspan="1"></td>
                    </tr>


                </table>
            </div>
            <div class="card-footer text-end">
                <button class="btn btn-primary" type="submit">Submit</button>
                <input class="btn btn-light" type="reset" data-bs-toggle="modal" data-bs-target="#cancelModal"
                    value="Cancel">
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        var ex_rate = {{ $exchange_rate }}
        var ccy = '{{ $tzs == true || $invoice_currency == 'TZS' ? 'TZS' : 'USD' }}'
        console.log('Exchange Rate', ex_rate, ccy)


        function numberForm(my_number) {
            return parseFloat(parseFloat(my_number).toFixed(2)).toLocaleString(undefined, {
                minimumFractionDigits: 2
            })
        }

        function inputs() {
            $('input, textarea').each(function() {
                $(this).val($(this).val().replace((/  |\r\n|\n|\r/gm), "").replace(/  +/g, ' ').trim());
            });
            $('.invoice_item').each(function() {
                // Getting Values
                var quantity_value = $(this).children().children(".quantity").val().replace(/,/g, '');
                var vat_value = $(this).children().children(".vat").val().replace(/,/g, '');
                var item_price_value = $(this).children().children(".item_price").val().replace(/,/g, '');

                console.log('Raw', quantity_value, vat_value, item_price_value)

                var quantity = parseFloat(quantity_value);
                var vat = parseFloat(vat_value);
                var item_price = parseFloat(item_price_value);


                console.log('Item', quantity, item_price)

                // Calculations
                var sub_total = (parseFloat(item_price) * parseFloat(quantity)).toFixed(2);

                if (parseFloat(vat) > 0.00) {
                    $(this).children().children(".vat").val(numberForm(vat))
                    vat = (parseFloat(sub_total) * 0.18).toFixed(2);
                }
                var total = (parseFloat(sub_total) + parseFloat(vat)).toFixed(2);

                console.log('Sub total', sub_total, total)

                // Setting Values

                $(this).children().children(".quantity").val(numberForm(quantity))
                $(this).children().children(".vat").val(numberForm(vat))
                $(this).children().children(".item_price").val(numberForm(item_price))

                $(this).children().children(".subtotal").val(numberForm(sub_total))
                $(this).children().children(".total").val(numberForm(total))


                if (ccy == 'TZS') {
                    var sub_total_tzs = 0
                    $('.subtotal').each(function() {
                        sub_total_tzs += parseFloat(this.value.replace(/,/g, ''));
                    });

                    sub_total_tzs = parseFloat(sub_total_tzs).toFixed(2);
                    $('#sub_total_tzs').text(numberForm(sub_total_tzs));
                    console.log('SubTotal TZS', sub_total_tzs)

                    var vat_tzs = 0
                    $('.vat').each(function() {
                        vat_tzs += parseFloat(this.value.replace(/,/g, ''));
                    });

                    vat_tzs = parseFloat(vat_tzs).toFixed(2);
                    $('#vat_tzs').text(numberForm(vat_tzs));
                    console.log('vat USD', vat_tzs)

                    var invoice_total_tzs = (parseFloat(vat_tzs) + parseFloat(sub_total_tzs)).toFixed(2);
                    $('#invoice_total_tzs').text(numberForm(invoice_total_tzs));
                  
                    var discount = {{ $invoice->discount_tzs }}
                    var paid = {{ $paid_amount_tzs }}

                    var paid_tzs = parseFloat(paid).toFixed(2);
                    $('#paid_tzs').text(numberForm(paid_tzs));

                    var discount_tzs = parseFloat(discount).toFixed(2);
                    $('#discount_tzs').text(numberForm(discount_tzs));

                    var balance_tzs = (parseFloat(invoice_total_tzs) - parseFloat(paid_tzs) - parseFloat(discount_tzs)).toFixed(2);
                    $('#balance_tzs').text(numberForm(balance_tzs));

                } else {
                    var sub_total_usd = 0
                    $('.subtotal').each(function() {
                        sub_total_usd += parseFloat(this.value.replace(/,/g, ''));
                    });
                    sub_total_usd = (ccy == 'TZS') ? (parseFloat(sub_total_usd) / parseFloat(ex_rate)).toFixed(2) :
                        parseFloat(sub_total_usd).toFixed(2);
                    $('#sub_total_usd').text(numberForm(sub_total_usd));
                    console.log('SubTotal USD', sub_total_usd)

                    var vat_usd = 0
                    $('.vat').each(function() {
                        vat_usd += parseFloat(this.value.replace(/,/g, ''));
                    });

                    vat_usd = (ccy == 'TZS') ? (parseFloat(vat_usd) / parseFloat(ex_rate)).toFixed(2) : parseFloat(
                        vat_usd).toFixed(2);
                    $('#vat_usd').text(numberForm(vat_usd));
                    console.log('vat USD', vat_usd)

                    vat_usd = parseFloat(vat_usd).toFixed(2);
                    $('#vat_usd').text(numberForm(vat_usd));

                    var invoice_total_usd = (parseFloat(vat_usd) + parseFloat(sub_total_usd)).toFixed(2);
                    $('#invoice_total_usd').text(numberForm(invoice_total_usd));

                    var sub_total_tzs = parseFloat(sub_total_usd * ex_rate).toFixed(2);
                    $('#sub_total_tzs').text(numberForm(sub_total_tzs));

                    var vat_tzs = parseFloat(vat_usd * ex_rate).toFixed(2);
                    $('#vat_tzs').text(numberForm(vat_tzs));

                    var invoice_total_tzs = parseFloat(invoice_total_usd * ex_rate).toFixed(2);
                    $('#invoice_total_tzs').text(numberForm(invoice_total_tzs));

                    var discount = {{ $invoice->discount }}
                    var paid = {{ $paid_amount }}

                    var paid_tzs = parseFloat(paid * ex_rate).toFixed(2);
                    $('#paid_tzs').text(numberForm(paid_tzs));

                    var discount_tzs = parseFloat(discount * ex_rate).toFixed(2);
                    $('#discount_tzs').text(numberForm(discount_tzs));

                    var balance_tzs = (parseFloat(invoice_total_tzs) - parseFloat(paid_tzs) - parseFloat(
                            discount_tzs))
                        .toFixed(2);
                    $('#balance_tzs').text(numberForm(balance_tzs));

                }
            });
        }

        inputs();

        $('#table-items').on('keyup change', 'input', function() {
            inputs();
        });
        $('#table-items').on('click', '.btn.delete-row', function() {
            $(this).closest('tr').children().children(".quantity").val(numberForm(0))
            $(this).closest('tr').children().children(".vat").val(numberForm(0))
            $(this).closest('tr').children().children(".item_price").val(numberForm(0))

            $(this).closest('tr').children().children(".subtotal").val(numberForm(0))
            $(this).closest('tr').children().children(".total").val(numberForm(0))
            inputs();
            $(this).closest('tr').remove();
        });

        var item_content =
            '<tr style="" class="invoice_item"><td colspan="5" class="text-right"><textarea class="item_name" id="item_name[]" name="item_name[]">Item Description</textarea></td><td colspan="1" class="text-right" style="text-align:right"><input class="quantity" type="text" id="quantity[]" name="quantity[]"value="1"></td><td colspan="2" class="text-right" style="text-align:right"><input class="item_price" type="text" id="item_price[]" name="item_price[]"value="1"></td><td colspan="2" class="text-right" style="text-align:right"><input class="subtotal" type="text" id="subtotal[]" name="subtotal[]" disabledvalue=""></td><td colspan="2" class="text-right" style="text-align:right"><input class="vat" type="text" id="vat[]" name="vat[]"value="0"></td><td colspan="2" class="text-right" style="text-align:right"><input class="total" type="text" id="subtotal[]" name="subtotal[]" disabledvalue=""></td><td colspan="1" class="text-right" style="text-align:right"><button class="btn btn-pill btn-danger btn-air-danger btn-sm delete-row" type="button"title="Delete Item">X</button></td></tr>';

        $('#add-item').on('click', function() {
            $(this).closest('tr').before(item_content);
            inputs();
        });
    </script>
@endsection
