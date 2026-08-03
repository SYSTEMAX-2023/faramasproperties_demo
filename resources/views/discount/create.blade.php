@extends('index')

@php
    $invoice = $data['invoice'];
    $invoice_amount = $invoice->invoice_items->sum('total_amount');
    $invoice_amount_tzs = $invoice->invoice_items->sum('total_amount_tzs');
    $paid_amount = $invoice->payments->sum('amount');
    $paid_amount_tzs = $invoice->payments->sum('amount_tzs');
    $due = round($invoice_amount - $paid_amount,2);
    $due_tzs = round($invoice_amount_tzs - $paid_amount_tzs,2);
@endphp

@section('title')
Invoice Discount
@endsection

@section('head')

@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New Discount</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('discount_store')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="invoice_id" name="invoice_id" value="{{$invoice->id}}">
        <div class="card-body">

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Invoice Name</label>
                        <input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="" value="{{ $invoice->name }}" readonly>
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
                <div class="col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Discount Amount</label>
                        <input required  class="form-control input-air-primary" id="amount" name="amount" type="number"
                        value="{{ number_format($due,2) }}"
                        placeholder="" min="0" max="{{ $due }}" data-due="{{$due}}"  data-due-tzs="{{$due_tzs}}" step="0.01">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Currency</label>
                        <select required class="form-select input-air-primary" id="currency" name="currency"
                            required>
                            <option value="TZS">TZS - Tanzania Shillings</option>
                            <option value="USD" selected>USD - US Dollars</option>
                        </select>
                    </div>
                </div>
        </div>


            <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Remarks</label>
                        <textarea class="form-control input-air-primary" name="description" id="description"
                            rows="3" required>Discount for : {{ $invoice->name }}</textarea>
                    </div>
                </div>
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
    $('#structure_id').on('change', function() {
        $("#floor_id option").show();
        $("#property_id option").show();
        $("#floor_id option").not(`[data-structure-id='${this.value}']`).hide();
      });

    // Hide Where not Lease
    $('#floor_id').on('change', function() {
        $("#property_id option").show();
        $("#property_id option").not(`[data-floor-id='${this.value}']`).hide();
      });

    </script>
@endsection
