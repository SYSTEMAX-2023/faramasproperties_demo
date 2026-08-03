@extends('index')

@section('title')
Add New Contract
@endsection

@section('head')

@endsection
@section('content')


<div class="container">
    <div class="row">
        <div class="col-sm-12 card">
            <div class="card-header pb-0">
                <h5>Run Reminder Job</h5>
            </div>
            <div class="card-body">
            <form class="form theme-form" method="POST" action="{{ route('reminder_job')}}" enctype="multipart/form-data">
                {{ csrf_field() }}

                    <div class="row">
                        <div class="col">
                            <div class="mb-3"><label class="form-label" for="name">Test Date</label>
                                <input class="datepicker-here form-control digits" id="test_date" name="test_date" type="text" placeholder="" data-language="en">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div>
                                <button class="btn btn-primary" type="submit">Submit</button></div>
                        </div>
                    </div>
            </form>
        </div>
        </div>


        <div class="col-sm-12 card">
            <div class="card-header pb-0">
                <h5>Run Penalties Job</h5>
            </div>
            <form class="form theme-form" method="POST" action="{{ route('penalties_job')}}" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="card-body">

                    <div class="row">
                        <div class="col">
                            <div class="mb-3"><label class="form-label" for="name">Test Date</label>
                                <input class="datepicker-here form-control digits" id="test_date" name="test_date" type="text" placeholder="" data-language="en">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div>
                                <button class="btn btn-primary" type="submit">Submit</button></div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
    // Hide Where not Lease
    $('#property_category_id').on('change', function() {
        $("#property_id option").show();
        $("#property_id option").not(`[data-property-category='${this.value}']`).hide();
        $("#div_service_charge").hide();
        if (this.value == 62) {
            $("#div_service_charge").show();
        } else {
            $("#div_service_charge").hide();
        }
    });

    // Hide Where not Lease
    $('#property_id').on('change', function() {
        $("#monthly_service_charge").val($("#property_id").find(':selected').attr('data-sc'));
        $("#property_id option").not(`[data-property-category='${this.value}']`).hide();
    });

    // Hide Where not Lease
    $('#lease_type_id').on('change', function() {

        var selected_category_id = $("#property_id").val();
        // $("#property_id option").show();
        $("#property_id option").not(`[data-lease-type='${this.value}']`).hide();

        if (this.value == 81) {
            $("#total_amount").attr('readonly', true)
            $("#term_amount").attr('readonly', false)
        } else {
            $("#total_amount").attr('readonly', false)
            $("#term_amount").attr('readonly', true)
        }
    });

    // Hide Where not Lease
    $('#months, #terms').on('input', function() {
        var start_date = $("#start_date").val();
        var lease_type = $("#lease_type_id").val();
        var terms = $("#terms").val();
        var months = $("#months").val();
        if (lease_type == 81) {
            $("#end_date").val(moment(start_date, "MM/DD/YYYY").add(terms * months, 'M').format("YYYY-MM-DD"));
            $("#term_amount").val($("#property_id").find(':selected').attr('data-rent_price') * months);
            $("#total_amount").val($("#property_id").find(':selected').attr('data-rent_price') * months * terms);
        } else {
            $("#end_date").val(moment(start_date, "MM/DD/YYYY").add(terms * months, 'M').format("YYYY-MM-DD"));
            $("#term_amount").val($("#property_id").find(':selected').attr('data-selling_price') / terms);
            $("#total_amount").val($("#property_id").find(':selected').attr('data-selling_price'));
        }

    });

    // Hide Where not Lease -> Sale
    $('#total_amount').on('input', function() {
        var lease_type = $("#lease_type_id").val();
        var terms = $("#terms").val();
        var months = $("#months").val();
        if (lease_type == 81) {
            $("#term_amount").val($("#total_amount").val() / months);
        } else {
            $("#term_amount").val($("#total_amount").val() / terms);

        }
    });
    // Hide Where not Lease -> Rent
    $('#term_amount').on('input', function() {
        var lease_type = $("#lease_type_id").val();
        var terms = $("#terms").val();
        var months = $("#months").val();
        if (lease_type == 81) {
            $("#total_amount").val($('#term_amount').val() * months);
        } else {
            $("#total_amount").val($('#term_amount').val() * terms);
        }

    });

</script>


@endsection
