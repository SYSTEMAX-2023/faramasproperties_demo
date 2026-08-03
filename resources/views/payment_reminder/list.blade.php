@extends('index')

@php
$payment_reminders = App\Models\PaymentReminder::all();

$user_structures = \Auth::user()->structures()->pluck('id')->toArray();

$payment_reminders = \DB::table('payment_reminders')
                ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'payment_reminders.payment_schedule_id')
                ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
                ->where('handle_over_status',1)
                ->whereIn('properties.structure_id',$user_structures)
                ->select(\DB::raw("payment_reminders.*"))->get();
                
$payment_reminders = App\Models\PaymentReminder::hydrate($payment_reminders->toArray());
@endphp

@section('title')
Payment Reminder List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Payment Reminder List</h3>
            </div>
            <div class="col-sm-6 right">
                <!-- Bookmark Start-->
                {{-- <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('payment_reminder_create') }}"><i data-feather="plus-circle"></i>New Payment Reminder</a></button> --}}
                <!-- Bookmark Ends-->
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="display" id="my_data_table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Payment Schedule</th>
                        <th>Reminder Type</th>
                        <th>Payment Date</th>
                        <th>Reminder Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>


                    @foreach($payment_reminders as $payment_reminder)
                        @if(isset($payment_reminder->payment_schedule))
                        <tr>
                            <td class="">{{$payment_reminder->id}}</td>
                            <td class="">{{$payment_reminder->payment_schedule->description}}</td>
                            <td class="">{{$payment_reminder->payment_reminder_type->name}}</td>
                            <td class="">{{ Carbon\Carbon::parse($payment_reminder->payment_schedule->due_date)->format('Y-m-d')}}</td>
                            <td class="">{{ Carbon\Carbon::parse($payment_reminder->run_date)->format('Y-m-d')}}</td>
                            <td class="">
                                @if ($payment_reminder->status ==1)
                                <button type="button" class="btn btn-primary btn-xs">Sent</button>
                                @else
                                <button type="button" class="btn btn-secondary btn-xs">Not Sent</button>
                                @endif
                            </td>
                        </tr>

                        @endif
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
                <h5 class="modal-title">Payment Reminder Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('payment_reminder_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="payment_reminder_id" name="payment_reminder_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Payment Reminder?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Payment Reminder</button>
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
        $("#payment_reminder_id").val(data);
    });

</script>

@endsection
