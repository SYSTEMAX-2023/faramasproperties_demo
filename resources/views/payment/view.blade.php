@extends('index')

@php
$payment = @$data['payment'];
$payment->load('invoice.payment_schedule.contract');

$slug = $data['slug'];

$contract = optional(optional($payment->invoice)->payment_schedule)->contract;

// Handle multiple properties
$propertyIds = array_filter(explode(',', optional($contract)->property_id));
$properties = \App\Models\Property::with(['structure', 'floor'])->whereIn('id', $propertyIds)->get();

$tenant = App\Models\Tenant::find(optional($payment->invoice)->tenant_id);
@endphp


<?php 

if($contract == null){
//   $payment = \App\Models\Payment::where('slug', $slug)
//     ->with('invoice.payment_schedule.contract.property')
//     ->firstOrFail(); 
    $contract = $payment->invoice->contract;
    $property = $contract->property;
    $structure = $property->structure;
    $floor = $property->floor;

}

?>


@section('title')
Payment List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Payment Details</h3> <?php //echo $payment->id ;
                //print_r($payment->invoice->payment_schedule); exit();?>
            </div>
            <div class="col-sm-6 right">
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('payment_list') }}"><i data-feather="plus-circle"></i>Payment Records List</a></button>

            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="job-search">
        <div class="card-body">
            <div class="media"><img class="img-40 img-fluid m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}" alt="">
                <div class="media-body">
                    <h6 class="f-w-600"><a href="javascript:void(0)">{{ $properties->pluck('name')->implode(' & ') }}</a></h6>
                    <p>{{ isset($property->property_category) ? $property->property_category->name : ''}}</p>
                    
                      @can('INVOICE_DOWNLOAD')
                           <button onclick="event.preventDefault(); document.getElementById('frm-invoice-pdf').submit();" 
                           class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button">
                                <a href="{{ route('invoice_email') }}"><i data-feather="download"></i><!--PDF--> Receipt</a></button>

                     @endcan


                    <button class="btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-right: 1em" type="button">
                        <a href="{{ route('payment_edit', $payment->slug) }}"><i data-feather="edit"></i>Edit Payment</a>
                    </button>

                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right; margin-right: 1em" type="button">
                        <a href="{{ route('invoice_view', $payment->invoice->slug) }}"><i data-feather="edit"></i>View Invoice</a>
                    </button>

                    @can('PAYMENT_DELETE')
                    <button data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$payment->id}}"
                         class="delete_icon btn btn-outline-danger btn-sm iconic-btn todoitem" style="float: right; margin-right: 1em" type="button">
                        <a href="#"><i data-feather="bin"></i>Payment Delete</a>
                    </button>
                    @endcan
                      <button onclick="event.preventDefault();
                    document.getElementById('frm-contract-email').submit();" 
                    class=" btn btn-outline-primary btn-sm iconic-btn todoitem" 
                    style="float: right; margin-right: 1em" type="button">
                        <a href="#"><i data-feather="envelope"></i>Email Send</a>
                    </button>
                    
                    <form id="frm-invoice-pdf" action="{{ route('payment_pdf') }}" method="POST" target="_blank" style="display: none;">
    @csrf
    <input type="hidden" name="payment_id" value="{{ $payment->id }}">
    <input type="hidden" name="invoice_id" value="{{ $slug }}">
</form>
                        
                         <form id="frm-contract-email" action="{{ route('payment_email') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="payment_id" name="payment_id" value="{{$payment->id }}">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="row">

    <div class="col">
        <div class="card">
            <div class="job-search">
                <div class="card-body">
                    <div class="media"><img class="img-40 img-fluid m-r-20" src="../assets/images/job-search/4.jpg" alt="">
                        <div class="media-body">

                            <h6>Payment Details </h6>
                            <hr>
                            <ul>
                                <li>Payment : <strong>{{ $payment->name }}</strong> </li>
                                <li>Invoice : <strong>{{ $payment->invoice->description }}</strong> </li>
                                <li>Payment Description : <strong>{{ $payment->description }}</strong> </li>
                                <li>Payment Amount : <strong>{{ $payment->currency == 'TZS' ? number_format($payment->amount_tzs,2) : number_format($payment->amount,2) }} {{$payment->currency}}</strong> </li>
                                <li>Payment Category : <strong>{{ $payment->payment_category->name }}</strong> </li>
                                <li>Bank Reference : <strong>{{ $payment->bank_ref }}</strong> </li>
                                @foreach($properties as $prop)
                                    <li>Property : <strong>{{ $prop->name }}</strong></li>
                                    <li>Structure : <strong>{{ optional($prop->structure)->name }}</strong></li>
                                    <li>Floor : <strong>{{ optional($prop->floor)->name }}</strong></li>
                                    <hr>
                                @endforeach

                                <li>Payment Date   : <strong>{{ Carbon\Carbon::parse($payment->created_at)->format('Y-m-d')}}</strong> </li>
                            </ul>
                        </div>
                        <hr>
                        <div class="media-body">

                            <h6>Tenant Details </h6>
                            <hr>
                            <ul>
                                <li>Tenant Name : <strong>{{ $tenant->first_name }} {{ $tenant->last_name }}</strong> </li>
                                <li>Telephone : <strong>{{ $tenant->mobile }}</strong> </li>
                                <li>Email: <strong>{{ $tenant->email_personal }}</strong> </li>
                                <li>Address  : <strong>{{ $tenant->address }}</strong> </li>
                            
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="card">
    <div class="job-search">
        <div class="card-body">
            <div class="media">
                <div class="media-body">

                    <h6>Invoice Payments Attachments </h6>
                    <hr>

                    <div class="table-responsive">
                        <table class="display" id="my_data_table">
                            <thead>
                                <tr>
                                    <th>Attachment ID</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                    <th>Attachment Title</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                    @php
                                        $attachments = App\Models\Attachment::where('source_id', $payment->id)
                                            ->where('source_type', 'PAYMENT')
                                            ->get();
                                    @endphp
                                    @foreach ($attachments as $att)
                                        <tr>
                                            <td class="">{{ $att->id }}</td>
                                            <td class="">{{ $payment->name }}</td>
                                            <td class="">
                                                {{ Carbon\Carbon::parse($att->created_at)->format('Y-m-d') }}</td>
                                            <td class="">{{ $att->title }}</td>
                                            <td class="">
                                                <button class=" btn btn-outline-success btn-sm iconic-btn todoitem"
                                                    style="margin-left: 1em">
                                                    <a href="{{ url($att->file_location) }}"><i
                                                            data-feather="download"></i>Download</a>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>



<!-- Vertically centered modal-->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Payment Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('payment_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="payment_id" name="payment_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Payment?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Payment</button>
                </div>
            </div>
        </div>
    </div>
    @endsection

    @section('scripts')
    <script>
        $(".delete_icon").on('click', function() {
            var data = $(this).attr("data-id");
            $("#payment_id").val(data);
        });

    </script>

    @endsection
