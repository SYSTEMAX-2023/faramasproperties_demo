@extends('index')

@php
$contract= $data['contract'];
$payments22 = App\Models\Payment::all();

 $payments = \DB::table('payments')
                ->leftJoin('invoices', 'invoices.id', '=', 'payments.invoice_id')
                ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
                ->where('payment_schedules.contract_id','=',$contract->id)
                
                ->select(\DB::raw("payments.*"))->get();
                
$user_structures = \Auth::user()->structures()->pluck('id')->toArray();

    $payments33 = \DB::table('payments')
                ->leftJoin('invoices', 'invoices.id', '=', 'payments.invoice_id')
                ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
                ->whereIn('properties.structure_id',$user_structures)
                ->select(\DB::raw("payments.*"))->get();
    $payments = App\Models\Payment::hydrate($payments->toArray());
@endphp

@section('title')
Contract Payments
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Contract Payments </h3>
                <?php //print_r($user_structures);?>
                <?php //print_r($payments22);?>
            </div>
            <div class="col-sm-6 right">
                {{-- <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('payment_create') }}"><i data-feather="plus-circle"></i>New Payment</a></button>
                <!-- Bookmark Ends--> --}}
            </div>
        </div>
    </div>
</div>


<div class="card">
    <div class="card-body">
        <div class="media"><img class="img-40 img-fluid m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}" alt="">
                 <div class="media-body">
                    
                            <!--Contract Name : <strong>{{ $contract->name }}</strong>-->
                            
                            <h6>Contract Details <?php //echo $contract->contract_currency; ?></h6>
                            <hr>
                            <ul>
                                <li>Contract Name : <strong>{{ $contract->name }}</strong> </li>
                                <li>Contract Duration : <strong>{{ Carbon\Carbon::parse($contract->start_date)->format('Y-m-d')}}</strong> - <strong>{{ Carbon\Carbon::parse($contract->end_date)->format('Y-m-d')}}</strong>  </li>
                                <li>Total Cost: <strong> {{$contract->contract_currency == 'USD' ? number_format($contract->term_amount*$contract->terms, 2) : number_format($contract->term_amount_tzs*$contract->terms, 2) }} {{ $contract->contract_currency }}  </strong> </li>
                            </ul>
                           
                        </div>
                    </div><hr>
        <div class="table-responsive">
            <table class="display" id="my_data_table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Invoice No</th>
                        <th>Tenant</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Attachments</th>
                        <th>Created</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                    <tr>
                        <td class="">{{$payment->id}}</td>
                        <td class="">{{$payment->invoice->id ?? ''}}</td>
                        <td class="">{{$payment->invoice->tenant->name ?? ''}}</td>
                        <td class="">{{$payment->payment_category->name}}</td>
                        <td class="">{{$payment->description }}</td>
                        <td class="">{{ $payment->currency == 'USD' ? number_format($payment->amount,2) : number_format($payment->amount_tzs,2) }} {{ $payment->currency }} </td>
                        <td class="">{{ $payment->attachments->count() }} </td>
                        <td class="">{{ Carbon\Carbon::parse($payment->created_at)->format('Y-m-d')}}</td>
                        {{-- <td class="">
                        @if (empty($payment->verified_by))
                            <button type="button" class="btn btn-danger btn-xs">Unauthorized</button>
                        @elseif(empty($payment->approved_by))
                            <button type="button" class="btn btn-secondary btn-xs">Unapproved</button>
                        @else
                            <button type="button" class="btn btn-primary btn-xs">Approved</button>
                        @endif
                        </td> --}}
                        <td class="">
                            <a href="{{ route('payment_view', $payment->slug?? '') }}" data-container="body" data-bs-toggle="tooltip" data-bs-placement="top" title="Popover title"><i data-feather="eye" class="icon-edit"></i></a>
                        </td>
                    </tr>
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
