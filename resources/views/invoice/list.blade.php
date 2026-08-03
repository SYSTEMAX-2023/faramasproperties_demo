@extends('index')

@php
$user_structures = \Auth::user()->structures()->pluck('id')->toArray();
    $invoices = App\Models\Invoice::whereIn('invoice_category_id',[91,92,93])->get();
    $invoices2 = App\Models\Invoice::whereIn('invoice_category_id',[91,92,93])->get();

   
  
      $invoices_contracts = \DB::table('invoices')
        ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
         ->leftJoin('contracts', function ($join) {
        $join->on('contracts.id', '=', 'payment_schedules.contract_id')
             ->orOn('contracts.id', '=', 'invoices.contract_id'); 
    })
        ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
        ->whereIn('invoices.invoice_category_id',[91,92,93])
        ->whereIn('properties.structure_id',$user_structures)
        ->select(\DB::raw("invoices.*"))->get();


$invoices_bills = \DB::table('invoices')
        ->leftJoin('service_bills', 'service_bills.id', '=', 'invoices.service_bill_id')
        ->leftJoin('properties', 'properties.id', '=', 'service_bills.property_id')
        ->whereIn('invoices.invoice_category_id',[91,92,93])
        ->whereIn('properties.structure_id',$user_structures)
        ->select(\DB::raw("invoices.*"))->get();

     $invoices = App\Models\Invoice::hydrate($invoices_contracts->merge($invoices_bills)->toArray());


    $tenants = App\Models\Tenant::all();

    if(isset($data['invoices'])){

$invoices_contracts = \DB::table('invoices')
        ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
        ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
        ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
        ->whereIn('invoices.invoice_category_id',[91,92,93])
        ->whereIn('properties.structure_id',$user_structures)
        ->whereIn('invoices.id',$data['invoices']->pluck('id'))
        ->select(\DB::raw("invoices.*"))->get();

$invoices_bills = \DB::table('invoices')
        ->leftJoin('service_bills', 'service_bills.id', '=', 'invoices.service_bill_id')
        ->leftJoin('properties', 'properties.id', '=', 'service_bills.property_id')
        ->whereIn('invoices.invoice_category_id',[91,92,93])
        ->whereIn('properties.structure_id',$user_structures)
        ->whereIn('invoices.id',$data['invoices']->pluck('id'))
        ->select(\DB::raw("invoices.*"))->get();

    $invoices = App\Models\Invoice::hydrate($invoices_contracts->merge($invoices_bills)->toArray());
    }

@endphp

@section('title')
Invoice List
@endsection

