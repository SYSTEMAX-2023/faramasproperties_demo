@extends('index')

@php
$expense_types = App\Models\ExpenseType::all();
$maintenance_records = App\Models\MaintenanceRecord::approved()->get();

    $user_structures = \Auth::user()->structures()->pluck('id')->toArray();
    $structures = App\Models\Structure::whereIn('id',$user_structures)->get();
    
@endphp

@section('title')
Add New Expense
@endsection

@section('head')

@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New Expense</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('expense_store')}}" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="card-body">

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Name</label>
                        <input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Expense Type</label>
                        <select required class="form-select input-air-primary" id="expense_type_id" name="expense_type_id">
                            <option value="" disabled selected>Select Expense Type</option>
                            @foreach ($expense_types as $ct)
                            <option value="{{$ct->id}}">{{$ct->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row" id="maintenance_div" style="display: none">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Maintenance Record</label>
                        <select class="form-select input-air-primary" id="maintenace_record_id" name="maintenace_record_id">
                            <option value="" disabled selected>Select Maintenance Record</option>
                            @foreach ($maintenance_records as $ct)
                            <option value="{{$ct->id}}" data-cost="{{$ct->cost}}">{{$ct->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Structure</label>
                        <select required class="form-select input-air-primary" id="structure_id" name="structure_id">
                            <option value="" disabled selected>Select Structure</option>
                            @foreach ($structures as $ct)
                            <option value="{{$ct->id}}">{{$ct->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Expense Cost</label>
                        <input required  class="form-control input-air-primary" id="cost" name="cost" type="number" value="" placeholder="" min="0">
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Currency</label>
                        <select required class="form-select input-air-primary" id="currency" name="currency" required>
                            <option value="TZS" selected>TZS - Tanzania Shillings</option>
                            <option value="USD" >USD - US Dollars</option>
                        </select>
                    </div>
                </div>
        </div>

            <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Attachment</label>
                        <input   class="form-control input-air-primary" id="attachment" name="attachment" type="file"  accept=".pdf" value="" ><br>
                    </div>
                </div>
            </div>
             <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control input-air-primary" name="description" id="description" rows="3"></textarea>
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
<script>
    // If Expense Type = 103 show Maintenence Records


    $('#expense_type_id').on('change', function() {
        $("#maintenance_div").hide();

        $("#cost").attr('readonly', false);

        $("#cost").val(0.00);
        if (this.value == 103) {
            $("#maintenance_div").show();
            // Set Cost field readonly
            $("#cost").attr('readonly', true);
        }
    });

</script>
<script>

    $('#maintenace_record_id').on('change', function() {
        // Set Cost to the Cost
        $("#cost").val($("#maintenace_record_id").find(':selected').attr('data-cost'));
    });

</script>
@endsection
