@extends('index')

@php
$pcs = App\Models\PaymentReminder::all();
@endphp

@section('title')
Add New Payment Reminder Type
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
      <h5>Add New Payment Reminder Type </h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('payment_reminder_type_store')}}" enctype="multipart/form-data">
        {{ csrf_field() }}
      <div class="card-body">

        <div class="row">
          <div class="col">
            <div class="mb-3">
              <label class="form-label" for="name">Payment Reminder Type Name</label>
              <input required  class="form-control input-air-primary" id="name"  name="name" type="text" placeholder="Payment Reminder Type  Name">
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col">
            <div class="mb-3">
              <label class="form-label" for="name">Days before Payment Due</label>
              <input required  class="form-control input-air-primary" id="days_before"  name="days_before" type="number" placeholder="">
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