@section('head')
@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">

            <div class="col-sm-12 card">
                <div class="card-header pb-0">
                    <h5>Invoice Search</h5>
                </div>
                <hr>
                <div class="card-body">
                    <form class="form theme-form" method="POST" action="{{ route('invoice_search')}}" enctype="multipart/form-data">
                        {{ csrf_field() }}

                        <input type="hidden" id="page_id" name="page_id" value="INVOICES">
                        <div class="row">
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="name">Start Date</label>
                                    <input class="datepicker-here form-control digits" id="start_date" name="start_date" type="text" placeholder="" value='{{ Carbon\Carbon::now()->subMonths(1)->format('Y-m-d')}}' data-language="en">
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="name">End Date</label>
                                    <input class="datepicker-here form-control digits" id="end_date" name="end_date" type="text" placeholder="" value='{{ Carbon\Carbon::now()->addDays(10)->format('Y-m-d')}}' data-language="en">
                                </div>
                            </div>

                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="name">Tenant</label>
                                    <select required class="js-example-basic-single form-select input-air-primary" id="tenant_id" name="tenant_id" required>
                                        <option value="0" selected>All Tenants</option>
                                        @foreach ($tenants as $ct)
                                        <option value="{{$ct->id}}">{{$ct->full_name}}</option>
                                        @endforeach
                                    </select>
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


            <div class="col-sm-6">
                <h3>Invoice List</h3>
            </div>
            <div class="col-sm-6 right">
                {{-- <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button">
            <a href="{{ route('invoice_create') }}"><i data-feather="plus-circle"></i>New Invoice</a>
                </button>
                <!-- Bookmark Ends--> --}}
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="my_data_table" class="display">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Description</th>
                        <th>Type</th>
                        <th>Tenant</th>
                        <th>Invoice Amount</th>
                        <th>Paid Amount</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Due Date</th>
                        <th>Payments</th>
                        <th>Aging</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    <?php //print_r($invoices->$invoice_items);?>

                    <!--$invoice_amount = ($invoice->invoice_category_id == 92)? $invoice->invoice_items->sum('total_amount'): $invoice->invoice_items->sum('total_amount');-->
                    @foreach($invoices as $invoice)
                    

                    @php
                        $invoice_amount = ceil($invoice->invoice_items->sum('total_amount_tzs'));
                        $paid_amount = ceil($invoice->payments->sum('amount_tzs'));
                        $discount_amount = ceil($invoice->discount_tzs);
                    @endphp

                    <?php if( ($invoice->invoice_category_id ==93) || (round($paid_amount,2) < round($invoice_amount,2)) && ((!isset($data['invoices']) && $invoice_amount>$paid_amount &&  $paid_amount>0.0) || isset($data['invoices']))){
                    //((!isset($data['invoices']) && $invoice_amount>$paid_amount &&  $paid_amount>0.0) || isset($data['invoices']))) {?>
                    <tr>
                        <td class="">{{$invoice->id}}</td>
                        <td class="">{{$invoice->description}}</td>
                        <td class=""> @if ($invoice->invoice_category_id ==91)
                            {{ $invoice->service_bill->service_bill_category->name }}
                            if ($invoice->invoice_category_id ==92)
                            {{@$invoice->payment_schedule->contract->lease_type->name }}
                            @elseif ($invoice->invoice_category_id ==93)
                            Day Rental
                            @elseif ($invoice->invoice_category_id ==95)
                            Service Bill
                            @endif
                        </td>
                        <td class="">
                            @if ($invoice->invoice_category_id ==93)
                            {{@$invoice->tenant->fullName}}
                            @else
                            <a href="{{ route('invoice_payment_statement', $invoice->slug)}}">{{@$invoice->tenant->fullName}}</a>                            
                            @endif
                            
                            </td>
                        <td class="">{{ number_format($invoice_amount,2)  }} </td>
                        <td class="">{{ number_format($paid_amount,2)  }} </td>
                        <td class="">
                            @if($paid_amount <= 0) Unpaid 
                                @elseif ($paid_amount +$discount_amount >= $invoice_amount) Paid
                                @else Partial Paid
                            @endif
                        </td>
                        <td class="">{{ Carbon\Carbon::parse($invoice->created_at)->format('Y-m-d') }}</td>
                        <td class="">
                            @if ($invoice->invoice_category_id ==91)
                            {{ Carbon\Carbon::parse($invoice->created_at)->addMonths(1)->format('Y-m-d') }}
                            @elseif ($invoice->invoice_category_id ==92)
                            {{ Carbon\Carbon::parse($invoice->payment_schedule->contract->end_date)->format('Y-m-d') }}
                            @elseif ($invoice->invoice_category_id ==93)
                            {{ Carbon\Carbon::parse(@$invoice->contract->start_date)->format('Y-m-d') }}
                            @endif
                        </td>
                         <td class="">
                                <a href="{{ route('invoice_payments', $invoice->slug)}}" data-container="body" data-bs-toggle="tooltip" data-bs-placement="top" title="Popover title"><button type="button" class="btn btn-warning btn-xs"> View </button></a>
                            </td>
                        <td class="">

                            @php
                           if ($invoice->invoice_category_id ==92) {
                            $due_date = @$invoice->payment_schedule->contract->end_date;
                            }
                            elseif ($invoice->invoice_category_id ==93) {
                            $due_date = @$invoice->contract->start_date;
                            } else{
                            $due_date = Carbon\Carbon::parse($invoice->created_at)->addMonths(1)->format('Y-m-d');
                            }

                            @endphp

                            @if (Carbon\Carbon::now()->diffInDays($due_date) > 31)
                            <button type="button" class="btn btn-success btn-xs">Current</button>
                            @elseif(Carbon\Carbon::parse($due_date) < Carbon\Carbon::now()) <button type="button" class="btn btn-danger btn-xs">Over Due</button>
                                @else
                                <button type="button" class="btn btn-primary btn-xs">Almost Due</button>
                                @endif
                        </td>


                        {{-- <td class="">
                        @if (empty($invoice->verified_by))
                            <button type="button" class="btn btn-danger btn-xs">Unauthorized</button>
                        @elseif(empty($invoice->approved_by))
                            <button type="button" class="btn btn-secondary btn-xs">Unapproved</button>
                        @else
                            <button type="button" class="btn btn-primary btn-xs">Approved</button>
                        @endif
                        </td> --}}
                        <td class="">
                            <a href="{{ route('invoice_view', $invoice->slug) }}" data-container="body" data-bs-toggle="tooltip" data-bs-placement="top" title="Popover title"><i data-feather="eye" class="icon-edit"></i></a>
                            @can('RENT_INVOICE_EDIT')
                            <a href="{{ route('invoice_edit', $invoice->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                            @endcan
                            @can('RENT_INVOICE_DELETE')
                            <a href="#" class="delete_icon" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$invoice->id}}"> <i data-feather="delete" class="icon-delete"></i></a>
                            @endcan
                        </td>
                    </tr>
                    <?php } ?>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- Vertically centered modal-->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Invoice Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('invoice_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="invoice_id" name="invoice_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Invoice?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Invoice</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')

<script>
    $(".delete_icon").on('click', function() {
        var data = $(this).attr("data-id");
        $("#invoice_id").val(data);
    });

</script>

@endsection
