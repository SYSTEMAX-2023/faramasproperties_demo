@extends('index')

@php
$payment_reminder_type = $data['payment_reminder_type'];
@endphp

@section('title')
Add New Payment Type Reminder
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New Payment Type Reminder</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('payment_reminder_type_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="payment_reminder_type_id" name="payment_reminder_type_id" value="{{$payment_reminder_type->id}}">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Payment Type Reminder Name</label>
                        <input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="Payment Type Reminder Name" value="{{ $payment_reminder_type->name }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control input-air-primary" name="description" id="description" rows="3"> {{ $payment_reminder_type->description }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-end">
            <button class="btn btn-primary" type="submit">Submit</button>
            <input class="btn btn-light" type="reset" data-bs-toggle="modal" data-bs-target="#cancelModal" value="Cancel">
        </div>
    </form>
</div>

@endsection

@section('scripts')


@endsection
