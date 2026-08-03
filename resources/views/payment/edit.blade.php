@extends('index')

@php
    $payment = $data['payment'];
    $invoice = $payment->invoice;
    $payment_categories = App\Models\PaymentCategory::all();
    $invoice_amount = $invoice->invoice_items->sum('total_amount');
    $invoice_amount_tzs = $invoice->invoice_items->sum('total_amount_tzs');
    $paid_amount = $invoice->payments->sum('amount')-$payment->amount;
    $paid_amount_tzs = $invoice->payments->sum('amount_tzs')-$payment->amount_tzs;
    $due = round($invoice_amount - $paid_amount,2);
    $due_tzs = round($invoice_amount_tzs - $paid_amount_tzs,2);
    $exchange_rate = App\Models\Setting::where('code', 'USD_TO_TZS_EXCHANGE_RATE')->pluck('value')->first();

@endphp

@section('title')
 Payment Edit
@endsection

@section('head')

@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Payment Edit</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('payment_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="payment_id" name="payment_id" value="{{$payment->id}}">
        <input type="hidden" id="invoice_id" name="invoice_id" value="{{$invoice->id}}">
        <div class="card-body">

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Invoice Name</label>
                        <input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="" value="{{ $payment->name }}" readonly>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Tenant Name</label>
                        <input required  class="form-control input-air-primary" id="tenant" name="tenant" type="text" placeholder="" value="{{ $invoice->tenant->full_name }}" readonly>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Payment Category</label>
                        <select required class="form-select input-air-primary" id="payment_category_id" name="payment_category_id" required>
                            @foreach ($payment_categories as $ct)
                            <option value="{{$ct->id}}" {{ $payment->payment_category_id == $ct->id ? 'selected' : '' }}>{{$ct->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Amount Received</label>
                        <input required  class="form-control input-air-primary" id="amount" name="amount" type="number"
                        value="{{ $payment->currency == 'TZS' ? $payment->amount_tzs :  $payment->amount  }}"
                        placeholder="" min="0" max="{{ $payment->currency == 'TZS' ? $due_tzs : $due }}" data-due="{{$due}}"  data-due-tzs="{{$due_tzs}}" step="0.01">
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Currency</label>
                        <select required class="form-select input-air-primary" id="currency" name="currency" required>
                            <option value="TZS" {{ $payment->currency == 'TZS' ? 'selected' : '' }}>TZS - Tanzania Shillings</option>
                            <option value="USD" {{ $payment->currency == 'USD' ? 'selected' : '' }}>USD - US Dollars</option>
                        </select>
                    </div>
                </div>
        </div>


        <div class="row">
            <div class="col">
                <div class="mb-3"><label class="form-label" for="name">Payment Reference</label>
                    <input required  class="form-control input-air-primary" id="bank_ref" name="bank_ref" type="text" value="{{ $payment->bank_ref }}"
                    placeholder="" min="0">
                </div>
            </div>
    </div>

            <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control input-air-primary" name="description" id="description"
                            rows="2" required>{{ $payment->description }}</textarea>
                    </div>
                </div>
        </div>
        
        <div id="attachments_div">
        </div>
        <div class="row">
            <hr/>
            <button class="col-lg-2 btn btn-outline-success btn-sm add_attachment_item" style="float:right" type="button">Add Attachment</button>
            <hr/>
        </div>
                    
        <div class="card-footer text-end">
            <button class="btn btn-primary" type="submit">Submit</button>
            <input class="btn btn-light" type="reset" data-bs-toggle="modal" data-bs-target="#cancelModal" value="Cancel">
        </div>
    </div>
    </form>
</div>

@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>

    // Hide Where not Lease
    $('#currency').on('change', function() {
        // console.log('This Value : ',this.value);
        var due = $("#amount").attr('data-due')
        var due_tzs = $("#amount").attr('data-due-tzs')

        console.log('This Value : ',this.value);

        if(this.value == 'TZS'){
            $("#amount").attr({ "max" : due_tzs });
            $("#amount").val(due_tzs);
            console.log('TZS : ',due_tzs);
        }else{
            $("#amount").attr({ "max" : due });
            $("#amount").val(due );
            console.log('USD : ',due);
        }
      });

    // Hide Where not Lease
    $('#floor_id').on('change', function() {
        $("#property_id option").show();
        $("#property_id option").not(`[data-floor-id='${this.value}']`).hide();
      });
      
      
            $(document).on('click', '.add_attachment_item', function () {
                var html = '<div class="row attachment_item"  style="padding: 1.5em 0 0.5em;  transition: 2s"><div class="col-sm-5 col-xs-12"><input required  class="form-control input-air-primary" id="attachment_title[]" name="attachment_title[]" type="text" placeholder="Attachment Title" value=""></div><div class="col-sm-5 col-xs-12"><input id="attachment_file[]"  name="attachment_file[]" class="form-control" type="file" required></div><div class="col-sm-2 col-xs-12"><button class="btn btn-outline-danger btn-sm remove_element" type="button">Remove</button></div></div>';
                $('#attachments_div').append(html);
            });

            $(document).on('click', 'button.remove_element', function () {
                $(this).closest('div.attachment_item').remove();
            });

    </script>
@endsection
